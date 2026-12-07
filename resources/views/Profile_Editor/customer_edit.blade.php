@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-8">
    <div class="glass-card rounded-[2.5rem] overflow-hidden bg-white shadow-xl">
        <div class="bg-[#005691] p-8 text-white">
            <h1 class="text-2xl font-bold">Edit Profil Customer</h1>
            <p class="text-sm opacity-80">Perbarui informasi kontak dan akun Anda.</p>
        </div>

        <form action="{{ route('customer.profile.update') }}" method="POST" class="p-10 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Username</label>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                    <input type="text" name="phoneNumber" value="{{ old('phoneNumber', Auth::user()->phoneNumber) }}" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#005691] outline-none transition">
                </div>
            </div>

            <div class="pt-6 flex items-center gap-4 border-t border-gray-100">
                <button type="submit" class="px-8 py-3 bg-[#005691] text-white font-bold rounded-xl hover:bg-[#00406b] transition shadow-lg shadow-blue-100">
                    Simpan Perubahan
                </button>
                <a href="{{ route('customer.profile') }}" class="px-8 py-3 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>

        <div class="mt-8 pt-8 border-t border-gray-100 flex flex-wrap gap-4">
    <a href="{{ route('password.edit') }}" class="flex items-center gap-2 px-6 py-3 bg-gray-800 text-white text-xs font-bold rounded-xl hover:bg-black transition shadow-lg uppercase tracking-widest">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
        Ganti Password
    </a>

    <a href="{{ route('account.delete.confirm') }}" class="flex items-center gap-2 px-6 py-3 bg-red-50 text-red-600 text-xs font-bold rounded-xl hover:bg-red-100 transition border border-red-100 uppercase tracking-widest">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
        Hapus Akun
    </a>
</div>
        </form>
    </div>
</div>
@endsection
