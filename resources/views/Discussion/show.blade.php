@extends('layouts.app')

@section('title', $room->title . ' - Ruang Diskusi UMKM')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <a href="{{ route('discussion.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-[#005691] transition mb-4">
        &larr; Semua Ruang Diskusi
    </a>

    <div class="glass-card rounded-[2.5rem] overflow-hidden flex flex-col h-[75vh]">
        <div class="p-6 border-b border-gray-100 bg-white/70">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl font-black text-gray-800 truncate">{{ $room->title }}</h1>
                        @if($room->category)
                            <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-full bg-blue-50 text-[#005691]">
                                {{ $room->category }}
                            </span>
                        @endif
                    </div>

                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mt-1">
                        {{ $members->count() }} anggota
                        &middot; dibuat oleh {{ $room->creator->name ?? $room->creator_id }}
                        @if($room->last_message_at)
                            &middot; aktivitas terakhir {{ $room->last_message_at->diffForHumans() }}
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <div class="hidden items-center gap-1.5 rounded-full border border-gray-200 bg-white px-2.5 py-1.5 sm:flex"
                         data-discussion-realtime
                         data-state="connecting"
                         title="Status koneksi real-time">
                        <span data-discussion-realtime-dot class="h-2 w-2 rounded-full bg-[#F68B1E]"></span>
                        <span data-discussion-realtime-label class="text-[9px] font-bold uppercase tracking-wider text-gray-500">Menghubungkan</span>
                    </div>

                    @if($isCreator)
                        <form method="POST" action="{{ route('discussion.destroy', $room->id) }}"
                              onsubmit="return confirm('Hapus ruang diskusi ini beserta seluruh pesannya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-500 text-[11px] font-black uppercase tracking-widest rounded-2xl hover:bg-red-100 transition">
                                Hapus
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('discussion.leave', $room->id) }}"
                              onsubmit="return confirm('Keluar dari ruang diskusi ini?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-500 text-[11px] font-black uppercase tracking-widest rounded-2xl hover:bg-gray-200 transition">
                                Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if($room->description)
                <p class="mt-4 text-xs text-gray-600 bg-slate-50 border border-slate-100 rounded-2xl px-4 py-3 whitespace-pre-line">{{ $room->description }}</p>
            @endif

            <div class="flex items-center gap-2 mt-4">
                <div class="flex -space-x-2">
                    @foreach($members->take(8) as $member)
                        <span title="{{ $member->name }}{{ $member->is_creator ? ' (pembuat ruang)' : '' }}"
                              class="w-8 h-8 rounded-xl {{ $member->is_creator ? 'bg-[#F68B1E]' : 'bg-[#005691]' }} text-white text-[11px] font-bold flex items-center justify-center ring-2 ring-white">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </span>
                    @endforeach
                </div>
                @if($members->count() > 8)
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">+{{ $members->count() - 8 }} lainnya</span>
                @endif
            </div>
        </div>

        <div id="discussion-messages" class="flex-grow overflow-y-auto p-6 space-y-4 bg-slate-50/60">
            @forelse($messages as $message)
                @php $mine = $message->sender_id === auth()->user()->custom_id; @endphp
                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $message->id }}">
                    <div class="max-w-[78%]">
                        @unless($mine)
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1 ml-1">
                                {{ $senderNames[$message->sender_id] ?? $message->sender_id }}
                                @if($message->sender_id === $room->creator_id)
                                    <span class="text-[#F68B1E]">(pembuat ruang)</span>
                                @endif
                            </p>
                        @endunless

                        <div class="px-5 py-3 rounded-2xl {{ $mine ? 'bg-[#005691] text-white rounded-br-sm' : 'bg-white text-gray-800 border border-gray-100 rounded-bl-sm' }}">
                            <p class="text-sm whitespace-pre-line break-words">{{ $message->body }}</p>
                            <p class="text-[10px] mt-1 text-right {{ $mine ? 'text-white/60' : 'text-gray-400' }}"
                               title="{{ $message->created_at->format('d M Y H:i') }}">
                                {{ $message->created_at->format('H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="h-full flex items-center justify-center" data-discussion-empty>
                    <p class="text-xs text-gray-400 italic">Belum ada diskusi. Mulai bahas topikmu di sini!</p>
                </div>
            @endforelse
        </div>

        <form id="discussion-form" method="POST" action="{{ route('discussion.message.store', $room->id) }}"
              class="p-4 border-t border-gray-100 bg-white flex items-end gap-3">
            @csrf
            <textarea id="discussion-input" name="body" rows="1" maxlength="2000" required
                      placeholder="Tulis pendapat, pertanyaan, atau pengalamanmu..."
                      class="flex-grow resize-none px-4 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition text-sm"></textarea>
            <button type="submit" class="px-6 py-3 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition">
                Kirim
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const list = document.getElementById('discussion-messages');
        const form = document.getElementById('discussion-form');
        const input = document.getElementById('discussion-input');

        if (!list || !form || !input) return;

        const fetchUrl = @json(route('discussion.fetch', $room->id));
        const storeUrl = @json(route('discussion.message.store', $room->id));
        const roomId = Number(@json($room->id));
        const currentUserId = @json(auth()->user()->custom_id);
        const creatorId = @json($room->creator_id);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const realtimeStatus = document.querySelector('[data-discussion-realtime]');
        const realtimeDot = document.querySelector('[data-discussion-realtime-dot]');
        const realtimeLabel = document.querySelector('[data-discussion-realtime-label]');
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

        function scrollToBottom() {
            list.scrollTop = list.scrollHeight;
        }

        function buildBubble(message) {
            const row = document.createElement('div');
            row.className = 'flex ' + (message.is_mine ? 'justify-end' : 'justify-start');
            row.dataset.messageId = message.id;

            const wrap = document.createElement('div');
            wrap.className = 'max-w-[78%]';

            if (!message.is_mine) {
                const name = document.createElement('p');
                name.className = 'text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1 ml-1';
                name.textContent = message.sender_name + (message.sender_id === creatorId ? ' (pembuat ruang)' : '');
                wrap.appendChild(name);
            }

            const bubble = document.createElement('div');
            bubble.className = 'px-5 py-3 rounded-2xl ' + (message.is_mine
                ? 'bg-[#005691] text-white rounded-br-sm'
                : 'bg-white text-gray-800 border border-gray-100 rounded-bl-sm');

            const text = document.createElement('p');
            text.className = 'text-sm whitespace-pre-line break-words';
            text.textContent = message.body;

            const time = document.createElement('p');
            time.className = 'text-[10px] mt-1 text-right ' + (message.is_mine ? 'text-white/60' : 'text-gray-400');
            time.textContent = message.time;
            time.title = message.date + ' ' + message.time;

            bubble.appendChild(text);
            bubble.appendChild(time);
            wrap.appendChild(bubble);
            row.appendChild(wrap);

            return row;
        }

        function append(message) {
            if (list.querySelector(`[data-message-id="${Number(message.id)}"]`)) {
                lastId = Math.max(lastId, Number(message.id));
                return;
            }

            const emptyState = list.querySelector('[data-discussion-empty]');
            if (emptyState) emptyState.remove();

            list.appendChild(buildBubble(message));
            lastId = Math.max(lastId, Number(message.id));
            scrollToBottom();
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const body = input.value.trim();
            if (!body) return;

            input.value = '';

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
                    form.submit();
                    return;
                }

                const payload = await response.json();
                append(payload.message);
            } catch (error) {
                form.submit();
            }
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                form.requestSubmit();
            }
        });

        async function poll() {
            try {
                const response = await fetch(fetchUrl + '?after=' + lastId, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) return;

                const payload = await response.json();
                (payload.messages || []).forEach(function (message) {
                    if (Number(message.id) <= lastId) return;
                    append(message);
                });
            } catch (error) {
                // diamkan saja, akan dicoba lagi pada polling berikutnya
            }
        }

        if (window.Echo && roomId > 0) {
            setRealtimeState('connecting');

            window.Echo.private(`discussion.${roomId}`)
                .error(function () {
                    setRealtimeState('fallback');
                })
                .listen('.discussion.message.sent', function (payload) {
                    if (!payload?.message) return;

                    const message = payload.message;
                    message.is_mine = String(message.sender_id) === String(currentUserId);

                    append(message);
                    window.setTimeout(poll, 150);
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
