@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-8">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2 text-[#F68B1E] font-bold hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-lg bg-white border-t-8 border-[#F68B1E]">
        <div class="bg-[#F68B1E] p-10 text-white flex items-center gap-6">
            <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center text-[#F68B1E] text-3xl font-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold">Profil Customer</h1>
                <p class="text-sm opacity-90">ID: {{ Auth::user()->custom_id }}</p>
            </div>
        </div>
        
        <div class="p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Username</label>
                    <p class="font-bold text-gray-800">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Email</label>
                    <p class="font-bold text-gray-800">{{ Auth::user()->email }}</p>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Phone Number</label>
                    <p class="font-bold text-gray-800">{{ Auth::user()->phoneNumber }}</p>
                </div>
            </div>
            <a href="{{ route('customer.profile.edit') }}" class="inline-block px-10 py-4 bg-[#F68B1E] text-white font-bold rounded-2xl hover:bg-[#e67e17] transition shadow-lg shadow-orange-100">
                Edit Profil
            </a>
        </div>
    </div>
</div>
@endsection
