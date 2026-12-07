@extends('layouts.base')

@section('title', 'Verifikasi Email - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4')

@section('content')
    @php
        $localVerificationUrl = app()->environment('local')
            ? \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(60),
                [
                    'id' => auth()->user()->getKey(),
                    'hash' => sha1(auth()->user()->getEmailForVerification()),
                ]
            )
            : null;
    @endphp

    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Verifikasi Email Anda</h1>
        </div>

        <div class="text-center text-gray-600 mb-6">
            <p>Terima kasih telah mendaftar di <strong>Binusian Market</strong>. Sebelum memulai, silakan verifikasi alamat email <strong>{{ auth()->user()->email }}</strong> melalui tautan yang baru saja kami kirimkan.</p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('verification_message', 'Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda berikan saat registrasi.') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200">
                KIRIM ULANG EMAIL
            </button>
        </form>

        @if($localVerificationUrl)
            <a href="{{ $localVerificationUrl }}" class="block w-full mb-4 bg-[#005691] hover:bg-[#00406b] text-white text-center font-bold py-3 px-4 rounded-lg transition duration-200">
                VERIFIKASI SEKARANG (LOCAL)
            </a>
            <div class="bg-blue-50 border border-blue-100 text-blue-700 px-4 py-3 rounded mb-4 text-sm">
                Mode lokal aktif: email ditulis ke <strong>storage/logs/laravel.log</strong>.
                Tombol di atas disediakan sebagai jalan pintas verifikasi saat <strong>APP_ENV=local</strong>.
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-blue-600 hover:text-blue-800 font-semibold">
                Keluar dan Gunakan Email Lain
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
            <p>Jika Anda tidak menerima email, harap periksa folder spam atau promosi Anda.</p>
        </div>
    </div>

@endsection
