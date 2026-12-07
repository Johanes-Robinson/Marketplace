@extends('layouts.app')

@section('title', 'Pembayaran Gagal - Binusian Market')

@section('content')
<div class="container mx-auto max-w-2xl text-center">
    <div class="flex items-center justify-center mb-16 gap-4">
        <div class="flex items-center gap-2 opacity-40">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">1</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Checkout</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-red-500 text-white flex items-center justify-center text-xs font-bold shadow-lg shadow-red-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </span>
            <span class="text-xs font-bold text-gray-800 uppercase">Pembayaran Gagal</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2 opacity-20">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">3</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Selesai</span>
        </div>
    </div>

    <div class="glass-card p-12 rounded-[4rem] relative overflow-hidden border-red-100">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-500/5 rounded-full blur-3xl"></div>

        <div class="w-24 h-24 bg-red-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-inner">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>

        <h1 class="text-3xl font-black text-gray-800 mb-4 tracking-tight">Yah, Pembayaran Gagal!</h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-8 italic">
            Mohon maaf, sepertinya ada kendala saat memproses bukti pembayaranmu. Jangan khawatir, saldo kamu aman kok!
        </p>

        <div class="bg-red-50/50 border border-red-100 rounded-[2rem] p-6 mb-10 text-left">
            <h4 class="text-[10px] font-bold text-red-400 uppercase tracking-widest mb-2">Kemungkinan Penyebab:</h4>
            <ul class="text-xs text-gray-600 space-y-2 list-disc list-inside">
                <li>Bukti transfer tidak terbaca jelas.</li>
                <li>Format file tidak didukung (gunakan JPG/PNG).</li>
                <li>Koneksi internet terputus saat upload.</li>
            </ul>
        </div>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('cart.index') }}" class="flex-1 py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-xl shadow-[#005691]/20 text-sm">
                Coba Bayar Lagi
            </a>
            <a href="{{ route('dashboard') }}" class="flex-1 py-4 bg-white border border-gray-200 text-gray-700 font-bold rounded-2xl hover:bg-gray-50 transition text-sm">
                Nanti Saja
            </a>
        </div>
    </div>

    <div class="mt-10 flex items-center justify-center gap-3">
        <div class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center">💬</div>
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider text-left">
            Kendala Berlanjut? <br>
            <a href="#" class="text-[#005691] hover:underline">Chat Seller Sekarang</a>
        </p>
    </div>
</div>
@endsection
