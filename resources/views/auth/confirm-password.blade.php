@extends('layouts.base')

@section('title', 'Konfirmasi Keamanan - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4 overflow-hidden')

@section('content')

    <div class="bg-shape shape-orange"></div>
    <div class="bg-shape shape-blue"></div>

    <div class="relative z-10 glass-container p-10 rounded-[2.5rem] shadow-2xl w-full max-w-[450px]">
        
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-[#005691] rounded-2xl flex items-center justify-center shadow-lg shadow-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.040A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">
                Konfirmasi Kata Sandi
            </h1>
            <p class="text-gray-500 font-medium mt-3 text-sm leading-relaxed">
                Demi keamanan akun Anda, silakan masukkan kata sandi sebelum melanjutkan akses ke halaman ini.
            </p>
        </div>

        <form action="{{ route('password.confirm') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi Anda</label>
                <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
                @error('password')
                    <span class="text-red-500 text-xs mt-2 ml-1 font-medium">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" 
                class="w-full py-4 bg-[#005691] text-white font-bold text-lg rounded-2xl hover:bg-[#00406b] transform transition active:scale-[0.98] shadow-lg shadow-blue-100 uppercase tracking-widest">
                Konfirmasi Keamanan
            </button>

            <div class="pt-6 border-t border-gray-100 mt-6 text-center">
                <p class="text-gray-400 text-xs italic font-medium">
                    Halaman ini diperlukan untuk memvalidasi identitas pengguna BINUS Market secara berkala.
                </p>
            </div>

        </form>
    </div>


@endsection
