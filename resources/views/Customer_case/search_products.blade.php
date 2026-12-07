@extends('layouts.app')

@section('title', 'Hasil Pencarian - Binusian Market')

@section('content')

<div class="container mx-auto px-6 pt-8">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#005691] hover:text-[#F68B1E] transition mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Dashboard
        </a>
</div>

<div class="container mx-auto">
    <div class="mb-12">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">
            Hasil Pencarian: <span class="text-[#005691]">"{{ $query ?? 'Semua Produk' }}"</span>
        </h1>
        <p class="text-gray-500 mt-2 font-medium italic">
            Ditemukan {{ $products->count() }} produk kreatif dari komunitas BINUS.
        </p>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
            <a href="{{ route('customer.products.show', $product->ProductID) }}" class="glass-card p-4 rounded-[2.5rem] group transition-all duration-300 hover:shadow-xl block">
                <div class="relative overflow-hidden rounded-[2rem] mb-4">
                    <img src="{{ \App\Support\Media::url($product->PictureURL, 'https://via.placeholder.com/300') }}" 
                         alt="{{ $product->Productname }}"
                         class="w-full aspect-square object-cover group-hover:scale-110 transition-transform duration-500">
                    
                    <div class="absolute top-4 left-4 px-3 py-1 bg-white/70 backdrop-blur-md rounded-full">
                        <span class="text-[9px] font-bold text-[#005691] uppercase tracking-tighter">
                            {{ $product->ProductCategory ?? 'Creative Work' }}
                        </span>
                    </div>
                </div>
                
                <div class="px-2">
                    <h4 class="font-bold text-gray-800 text-lg truncate mb-1">{{ $product->Productname }}</h4>
                    <p class="text-[#F68B1E] font-bold text-xl mb-4">
                        Rp {{ number_format($product->Price, 0, ',', '.') }}
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-[#005691] rounded-full flex items-center justify-center text-white text-[10px] font-bold">
                                {{ substr($product->Shopname ?? 'B', 0, 1) }}
                            </div>
                            <span class="text-[10px] text-gray-500 font-semibold truncate max-w-[80px]">
                                {{ $product->Shopname ?? 'Binusian Store' }}
                            </span>
                        </div>
                        
                        <span class="bg-[#005691] p-2.5 rounded-xl text-white group-hover:bg-[#F68B1E] transition-colors shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @else
        <div class="glass-card border-2 border-dashed border-gray-200 rounded-[3rem] py-32 flex flex-col items-center justify-center text-center">
            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 uppercase tracking-widest">Waduh, produknya nggak ketemu!</h3>
            <p class="text-gray-400 mt-2 max-w-sm">Coba cari pakai kata kunci lain atau cek ejaan kamu ya, Binusian.</p>
            <a href="{{ route('dashboard') }}" class="mt-8 px-8 py-3 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-lg">
                Kembali ke Dashboard
            </a>
        </div>
    @endif
</div>
@endsection
