<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\DiscussionMessage;
use App\Models\SellerDailyTarget;
use App\Support\Notifier;
use App\Support\TrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellerController extends Controller
{
    public function index()
    {
        $sellerId = Auth::user()->custom_id;
        $seller = DB::table('sellers')->where('SellerID', $sellerId)->first();
        $shop = DB::table('shops')->where('SellerID', $sellerId)->first();
        $trainingComplete = TrainingProgress::syncCertification($sellerId);
        $onboardingUnlocked = (bool) config('marketplace.unlock_seller_onboarding');
        $isCertified = $trainingComplete || $onboardingUnlocked;

        $productCount = $shop
            ? DB::table('product_supplies')->where('ShopID', $shop->ShopID)->count()
            : 0;

        $orderCount = DB::table('transactions')
            ->where('SellerID', $sellerId)
            ->where('status', 'pending')
            ->distinct()
            ->count('order_id');

        $paymentOrdersCount = DB::table('transactions')
            ->where('SellerID', $sellerId)
            ->where('payment_proof_status', 'submitted')
            ->distinct()
            ->count('order_id');

        $chatUnread = Conversation::unreadCountForUser($sellerId);
        $discussionUnread = DiscussionMessage::unreadCountForUser($sellerId);

        // Target harian: hitung capaian hari ini lalu kirim pengingat (maks. sekali per hari).
        $dailyTarget = SellerDailyTarget::where('seller_id', $sellerId)->first();
        $dailyTargetProgress = $dailyTarget?->progress();
        $this->sendDailyTargetReminder($dailyTarget, $dailyTargetProgress);

        $notifications = Auth::user()->notifications()->latest()->take(10)->get();
        $unreadCount = Auth::user()->unreadNotifications->count();

        return view('Dashboard.seller_dashboard', [
            'user' => Auth::user(),
            'seller' => $seller,
            'isCertified' => $isCertified,
            'onboardingUnlocked' => $onboardingUnlocked,
            'hasShop' => (bool) $shop,
            'shop' => $shop,
            'productCount' => $productCount,
            'orderCount' => $orderCount,
            'paymentOrdersCount' => $paymentOrdersCount,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'chatUnread' => $chatUnread,
            'discussionUnread' => $discussionUnread,
            'dailyTarget' => $dailyTarget,
            'dailyTargetProgress' => $dailyTargetProgress,
            'targetTypes' => SellerDailyTarget::TYPES,
        ]);
    }

    public function profile()
    {
        $sellerId = Auth::user()->custom_id;
        $seller = DB::table('sellers')->where('SellerID', $sellerId)->first();
        $shop = DB::table('shops')->where('SellerID', $sellerId)->first();

        return view('User_Profile.seller_profile', compact('seller', 'shop'));
    }

    public function editProfile()
    {
        $sellerId = Auth::user()->custom_id;
        $seller = DB::table('sellers')->where('SellerID', $sellerId)->first();
        $shop = DB::table('shops')->where('SellerID', $sellerId)->first();

        return view('Profile_Editor.seller_edit', compact('seller', 'shop'));
    }

    public function updateProfile(Request $request)
    {
        $sellerId = Auth::user()->custom_id;

        $validated = $request->validate([
            'Shopname' => ['nullable', 'string', 'max:100'],
            'Username' => ['required', 'string', 'max:100'],
            'PhoneNumber' => ['nullable', 'string', 'max:20'],
            'shop_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'qris' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $shopLogoPath = null;
        if ($request->hasFile('shop_logo')) {
            $file = $request->file('shop_logo');
            $shopLogoPath = $file->storeAs('shop_logos', 'shop_'.$sellerId.'_'.time().'.'.$file->getClientOriginalExtension(), 'public');
        }

        $profilePhotoPath = null;
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $profilePhotoPath = $file->storeAs('profile_photos', 'profile_'.$sellerId.'_'.time().'.'.$file->getClientOriginalExtension(), 'public');
        }

        $qrisPath = null;
        if ($request->hasFile('qris')) {
            $file = $request->file('qris');
            $qrisPath = $file->storeAs('qris', 'qris_'.$sellerId.'_'.time().'.'.$file->getClientOriginalExtension(), 'public');
        }

        DB::transaction(function () use ($sellerId, $validated, $shopLogoPath, $profilePhotoPath, $qrisPath) {
            $user = Auth::user();
            $user->forceFill([
                'name' => $validated['Username'],
                'phoneNumber' => $validated['PhoneNumber'],
            ]);

            if ($profilePhotoPath) {
                $user->profile_photo = $profilePhotoPath;
            }

            $user->save();

            DB::table('sellers')
                ->where('SellerID', $sellerId)
                ->update([
                    'Username' => $validated['Username'],
                    'PhoneNumber' => $validated['PhoneNumber'],
                    'updated_at' => now(),
                ]);

            if (! empty($validated['Shopname'])) {
                DB::table('shops')
                    ->where('SellerID', $sellerId)
                    ->update([
                        'Shopname' => $validated['Shopname'],
                        'updated_at' => now(),
                    ]);
            }

            if ($shopLogoPath) {
                DB::table('shops')
                    ->where('SellerID', $sellerId)
                    ->update([
                        'Logo' => $shopLogoPath,
                        'updated_at' => now(),
                    ]);
            }

            if ($qrisPath) {
                DB::table('shops')
                    ->where('SellerID', $sellerId)
                    ->update([
                        'QRISPath' => $qrisPath,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()->route('seller.profile')->with('success', 'Profil seller berhasil diperbarui.');
    }

    public function createShopForm()
    {
        $sellerId = Auth::user()->custom_id;
        $seller = DB::table('sellers')->where('SellerID', $sellerId)->first();

        if (! $seller || (! config('marketplace.unlock_seller_onboarding') && ! TrainingProgress::syncCertification($sellerId))) {
            return redirect()->route('seller.training.index')->with('error', 'Daftar ke 10 pelatihan dulu sebelum buka toko.');
        }

        return view('Seller_case.create_shop');
    }

    public function products()
    {
        $shop = DB::table('shops')->where('SellerID', Auth::user()->custom_id)->first();

        if (! $shop) {
            return redirect()->route('seller.shop.create')->with('error', 'Buka toko dulu sebelum melihat produk.');
        }

        $products = DB::table('product_catalogs')
            ->leftJoin('product_supplies', 'product_catalogs.ProductID', '=', 'product_supplies.ProductID')
            ->where('product_catalogs.ShopID', $shop->ShopID)
            ->select(
                'product_catalogs.ProductID',
                'product_catalogs.Productname',
                'product_catalogs.ProductDescription',
                'product_catalogs.ProductCategory',
                'product_catalogs.PictureURL',
                'product_supplies.Price as supply_price',
                'product_supplies.Quantity'
            )
            ->orderByDesc('product_catalogs.created_at')
            ->get();

        return view('Seller_case.products', compact('shop', 'products'));
    }

    public function createProduct()
    {
        $shop = DB::table('shops')->where('SellerID', Auth::user()->custom_id)->first();

        if (! $shop) {
            return redirect()->route('seller.shop.create')->with('error', 'Buka toko dulu sebelum tambah produk.');
        }

        return view('Seller_case.add_product');
    }

    public function payments()
    {
        $sellerId = Auth::user()->custom_id;

        $rows = DB::table('transactions')
            ->join('product_catalogs', 'transactions.product_id', '=', 'product_catalogs.ProductID')
            ->leftJoin('buyers', 'transactions.buyerID', '=', 'buyers.BuyerID')
            ->where('transactions.SellerID', $sellerId)
            ->whereNotNull('transactions.payment_proof_path')
            ->select(
                'transactions.transactionID',
                'transactions.order_id',
                'transactions.buyerID',
                'transactions.quantity',
                'transactions.total_price',
                'transactions.status',
                'transactions.payment_proof_path',
                'transactions.payment_proof_uploaded_at',
                'transactions.payment_proof_status',
                'transactions.payment_rejection_reason',
                'transactions.payment_confirmed_at',
                'transactions.created_at as ordered_at',
                'product_catalogs.Productname',
                'buyers.Username as buyer_name',
                'buyers.PhoneNumber as buyer_phone'
            )
            ->orderByDesc('transactions.payment_proof_uploaded_at')
            ->get();

        $orders = $rows
            ->groupBy('order_id')
            ->map(function ($items, $orderId) {
                $first = $items->first();

                return (object) [
                    'order_id' => $orderId,
                    'buyer_id' => $first->buyerID,
                    'buyer_name' => $first->buyer_name ?: $first->buyerID,
                    'buyer_phone' => $first->buyer_phone,
                    'total' => $items->sum('total_price'),
                    'status' => $items->every(fn ($item) => $item->status === 'completed')
                        ? 'completed'
                        : 'pending',
                    'uploaded_at' => $first->payment_proof_uploaded_at,
                    'proof_status' => $first->payment_proof_status,
                    'rejection_reason' => $first->payment_rejection_reason,
                    'confirmed_at' => $first->payment_confirmed_at,
                    'ordered_at' => $first->ordered_at,
                    'proof_url' => route('payment.proof', ['id' => $orderId]),
                    'items' => $items->values(),
                ];
            })
            ->sortByDesc('uploaded_at')
            ->values();

        return view('Seller_case.payment_proofs', compact('orders'));
    }

    /**
     * Kirim pengingat target harian, atau ucapan kalau targetnya sudah tercapai.
     * Masing-masing dibatasi sekali per hari lewat kolom penanda di tabel target.
     */
    private function sendDailyTargetReminder(?SellerDailyTarget $target, ?array $progress): void
    {
        if (! $target || ! $target->reminder_enabled || ! $progress) {
            return;
        }

        if ($progress['achieved']) {
            if ($target->wasCelebratedToday()) {
                return;
            }

            $target->forceFill(['last_celebrated_on' => now()->toDateString()])->save();

            Notifier::send(
                $target->seller_id,
                'Target Harian Tercapai! 🎉',
                'Mantap! Target hari ini sudah tercapai ('.$progress['value_label']
                    .' dari '.$progress['target_label'].').',
                route('seller.dashboard'),
                'App\\Notifications\\DailyTargetAchieved'
            );

            return;
        }

        if ($target->wasRemindedToday()) {
            return;
        }

        $target->forceFill(['last_reminded_on' => now()->toDateString()])->save();

        Notifier::send(
            $target->seller_id,
            'Pengingat Target Harian',
            'Ayo kejar target hari ini! Kurang '.$progress['remaining_label']
                .' lagi ('.$progress['value_label'].' dari '.$progress['target_label'].').',
            route('seller.dashboard'),
            'App\\Notifications\\DailyTargetReminder'
        );
    }
}
