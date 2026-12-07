@extends('layouts.base')

@section('title', 'Pemulihan Kata Sandi - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4 overflow-hidden')

@section('content')

    <div class="bg-shape shape-orange"></div>
    <div class="bg-shape shape-blue"></div>

    <div class="relative z-10 glass-container p-10 rounded-[2.5rem] shadow-2xl w-full max-w-[450px]">

        @if (session('status'))
            <div class="mb-7 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-left shadow-sm"
                 role="status"
                 aria-live="polite">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-500 text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-black text-green-700">Tautan telah dikirim ke email</p>
                    <p class="mt-1 text-xs leading-relaxed text-green-700">{{ session('status') }}</p>
                </div>
            </div>
        @endif

        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-[#005691] rounded-2xl flex items-center justify-center shadow-lg shadow-blue-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">
                Lupa Kata Sandi?
            </h1>
            <p class="text-gray-500 font-medium mt-3 text-sm leading-relaxed">
                Masukkan alamat email Anda yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
            </p>
    </div>

        @if(app()->environment('local'))
            <div class="mb-6 rounded-2xl border border-blue-100 bg-blue-50 px-4 py-3 text-left">
                <p class="text-[10px] font-black uppercase tracking-widest text-[#005691]">Mode Development</p>
                <p class="mt-1 text-xs leading-relaxed text-blue-700">
                    Email tidak dikirim ke internet. Setelah menekan tombol, buka
                    <strong>storage/logs/laravel.log</strong> dan cari tautan
                    <strong>reset-password</strong>.
                </p>
            </div>
        @endif

        <form id="forgot-password-form" action="{{ route('password.email') }}" method="POST" class="space-y-6">
        @csrf

        <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: binusian@binus.ac.id" 
                    class="w-full px-4 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm placeholder:text-gray-300">
                @error('email')
                    <span class="text-red-500 text-xs mt-2 ml-1 font-medium">{{ $message }}</span>
                @enderror
        </div>

            <button type="submit"
                id="forgot-password-submit"
                class="flex w-full items-center justify-center gap-3 rounded-2xl bg-[#005691] py-4 text-lg font-bold uppercase tracking-widest text-white shadow-lg shadow-blue-100 transition hover:bg-[#00406b] active:scale-[0.98] disabled:cursor-wait disabled:opacity-70">
                <svg data-submit-spinner class="hidden h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-80" fill="currentColor" d="M21 12a9 9 0 0 0-9-9v4a5 5 0 0 1 5 5h4Z"></path>
                </svg>
                <span data-submit-text>Kirim Tautan</span>
            </button>

            <div class="pt-6 border-t border-gray-100 mt-6 text-center">
                <p class="text-gray-600 font-medium text-sm">
                    Kembali ke halaman <a href="{{ route('login') }}" class="text-[#F68B1E] font-bold hover:underline">Masuk</a>
                </p>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('forgot-password-form');
            const button = document.getElementById('forgot-password-submit');
            const text = button?.querySelector('[data-submit-text]');
            const spinner = button?.querySelector('[data-submit-spinner]');

            form?.addEventListener('submit', function () {
                if (!form.checkValidity()) return;

                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                text.textContent = 'Memproses Tautan...';
                spinner.classList.remove('hidden');
            });
        });
    </script>

@endsection
