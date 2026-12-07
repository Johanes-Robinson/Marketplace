@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-8">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2 text-[#F68B1E] font-bold hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Dashboard Seller
        </a>
    </div>

    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-lg bg-white border-t-8 border-[#F68B1E]">
        <div class="bg-gradient-to-r from-[#F68B1E] to-[#e67e17] p-10 text-white flex justify-between items-center">
            <div class="flex items-center gap-6">
                @if(!empty(auth()->user()->profile_photo))
                    <img src="{{ \App\Support\Media::url(auth()->user()->profile_photo) }}" alt="Foto Profil" class="w-20 h-20 rounded-2xl object-cover border border-white/30 shadow-md">
                @elseif(!empty($shop->Logo))
                    <img src="{{ \App\Support\Media::url($shop->Logo) }}" alt="Logo Toko" class="w-20 h-20 rounded-2xl object-cover border border-white/30 shadow-md">
                @else
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-3xl font-bold border border-white/30">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold italic">Toko: {{ $shop->Shopname ?? 'Belum Ada Toko' }}</h1>
                    <p class="text-xs font-bold uppercase tracking-widest opacity-80">Seller ID: {{ auth()->user()->custom_id }}</p>
                    <p class="text-xs opacity-80 mt-1">{{ auth()->user()->email }}</p>
                </div>
            </div>
            @if($seller && $seller->Certified)
                <div class="bg-white text-[#F68B1E] px-4 py-2 rounded-xl font-bold text-xs shadow-sm">CERTIFIED</div>
            @endif
        </div>

        <div class="p-10">
            <a href="{{ route('seller.profile.edit') }}" class="w-full block text-center py-4 bg-[#F68B1E] text-white font-bold rounded-2xl hover:bg-[#e67e17] transition shadow-lg shadow-orange-100">
                Kelola Profil & Toko
            </a>
        </div>
    </div>
</div>
@endsection
