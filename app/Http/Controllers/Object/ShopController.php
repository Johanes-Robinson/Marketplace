<?php

namespace App\Http\Controllers\Object;

use App\Http\Controllers\Controller;
use App\Support\TrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function store(Request $request)
    {
        $sellerId = Auth::user()->custom_id;

        if (! config('marketplace.unlock_seller_onboarding') && ! TrainingProgress::isComplete($sellerId)) {
            return redirect()->route('seller.training.index')->with('error', 'Daftar ke 10 pelatihan dulu sebelum buka toko.');
        }

        if (DB::table('shops')->where('SellerID', $sellerId)->exists()) {
            return redirect()->route('seller.dashboard')->with('error', 'Kamu sudah punya toko.');
        }

        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:100', 'unique:shops,Shopname'],
            'shop_description' => ['required', 'string'],
            'shop_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'qris' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('shop_logo')) {
            $file = $request->file('shop_logo');
            $fileName = 'logo_'.$sellerId.'_'.time().'.'.$file->getClientOriginalExtension();
            $logoPath = $file->storeAs('shop_logos', $fileName, 'public');
        }

        $qrisFile = $request->file('qris');
        $qrisFileName = 'qris_'.$sellerId.'_'.time().'.'.$qrisFile->getClientOriginalExtension();
        $qrisPath = $qrisFile->storeAs('qris', $qrisFileName, 'public');

        $lastShop = DB::table('shops')->orderBy('ShopID', 'desc')->first();
        $number = $lastShop ? (int) substr($lastShop->ShopID, 3) + 1 : 1;

        DB::table('shops')->insert([
            'ShopID' => 'SHP'.str_pad($number, 3, '0', STR_PAD_LEFT),
            'Shopname' => $validated['shop_name'],
            'Description' => $validated['shop_description'],
            'Logo' => $logoPath,
            'QRISPath' => $qrisPath,
            'SellerID' => $sellerId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('seller.dashboard')->with('success', 'Toko resmi dibuka!');
    }
}
