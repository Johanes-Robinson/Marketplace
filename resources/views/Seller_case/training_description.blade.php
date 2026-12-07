@extends('layouts.app')

@section('content')
<div class="container mx-auto px-8 py-12 max-w-4xl">
    
    <!-- Navigation -->
    <a href="{{ route('seller.training.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#005691] transition mb-8 group">
        <span class="transform group-hover:-translate-x-1 transition">←</span> Kembali ke Dashboard
    </a>

    <div class="glass-card rounded-[3rem] overflow-hidden border border-white shadow-2xl">
        
        {{-- Header: Judul & Fakultas --}}
        <div class="bg-[#005691] p-10 text-white relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] opacity-80 mb-2">
                    {{ $training->fakultas ?? 'Fakultas Belum Ditentukan' }}
                </p>
                <h1 class="text-3xl md:text-4xl font-black leading-tight">
                    {{ $training->judul ?? 'Judul Pelatihan' }}
                </h1>
            </div>
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <div class="p-10 md:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                
                {{-- Kolom Kiri: Atribut Pelatihan --}}
                <div class="space-y-8">
                    <div>
                        <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Dosen Pengampu</h3>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-xl">👨‍🏫</div>
                            <div>
                                <p class="text-sm font-black text-gray-800">{{ $training->nama_dosen ?? 'Nama Dosen' }}</p>
                                <p class="text-[10px] text-gray-500 font-medium italic">BINUS Faculty Member</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Informasi Pelaksanaan</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="text-lg">📍</span>
                                <p class="text-sm font-bold text-gray-700">{{ $training->tempat ?? 'Lokasi Belum Diinput' }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-lg">⏰</span>
                                <p class="text-sm font-bold text-gray-700">
                                    @if(isset($training->waktu))
                                        {{ \Carbon\Carbon::parse($training->waktu)->format('d M Y, H:i') }} WIB
                                    @else
                                        Waktu Belum Ditentukan
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Deskripsi --}}
                <div class="bg-gray-50/50 rounded-[2rem] p-8 border border-gray-100">
                    <h3 class="text-sm font-bold text-gray-800 mb-4 italic">Deskripsi Pelatihan</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        {{ $training->deskripsi ?? 'Belum ada deskripsi untuk pelatihan ini.' }}
                    </p>
                    <div class="mt-6 pt-6 border-t border-gray-200 flex justify-between items-center">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Bobot Progres</span>
                        <span class="text-[#F68B1E] font-bold">+{{ $training->bobot ?? '10' }}%</span>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-12 flex flex-col md:flex-row gap-4">
                @if($user_already_joined)
                    <div class="flex-1 py-5 rounded-3xl font-bold text-center uppercase tracking-[0.2em] border {{ $registration->attendance_status === 'present' ? 'bg-green-50 text-green-600 border-green-100' : ($registration->attendance_status === 'absent' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-orange-50 text-[#F68B1E] border-orange-100') }}">
                        @if($registration->attendance_status === 'present')
                            ✅ Hadir
                        @elseif($registration->attendance_status === 'absent')
                            ❌ Tidak Hadir
                        @else
                            ⏳ Menunggu Absensi Dosen
                        @endif
                    </div>
                @elseif($training->session_status === 'closed')
                    <div class="flex-1 py-5 bg-gray-100 text-gray-400 rounded-3xl font-bold text-center uppercase tracking-[0.2em] border border-gray-200">
                        Sesi Pelatihan Ditutup
                    </div>
                @else
                    <form action="{{ route('seller.training.join', $training->id) }}" method="POST" class="flex-[2]">
                        @csrf
                        <button type="submit" class="w-full py-5 bg-[#005691] text-white rounded-3xl font-bold uppercase tracking-[0.2em] shadow-xl shadow-blue-100 hover:bg-[#F68B1E] transition transform hover:scale-[1.01]">
                            Konfirmasi Join Pelatihan
                        </button>
                    </form>
                @endif
                
                <a href="{{ route('chat.start', $training->lecturer_id) }}" class="flex-1 py-5 bg-white border border-gray-200 text-[#005691] text-center rounded-3xl font-bold uppercase tracking-[0.2em] hover:bg-gray-50 transition">
                    Chat Dosen
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
