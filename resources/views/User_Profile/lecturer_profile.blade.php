@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-8">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('lecturer.dashboard') }}" class="flex items-center gap-2 text-[#005691] font-bold hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-xl bg-white border-t-8 border-[#005691]">
        <div class="bg-[#005691] p-10 text-white flex items-center gap-6">
            <div class="w-24 h-24 bg-white rounded-3xl flex items-center justify-center text-[#005691] text-4xl font-bold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Profil Dosen</h1>
                <p class="opacity-80">Kode Dosen: <span class="font-mono font-bold">{{ auth()->user()->custom_id }}</span></p>
            </div>
        </div>

        <div class="p-10 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Nama Lengkap</label>
                <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Fakultas</label>
                <p class="text-lg font-semibold text-[#005691]">{{ auth()->user()->Faculty ?? $lecturer->Faculty ?? '-' }}</p>
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Email BINUS</label>
                <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->email }}</p>
            </div>
            <div>
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Phone Number</label>
                <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->phoneNumber ?? $lecturer->PhoneNumber ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <a href="{{ route('lecturer.profile.edit') }}" class="inline-block px-10 py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#00406b] transition shadow-lg shadow-blue-100">
                    Edit Data Dosen
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
