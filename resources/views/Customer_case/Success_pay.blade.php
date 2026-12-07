@extends('layouts.app')

@section('title', 'Pembayaran Berhasil - Binusian Market')

@section('content')
<div class="container mx-auto max-w-2xl text-center">
    <div class="flex items-center justify-center mb-16 gap-4">
        <div class="flex items-center gap-2 opacity-40">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">1</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Checkout</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2 opacity-40">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">2</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Pembayaran</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-xs font-bold shadow-lg shadow-green-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
            </span>
            <span class="text-xs font-bold text-gray-800 uppercase">Selesai</span>
        </div>
    </div>

    <div class="glass-card p-12 rounded-[4rem] relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#F68B1E]/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-[#005691]/10 rounded-full blur-3xl"></div>

        <div class="w-24 h-24 bg-green-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-inner">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-3xl font-black text-gray-800 mb-4 tracking-tight">Pesanan Berhasil Dikirim!</h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-8 italic">
            Bukti pembayaran kamu sudah kami teruskan ke penjual. Mohon tunggu verifikasi dalam beberapa menit, ya!
        </p>

        <div class="bg-gray-50/50 border border-gray-100 rounded-[2rem] p-6 mb-10 text-left">
            <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Order ID</span>
                <span class="text-sm font-bold text-[#005691]">#BM-{{ strtoupper(\Illuminate\Support\Str::random(8)) }}</span>
            </div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs text-gray-500">Waktu Pembayaran</span>
                <span class="text-xs font-semibold text-gray-800">{{ now()->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-500">Total Nominal</span>
                <span class="text-lg font-black text-[#F68B1E]">Rp {{ number_format($totalPrice ?? 152000, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('dashboard') }}" class="flex-1 py-4 bg-white border border-gray-200 text-gray-700 font-bold rounded-2xl hover:bg-gray-50 transition text-sm">
                Kembali Belanja
            </a>
            <a href="#" class="flex-1 py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-xl shadow-[#005691]/20 text-sm">
                Cek Status Pesanan
            </a>
        </div>
    </div>

    <p class="mt-10 text-[10px] text-gray-400 font-bold uppercase tracking-[0.2em]">
        Butuh bantuan? <a href="#" class="text-[#005691] hover:underline">Hubungi Binusian Care</a>
    </p>
</div>
@endsection
