@extends('layouts.app')

@section('title', 'Ruang Diskusi UMKM - Binusian Market')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10" x-data="{ openCreate: {{ $errors->any() ? 'true' : 'false' }} }">
    <header class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Ruang Diskusi UMKM</h1>
            <p class="text-gray-500 mt-1 text-sm">
                Ngobrol, tanya, dan tukar pengalaman bareng pelaku UMKM lain di Binusian Market.
            </p>
        </div>

        <button type="button" @click="openCreate = true"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shrink-0">
            + Buat Ruang Diskusi
        </button>
    </header>

    <div class="glass-card p-5 rounded-[2rem] mb-8 space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('discussion.index', array_filter(['q' => $search ?: null, 'kategori' => $activeCategory ?: null])) }}"
               class="px-4 py-2 rounded-full text-[11px] font-black uppercase tracking-widest transition
                      {{ $tab === 'semua' ? 'bg-[#005691] text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                Semua Ruang
            </a>
            <a href="{{ route('discussion.index', array_filter(['tab' => 'saya', 'q' => $search ?: null, 'kategori' => $activeCategory ?: null])) }}"
               class="px-4 py-2 rounded-full text-[11px] font-black uppercase tracking-widest transition flex items-center gap-2
                      {{ $tab === 'saya' ? 'bg-[#005691] text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                Ruang Saya
                @if($totalUnread > 0)
                    <span class="min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold flex items-center justify-center">
                        {{ $totalUnread }}
                    </span>
                @endif
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('discussion.index', array_filter(['q' => $search ?: null, 'tab' => $tab === 'saya' ? 'saya' : null])) }}"
               class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider border transition
                      {{ $activeCategory === '' ? 'border-[#F68B1E] text-[#F68B1E] bg-orange-50' : 'border-gray-200 text-gray-400 hover:border-gray-300' }}">
                Semua Kategori
            </a>
            @foreach($categories as $category)
                <a href="{{ route('discussion.index', array_filter(['kategori' => $category, 'q' => $search ?: null, 'tab' => $tab === 'saya' ? 'saya' : null])) }}"
                   class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider border transition
                          {{ $activeCategory === $category ? 'border-[#F68B1E] text-[#F68B1E] bg-orange-50' : 'border-gray-200 text-gray-400 hover:border-gray-300' }}">
                    {{ $category }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('discussion.index') }}" class="flex gap-3">
            @if($tab === 'saya')
                <input type="hidden" name="tab" value="saya">
            @endif
            @if($activeCategory !== '')
                <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari topik diskusi..."
                   class="flex-grow px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm">
            <button type="submit" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-2xl hover:bg-gray-200 transition text-sm">
                Cari
            </button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($rooms as $room)
            @php
                $joined = in_array($room->id, $myRoomIds, true);
                $unread = $unreadCounts[$room->id] ?? 0;
                $last = $room->latestMessage;
            @endphp
            <a href="{{ route('discussion.show', $room->id) }}"
               class="glass-card p-5 rounded-[2rem] flex items-start gap-4 hover:shadow-lg transition group">
                <div class="w-12 h-12 rounded-2xl {{ $joined ? 'bg-[#005691]' : 'bg-gray-200' }} text-white flex items-center justify-center font-black text-lg shrink-0">
                    {{ strtoupper(substr($room->title, 0, 1)) }}
                </div>

                <div class="flex-grow min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-bold text-gray-800 truncate">{{ $room->title }}</p>
                        @if($room->category)
                            <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full bg-blue-50 text-[#005691]">
                                {{ $room->category }}
                            </span>
                        @endif
                        @if($joined)
                            <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full bg-green-50 text-green-600">
                                Diikuti
                            </span>
                        @endif
                    </div>

                    <p class="text-xs text-gray-500 truncate mt-1">
                        @if($last)
                            <span class="font-semibold text-gray-600">{{ $last->sender_id === auth()->user()->custom_id ? 'Kamu' : ($last->sender?->name ?? 'Anggota') }}:</span>
                            {{ $last->body }}
                        @else
                            {{ $room->description ?: 'Belum ada diskusi di ruang ini.' }}
                        @endif
                    </p>

                    <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mt-2">
                        {{ $room->members_count }} anggota
                        &middot; dibuat oleh {{ $room->creator->name ?? $room->creator_id }}
                    </p>
                </div>

                <div class="text-right shrink-0">
                    <p class="text-[10px] text-gray-400 font-semibold">
                        {{ ($last->created_at ?? $room->created_at)->diffForHumans() }}
                    </p>
                    @if($unread > 0)
                        <span class="inline-flex mt-2 min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold items-center justify-center">
                            {{ $unread }}
                        </span>
                    @endif
                </div>
            </a>
        @empty
            <div class="glass-card border-2 border-dashed border-gray-200 rounded-[2.5rem] py-16 text-center">
                <p class="text-gray-400 font-bold uppercase tracking-widest text-sm">Belum ada ruang diskusi</p>
                <p class="text-gray-400 text-xs mt-2 italic">Jadilah yang pertama membuka topik untuk pelaku UMKM.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal buat ruang diskusi --}}
    <div x-show="openCreate" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
         @keydown.escape.window="openCreate = false">
        <div class="glass-card w-full max-w-lg rounded-[2.5rem] p-8" @click.outside="openCreate = false">
            <h2 class="text-xl font-black text-gray-800">Buka Ruang Diskusi Baru</h2>
            <p class="text-xs text-gray-500 mt-1 mb-6">Tentukan topik yang ingin dibahas bareng pelaku UMKM lain.</p>

            <form method="POST" action="{{ route('discussion.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Judul Topik</label>
                    <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title') }}"
                           placeholder="Contoh: Cara naikin penjualan lewat TikTok"
                           class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm">
                    @error('title')
                        <p class="text-[11px] text-red-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Kategori</label>
                    <select id="category" name="category"
                            class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm">
                        <option value="">Tanpa kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-[11px] text-red-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Deskripsi Singkat</label>
                    <textarea id="description" name="description" rows="3" maxlength="1000"
                              placeholder="Ceritakan konteks atau pertanyaanmu supaya anggota lain mudah menanggapi."
                              class="w-full px-5 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm resize-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-[11px] text-red-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="openCreate = false"
                            class="flex-1 py-3 bg-gray-100 text-gray-600 font-bold rounded-2xl hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 py-3 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition">
                        Buat Ruang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
