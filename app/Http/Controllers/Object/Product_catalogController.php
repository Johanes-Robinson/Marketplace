<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Product_catalogController extends Controller
{
    public function edit(string $productId)
    {
        $shop = DB::table('shops')->where('SellerID', Auth::user()->custom_id)->first();

        if (! $shop) {
            return redirect()->route('seller.shop.create')->with('error', 'Buka toko dulu sebelum edit produk.');
        }

        $product = DB::table('product_catalogs')
            ->leftJoin('product_supplies', function ($join) {
                $join->on('product_supplies.ProductID', '=', 'product_catalogs.ProductID')
                    ->on('product_supplies.ShopID', '=', 'product_catalogs.ShopID');
            })
            ->where('product_catalogs.ProductID', $productId)
            ->where('product_catalogs.ShopID', $shop->ShopID)
            ->select(
                'product_catalogs.*',
                'product_supplies.Price as supply_price',
                'product_supplies.Quantity'
            )
            ->firstOrFail();

        return view('Seller_case.edit_product', compact('product'));
    }

    public function update(Request $request, string $productId)
    {
        $shop = DB::table('shops')->where('SellerID', Auth::user()->custom_id)->first();

        if (! $shop) {
            return redirect()->route('seller.shop.create')->with('error', 'Buka toko dulu sebelum edit produk.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'product_image' => ['nullable', 'image', 'max:2048'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = DB::table('product_catalogs')
            ->where('ProductID', $productId)
            ->where('ShopID', $shop->ShopID)
            ->firstOrFail();

        $imagePath = $product->PictureURL;
        if ($request->hasFile('product_image')) {
            $oldImagePath = Media::diskPath($product->PictureURL);

            if ($oldImagePath !== '' && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }

            $file = $request->file('product_image');
            $fileName = 'prod_'.$productId.'_'.time().'.'.$file->getClientOriginalExtension();
            $imagePath = $file->storeAs('products', $fileName, 'public');
        }

        DB::transaction(function () use ($productId, $validated, $imagePath, $shop) {
            DB::table('product_catalogs')
                ->where('ProductID', $productId)
                ->update([
                    'Productname' => $validated['name'],
                    'ProductDescription' => $validated['description'],
                    'ProductCategory' => $validated['category'],
                    'PictureURL' => $imagePath,
                    'updated_at' => now(),
                ]);

            DB::table('product_supplies')
                ->where('ProductID', $productId)
                ->where('ShopID', $shop->ShopID)
                ->update([
                    'Price' => $validated['price'],
                    'Quantity' => $validated['stock'],
                ]);
        });

        return redirect()->route('seller.product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'product_image' => ['required', 'image', 'max:2048'],
            'stock' => ['required', 'integer', 'min:1'],
        ]);

        $shop = DB::table('shops')->where('SellerID', Auth::user()->custom_id)->first();
        if (! $shop) {
            return redirect()->route('seller.shop.create')->with('error', 'Buka toko dulu sebelum tambah produk.');
        }

        $imagePath = null;
        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');
            $fileName = 'prod_'.time().'.'.$file->getClientOriginalExtension();
            $imagePath = $file->storeAs('products', $fileName, 'public');
        }

        try {
            DB::transaction(function () use ($validated, $shop, $imagePath) {
                $lastProduct = DB::table('product_catalogs')->orderBy('ProductID', 'desc')->first();
                $number = $lastProduct ? (int) substr($lastProduct->ProductID, 3) + 1 : 1;
                $productId = 'PRD'.str_pad($number, 3, '0', STR_PAD_LEFT);

                DB::table('product_catalogs')->insert([
                    'ProductID' => $productId,
                    'Productname' => $validated['name'],
                    'ProductDescription' => $validated['description'],
                    'ProductCategory' => $validated['category'],
                    'PictureURL' => $imagePath,
                    'ShopID' => $shop->ShopID,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('product_supplies')->insert([
                    'ShopID' => $shop->ShopID,
                    'ProductID' => $productId,
                    'Price' => $validated['price'],
                    'Quantity' => $validated['stock'],
                ]);
            });

            return redirect()->route('seller.dashboard')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal tambah produk: '.$e->getMessage())->withInput();
        }
    }
}
