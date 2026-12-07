@extends('layouts.base')

@section('title', 'Atur Ulang Kata Sandi - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4 overflow-hidden')

@section('content')

    <div class="bg-shape shape-orange"></div>
    <div class="bg-shape shape-blue"></div>

    <div class="relative z-10 glass-container p-10 rounded-[2.5rem] shadow-2xl w-full max-w-[450px]">
        
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-[#F68B1E] rounded-2xl flex items-center justify-center shadow-lg shadow-orange-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">
                Atur Ulang Kata Sandi
            </h1>
            <p class="text-gray-500 font-medium mt-3 text-sm leading-relaxed">
                Silakan masukkan kata sandi baru Anda untuk memulihkan akses akun.
            </p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
            @csrf
            
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email Konfirmasi</label>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm bg-gray-50/50">
                @error('email')
                    <span class="text-red-500 text-xs mt-2 ml-1 font-medium">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi Baru</label>
                <input type="password" name="password" required autocomplete="new-password" placeholder="••••••••" 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
                @error('password')
                    <span class="text-red-500 text-xs mt-2 ml-1 font-medium">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
            </div>

            <button type="submit" 
                class="w-full py-4 bg-[#F68B1E] text-white font-bold text-lg rounded-2xl hover:bg-[#e57a10] transform transition active:scale-[0.98] shadow-lg shadow-orange-100 uppercase tracking-widest">
                Perbarui Kata Sandi
            </button>

        </form>
    </div>


@endsection
