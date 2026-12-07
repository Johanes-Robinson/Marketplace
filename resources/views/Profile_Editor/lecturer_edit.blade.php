@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-8">
    <div class="glass-card rounded-[2.5rem] overflow-hidden border-t-8 border-[#F68B1E] bg-white shadow-xl">
        <div class="p-8 border-b border-gray-50">
            <h1 class="text-2xl font-bold text-gray-800">Edit Data Dosen</h1>
            <p class="text-sm text-gray-500">Perbarui informasi kontak untuk koordinasi pelatihan seller.</p>
        </div>

        <form action="{{ route('lecturer.profile.update') }}" method="POST" class="p-10 space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama Dosen</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Fakultas</label>
                    <input type="text" name="Faculty" value="{{ old('Faculty', auth()->user()->Faculty ?? $lecturer->Faculty ?? '') }}"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition font-bold text-[#F68B1E]">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nomor Telepon Aktif</label>
                    <input type="text" name="phoneNumber" value="{{ old('phoneNumber', auth()->user()->phoneNumber ?? $lecturer->PhoneNumber ?? '') }}"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#F68B1E] outline-none transition">
                </div>
            </div>

            <div class="pt-4 flex items-center gap-4">
                <button type="submit" class="px-10 py-4 bg-[#F68B1E] text-white font-bold rounded-2xl hover:scale-105 transition transform shadow-xl shadow-orange-100 uppercase tracking-widest text-sm">
                    Simpan Data
                </button>
                <a href="{{ route('lecturer.profile') }}" class="px-10 py-4 bg-gray-100 text-gray-500 font-bold rounded-2xl hover:bg-gray-200 transition">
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
