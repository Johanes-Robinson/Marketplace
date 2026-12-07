<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    private const SERVICE_FEE = 2000;

    public function checkout()
    {
        $buyerId = Auth::user()->custom_id;

        $cartItems = $this->cartItemsQuery($buyerId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong, belanja dulu yuk!');
        }

        $totalPrice = $cartItems->sum(fn ($item) => $item->Price * $item->Quantity);
        $serviceFee = self::SERVICE_FEE;

        return view('Customer_case.checkout', compact('cartItems', 'totalPrice', 'serviceFee'));
    }

    public function process(Request $request)
    {
        $buyerId = Auth::user()->custom_id;
        $buyerName = Auth::user()->name;

        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nomor_wa' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
            'alamat' => ['required', 'string'],
        ]);

        try {
            return DB::transaction(function () use ($buyerId, $buyerName) {
                $items = $this->cartItemsQuery($buyerId)->get();

                if ($items->isEmpty()) {
                    return redirect()->route('cart.index')->with('error', 'Keranjang kosong, belanja dulu yuk!');
                }

                $requiredByProduct = $items->groupBy(
                    fn ($item) => $item->ProductID.'|'.$item->ShopID
                );

                foreach ($requiredByProduct as $requiredItems) {
                    $first = $requiredItems->first();
                    $requestedQuantity = (int) $requiredItems->sum('Quantity');

                    $stock = DB::table('product_supplies')
                        ->where('ProductID', $first->ProductID)
                        ->where('ShopID', $first->ShopID)
                        ->lockForUpdate()
                        ->first();

                    $availableStock = (int) ($stock->Quantity ?? 0);

                    if ($requestedQuantity > $availableStock) {
                        return back()->with(
                            'error',
                            'Checkout gagal. Stok "'.$first->Productname.'" tidak mencukupi. '
                                .'Tersedia '.$availableStock.' item, diminta '.$requestedQuantity.' item.'
                        );
                    }
                }

                $orderId = $this->nextOrderId();
                $serviceFee = self::SERVICE_FEE;
                $lineNumber = 0;

                foreach ($items as $item) {
                    $lineNumber++;
                    $lineTotal = (float) $item->Price * (int) $item->Quantity;

                    // Biaya layanan hanya dibebankan sekali, di baris pertama pesanan.
                    if ($lineNumber === 1) {
                        $lineTotal += $serviceFee;
                    }

                    DB::table('transactions')->insert([
                        'transactionID' => $this->lineTransactionId($orderId, $lineNumber),
                        'order_id' => $orderId,
                        'product_id' => $item->ProductID,
                        'buyerID' => $buyerId,
                        'SellerID' => $item->SellerID,
                        'quantity' => $item->Quantity,
                        'total_price' => $lineTotal,
                        'status' => 'pending',
                        'created_at' => now()->toDateString(),
                    ]);

                    DB::table('product_supplies')
                        ->where('ProductID', $item->ProductID)
                        ->where('ShopID', $item->ShopID)
                        ->decrement('Quantity', $item->Quantity);
                }

                DB::table('carts')->where('BuyerID', $buyerId)->delete();

                // Beri tahu tiap penjual yang produknya ikut dipesan.
                $firstSellerId = (string) $items->first()->SellerID;

                foreach ($items->groupBy('SellerID') as $sellerId => $sellerItems) {
                    $sellerSubtotal = $sellerItems->sum(fn ($item) => (float) $item->Price * (int) $item->Quantity);

                    if ((string) $sellerId === $firstSellerId) {
                        $sellerSubtotal += $serviceFee;
                    }

                    Notifier::send(
                        (string) $sellerId,
                        'Pesanan Baru Masuk',
                        'Pesanan #'.$orderId.' dari '.$buyerName.' senilai Rp '
                            .number_format($sellerSubtotal, 0, ',', '.').' menunggu pembayaran.',
                        route('seller.dashboard'),
                        'App\\Notifications\\OrderPlaced'
                    );
                }

                return redirect()->route('payment.page', ['id' => $orderId]);
            });
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal proses checkout: '.$e->getMessage());
        }
    }

    public function payment(string $id)
    {
        ['order' => $order, 'payments' => $payments] = $this->paymentData($id);

        if ($order->status === 'completed') {
            return redirect()
                ->route('payment.status', ['id' => $order->order_id])
                ->with('status', 'Pembayaran pesanan ini sudah selesai.');
        }

        if ($order->proof_status === 'submitted') {
            return redirect()
                ->route('payment.status', ['id' => $order->order_id])
                ->with('status', 'Bukti pembayaran sudah dikirim dan sedang menunggu konfirmasi penjual.');
        }

        return view('Customer_case.payment', compact('order', 'payments'));
    }

    public function paymentStatus(string $id)
    {
        ['order' => $order, 'payments' => $payments] = $this->paymentData($id);

        return view('Customer_case.payment_status', compact('order', 'payments'));
    }

    public function finishPayment(Request $request, string $id)
    {
        $buyerId = Auth::user()->custom_id;
        ['order' => $order, 'rows' => $rows] = $this->paymentData($id);

        if ($order->status === 'completed') {
            return redirect()
                ->route('payment.status', ['id' => $order->order_id])
                ->with('status', 'Pembayaran pesanan ini sudah dikonfirmasi sebelumnya.');
        }

        if ($order->proof_status === 'submitted') {
            return redirect()
                ->route('payment.status', ['id' => $order->order_id])
                ->with('status', 'Bukti pembayaran sudah dikirim. Silakan tunggu konfirmasi penjual.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $proofPath = $request->file('payment_proof')->store('payment_proofs', 'local');

        if (! $proofPath) {
            return back()->with('error', 'Bukti transfer gagal disimpan. Silakan coba lagi.');
        }

        $oldProofPaths = $rows
            ->filter(fn ($row) => $row->status !== 'completed')
            ->pluck('payment_proof_path')
            ->filter()
            ->unique();

        $updated = DB::transaction(function () use ($buyerId, $order, $proofPath) {
            return DB::table('transactions')
                ->where('order_id', $order->order_id)
                ->where('buyerID', $buyerId)
                ->where('status', '!=', 'completed')
                ->update([
                    'payment_proof_path' => $proofPath,
                    'payment_proof_uploaded_at' => now(),
                    'payment_proof_status' => 'submitted',
                    'payment_rejection_reason' => null,
                    'payment_confirmed_by' => null,
                    'payment_confirmed_at' => null,
                ]);
        });

        if ($updated === 0) {
            Storage::disk('local')->delete($proofPath);

            return redirect()
                ->route('payment.status', ['id' => $order->order_id])
                ->with('error', 'Bukti pembayaran tidak dapat dikirim pada status pesanan ini.');
        }

        $oldProofPaths
            ->reject(fn ($path) => $path === $proofPath)
            ->each(fn ($path) => Storage::disk('local')->delete($path));

        foreach ($rows->groupBy('SellerID') as $sellerId => $sellerRows) {
            Notifier::send(
                (string) $sellerId,
                'Bukti Pembayaran Baru',
                'Customer mengirim bukti pembayaran untuk pesanan #'.$order->order_id.'. Silakan periksa dan konfirmasi.',
                route('seller.payments'),
                'App\\Notifications\\PaymentProofSubmitted'
            );
        }

        return redirect()
            ->route('payment.status', ['id' => $order->order_id])
            ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu konfirmasi penjual.');
    }

    public function reviewPayment(Request $request, string $id)
    {
        $sellerId = Auth::user()->custom_id;

        $rows = DB::table('transactions')
            ->where(function ($query) use ($id) {
                $query->where('order_id', $id)
                    ->orWhere('transactionID', $id);
            })
            ->where('SellerID', $sellerId)
            ->whereNotNull('payment_proof_path')
            ->get();

        abort_if($rows->isEmpty(), 404, 'Bukti pembayaran tidak ditemukan.');

        $orderId = $rows->first()->order_id ?: $id;
        $currentStatus = (string) $rows->first()->payment_proof_status;

        if ($rows->every(fn ($row) => $row->payment_proof_status === 'approved')) {
            return back()->with('error', 'Pembayaran pesanan ini sudah dikonfirmasi.');
        }

        if ($currentStatus !== 'submitted') {
            return back()->with('error', 'Bukti pembayaran belum siap untuk dikonfirmasi.');
        }

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'rejection_reason' => ['nullable', 'string', 'max:500', 'required_if:decision,reject'],
        ]);

        $buyerId = (string) $rows->first()->buyerID;

        if ($validated['decision'] === 'approve') {
            DB::table('transactions')
                ->where('order_id', $orderId)
                ->where('SellerID', $sellerId)
                ->update([
                    'status' => 'completed',
                    'payment_proof_status' => 'approved',
                    'payment_rejection_reason' => null,
                    'payment_confirmed_by' => $sellerId,
                    'payment_confirmed_at' => now(),
                ]);

            Notifier::send(
                $buyerId,
                'Pembayaran Dikonfirmasi',
                'Penjual sudah mengonfirmasi pembayaran untuk pesanan #'.$orderId.'.',
                route('payment.status', ['id' => $orderId]),
                'App\\Notifications\\PaymentApproved'
            );

            return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
        }

        DB::table('transactions')
            ->where('order_id', $orderId)
            ->where('SellerID', $sellerId)
            ->update([
                'status' => 'pending',
                'payment_proof_status' => 'rejected',
                'payment_rejection_reason' => trim($validated['rejection_reason']),
                'payment_confirmed_by' => $sellerId,
                'payment_confirmed_at' => now(),
            ]);

        Notifier::send(
            $buyerId,
            'Bukti Pembayaran Ditolak',
            'Bukti pembayaran pesanan #'.$orderId.' belum dapat diterima. Alasan: '.trim($validated['rejection_reason']),
            route('payment.status', ['id' => $orderId]),
            'App\\Notifications\\PaymentRejected'
        );

        return back()->with('success', 'Bukti pembayaran ditolak. Customer dapat mengunggah ulang.');
    }

    public function paymentProof(string $id): StreamedResponse
    {
        $user = Auth::user();

        $query = DB::table('transactions')
            ->where(function ($query) use ($id) {
                $query->where('order_id', $id)
                    ->orWhere('transactionID', $id);
            })
            ->whereNotNull('payment_proof_path');

        if ($user->role === 'seller') {
            $query->where('SellerID', $user->custom_id);
        } elseif ($user->role === 'customer') {
            $query->where('buyerID', $user->custom_id);
        } else {
            abort(403);
        }

        $path = $query->value('payment_proof_path');
        abort_if(empty($path), 404, 'Bukti transfer tidak ditemukan.');

        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404, 'File bukti transfer tidak ditemukan.');

        $mimeType = $disk->mimeType($path);
        abort_unless(is_string($mimeType) && str_starts_with($mimeType, 'image/'), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * Ambil seluruh baris pesanan milik buyer yang sedang login.
     *
     * @return array{order: object, payments: Collection, rows: Collection}
     */
    private function paymentData(string $id): array
    {
        $buyerId = Auth::user()->custom_id;

        $rows = DB::table('transactions')
            ->join('product_catalogs', 'transactions.product_id', '=', 'product_catalogs.ProductID')
            ->join('sellers', 'transactions.SellerID', '=', 'sellers.SellerID')
            ->leftJoin('shops', 'shops.SellerID', '=', 'sellers.SellerID')
            ->where(function ($query) use ($id) {
                $query->where('transactions.order_id', $id)
                    ->orWhere('transactions.transactionID', $id);
            })
            ->where('transactions.buyerID', $buyerId)
            ->select(
                'transactions.transactionID',
                'transactions.order_id',
                'transactions.SellerID',
                'transactions.quantity',
                'transactions.total_price',
                'transactions.status',
                'transactions.payment_proof_path',
                'transactions.payment_proof_uploaded_at',
                'transactions.payment_proof_status',
                'transactions.payment_rejection_reason',
                'transactions.payment_confirmed_by',
                'transactions.payment_confirmed_at',
                'transactions.created_at as ordered_at',
                'product_catalogs.Productname',
                'sellers.Username as seller_name',
                'shops.QRISPath as seller_qris_path',
                'shops.Shopname'
            )
            ->get();

        if ($rows->isEmpty()) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $statuses = $rows->pluck('status')->unique();
        $orderStatus = $statuses->count() === 1 ? $statuses->first() : 'pending';
        $orderId = $rows->first()->order_id ?: $id;
        $proofStatuses = $rows->pluck('payment_proof_status')->filter()->unique();
        $proofStatus = match (true) {
            $proofStatuses->contains('rejected') => 'rejected',
            $proofStatuses->contains('submitted') => 'submitted',
            $proofStatuses->isNotEmpty() && $proofStatuses->every(fn ($status) => $status === 'approved') => 'approved',
            default => null,
        };
        $rejectionReason = $rows->first(fn ($row) => ! empty($row->payment_rejection_reason))?->payment_rejection_reason;
        $confirmedAt = $rows->first(fn ($row) => ! empty($row->payment_confirmed_at))?->payment_confirmed_at;

        $order = (object) [
            'id' => $id,
            'order_id' => $orderId,
            'status' => $orderStatus,
            'total_amount' => $rows->sum('total_price'),
            'ordered_at' => $rows->first()->ordered_at,
            'payment_proof_path' => $rows->first()->payment_proof_path,
            'payment_proof_uploaded_at' => $rows->first()->payment_proof_uploaded_at,
            'proof_status' => $proofStatus,
            'proof_rejection_reason' => $rejectionReason,
            'payment_confirmed_at' => $confirmedAt,
        ];

        $payments = $rows->groupBy('SellerID')->map(function ($group, $sellerId) {
            $first = $group->first();

            return (object) [
                'seller_id' => (string) $sellerId,
                'seller_name' => $first->seller_name,
                'shop_name' => $first->Shopname,
                'qris' => $first->seller_qris_path,
                'items' => $group->values(),
                'subtotal' => $group->sum('total_price'),
                'proof_status' => $first->payment_proof_status,
                'rejection_reason' => $first->payment_rejection_reason,
            ];
        })->values();

        return compact('order', 'payments', 'rows');
    }

    private function cartItemsQuery(string $buyerId)
    {
        return DB::table('carts')
            ->join('product_catalogs', 'carts.ProductID', '=', 'product_catalogs.ProductID')
            ->leftJoin('product_supplies', function ($join) {
                $join->on('product_supplies.ProductID', '=', 'product_catalogs.ProductID')
                    ->on('product_supplies.ShopID', '=', 'product_catalogs.ShopID');
            })
            ->leftJoin('shops', 'product_catalogs.ShopID', '=', 'shops.ShopID')
            ->where('carts.BuyerID', $buyerId)
            ->select(
                'carts.CartID',
                'carts.ProductID',
                'carts.Quantity',
                'product_catalogs.Productname',
                'product_catalogs.ProductCategory',
                'product_catalogs.PictureURL',
                DB::raw('COALESCE(product_supplies.Price, 0) as Price'),
                DB::raw('COALESCE(product_supplies.Quantity, 0) as Stock'),
                'product_catalogs.ShopID',
                'shops.Shopname',
                'shops.SellerID'
            );
    }

    private function nextOrderId(): string
    {
        $prefix = 'TRX'.now()->format('Ymd');

        $last = DB::table('transactions')
            ->where('order_id', 'LIKE', $prefix.'%')
            ->orderBy('order_id', 'desc')
            ->value('order_id');

        $number = $last ? (int) substr((string) $last, -4) + 1 : 1;

        return $prefix.str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function lineTransactionId(string $orderId, int $lineNumber): string
    {
        return $orderId.str_pad((string) $lineNumber, 2, '0', STR_PAD_LEFT);
    }
}
