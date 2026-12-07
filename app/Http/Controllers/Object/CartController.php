<?php


namespace App\Http\Controllers\Object;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilan Halaman Keranjang (Sesuai PDF Page 1-4)
     */
    public function index()
    {
        $buyerId = Auth::user()->custom_id;

        // Ambil data dari tabel carts dan join ke produk & stok (buat dapet harga toko)
        $cartItems = DB::table('carts')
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
                'shops.Shopname'
            )
            ->get();

        // Hitung Total Harga (Ringkasan Belanja Page 3)
        $totalPrice = $cartItems->sum(function($item) {
            return $item->Price * $item->Quantity;
        });

        return view('Customer_case.cart', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice
        ]);
    }

    /**
     * Tambah Produk ke Keranjang
     */
    public function addToCart(Request $request, $productId)
    {
        $buyerId = Auth::user()->custom_id;

        // Cek apakah barang sudah ada di keranjang
        $existing = DB::table('carts')
            ->where('BuyerID', $buyerId)
            ->where('ProductID', $productId)
            ->first();

        if ($existing) {
            DB::table('carts')->where('CartID', $existing->CartID)->increment('Quantity');
        } else {
            $lastCart = DB::table('carts')->orderBy('CartID', 'desc')->first();
            $number = $lastCart ? (int) substr($lastCart->CartID, 3) + 1 : 1;

            DB::table('carts')->insert([
                'CartID' => 'CRT' . str_pad($number, 3, '0', STR_PAD_LEFT),
                'BuyerID' => $buyerId,
                'ProductID' => $productId,
                'Quantity' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Masuk keranjang, Bro!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::table('carts')
            ->where('CartID', $id)
            ->where('BuyerID', Auth::user()->custom_id)
            ->update([
                'Quantity' => $validated['quantity'],
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Jumlah item diperbarui.');
    }

    /**
     * Hapus Item (Tombol Trash di Page 2)
     */
    public function remove($id)
    {
        DB::table('carts')
            ->where('CartID', $id)
            ->where('BuyerID', Auth::user()->custom_id)
            ->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
