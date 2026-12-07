@extends('layouts.app')

@section('title', $product->Productname . ' - Binusian Market')

@section('content')
<div class="container mx-auto">
    <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-[#005691] font-bold text-sm mb-8 hover:text-[#F68B1E] transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        <div class="glass-card p-4 rounded-[3rem] sticky top-28">
            <div class="overflow-hidden rounded-[2.5rem]">
                <img src="{{ \App\Support\Media::url($product->PictureURL, 'https://via.placeholder.com/600') }}" 
                     alt="{{ $product->Productname }}" 
                     class="w-full aspect-square object-cover hover:scale-105 transition-transform duration-700">
            </div>
        </div>

        <div class="flex flex-col gap-6">
            <div class="glass-card p-8 rounded-[3rem]">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-4 py-1.5 bg-[#005691]/10 text-[#005691] text-[10px] font-bold rounded-full uppercase tracking-widest">
                        {{ $product->ProductCategory ?? 'Creative Work' }}
                    </span>
                    <span class="text-xs text-green-500 font-bold flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Tersedia
                    </span>
                </div>

                <h1 class="text-4xl font-bold text-gray-800 mb-2 leading-tight">{{ $product->Productname }}</h1>
                <p class="text-3xl font-bold text-[#F68B1E]">Rp {{ number_format($product->Price, 0, ',', '.') }}</p>

                <hr class="my-8 border-gray-100">

                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Deskripsi Produk</h3>
                    <p class="text-gray-600 leading-relaxed text-sm italic">
                        {{ $product->ProductDescription ?? 'Belum ada deskripsi untuk produk ini. Karya kreatif asli mahasiswa BINUS University.' }}
                    </p>
                </div>

                <div class="p-5 bg-gray-50/50 rounded-[2rem] border border-gray-100 flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#005691] rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            {{ substr($product->Shopname ?? 'B', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Penjual</p>
                            <p class="font-bold text-gray-800">{{ $product->Shopname ?? 'Binusian Store' }}</p>
                        </div>
                    </div>
                    <span class="text-[#005691] font-bold text-xs">Stok: {{ $product->Stock ?? 0 }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @if(!empty($product->SellerID))
                        <a href="{{ route('chat.start', $product->SellerID) }}" class="flex items-center justify-center gap-3 py-4 bg-white border-2 border-gray-200 text-gray-600 font-bold rounded-2xl hover:border-[#005691] hover:text-[#005691] transition shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            Chat Penjual
                        </a>
                    @endif
                    <form method="POST" action="{{ route('cart.add', $product->ProductID) }}">
                        @csrf
                        <button class="w-full flex items-center justify-center gap-3 py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-lg shadow-[#005691]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            {{ $inCart ? 'Tambah Lagi' : 'Tambah Keranjang' }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="glass-card p-6 rounded-[2rem] flex items-center gap-4 border-dashed border-2 border-gray-200">
                <div class="text-2xl">🛡️</div>
                <div>
                    <p class="text-[10px] font-bold text-[#005691] uppercase tracking-widest">Binusian Protection</p>
                    <p class="text-xs text-gray-500">Jaminan transaksi aman untuk sesama komunitas BINUS.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
