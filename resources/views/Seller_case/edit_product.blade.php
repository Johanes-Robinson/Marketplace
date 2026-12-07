@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-8">
    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-xl">
        <div class="bg-gradient-to-r from-[#005691] to-[#003d66] p-8 text-white">
            <h1 class="text-2xl font-black">Edit Produk</h1>
            <p class="text-sm opacity-80">Ubah foto, detail, harga, dan stok produk.</p>
        </div>

        <form action="{{ route('seller.product.update', $product->ProductID) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Foto Produk</label>
                    <div class="rounded-[2rem] border border-dashed border-gray-200 p-4 bg-gray-50/50 text-center">
                        @if(!empty($product->PictureURL))
                            <img src="{{ \App\Support\Media::url($product->PictureURL) }}" alt="Foto produk" class="w-full h-52 object-cover rounded-[1.5rem] mb-4">
                        @endif
                        <input type="file" name="product_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#005691] file:text-white hover:file:bg-[#F68B1E]">
                    </div>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->Productname) }}" required class="w-full p-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#005691] outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Harga</label>
                            <input type="number" name="price" value="{{ old('price', $product->supply_price ?? 0) }}" required class="w-full p-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#005691] outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->Quantity ?? 0) }}" required class="w-full p-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#005691] outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $product->ProductCategory) }}" required class="w-full p-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#005691] outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi</label>
                <textarea name="description" rows="4" required class="w-full p-4 rounded-2xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#005691] outline-none">{{ old('description', $product->ProductDescription) }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-8 py-3 bg-[#F68B1E] text-white rounded-2xl font-bold hover:bg-[#e67e17] transition">Simpan Perubahan</button>
                <a href="{{ route('seller.product.index') }}" class="px-8 py-3 bg-gray-100 text-gray-500 rounded-2xl font-bold hover:bg-gray-200 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
