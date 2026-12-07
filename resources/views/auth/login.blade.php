@extends('layouts.base')

@section('title', 'Masuk - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4 overflow-hidden')

@section('content')

    <div class="bg-shape shape-orange"></div>
    <div class="bg-shape shape-blue"></div>

    <div class="relative z-10 glass-container p-10 rounded-[2.5rem] shadow-2xl w-full max-w-[450px]">

        @if(session('status'))
            <div class="mb-7 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-left shadow-sm"
                 role="status"
                 aria-live="polite">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-500 text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-black text-green-700">Berhasil</p>
                    <p class="mt-1 text-xs font-medium leading-relaxed text-green-700">{{ session('status') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any() || session('error'))
            <div class="mb-7 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-left shadow-sm"
                 role="alert"
                 aria-live="assertive">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-500 text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01M10.3 4.2 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 4.2a2 2 0 0 0-3.4 0Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-black text-red-700">Login gagal</p>
                    <p class="mt-1 text-xs font-medium leading-relaxed text-red-700">
                        {{ $errors->first() ?: session('error') }}
                    </p>
                </div>
            </div>
        @endif
        
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold tracking-tight italic mb-2">
                <span class="text-[#005691]">Binusian</span> 
                <span class="text-[#F68B1E]">Market</span>
            </h1>
            <p class="text-gray-500 font-medium text-sm">Masuk ke akun Anda untuk melanjutkan akses layanan</p>
        </div>

        <form id="login-form" action="{{ route('login') }}" method="POST" class="space-y-6">
        @csrf

        <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Alamat email terdaftar" 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
                @error('email')
                    <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                @enderror
        </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="text-sm font-bold text-gray-700">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#005691] hover:underline">Lupa kata sandi?</a>
                </div>
                <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
                @error('password')
                    <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                @enderror
        </div>

            <div class="flex items-center gap-3 py-1">
                <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#F68B1E] focus:ring-[#F68B1E] cursor-pointer transition">
                <label for="remember" class="text-sm text-gray-600 cursor-pointer font-medium">Tetap masuk di perangkat ini</label>
        </div>

            <button type="submit"
                id="login-submit"
                class="flex w-full items-center justify-center gap-3 py-4 bg-[#F68B1E] text-white font-bold text-lg rounded-2xl hover:bg-[#e57a10] transform transition active:scale-[0.98] shadow-lg shadow-orange-100 uppercase tracking-widest disabled:cursor-wait disabled:opacity-70">
                <svg data-login-spinner class="hidden h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-80" fill="currentColor" d="M21 12a9 9 0 0 0-9-9v4a5 5 0 0 1 5 5h4Z"></path>
                </svg>
                <span data-login-text>Masuk Sekarang</span>
            </button>

            <div class="pt-6 border-t border-gray-100 mt-6 text-center">
                <p class="text-gray-600 font-medium text-sm">
                    Belum memiliki akun? <br>
                    <a href="{{ route('register') }}" class="text-[#005691] font-bold hover:underline">Daftar sebagai anggota baru</a>
                </p>
        </div>

    </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('login-form');
            const button = document.getElementById('login-submit');
            const text = button?.querySelector('[data-login-text]');
            const spinner = button?.querySelector('[data-login-spinner]');

            form?.addEventListener('submit', function () {
                if (!form.checkValidity()) return;

                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                text.textContent = 'Memproses...';
                spinner.classList.remove('hidden');
            });
        });
    </script>

@endsection
