@extends('layouts.base')

@section('title', 'Seller Center - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen')

@section('content')
    <nav class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('seller.dashboard') }}" class="text-2xl font-bold italic">
                    <span class="text-[#005691]">Seller</span><span class="text-[#F68B1E]">Center</span>
                </a>
                @if($isCertified)
                    <span class="px-3 py-1 bg-green-100 text-green-600 text-[10px] font-black rounded-full uppercase tracking-widest border border-green-200">
                        CERTIFIED
                    </span>
                @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-500 text-[10px] font-bold rounded-full uppercase tracking-widest">
                        UNCERTIFIED
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('discussion.index') }}" class="relative flex items-center gap-2 px-4 py-3 bg-white rounded-2xl border border-gray-100 text-gray-500 hover:text-[#005691] transition" title="Ruang Diskusi UMKM">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0" />
                    </svg>
                    <span class="hidden lg:block text-xs font-black uppercase tracking-widest">Ruang Diskusi</span>
                    @if(($discussionUnread ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold flex items-center justify-center">{{ $discussionUnread }}</span>
                    @endif
                </a>

                <a href="{{ route('chat.index') }}" class="relative p-3 bg-white rounded-2xl border border-gray-100 text-gray-500 hover:text-[#005691] transition" title="Pesan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    @if(($chatUnread ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold flex items-center justify-center">{{ $chatUnread }}</span>
                    @endif
                </a>

                <div class="relative" id="seller-notif-container">
                    <button type="button" id="seller-notif-btn" class="relative p-3 bg-white rounded-2xl border border-gray-100 text-gray-500 hover:text-[#F68B1E] transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(($unreadCount ?? 0) > 0)
                            <span class="absolute top-2 right-2 min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold flex items-center justify-center">{{ $unreadCount }}</span>
                        @endif
                    </button>

                    <div id="seller-notif-dropdown" class="absolute right-0 mt-3 w-80 bg-white border border-gray-100 rounded-2xl shadow-2xl hidden z-50 overflow-hidden">
                        <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-800 text-sm">Notifikasi</h3>
                            @if(($unreadCount ?? 0) > 0)
                                <form method="POST" action="{{ route('notifications.readAll') }}">
                                    @csrf
                                    <button class="text-[10px] font-bold text-[#005691] uppercase">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            @forelse($notifications ?? [] as $notification)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="block p-4 hover:bg-gray-50 border-b border-gray-50 cursor-pointer transition">
                                    @csrf
                                    <button class="w-full text-left">
                                        <p class="text-xs font-semibold text-gray-800">{{ $notification->data['title'] ?? 'Info Baru' }}</p>
                                        <p class="text-[10px] text-gray-500 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                                        <p class="text-[8px] text-[#005691] mt-2 uppercase font-bold">{{ $notification->created_at->diffForHumans() }}</p>
                                    </button>
                                </form>
                            @empty
                                <div class="p-8 text-center">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Tidak ada notifikasi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="{{ route('seller.profile') }}" class="group flex items-center gap-4 hover:opacity-80 transition">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-gray-800">{{ $user->name }}</p>
                    <p class="text-[10px] text-[#F68B1E] font-bold uppercase tracking-tight">Akun Penjual</p>
                </div>
                @if(!empty($user->profile_photo))
                    <img src="{{ \App\Support\Media::url($user->profile_photo) }}" alt="Foto Profil" class="w-11 h-11 rounded-2xl object-cover border-2 border-white shadow-md group-hover:shadow-lg group-hover:scale-105 transition transform">
                @elseif(!empty($shop->Logo))
                    <img src="{{ \App\Support\Media::url($shop->Logo) }}" alt="Logo Toko" class="w-11 h-11 rounded-2xl object-cover border-2 border-white shadow-md group-hover:shadow-lg group-hover:scale-105 transition transform">
                @else
                    <div class="w-11 h-11 bg-[#005691] rounded-2xl flex items-center justify-center text-white font-bold shadow-md group-hover:shadow-lg group-hover:scale-105 transition transform border-2 border-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 py-10">
        <div class="mb-6">
            <x-form-feedback />
        </div>

        <header class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">
                @if(!$isCertified)
                    Halo, Calon <span class="text-[#005691]">Entrepreneur</span>!
                @elseif($isCertified && !$hasShop)
                    Satu Langkah Lagi, <span class="text-[#F68B1E]">Entrepreneur</span>!
                @else
                    Selamat Datang di <span class="text-[#005691]">{{ $shop->Shopname ?? 'Toko Kamu' }}</span>!
                @endif
            </h1>
            <p class="text-gray-500 mt-2 font-medium">
                @if(!$isCertified)
                    Lengkapi persyaratan sertifikasi untuk mulai berjualan.
                @elseif($isCertified && !$hasShop)
                    Sertifikasi selesai. Sekarang saatnya membangun identitas tokomu.
                @else
                    Kelola produk dan pantau pesanan Binusian di sini.
                @endif
            </p>
        </header>

        {{-- Target harian + pengingat --}}
        @php
            $target = $dailyTarget ?? null;
            $progress = $dailyTargetProgress ?? null;
            // Nilai type dibatasi ke daftar yang dikenal supaya aman disuntik ke x-data.
            $initialTargetType = array_key_exists((string) old('type'), $targetTypes)
                ? old('type')
                : ($target->type ?? 'orders');
        @endphp

        <section class="glass-card rounded-[2.5rem] p-8 mb-8"
                 x-data="{ edit: {{ ($target && ! $errors->any()) ? 'false' : 'true' }}, type: '{{ $initialTargetType }}' }">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-[#F68B1E]">Target Harian</p>

                    @if($target)
                        <h2 class="text-2xl font-black text-gray-800 mt-2">
                            {{ $progress['value_label'] }}
                            <span class="text-gray-300 font-bold">/ {{ $progress['target_label'] }}</span>
                        </h2>
                        <p class="text-sm text-gray-500 mt-2">
                            @if($progress['achieved'])
                                Target hari ini tercapai. Pertahankan sampai tutup toko! 🎉
                            @else
                                Kurang <span class="font-bold text-gray-700">{{ $progress['remaining_label'] }}</span> lagi untuk capai target hari ini.
                            @endif
                        </p>
                        @if(!$hasShop)
                            <p class="text-xs text-[#005691] mt-2 font-semibold">Buka toko dulu supaya pesananmu mulai terhitung.</p>
                        @endif
                    @else
                        <h2 class="text-2xl font-black text-gray-800 mt-2">Belum ada target harian</h2>
                        <p class="text-sm text-gray-500 mt-2">Tentukan target harianmu supaya progres jualan hari ini lebih terukur.</p>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    @if($target)
                        @if($progress['achieved'])
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-[10px] font-black rounded-full uppercase tracking-widest border border-green-200">Tercapai</span>
                        @else
                            <span class="px-3 py-1 bg-orange-100 text-[#F68B1E] text-[10px] font-black rounded-full uppercase tracking-widest border border-orange-200">Belum Tercapai</span>
                        @endif
                    @endif

                    <button type="button" @click="edit = !edit"
                            class="px-5 py-3 bg-gray-100 text-gray-700 font-bold rounded-2xl text-xs hover:bg-gray-200 transition">
                        <span x-show="!edit">{{ $target ? 'Ubah Target' : 'Atur Target' }}</span>
                        <span x-show="edit" x-cloak>Tutup</span>
                    </button>
                </div>
            </div>

            @if($target)
                <div class="mt-6">
                    <div class="h-3 w-full bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-700 {{ $progress['achieved'] ? 'bg-green-500' : 'bg-[#F68B1E]' }}"
                             style="width: {{ max($progress['percent'], 2) }}%"></div>
                    </div>
                    <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest text-gray-400 mt-2">
                        <span>{{ $progress['percent'] }}% tercapai hari ini</span>
                        <span>Target: {{ $progress['target_label'] }}</span>
                    </div>
                </div>
            @endif

            <div x-show="edit" x-cloak class="mt-6 pt-6 border-t border-gray-100">
                <form method="POST" action="{{ route('seller.target.update') }}"
                      class="grid grid-cols-1 md:grid-cols-4 gap-4 md:items-end">
                    @csrf

                    <div>
                        <label for="target-type" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Jenis Target</label>
                        <select id="target-type" name="type" x-model="type"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm">
                            @foreach($targetTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', $target->type ?? 'orders') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="text-[11px] text-red-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="target-value" class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Nilai Target</label>
                        <input id="target-value" name="target_value" type="number" min="1" step="1" required
                               value="{{ old('target_value', $target->target_value ?? '') }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm">
                        <p class="text-[10px] text-gray-400 mt-2"
                           x-text="type === 'revenue' ? 'Isi dalam Rupiah, contoh: 500000' : 'Isi jumlah pesanan, contoh: 10'"></p>
                        @error('target_value')
                            <p class="text-[11px] text-red-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <p class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Pengingat</p>
                        <label class="flex items-center gap-3 px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl cursor-pointer">
                            <input type="hidden" name="reminder_enabled" value="0">
                            <input type="checkbox" name="reminder_enabled" value="1"
                                   @checked(old('reminder_enabled', $target->reminder_enabled ?? true))
                                   class="rounded border-gray-300 text-[#005691] focus:ring-[#005691]">
                            <span class="text-xs font-semibold text-gray-600">Ingatkan tiap hari</span>
                        </label>
                    </div>

                    <div>
                        <button type="submit" class="w-full py-3 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition text-sm">
                            Simpan Target
                        </button>
                    </div>
                </form>

                @if($target)
                    <form method="POST" action="{{ route('seller.target.destroy') }}" class="mt-4"
                          onsubmit="return confirm('Matikan target harian ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[11px] font-black uppercase tracking-widest text-red-400 hover:text-red-600 transition">
                            Hapus target harian
                        </button>
                    </form>
                @endif
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="glass-card p-8 rounded-[2.5rem] {{ $isCertified ? 'border-gray-200 opacity-90' : 'border-[#005691] border-2' }} relative overflow-hidden transition-all duration-500">
                    <div class="w-16 h-16 {{ $isCertified ? 'bg-gray-100' : 'bg-blue-50' }} rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 {{ $isCertified ? 'text-gray-400' : 'text-[#005691]' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" />
                        </svg>
                    </div>

                    <h2 class="text-xl font-bold text-gray-800 mb-2">Wadah Pelatihan</h2>
                    <p class="text-sm text-gray-500 mb-8 leading-relaxed">
                        @if($onboardingUnlocked)
                            Akses buka toko sedang dibuka untuk pengujian SUS. Pelatihan tetap bisa diakses kapan saja.
                        @elseif($isCertified)
                            Sertifikasi selesai. Kamu tetap bisa melihat materi kapan saja.
                        @else
                            Daftar ke 10 pelatihan untuk membuka akses toko di Binusian Market.
                        @endif
                    </p>

                    <a href="{{ route('seller.training.index') }}" class="block w-full py-4 {{ $isCertified ? 'bg-gray-200 text-gray-600' : 'bg-[#005691] text-white' }} text-center font-bold rounded-2xl hover:opacity-90 transition uppercase tracking-widest text-sm">
                        {{ $onboardingUnlocked ? 'Lihat Pelatihan' : ($isCertified ? 'Lihat Materi' : 'Mulai Pelatihan') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="glass-card p-8 rounded-[2.5rem] relative min-h-[300px] flex flex-col justify-center">
                    @if(!$isCertified)
                        <div class="lock-overlay absolute inset-0 z-20 rounded-[2.5rem] flex flex-col items-center justify-center text-center p-6">
                            <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-md mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-700 uppercase tracking-widest">Fitur Terkunci</h3>
                            <p class="text-sm text-gray-500 mt-2 max-w-sm">Dapatkan status Certified untuk membuka akses ini.</p>
                        </div>
                    @elseif($isCertified && !$hasShop)
                        <div class="absolute inset-0 z-20 rounded-[2.5rem] bg-white/40 flex flex-col items-center justify-center text-center p-6">
                            <div class="w-16 h-16 bg-[#F68B1E]/10 rounded-full flex items-center justify-center mb-4 text-[#F68B1E] font-black">SHOP</div>
                            <h3 class="text-xl font-bold text-gray-800">Toko Belum Aktif</h3>
                            <p class="text-sm text-gray-500 mt-2 mb-6 max-w-sm italic">
                                {{ $onboardingUnlocked ? 'Kamu bisa langsung membuka toko untuk pengujian SUS.' : 'Kamu sudah terdaftar di 10 pelatihan. Isi data toko untuk mulai berjualan.' }}
                            </p>
                            <a href="{{ route('seller.shop.create') }}" class="px-10 py-4 bg-[#F68B1E] text-white font-black rounded-2xl hover:scale-105 transition shadow-xl shadow-orange-200 uppercase tracking-widest text-sm">
                                Buka Toko Sekarang
                            </a>
                        </div>
                    @endif

                    <div class="{{ !$hasShop ? 'opacity-10 pointer-events-none' : 'opacity-100' }} transition-all duration-700">
                        <div class="flex justify-between items-center mb-8">
                            <h2 class="text-xl font-bold text-gray-800">Dashboard Toko</h2>
                            <div class="flex gap-3">
                                <a href="{{ route('seller.payments') }}" class="relative px-6 py-3 bg-emerald-50 text-emerald-700 font-bold rounded-2xl text-xs hover:bg-emerald-100 transition">
                                    Bukti Transfer
                                    @if(($paymentOrdersCount ?? 0) > 0)
                                        <span class="ml-1 inline-flex min-w-5 h-5 px-1 items-center justify-center rounded-full bg-[#F68B1E] text-[9px] text-white">{{ $paymentOrdersCount }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('seller.product.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-2xl text-xs hover:bg-gray-200 transition">
                                    Kelola Produk
                                </a>
                                <a href="{{ route('seller.product.create') }}" class="px-6 py-3 bg-[#005691] text-white font-bold rounded-2xl text-xs hover:bg-[#F68B1E] transition">
                                    + Tambah Produk
                                </a>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-6 bg-blue-50/50 rounded-3xl border border-blue-100">
                                <p class="text-[10px] font-bold text-blue-400 uppercase">Produk Aktif</p>
                                <p class="text-2xl font-black text-[#005691]">{{ $productCount }}</p>
                            </div>
                            <div class="p-6 bg-orange-50/50 rounded-3xl border border-orange-100">
                                <p class="text-[10px] font-bold text-orange-400 uppercase">Pesanan Baru</p>
                                <p class="text-2xl font-black text-[#F68B1E]">{{ $orderCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var container = document.getElementById('seller-notif-container');
            var button = document.getElementById('seller-notif-btn');
            var dropdown = document.getElementById('seller-notif-dropdown');

            if (!container || !button || !dropdown) return;

            button.addEventListener('click', function () {
                dropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function (event) {
                if (!container.contains(event.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        });
    </script>

@endsection
