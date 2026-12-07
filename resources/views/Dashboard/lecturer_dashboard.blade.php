@extends('layouts.base')

@section('title', 'Lecturer Panel - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen')

@section('content')
<div x-data="{ menu: 'dashboard' }">
    <nav class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('lecturer.dashboard') }}" class="text-2xl font-bold italic">
                    <span class="text-[#005691]">Lecturer</span><span class="text-[#F68B1E]">Hub</span>
                </a>
            </div>
            <div class="flex items-center gap-6">
                <button @click="menu = 'dashboard'" :class="menu === 'dashboard' ? 'text-[#005691] font-bold' : 'text-gray-400 font-medium'" class="text-xs uppercase tracking-widest transition">Pelatihan</button>
                <button @click="menu = 'create'" :class="menu === 'create' ? 'text-[#005691] font-bold' : 'text-gray-400 font-medium'" class="text-xs uppercase tracking-widest transition">Buat Modul</button>
                <button @click="menu = 'certification'" :class="menu === 'certification' ? 'text-[#005691] font-bold' : 'text-gray-400 font-medium'" class="text-xs uppercase tracking-widest transition">Sertifikasi</button>
                <a href="{{ route('chat.index') }}" class="text-xs uppercase tracking-widest transition text-gray-400 font-medium hover:text-[#005691]">
                    Pesan
                    @if(($chatUnread ?? 0) > 0)
                        <span class="ml-1 inline-flex min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold items-center justify-center">{{ $chatUnread }}</span>
                    @endif
                </a>
                <a href="{{ route('lecturer.profile') }}" class="w-10 h-10 bg-[#F68B1E] rounded-xl flex items-center justify-center text-white font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 py-10">
        <div class="mb-6">
            <x-form-feedback />
        </div>

        <section x-show="menu === 'dashboard'" x-cloak>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Manajemen <span class="text-[#005691]">Pelatihan</span></h1>
                    <p class="text-gray-500 mt-1">Kelola modul pelatihan untuk calon penjual.</p>
                </div>
                <button @click="menu = 'create'" class="flex items-center justify-center gap-3 px-8 py-4 btn-gradient text-white font-bold rounded-[1.5rem] hover:scale-105 transition shadow-xl uppercase tracking-widest text-sm">
                    + Pelatihan Baru
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="glass-card p-6 rounded-[2rem] border-l-4 border-[#005691]">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Pelatihan</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $trainings->count() }}</h3>
                </div>
                <div class="glass-card p-6 rounded-[2rem] border-l-4 border-[#F68B1E]">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Seller Terdaftar</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $total_participants }}</h3>
                </div>
                <div class="glass-card p-6 rounded-[2rem] border-l-4 border-green-500">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sertifikat Terbit</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $certificates_issued }}</h3>
                </div>
            </div>

            @if($trainings->isEmpty())
                <div class="bg-white/40 border-2 border-dashed border-gray-200 rounded-[3rem] py-24 flex flex-col items-center justify-center text-center">
                    <div class="w-20 h-20 bg-blue-50 rounded-[2rem] flex items-center justify-center mb-6 text-[#005691] font-black">MOD</div>
                    <h3 class="text-lg font-bold text-gray-400 uppercase tracking-[0.2em]">Belum Ada Modul</h3>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($trainings as $training)
                        <div class="glass-card p-8 rounded-[2.5rem] border border-white hover:shadow-xl transition">
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 bg-blue-50 text-[#005691] text-[9px] font-black rounded-full uppercase tracking-widest">{{ $training->fakultas ?? 'Faculty' }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded-full text-[8px] font-black uppercase tracking-wider {{ $training->session_status === 'closed' ? 'bg-gray-100 text-gray-500' : 'bg-emerald-50 text-emerald-600' }}">
                                        {{ $training->session_status === 'closed' ? 'Ditutup' : 'Dibuka' }}
                                    </span>
                                    <p class="text-[10px] text-gray-400 font-bold">{{ $training->participant_count }} peserta</p>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $training->judul }}</h3>
                            <p class="text-xs text-gray-500 mb-6">{{ $training->tempat ?? 'Lokasi belum diatur' }} - {{ $training->waktu ? \Carbon\Carbon::parse($training->waktu)->format('d M Y, H:i') : 'Waktu belum diatur' }}</p>
                            <a href="{{ route('lecturer.training.edit', $training->id) }}" class="text-xs font-bold text-[#005691] uppercase tracking-widest">Detail Modul -></a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section x-show="menu === 'create'" x-cloak>
            <div class="glass-card p-8 rounded-3xl border border-white shadow-lg">
                <h2 class="text-2xl font-bold text-[#005691] mb-6">Buat Pelatihan Baru</h2>
                <form method="POST" action="{{ route('lecturer.training.store') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Judul Pelatihan</label>
                            <input type="text" name="judul" required class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition" placeholder="Strategi Digital Marketing UMKM">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Fakultas</label>
                            <input type="text" name="fakultas" value="{{ old('fakultas', $user->Faculty) }}" required class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition" placeholder="FIK">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Tempat</label>
                            <input type="text" name="tempat" class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition" placeholder="Ruang Lab Komputer 1">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Waktu Pelaksanaan</label>
                            <input type="datetime-local" name="waktu" required class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition">
                        </div>
                    </div>
                    <div class="mb-8">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Deskripsi Modul</label>
                        <textarea name="deskripsi" rows="4" class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition" placeholder="Jelaskan materi yang akan diajarkan..."></textarea>
                    </div>
                    <button type="submit" class="w-full py-4 bg-[#005691] hover:bg-[#F68B1E] text-white font-bold rounded-xl shadow-lg transition transform hover:scale-[1.01]">
                        Simpan Pelatihan
                    </button>
                </form>
            </div>
        </section>

        <section x-show="menu === 'certification'" x-cloak>
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Manajemen <span class="text-[#F68B1E]">Sertifikat</span></h1>
            <div class="glass-card rounded-[2.5rem] overflow-hidden shadow-xl">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Seller</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Progres</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-8 py-5 text-[10px] font-black text-gray-400 uppercase tracking-widest text-right">Upload PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($sellers as $seller)
                            <tr class="bg-white hover:bg-gray-50 transition">
                                <td class="px-8 py-6">
                                    <p class="text-sm font-bold text-gray-800">{{ $seller->name }}</p>
                                    <p class="text-[10px] text-gray-400">Phone: {{ $seller->phone ?? '-' }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 h-2 bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-green-500" style="width: {{ $seller->progress }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-green-600">{{ $seller->progress }}%</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black {{ $seller->Certified ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $seller->Certified ? 'CERTIFIED' : 'PENDING' }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <form action="{{ route('lecturer.upload-certificate', $seller->id) }}" method="POST" enctype="multipart/form-data" class="flex justify-end gap-2">
                                        @csrf
                                        <label class="cursor-pointer px-4 py-2 bg-gray-100 text-gray-500 rounded-xl text-[10px] font-bold hover:bg-gray-200 transition">
                                            Pilih File
                                            <input type="file" name="certificate" class="hidden" required>
                                        </label>
                                        <button type="submit" class="px-4 py-2 bg-[#005691] text-white rounded-xl text-[10px] font-bold hover:bg-[#F68B1E] transition">Upload</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-20 text-center text-gray-400 text-xs font-medium uppercase tracking-widest italic">Belum ada seller yang terdaftar</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</div>
@endsection
