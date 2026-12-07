@extends('layouts.base')

@section('title', 'Buka Toko UMKM - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-6')

@section('content')

    <div class="max-w-2xl w-full">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-[1.5rem] shadow-xl mb-6 transform -rotate-6">
                <span class="text-2xl">🏪</span>
            </div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Daftarkan <span class="text-[#005691]">UMKM Binaan</span></h1>
            <p class="text-gray-500 mt-2 text-sm">Lengkapi data berikut untuk mulai membuka toko di Binusian Market.</p>
        </div>

        <div class="glass-card p-10 md:p-12 rounded-[3rem] shadow-2xl border-white relative overflow-hidden">
            {{-- Aksen Dekorasi --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
            
            <form action="{{ route('seller.shop.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-8">
                @csrf
                <x-form-feedback title="Toko belum dapat dibuka" />
                
                <div class="space-y-5">
                    <h3 class="text-[10px] font-black text-[#F68B1E] uppercase tracking-[0.2em]">Informasi Dasar</h3>
                    
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2">Nama UMKM / Toko</label>
                        <input type="text" name="shop_name" required 
                            class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] focus:bg-white outline-none transition" 
                            placeholder="Misal: Kopi Binaan Binus">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2">Deskripsi Singkat / Produk UMKM</label>
                        <textarea name="shop_description" rows="3" required
                            class="w-full mt-2 p-4 bg-gray-50/50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-[#005691] focus:bg-white outline-none transition" 
                            placeholder="Jelaskan produk unggulan UMKM Anda..."></textarea>
                    </div>
                </div>

                <div class="space-y-5">
                    <h3 class="text-[10px] font-black text-[#F68B1E] uppercase tracking-[0.2em]">Branding</h3>
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-2 text-center block mb-2">Upload Logo UMKM</label>
                        <div class="flex items-center justify-center w-full">
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-200 rounded-[2rem] cursor-pointer bg-gray-50/30 hover:bg-blue-50/50 hover:border-[#005691] transition group">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <span class="text-2xl mb-2 group-hover:scale-110 transition transform">🖼️</span>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest group-hover:text-[#005691]">Klik untuk pilih logo</p>
                                </div>
                                <img id="shop-logo-preview" src="" alt="Preview logo" class="hidden w-full h-full object-cover rounded-[1.5rem]">
                                <input type="file" name="shop_logo" class="hidden" accept="image/*" id="shop_logo_input" />
                            </label>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border-2 border-[#005691]/15 bg-blue-50/50 p-5">
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-[#005691]">QRIS Pembayaran</p>
                                <p class="mt-1 text-xs text-gray-500">Wajib diunggah sebagai syarat pembukaan toko.</p>
                            </div>
                            <span class="rounded-full bg-[#F68B1E] px-2.5 py-1 text-[8px] font-black uppercase tracking-wider text-white">Wajib</span>
                        </div>

                        <label class="flex min-h-[190px] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-[1.5rem] border-2 border-dashed border-[#005691]/25 bg-white transition hover:border-[#005691]">
                            <span data-qris-placeholder class="flex flex-col items-center px-5 text-center">
                                <span class="mb-2 text-3xl">▦</span>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#005691]">Upload gambar QRIS</span>
                                <span class="mt-1 text-[9px] text-gray-400">JPG, PNG, atau WEBP maksimal 2MB</span>
                            </span>
                            <img id="shop-qris-preview" src="" alt="Preview QRIS" class="hidden h-full max-h-64 w-full object-contain p-3">
                            <input type="file"
                                   name="qris"
                                   required
                                   accept="image/jpeg,image/png,image/webp"
                                   class="hidden"
                                   id="shop_qris_input">
                        </label>

                        @error('qris')
                            <p class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100 flex flex-col gap-4">
                    <button type="submit" class="w-full py-5 btn-gradient text-white rounded-[2rem] font-bold uppercase tracking-[0.2em] shadow-xl shadow-blue-100 hover:scale-[1.02] active:scale-95 transition transform">
                        Buka Toko Sekarang
                    </button>
                    <a href="{{ url()->previous() }}" class="text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest hover:text-red-500 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <footer class="mt-12 text-center">
            <p class="text-gray-400 text-[10px] font-medium uppercase tracking-[0.3em]">&copy; 2026 Binusian Market Onboarding System</p>
        </footer>
    </div>

    <script>
        const input = document.getElementById('shop_logo_input');
        const preview = document.getElementById('shop-logo-preview');
        const placeholder = document.querySelector('#shop-logo-preview').previousElementSibling;
        const qrisInput = document.getElementById('shop_qris_input');
        const qrisPreview = document.getElementById('shop-qris-preview');
        const qrisPlaceholder = document.querySelector('[data-qris-placeholder]');

        if (input && preview) {
            input.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;

                const reader = new window.FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }

        if (qrisInput && qrisPreview) {
            qrisInput.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) return;

                const reader = new window.FileReader();
                reader.onload = function (e) {
                    qrisPreview.src = e.target.result;
                    qrisPreview.classList.remove('hidden');
                    qrisPlaceholder?.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
    </script>

@endsection
