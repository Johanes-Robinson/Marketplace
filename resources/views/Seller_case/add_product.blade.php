@extends('layouts.base')

@section('title', 'Tambah Produk UMKM - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-6')

@section('content')
    <div class="max-w-3xl w-full">
        <div class="flex items-center justify-between mb-8 px-4">
            <a href="{{ route('seller.product.index') }}" class="text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-[#005691] transition">
                ← Kembali ke Katalog
            </a>
            <h1 class="text-xl font-black text-gray-800 uppercase tracking-tighter">Tambah
                <span class="text-[#005691]">Produk Baru</span>
            </h1>
        </div>

        <div class="glass-card p-10 md:p-12 rounded-[3rem] shadow-2xl border-white relative overflow-hidden">
            <form action="{{ route('seller.product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                <x-form-feedback title="Produk belum dapat dipublikasikan" />
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Kolom Kiri: Upload Gambar --}}
                    <div class="space-y-4">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Foto Produk</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-full min-h-[260px] border-2 border-dashed border-gray-200 rounded-[2.5rem] cursor-pointer bg-gray-50/50 hover:bg-blue-50/50 hover:border-[#005691] transition group">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <span class="text-3xl mb-3 group-hover:scale-110 transition transform">📸</span>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest group-hover:text-[#005691]">Klik untuk Upload</p>
                                    <p class="text-[8px] text-gray-300 mt-2 uppercase">PNG, JPG up to 2MB</p>
                                </div>
                                <img id="product-image-preview" src="" alt="Preview produk" class="hidden w-full h-full object-cover rounded-[2rem]">
                                <input type="file" name="product_image" required class="hidden" accept="image/*" id="product_image_input" />
                            </label>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Info Dasar --}}
                    <div class="space-y-6">
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Nama Produk</label>
                            <input type="text" name="name" required
                                class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition font-semibold"
                                placeholder="Nama barang dagangan...">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Harga (Rp)</label>
                                <input type="number" name="price" required
                                    class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition font-bold text-[#005691]"
                                    placeholder="50000">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Stok</label>
                                <input type="number" name="stock" required min="0"
                                    class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition font-bold text-gray-700"
                                    placeholder="99">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Kategori Bisnis</label>
                            <select name="category" required
                                class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none text-xs font-bold text-gray-700 cursor-pointer">
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option>Agrobisnis, Perikanan, Pertambangan</option>
                                <option>Aplikasi</option>
                                <option>Arsitektur</option>
                                <option>Desain Interior</option>
                                <option>Desain Komunikasi Visual</option>
                                <option>Desain produk</option>
                                <option>Fashion</option>
                                <option>Film, Animasi, Video</option>
                                <option>Fotografi</option>
                                <option>Jasa dan Perdagangan</option>
                                <option>Kriya/Craft</option>
                                <option>Kuliner</option>
                                <option>Musik</option>
                                <option>Penelitian dan Pengembangan/Pendidikan</option>
                                <option>Penerbitan</option>
                                <option>Periklanan</option>
                                <option>Seni Pertunjukan</option>
                                <option>Seni Rupa</option>
                                <option>Televisi dan Radio</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Full Width: Deskripsi --}}
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-2">Deskripsi Produk</label>
                    <textarea name="description" rows="4" required
                        class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition"
                        placeholder="Jelaskan keunggulan produk Anda secara detail..."></textarea>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-5 btn-gradient text-white rounded-[2rem] font-bold uppercase tracking-[0.2em] shadow-xl shadow-blue-100 hover:scale-[1.02] active:scale-95 transition transform">
                        Simpan & Publikasikan
                    </button>
                </div>
            </form>
        </div>

        <footer class="mt-10 text-center">
            <p class="text-gray-400 text-[10px] font-medium uppercase tracking-[0.3em]">Binusian Market Product System • 2026</p>
        </footer>
    </div>
    <script>
        const productInput = document.getElementById('product_image_input');
        const productPreview = document.getElementById('product-image-preview');
        const productPlaceholder = productPreview ? productPreview.previousElementSibling : null;

        if (productInput && productPreview) {
            productInput.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;

                const reader = new window.FileReader();
                reader.onload = function (e) {
                    productPreview.src = e.target.result;
                    productPreview.classList.remove('hidden');
                    if (productPlaceholder) productPlaceholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
    </script>

@endsection
