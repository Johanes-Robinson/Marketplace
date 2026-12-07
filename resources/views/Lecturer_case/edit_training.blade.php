@extends('layouts.app')

@section('title', 'Detail Pelatihan - Binusian Market')

@section('content')
<div class="max-w-7xl mx-auto p-6 sm:p-8">
    <a href="{{ route('lecturer.dashboard') }}" class="inline-flex items-center gap-2 text-[#005691] font-bold hover:underline mb-8">
        Kembali ke Dashboard
    </a>

    <div class="glass-card rounded-[2.5rem] overflow-hidden bg-white shadow-xl">
        <div class="bg-[#005691] p-8 text-white">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.25em] text-white/65">Modul {{ $training->TrainingID }}</p>
                    <h1 class="mt-2 text-2xl font-bold">{{ $training->Topic }}</h1>
                    <p class="text-sm opacity-80">Perbarui detail modul dan pantau seller yang terdaftar.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="shrink-0 rounded-2xl border border-white/15 bg-white/10 px-5 py-3 text-center backdrop-blur-sm">
                        <p class="text-2xl font-black">{{ $participantCount }}</p>
                        <p class="text-[9px] font-bold uppercase tracking-widest text-white/70">Peserta</p>
                    </div>

                    @if($training->session_status === 'open')
                        <form method="POST"
                              action="{{ route('lecturer.training.close', $training->TrainingID) }}"
                              onsubmit="return confirm('Tutup sesi pelatihan ini? Absensi akan dikunci dan progres peserta akan dihitung.')">
                            @csrf
                            <button type="submit"
                                    @disabled($unmarkedCount > 0)
                                    class="h-full min-h-16 rounded-2xl bg-white px-5 py-3 text-[10px] font-black uppercase tracking-widest text-[#005691] transition hover:bg-[#F68B1E] hover:text-white disabled:cursor-not-allowed disabled:bg-white/10 disabled:text-white/40 disabled:hover:bg-white/10"
                                    title="{{ $unmarkedCount > 0 ? 'Absen semua peserta terlebih dahulu' : 'Tutup sesi pelatihan' }}">
                                Tutup Sesi
                                @if($unmarkedCount > 0)
                                    <span class="mt-1 block text-[8px] normal-case tracking-normal">{{ $unmarkedCount }} belum diabsen</span>
                                @endif
                            </button>
                        </form>
                    @else
                        <div class="flex min-h-16 flex-col items-center justify-center rounded-2xl border border-white/15 bg-white/10 px-5 py-3 text-center">
                            <span class="text-[10px] font-black uppercase tracking-widest text-green-200">Sesi ditutup</span>
                            <span class="mt-1 text-[8px] text-white/60">
                                {{ $training->closed_at ? \Carbon\Carbon::parse($training->closed_at)->format('d M Y, H:i') : '' }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('lecturer.training.update', $training->TrainingID) }}" class="p-10 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Judul Pelatihan</label>
                    <input type="text" name="judul" value="{{ old('judul', $training->Topic) }}" required class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Fakultas</label>
                    <input type="text" name="fakultas" value="{{ old('fakultas', $training->Faculty) }}" required class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Tempat</label>
                    <input type="text" name="tempat" value="{{ old('tempat', $training->Locations) }}" class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Waktu Pelaksanaan</label>
                    <input type="datetime-local" name="waktu" value="{{ old('waktu', $training->Schedule ? \Carbon\Carbon::parse($training->Schedule)->format('Y-m-d\\TH:i') : '') }}" required class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Deskripsi Modul</label>
                <textarea name="deskripsi" rows="5" class="w-full p-4 bg-gray-50 rounded-xl border border-gray-200 focus:border-[#005691] outline-none transition">{{ old('deskripsi', $training->Description) }}</textarea>
            </div>

            <div class="pt-4 flex items-center gap-4">
                <button type="submit" class="px-10 py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('lecturer.dashboard') }}" class="px-10 py-4 bg-gray-100 text-gray-500 font-bold rounded-2xl hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <section class="glass-card mt-8 overflow-hidden rounded-[2.5rem] bg-white shadow-xl">
        <div class="border-b border-gray-100 p-6 sm:p-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[#F68B1E]">Peserta Pelatihan</p>
                    <h2 class="mt-2 text-2xl font-black text-gray-800">Data Peserta</h2>
                    <p class="mt-1 text-sm text-gray-500">Daftar seller yang mendaftar pada modul ini.</p>
                </div>

                <label class="flex h-11 w-full items-center gap-3 rounded-2xl border border-gray-200 bg-gray-50 px-4 focus-within:border-[#005691] focus-within:ring-2 focus-within:ring-[#005691]/10 lg:w-80">
                    <svg class="h-4 w-4 shrink-0 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z" />
                    </svg>
                    <input type="search"
                           data-participant-search
                           autocomplete="off"
                           placeholder="Cari nama, email, atau toko..."
                           class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-gray-700 outline-none placeholder:text-gray-400 focus:ring-0">
                </label>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
                <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-4">
                    <p class="text-[9px] font-black uppercase tracking-widest text-blue-500">Total Peserta</p>
                    <p class="mt-1 text-2xl font-black text-[#005691]">{{ $participantCount }}</p>
                </div>
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4">
                    <p class="text-[9px] font-black uppercase tracking-widest text-emerald-600">Hadir</p>
                    <p class="mt-1 text-2xl font-black text-emerald-600">{{ $presentCount }}</p>
                </div>
                <div class="rounded-2xl border border-red-100 bg-red-50/70 p-4">
                    <p class="text-[9px] font-black uppercase tracking-widest text-red-500">Tidak Hadir</p>
                    <p class="mt-1 text-2xl font-black text-red-500">{{ $absentCount }}</p>
                </div>
                <div class="rounded-2xl border border-orange-100 bg-orange-50/70 p-4">
                    <p class="text-[9px] font-black uppercase tracking-widest text-[#F68B1E]">Belum Diabsen</p>
                    <p class="mt-1 text-2xl font-black text-[#F68B1E]">{{ $unmarkedCount }}</p>
                </div>
                <div class="rounded-2xl border border-green-100 bg-green-50/70 p-4">
                    <p class="text-[9px] font-black uppercase tracking-widest text-green-600">Certified</p>
                    <p class="mt-1 text-2xl font-black text-green-600">{{ $certifiedCount }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1120px] text-left">
                <thead class="border-b border-gray-100 bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-4 text-[9px] font-black uppercase tracking-widest text-gray-400">Peserta</th>
                        <th class="px-6 py-4 text-[9px] font-black uppercase tracking-widest text-gray-400">Kontak</th>
                        <th class="px-6 py-4 text-[9px] font-black uppercase tracking-widest text-gray-400">Toko</th>
                        <th class="px-6 py-4 text-[9px] font-black uppercase tracking-widest text-gray-400">Absensi</th>
                        <th class="px-6 py-4 text-[9px] font-black uppercase tracking-widest text-gray-400">Progres 10 Modul</th>
                        <th class="px-6 py-4 text-[9px] font-black uppercase tracking-widest text-gray-400">Status</th>
                        <th class="px-6 py-4 text-right text-[9px] font-black uppercase tracking-widest text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($participants as $participant)
                        <tr data-participant-row
                            data-search="{{ \Illuminate\Support\Str::lower($participant->name.' '.$participant->email.' '.$participant->phoneNumber.' '.($participant->shop_name ?? '')) }}"
                            class="bg-white transition hover:bg-gray-50/70">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    @if(!empty($participant->profile_photo))
                                        <img src="{{ \App\Support\Media::url($participant->profile_photo) }}"
                                             alt="{{ $participant->name }}"
                                             class="h-11 w-11 rounded-full object-cover border border-gray-200">
                                    @else
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#005691] text-sm font-black text-white">
                                            {{ strtoupper(substr($participant->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-gray-800">{{ $participant->name }}</p>
                                        <p class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">Seller ID: {{ $participant->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <a href="mailto:{{ $participant->email }}" class="block max-w-[210px] truncate text-xs font-semibold text-[#005691] hover:underline">{{ $participant->email }}</a>
                                <a href="tel:{{ $participant->phoneNumber }}" class="mt-1 block text-[11px] text-gray-500 hover:text-[#F68B1E]">{{ $participant->phoneNumber ?: 'Nomor belum tersedia' }}</a>
                            </td>
                            <td class="px-6 py-5">
                                <p class="max-w-[170px] truncate text-xs font-semibold text-gray-700">{{ $participant->shop_name ?? 'Belum membuka toko' }}</p>
                            </td>
                            <td class="px-6 py-5">
                                @if($training->session_status === 'open')
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="{{ route('lecturer.training.attendance', [$training->TrainingID, $participant->id]) }}">
                                            @csrf
                                            <input type="hidden" name="attendance_status" value="present">
                                            <button type="submit"
                                                    class="rounded-xl border px-3 py-2 text-[9px] font-black uppercase tracking-wider transition {{ $participant->attendance_status === 'present' ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-emerald-100 bg-emerald-50 text-emerald-600 hover:border-emerald-400' }}">
                                                Hadir
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('lecturer.training.attendance', [$training->TrainingID, $participant->id]) }}">
                                            @csrf
                                            <input type="hidden" name="attendance_status" value="absent">
                                            <button type="submit"
                                                    class="rounded-xl border px-3 py-2 text-[9px] font-black uppercase tracking-wider transition {{ $participant->attendance_status === 'absent' ? 'border-red-500 bg-red-500 text-white' : 'border-red-100 bg-red-50 text-red-500 hover:border-red-300' }}">
                                                Tidak Hadir
                                            </button>
                                        </form>
                                    </div>
                                @elseif($participant->attendance_status === 'present')
                                    <span class="inline-flex rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-[9px] font-black uppercase tracking-wider text-emerald-600">Hadir</span>
                                @elseif($participant->attendance_status === 'absent')
                                    <span class="inline-flex rounded-full border border-red-100 bg-red-50 px-3 py-1 text-[9px] font-black uppercase tracking-wider text-red-500">Tidak Hadir</span>
                                @else
                                    <span class="inline-flex rounded-full border border-orange-100 bg-orange-50 px-3 py-1 text-[9px] font-black uppercase tracking-wider text-[#F68B1E]">Belum Diabsen</span>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                <div class="w-32">
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <span class="text-[10px] font-bold text-gray-500">{{ $participant->joined_modules }}/10 modul</span>
                                        <span class="text-[10px] font-black text-[#005691]">{{ $participant->progress }}%</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                        <div class="h-full rounded-full {{ $participant->progress >= 100 ? 'bg-green-500' : 'bg-[#F68B1E]' }}" style="width: {{ $participant->progress }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                @if($participant->is_certified)
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-green-100 bg-green-50 px-3 py-1 text-[9px] font-black uppercase tracking-wider text-green-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span> Certified
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-orange-100 bg-orange-50 px-3 py-1 text-[9px] font-black uppercase tracking-wider text-[#F68B1E]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#F68B1E]"></span> Berproses
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-right">
                                <a href="{{ route('chat.start', $participant->id) }}"
                                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-[#005691] transition hover:border-[#005691] hover:bg-blue-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
                                    </svg>
                                    Chat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-20 text-center">
                                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19a6 6 0 0 0-12 0M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 0a4 4 0 1 0 0-8m1.5 12.5A5.98 5.98 0 0 1 21 19" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-gray-500">Belum ada peserta</p>
                                <p class="mt-1 text-xs text-gray-400">Peserta akan muncul setelah seller mendaftar ke modul ini.</p>
                            </td>
                        </tr>
                    @endforelse
                    <tr data-participant-empty class="hidden">
                        <td colspan="7" class="px-8 py-16 text-center">
                            <p class="text-sm font-bold text-gray-500">Peserta tidak ditemukan</p>
                            <p class="mt-1 text-xs text-gray-400">Coba gunakan nama, email, nomor telepon, atau nama toko yang lain.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.querySelector('[data-participant-search]');
        const rows = Array.from(document.querySelectorAll('[data-participant-row]'));
        const emptyRow = document.querySelector('[data-participant-empty]');

        if (!searchInput || !emptyRow) return;

        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim().toLocaleLowerCase('id-ID');
            let visible = 0;

            rows.forEach(function (row) {
                const matches = query === '' || (row.dataset.search || '').includes(query);
                row.hidden = !matches;
                if (matches) visible++;
            });

            emptyRow.classList.toggle('hidden', visible > 0 || rows.length === 0);
        });
    });
</script>
@endsection
