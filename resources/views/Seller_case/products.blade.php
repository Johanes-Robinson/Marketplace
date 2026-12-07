@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Daftar Produk</h1>
            <p class="text-sm text-gray-500">Kelola produk tokomu termasuk edit foto, harga, dan stok.</p>
        </div>
        <a href="{{ route('seller.product.create') }}" class="px-6 py-3 bg-[#005691] text-white rounded-2xl text-xs font-bold hover:bg-[#F68B1E] transition">+ Tambah Produk</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @forelse($products as $product)
            <article class="glass-card rounded-[2rem] overflow-hidden shadow-xl border border-white">
                <img src="{{ \App\Support\Media::url($product->PictureURL, 'https://via.placeholder.com/300') }}" alt="{{ $product->Productname }}" class="w-full h-52 object-cover">
                <div class="p-6 space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-lg font-black text-gray-800">{{ $product->Productname }}</h2>
                        <span class="px-3 py-1 rounded-full bg-orange-100 text-[#F68B1E] text-[10px] font-black uppercase">{{ $product->ProductCategory }}</span>
                    </div>
                    <p class="text-sm text-gray-500 line-clamp-3">{{ $product->ProductDescription }}</p>
                    <div class="flex items-center justify-between text-sm font-bold text-[#005691]">
                        <span>Harga: Rp {{ number_format($product->supply_price ?? 0, 0, ',', '.') }}</span>
                        <span>Stok: {{ $product->Quantity ?? 0 }}</span>
                    </div>
                    <div class="pt-2 flex gap-3">
                        <a href="{{ route('seller.product.edit', $product->ProductID) }}" class="flex-1 text-center px-4 py-3 bg-[#F68B1E] text-white rounded-xl text-xs font-bold hover:bg-[#e67e17] transition">Edit</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="md:col-span-3 py-16 text-center text-gray-400">Belum ada produk di toko kamu.</div>
        @endforelse
    </div>
</div>
@endsection
