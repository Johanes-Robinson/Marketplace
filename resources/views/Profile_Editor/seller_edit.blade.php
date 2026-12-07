@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-8">
    <div class="glass-card rounded-[2.5rem] overflow-hidden bg-white shadow-xl">
        <div class="bg-gradient-to-r from-[#005691] to-[#003d66] p-8 text-white">
            <h1 class="text-2xl font-bold italic">Pengaturan Toko & Profil</h1>
            <p class="text-sm opacity-80">Identitas penjual di Binusian Market.</p>
        </div>

        <form action="{{ route('seller.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-6">
            @csrf
            @method('PUT')

            <div class="mb-8 p-6 bg-blue-50 rounded-2xl border border-blue-100">
                <h3 class="text-sm font-bold text-[#005691] uppercase tracking-wider mb-4">Informasi Bisnis</h3>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Shop Name (Nama Toko)</label>
                    <input type="text" name="Shopname" value="{{ old('Shopname', $shop->Shopname ?? '') }}"
                        class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#F68B1E] outline-none transition italic font-bold text-[#005691]">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        @if(!empty(auth()->user()->profile_photo))
                            <img src="{{ \App\Support\Media::url(auth()->user()->profile_photo) }}" alt="Foto profil" class="w-20 h-20 rounded-2xl object-cover border border-gray-200">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-[#005691] text-white flex items-center justify-center text-xl font-black">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        @endif
                        <input type="file" name="profile_photo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#005691] file:text-white hover:file:bg-[#F68B1E]">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Logo Toko</label>
                    <div class="flex items-center gap-4">
                        @if(!empty($shop->Logo))
                            <img src="{{ \App\Support\Media::url($shop->Logo) }}" alt="Logo toko" class="w-20 h-20 rounded-2xl object-cover border border-gray-200">
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-orange-100 text-[#F68B1E] flex items-center justify-center text-xl font-black">🏪</div>
                        @endif
                        <input type="file" name="shop_logo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#F68B1E] file:text-white hover:file:bg-[#005691]">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">QRIS Toko</label>
                    <div class="flex items-center gap-4">
                        @if(!empty($shop->QRISPath))
                            <img src="{{ \App\Support\Media::url($shop->QRISPath) }}" alt="QRIS toko" class="w-24 h-24 rounded-2xl object-contain border border-gray-200 bg-white p-2">
                        @else
                            <div class="w-24 h-24 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-black">QR</div>
                        @endif
                        <input type="file" name="qris" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-500 file:text-white hover:file:bg-emerald-600">
                    </div>
                    <p class="text-[10px] text-gray-400 mt-2">Upload gambar QRIS toko agar buyer bisa scan saat checkout.</p>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Username Penjual</label>
                    <input type="text" name="Username" value="{{ old('Username', auth()->user()->name) }}"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                    <input type="text" name="PhoneNumber" value="{{ old('PhoneNumber', auth()->user()->phoneNumber) }}"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>
            </div>

            <div class="pt-6 flex items-center gap-4">
                <button type="submit" class="px-10 py-3 bg-[#F68B1E] text-white font-bold rounded-xl hover:scale-105 transition transform shadow-lg shadow-orange-100">
                    Update Profil Penjual
                </button>
                <a href="{{ route('seller.profile') }}" class="px-8 py-3 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>

            <div class="mt-8 pt-8 border-t border-gray-100 flex flex-wrap gap-4">
                <a href="{{ route('password.edit') }}" class="flex items-center gap-2 px-6 py-3 bg-gray-800 text-white text-xs font-bold rounded-xl hover:bg-black transition shadow-lg uppercase tracking-widest">
                    Ganti Password
                </a>

                <a href="{{ route('account.delete.confirm') }}" class="flex items-center gap-2 px-6 py-3 bg-red-50 text-red-600 text-xs font-bold rounded-xl hover:bg-red-100 transition border border-red-100 uppercase tracking-widest">
                    Hapus Akun
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
