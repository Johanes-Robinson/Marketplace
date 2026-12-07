@php
    $activeConversation = $conversation ?? null;
    $hasActiveConversation = $activeConversation !== null;
    $activeOther = $other ?? null;
    $currentUserId = auth()->user()->custom_id;
    $roleLabel = fn ($role) => match ($role) {
        'lecturer' => 'Dosen',
        'seller' => 'Penjual',
        'customer' => 'Pembeli',
        default => 'Pengguna',
    };
@endphp

<div id="chat-shell"
     class="h-[calc(100dvh-4rem)] min-h-[560px] w-full bg-[#e9edef] p-0 sm:p-3 lg:p-5"
     x-data="{ newChatOpen: false }"
     @keydown.escape.window="newChatOpen = false">
    <div class="mx-auto flex h-full max-w-[1600px] overflow-hidden border border-black/5 bg-white shadow-[0_12px_36px_rgba(17,27,33,0.16)] sm:rounded-2xl">
        <aside class="{{ $hasActiveConversation ? 'hidden lg:flex' : 'flex' }} w-full shrink-0 flex-col border-r border-[#d1d7db] bg-white lg:w-[360px] xl:w-[420px]">
            <header class="flex h-[60px] shrink-0 items-center justify-between bg-[#f0f2f5] px-4 sm:px-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('chat.index') }}" class="text-xl font-black italic tracking-tight">
                        <span class="text-[#005691]">Binusian</span><span class="text-[#F68B1E]">Chat</span>
                    </a>
                    <span class="rounded-full bg-white px-2.5 py-1 text-[9px] font-bold uppercase tracking-widest text-[#667781] shadow-sm">
                        Web
                    </span>
                </div>

                <div class="flex items-center gap-1">
                    @if(auth()->user()->role === 'seller')
                        <a href="{{ route('discussion.index') }}"
                           class="flex h-10 w-10 items-center justify-center rounded-full text-[#54656f] transition hover:bg-[#d9dbdd]"
                           title="Ruang Diskusi UMKM">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </a>
                    @endif

                    <button type="button"
                            @click="newChatOpen = true"
                            class="flex h-10 w-10 items-center justify-center rounded-full text-[#54656f] transition hover:bg-[#d9dbdd]"
                            title="Percakapan baru"
                            aria-label="Mulai percakapan baru">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.5 3.5A2.5 2.5 0 0 1 22 6v9a2.5 2.5 0 0 1-2.5 2.5H8.7l-4.9 4.1A1 1 0 0 1 2.2 20.8V6A2.5 2.5 0 0 1 4.7 3.5h14.8Zm-8 3.2a.9.9 0 0 0-.9.9v2.5H8.1a.9.9 0 0 0 0 1.8h2.5v2.5a.9.9 0 0 0 1.8 0v-2.5h2.5a.9.9 0 0 0 0-1.8h-2.5V7.6a.9.9 0 0 0-.9-.9Z" />
                        </svg>
                    </button>
                </div>
            </header>

            <div class="shrink-0 border-b border-[#e9edef] bg-white px-3 py-2">
                <label class="flex h-9 items-center gap-3 rounded-lg bg-[#f0f2f5] px-3 focus-within:ring-2 focus-within:ring-[#00a884]/30">
                    <svg class="h-4 w-4 shrink-0 text-[#54656f]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z" />
                    </svg>
                    <input type="search"
                           data-chat-search
                           placeholder="Cari atau mulai percakapan baru"
                           autocomplete="off"
                           class="min-w-0 flex-1 border-0 bg-transparent p-0 text-[13px] text-[#3b4a54] outline-none placeholder:text-[#667781] focus:ring-0">
                </label>
            </div>

            <div class="flex shrink-0 gap-2 border-b border-[#e9edef] px-3 py-2">
                <button type="button"
                        data-chat-filter="all"
                        class="rounded-full bg-[#e7fce3] px-3 py-1.5 text-[11px] font-bold text-[#008069]"
                        aria-pressed="true">
                    Semua
                </button>
                <button type="button"
                        data-chat-filter="unread"
                        class="rounded-full bg-[#f0f2f5] px-3 py-1.5 text-[11px] font-bold text-[#54656f] transition hover:bg-[#e9edef]"
                        aria-pressed="false">
                    Belum dibaca
                </button>
            </div>

            <div class="min-h-0 flex-1 overflow-y-auto custom-scroll" data-conversation-list>
                @forelse($conversations as $item)
                    @php $isActive = $hasActiveConversation && $activeConversation->id === $item->id; @endphp
                    <a href="{{ route('chat.show', $item->id) }}"
                       data-conversation-item
                       data-search="{{ \Illuminate\Support\Str::lower($item->other_name . ' ' . ($item->last_message ?? '')) }}"
                       data-unread="{{ $item->unread > 0 ? '1' : '0' }}"
                       class="flex min-h-[72px] items-center gap-3 border-b border-[#f0f2f5] px-3 py-2.5 transition sm:px-4 {{ $isActive ? 'bg-[#f0f2f5]' : 'hover:bg-[#f5f6f6]' }}">
                        <div class="relative h-12 w-12 shrink-0">
                            @if(!empty($item->other_photo))
                                <img src="{{ \App\Support\Media::url($item->other_photo) }}" alt="{{ $item->other_name }}" class="h-12 w-12 rounded-full object-cover">
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded-full text-sm font-bold text-white {{ $item->other_role === 'lecturer' ? 'bg-[#F68B1E]' : ($item->other_role === 'seller' ? 'bg-[#005691]' : 'bg-[#00a884]') }}">
                                    {{ strtoupper(substr($item->other_name, 0, 1)) }}
                                </div>
                            @endif
                            @if($item->unread > 0)
                                <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full border-2 border-white bg-[#25d366] px-1 text-[10px] font-bold text-white">
                                    {{ $item->unread > 99 ? '99+' : $item->unread }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline justify-between gap-3">
                                <p class="truncate text-[14px] font-semibold text-[#111b21]">{{ $item->other_name }}</p>
                                <span class="shrink-0 text-[10px] {{ $item->unread > 0 ? 'font-bold text-[#25d366]' : 'text-[#667781]' }}">
                                    @if(\Carbon\Carbon::parse($item->last_at)->isToday())
                                        {{ \Carbon\Carbon::parse($item->last_at)->format('H:i') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($item->last_at)->format('d/m/y') }}
                                    @endif
                                </span>
                            </div>
                            <div class="mt-1 flex items-center justify-between gap-2">
                                <p class="truncate text-xs {{ $item->unread > 0 ? 'font-semibold text-[#111b21]' : 'text-[#667781]' }}">
                                    {{ $item->last_message ?? 'Belum ada pesan' }}
                                </p>
                                <span class="shrink-0 rounded bg-[#f0f2f5] px-1.5 py-0.5 text-[8px] font-bold uppercase tracking-wide text-[#667781]">
                                    {{ $roleLabel($item->other_role) }}
                                </span>
                            </div>
                            @if($item->order_id)
                                <p class="mt-1 truncate text-[9px] font-bold uppercase tracking-wider text-[#F68B1E]">Order #{{ $item->order_id }}</p>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="flex h-full flex-col items-center justify-center px-8 text-center">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-[#f0f2f5] text-[#8696a0]">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-[#41525d]">Belum ada percakapan</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#667781]">Mulai chat baru untuk terhubung dengan penjual, pembeli, atau dosen.</p>
                    </div>
                @endforelse

                <div data-search-empty class="hidden px-8 py-16 text-center">
                    <p class="text-sm font-semibold text-[#41525d]">Percakapan tidak ditemukan</p>
                    <p class="mt-1 text-xs text-[#667781]">Coba kata kunci lain atau ubah filter.</p>
                </div>
            </div>

            <div class="shrink-0 border-t border-[#e9edef] bg-[#f0f2f5] px-4 py-2 text-center text-[9px] font-medium uppercase tracking-wider text-[#667781]">
                Pesan tersimpan di akun Binusian Market
            </div>
        </aside>

        <section class="{{ $hasActiveConversation ? 'flex' : 'hidden lg:flex' }} min-w-0 flex-1 flex-col">
            @if($hasActiveConversation)
                <header class="flex h-[60px] shrink-0 items-center justify-between border-b border-[#d1d7db] bg-[#f0f2f5] px-3 sm:px-5">
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <a href="{{ route('chat.index') }}"
                           class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#54656f] hover:bg-[#d9dbdd] lg:hidden"
                           aria-label="Kembali ke daftar chat">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                            </svg>
                        </a>

                        <div class="h-10 w-10 shrink-0">
                            @if(!empty($activeOther->profile_photo))
                                <img src="{{ \App\Support\Media::url($activeOther->profile_photo) }}" alt="{{ $activeOther->name }}" class="h-10 w-10 rounded-full object-cover">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-full text-sm font-bold text-white {{ ($activeOther->role ?? null) === 'lecturer' ? 'bg-[#F68B1E]' : (($activeOther->role ?? null) === 'seller' ? 'bg-[#005691]' : 'bg-[#00a884]') }}">
                                    {{ strtoupper(substr($activeOther->name ?? '?', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#111b21]">{{ $activeOther->name ?? 'Pengguna' }}</p>
                            <p class="truncate text-[10px] text-[#667781]">
                                {{ $roleLabel($activeOther->role ?? null) }}
                                @if($activeConversation->order_id)
                                    <span class="mx-1">&middot;</span> Order #{{ $activeConversation->order_id }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden items-center gap-1.5 rounded-full border border-gray-200 bg-white px-2.5 py-1.5 sm:flex"
                             data-chat-realtime
                             data-state="connecting"
                             title="Status koneksi real-time">
                            <span data-chat-realtime-dot class="h-2 w-2 rounded-full bg-[#F68B1E]"></span>
                            <span data-chat-realtime-label class="text-[9px] font-bold uppercase tracking-wider text-[#667781]">Menghubungkan</span>
                        </div>

                        @if($order)
                            <div class="hidden text-right sm:block">
                                <p class="text-[9px] font-bold uppercase tracking-wider text-[#667781]">Total pesanan</p>
                                <p class="text-xs font-bold text-[#111b21]">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</p>
                            </div>
                        @endif
                    </div>
                </header>

                <div id="chat-messages" class="wa-chat-background min-h-0 flex-1 overflow-y-auto overscroll-contain px-3 py-4 custom-scroll sm:px-6 sm:py-6">
                    <div class="mx-auto flex max-w-4xl flex-col gap-1">
                        @php $lastDate = null; @endphp
                        @foreach($messages as $message)
                            @php
                                $mine = $message->sender_id === $currentUserId;
                                $messageDate = $message->created_at->toDateString();
                            @endphp

                            @if($lastDate !== $messageDate)
                                @php $lastDate = $messageDate; @endphp
                                <div data-date-divider="{{ $messageDate }}" class="my-3 flex justify-center">
                                    <span class="rounded-md bg-white/95 px-3 py-1 text-[10px] font-semibold uppercase tracking-wide text-[#54656f] shadow-sm">
                                        {{ $message->created_at->isToday() ? 'Hari ini' : $message->created_at->format('d/m/Y') }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $message->id }}">
                                <div class="max-w-[88%] rounded-lg px-3 py-2 shadow-sm sm:max-w-[72%] {{ $mine ? 'rounded-tr-none bg-[#d9fdd3] text-[#111b21]' : 'rounded-tl-none bg-white text-[#111b21]' }}">
                                    <p class="whitespace-pre-line break-words text-[13.5px] leading-[1.45]">{{ $message->body }}</p>
                                    <div class="mt-1 flex items-center justify-end gap-1 text-[9px] text-[#667781]">
                                        <span>{{ $message->created_at->format('H:i') }}</span>
                                        @if($mine)
                                            <span data-message-status="{{ $message->id }}" aria-label="{{ $message->read_at ? 'Sudah dibaca' : 'Terkirim' }}" class="{{ $message->read_at ? 'text-[#53bdeb]' : 'text-[#667781]' }}">
                                                {{ $message->read_at ? '✓✓' : '✓' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div data-chat-empty class="{{ $messages->isEmpty() ? 'flex' : 'hidden' }} min-h-[260px] flex-1 flex-col items-center justify-center px-8 text-center">
                            <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full border border-white/60 bg-white/80 text-[#8696a0] shadow-sm">
                                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-13v5m0 3h.01" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-[#41525d]">Belum ada pesan</p>
                            <p class="mt-1 max-w-xs text-xs leading-relaxed text-[#667781]">Sapa {{ $activeOther->name ?? 'pengguna ini' }} untuk memulai percakapan.</p>
                        </div>
                    </div>
                </div>

                <form id="chat-form"
                      method="POST"
                      action="{{ route('chat.store', $activeConversation->id) }}"
                      class="shrink-0 bg-[#f0f2f5] px-3 py-2.5 sm:px-5 sm:py-3">
                    @csrf
                    <div class="mx-auto flex max-w-4xl items-end gap-2">
                        <label for="chat-input" class="sr-only">Tulis pesan</label>
                        <div class="min-w-0 flex-1 rounded-lg bg-white px-3 py-2 shadow-sm focus-within:ring-2 focus-within:ring-[#00a884]/25">
                            <textarea id="chat-input"
                                      name="body"
                                      rows="1"
                                      maxlength="2000"
                                      required
                                      placeholder="Ketik pesan"
                                      class="block max-h-32 min-h-[24px] w-full resize-none overflow-y-auto border-0 bg-transparent p-0 text-[13.5px] leading-6 text-[#111b21] outline-none placeholder:text-[#8696a0] focus:ring-0"></textarea>
                        </div>
                        <button type="submit"
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#00a884] text-white shadow-sm transition hover:bg-[#008f72] focus:outline-none focus:ring-2 focus:ring-[#00a884]/40 focus:ring-offset-2"
                                aria-label="Kirim pesan">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3.4 20.4 21.8 12 3.4 3.6l.1 6.6L15 12 3.5 13.8l.1 6.6Z" />
                            </svg>
                        </button>
                    </div>
                </form>
            @else
                <div class="wa-chat-background flex min-h-0 flex-1 flex-col items-center justify-center px-10 text-center">
                    <div class="mb-7 flex h-28 w-28 items-center justify-center rounded-full bg-white/70 text-[#00a884] shadow-sm">
                        <svg class="h-16 w-16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.5 3.5A2.5 2.5 0 0 1 22 6v9a2.5 2.5 0 0 1-2.5 2.5H8.7l-4.9 4.1A1 1 0 0 1 2.2 20.8V6A2.5 2.5 0 0 1 4.7 3.5h14.8Zm-8 3.2a.9.9 0 0 0-.9.9v2.5H8.1a.9.9 0 0 0 0 1.8h2.5v2.5a.9.9 0 0 0 1.8 0v-2.5h2.5a.9.9 0 0 0 0-1.8h-2.5V7.6a.9.9 0 0 0-.9-.9Z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl font-light text-[#41525d]">Binusian Market Web</h1>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-[#667781]">
                        Pilih percakapan di samping untuk melihat pesan, membalas pembeli, atau berdiskusi dengan dosen.
                    </p>
                    <div class="mt-8 flex items-center gap-2 text-[11px] text-[#8696a0]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75M5.25 10.5h13.5v9.75H5.25V10.5Z" />
                        </svg>
                        Percakapan hanya dapat diakses oleh akun yang terlibat.
                    </div>
                </div>
            @endif
        </section>
    </div>

    <div x-show="newChatOpen"
         x-cloak
         class="fixed inset-0 z-[80] flex items-center justify-center bg-black/45 p-4 backdrop-blur-[2px]"
         @click.self="newChatOpen = false">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
             role="dialog"
             aria-modal="true"
             aria-labelledby="new-chat-title">
            <div class="flex items-center justify-between bg-[#008069] px-5 py-4 text-white">
                <div>
                    <h2 id="new-chat-title" class="font-semibold">Percakapan baru</h2>
                    <p class="mt-0.5 text-[11px] text-white/75">Pilih kontak yang ingin dihubungi</p>
                </div>
                <button type="button"
                        @click="newChatOpen = false"
                        class="flex h-9 w-9 items-center justify-center rounded-full transition hover:bg-white/15"
                        aria-label="Tutup">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="max-h-[60vh] overflow-y-auto py-2 custom-scroll">
                @if(auth()->user()->role === 'seller')
                    <a href="{{ route('discussion.index') }}"
                       class="mx-3 mb-2 flex items-center gap-3 rounded-xl bg-[#fff7ed] px-3 py-3 transition hover:bg-[#ffedd5]">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F68B1E] text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-[#111b21]">Ruang Diskusi UMKM</span>
                            <span class="block text-[11px] text-[#667781]">Forum bersama penjual lain</span>
                        </span>
                    </a>
                @endif

                @forelse($contacts as $contact)
                    <a href="{{ route('chat.start', $contact->custom_id) }}"
                       class="flex items-center gap-3 px-4 py-3 transition hover:bg-[#f5f6f6]">
                        <span class="h-11 w-11 shrink-0">
                            @if(!empty($contact->profile_photo))
                                <img src="{{ \App\Support\Media::url($contact->profile_photo) }}" alt="{{ $contact->name }}" class="h-11 w-11 rounded-full object-cover">
                            @else
                                <span class="flex h-11 w-11 items-center justify-center rounded-full text-sm font-bold text-white {{ $contact->role === 'lecturer' ? 'bg-[#F68B1E]' : ($contact->role === 'seller' ? 'bg-[#005691]' : 'bg-[#00a884]') }}">
                                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                                </span>
                            @endif
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold text-[#111b21]">{{ $contact->name }}</span>
                            <span class="block text-[11px] text-[#667781]">{{ $roleLabel($contact->role) }}</span>
                        </span>
                    </a>
                @empty
                    <div class="px-8 py-12 text-center">
                        <p class="text-sm font-semibold text-[#41525d]">Belum ada kontak</p>
                        <p class="mt-1 text-xs text-[#667781]">Kontak akan muncul setelah ada transaksi atau pelatihan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const shell = document.getElementById('chat-shell');
        if (!shell) return;

        const search = shell.querySelector('[data-chat-search]');
        const filterButtons = Array.from(shell.querySelectorAll('[data-chat-filter]'));
        const items = Array.from(shell.querySelectorAll('[data-conversation-item]'));
        const noSearchResults = shell.querySelector('[data-search-empty]');
        let activeFilter = 'all';

        function applyConversationFilters() {
            const term = (search?.value || '').trim().toLocaleLowerCase('id-ID');
            let visible = 0;

            items.forEach((item) => {
                const matchesSearch = !term || (item.dataset.search || '').includes(term);
                const matchesTab = activeFilter === 'all' || item.dataset.unread === '1';
                const show = matchesSearch && matchesTab;

                item.hidden = !show;
                if (show) visible += 1;
            });

            if (noSearchResults) {
                noSearchResults.classList.toggle('hidden', visible > 0 || items.length === 0);
            }
        }

        search?.addEventListener('input', applyConversationFilters);

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                activeFilter = button.dataset.chatFilter || 'all';

                filterButtons.forEach((candidate) => {
                    const selected = candidate === button;
                    candidate.setAttribute('aria-pressed', selected ? 'true' : 'false');
                    candidate.classList.toggle('bg-[#e7fce3]', selected);
                    candidate.classList.toggle('text-[#008069]', selected);
                    candidate.classList.toggle('bg-[#f0f2f5]', !selected);
                    candidate.classList.toggle('text-[#54656f]', !selected);
                });

                applyConversationFilters();
            });
        });

        const list = document.getElementById('chat-messages');
        const form = document.getElementById('chat-form');
        const input = document.getElementById('chat-input');

        if (!list || !form || !input) return;

        const fetchUrl = @json(route('chat.fetch', $activeConversation?->id ?? 0));
        const storeUrl = @json(route('chat.store', $activeConversation?->id ?? 0));
        const conversationId = Number(@json($activeConversation?->id ?? 0));
        const currentUserId = @json($currentUserId);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const messageContainer = list.firstElementChild;
        const realtimeStatus = document.querySelector('[data-chat-realtime]');
        const realtimeDot = document.querySelector('[data-chat-realtime-dot]');
        const realtimeLabel = document.querySelector('[data-chat-realtime-label]');
        let lastId = Number(@json($messages->last()?->id ?? 0));
        let realtimeConnected = false;

        function setRealtimeState(state) {
            realtimeConnected = state === 'connected';

            const labels = {
                connected: 'Realtime aktif',
                connecting: 'Menghubungkan',
                fallback: 'Mode polling',
            };

            if (realtimeStatus) realtimeStatus.dataset.state = state;
            if (realtimeDot) realtimeDot.style.backgroundColor = realtimeConnected ? '#25d366' : '#F68B1E';
            if (realtimeLabel) realtimeLabel.textContent = labels[state] || labels.fallback;
        }

        function scrollToBottom(behavior = 'auto') {
            list.scrollTo({ top: list.scrollHeight, behavior });
        }

        function isNearBottom() {
            return list.scrollHeight - list.scrollTop - list.clientHeight < 140;
        }

        function resizeInput() {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 128) + 'px';
        }

        function formatDateKey(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function dateLabel(date) {
            const today = new Date();
            if (formatDateKey(date) === formatDateKey(today)) return 'Hari ini';

            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            });
        }

        function ensureDateDivider(message) {
            const date = message.created_at ? new Date(message.created_at) : new Date();
            const key = formatDateKey(date);

            if (messageContainer.querySelector(`[data-date-divider="${key}"]`)) return;

            const divider = document.createElement('div');
            divider.dataset.dateDivider = key;
            divider.className = 'my-3 flex justify-center';

            const label = document.createElement('span');
            label.className = 'rounded-md bg-white/95 px-3 py-1 text-[10px] font-semibold uppercase tracking-wide text-[#54656f] shadow-sm';
            label.textContent = dateLabel(date);

            divider.appendChild(label);
            messageContainer.insertBefore(divider, messageContainer.querySelector('[data-chat-empty]'));
        }

        function buildBubble(message) {
            ensureDateDivider(message);

            const row = document.createElement('div');
            row.className = 'flex ' + (message.is_mine ? 'justify-end' : 'justify-start');
            row.dataset.messageId = message.id;

            const bubble = document.createElement('div');
            bubble.className = 'max-w-[88%] rounded-lg px-3 py-2 shadow-sm sm:max-w-[72%] '
                + (message.is_mine
                    ? 'rounded-tr-none bg-[#d9fdd3] text-[#111b21]'
                    : 'rounded-tl-none bg-white text-[#111b21]');

            const text = document.createElement('p');
            text.className = 'whitespace-pre-line break-words text-[13.5px] leading-[1.45]';
            text.textContent = message.body;

            const meta = document.createElement('div');
            meta.className = 'mt-1 flex items-center justify-end gap-1 text-[9px] text-[#667781]';

            const time = document.createElement('span');
            time.textContent = message.time;
            meta.appendChild(time);

            if (message.is_mine) {
                const status = document.createElement('span');
                status.dataset.messageStatus = message.id;
                status.className = message.is_read ? 'text-[#53bdeb]' : 'text-[#667781]';
                status.textContent = message.is_read ? '✓✓' : '✓';
                status.setAttribute('aria-label', message.is_read ? 'Sudah dibaca' : 'Terkirim');
                meta.appendChild(status);
            }

            bubble.appendChild(text);
            bubble.appendChild(meta);
            row.appendChild(bubble);

            return row;
        }

        function append(message, shouldScroll = true) {
            if (messageContainer.querySelector(`[data-message-id="${Number(message.id)}"]`)) {
                lastId = Math.max(lastId, Number(message.id));
                return;
            }

            const emptyState = messageContainer.querySelector('[data-chat-empty]');
            if (emptyState) emptyState.classList.add('hidden');

            messageContainer.appendChild(buildBubble(message));
            lastId = Math.max(lastId, Number(message.id));

            if (shouldScroll) scrollToBottom('smooth');
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const body = input.value.trim();
            if (!body) return;

            input.value = '';
            resizeInput();

            const data = new FormData();
            data.append('_token', csrfToken);
            data.append('body', body);

            try {
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    body: data,
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    input.value = body;
                    resizeInput();
                    return;
                }

                const payload = await response.json();
                append(payload.message);
            } catch (error) {
                input.value = body;
                resizeInput();
            }
        });

        input.addEventListener('input', resizeInput);
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                form.requestSubmit();
            }
        });

        async function poll() {
            if (document.hidden) return;

            const shouldScroll = isNearBottom();

            try {
                const response = await fetch(fetchUrl + '?after=' + lastId, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) return;

                const payload = await response.json();
                (payload.messages || []).forEach((message, index) => {
                    append(message, shouldScroll && index === payload.messages.length - 1);
                });
            } catch (error) {
                // Polling akan dicoba lagi pada interval berikutnya.
            }
        }

        if (window.Echo && conversationId > 0) {
            setRealtimeState('connecting');

            window.Echo.private(`conversation.${conversationId}`)
                .error(function () {
                    setRealtimeState('fallback');
                })
                .listen('.message.sent', function (payload) {
                    if (!payload?.message) return;

                    const message = payload.message;
                    message.is_mine = String(message.sender_id) === String(currentUserId);

                    append(message, isNearBottom());

                    if (!message.is_mine) {
                        window.setTimeout(poll, 150);
                    }
                });

            const connection = window.Echo.connector?.pusher?.connection;
            connection?.bind('connected', function () {
                setRealtimeState('connected');
            });
            connection?.bind('disconnected', function () {
                setRealtimeState('fallback');
            });
            connection?.bind('unavailable', function () {
                setRealtimeState('fallback');
            });
            connection?.bind('failed', function () {
                setRealtimeState('fallback');
            });

            if (connection?.state === 'connected') {
                setRealtimeState('connected');
            }
        } else {
            setRealtimeState('fallback');
        }

        resizeInput();
        scrollToBottom();

        async function fallbackLoop() {
            if (!realtimeConnected) {
                await poll();
            }

            window.setTimeout(fallbackLoop, realtimeConnected ? 30000 : 5000);
        }

        fallbackLoop();
    })();
</script>
@endpush
