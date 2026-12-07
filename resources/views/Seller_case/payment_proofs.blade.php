@extends('layouts.app')

@section('title', 'Bukti Transfer - Binusian Market')

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('seller.dashboard') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-bold text-gray-500 transition hover:text-[#005691]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[#F68B1E]">Pembayaran Masuk</p>
                <h1 class="mt-2 text-3xl font-black text-gray-800">Bukti Transfer Customer</h1>
                <p class="mt-2 text-sm text-gray-500">Periksa bukti pembayaran yang diunggah customer untuk pesanan toko Anda.</p>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4">
                <p class="text-[9px] font-black uppercase tracking-widest text-emerald-600">Total Pembayaran Masuk</p>
                <p class="mt-1 text-2xl font-black text-emerald-700">{{ $orders->count() }} pesanan</p>
            </div>
        </div>

        <div class="space-y-5">
            @forelse($orders as $order)
                <article class="glass-card overflow-hidden rounded-[2rem] bg-white shadow-lg">
                    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr]">
                        <a href="{{ $order->proof_url }}"
                           target="_blank"
                           rel="noopener"
                           class="group relative flex min-h-[220px] items-center justify-center overflow-hidden bg-gray-100">
                            <img src="{{ $order->proof_url }}"
                                 alt="Bukti transfer pesanan {{ $order->order_id }}"
                                 class="h-full max-h-[320px] w-full object-contain transition duration-300 group-hover:scale-[1.02]">
                            <span class="absolute bottom-3 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-gray-900/80 px-4 py-2 text-[9px] font-black uppercase tracking-wider text-white opacity-0 transition group-hover:opacity-100">
                                Buka Gambar Penuh
                            </span>
                        </a>

                        <div class="p-6 sm:p-8">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-lg font-black text-gray-800">#{{ $order->order_id }}</h2>
                                        <span class="rounded-full border px-3 py-1 text-[9px] font-black uppercase tracking-wider
                                            {{ $order->proof_status === 'approved' ? 'border-green-100 bg-green-50 text-green-600' : '' }}
                                            {{ $order->proof_status === 'rejected' ? 'border-red-100 bg-red-50 text-red-500' : '' }}
                                            {{ $order->proof_status === 'submitted' ? 'border-orange-100 bg-orange-50 text-[#F68B1E]' : '' }}">
                                            {{ $order->proof_status === 'approved' ? 'Sudah Dibayar' : ($order->proof_status === 'rejected' ? 'Belum Valid' : 'Menunggu Keputusan') }}
                                        </span>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-400">
                                        Bukti diunggah
                                        {{ $order->uploaded_at ? \Carbon\Carbon::parse($order->uploaded_at)->format('d M Y, H:i') : '-' }}
                                    </p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Total Masuk</p>
                                    <p class="mt-1 text-2xl font-black text-[#005691]">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-4">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Customer</p>
                                    <p class="mt-1 text-sm font-bold text-gray-800">{{ $order->buyer_name }}</p>
                                    <p class="mt-0.5 text-xs text-gray-500">{{ $order->buyer_phone ?: 'Nomor belum tersedia' }}</p>
                                    <p class="mt-1 text-[10px] text-gray-400">Buyer ID: {{ $order->buyer_id }}</p>
                                </div>
                                <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-4">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Rincian Produk</p>
                                    <div class="mt-2 space-y-1.5">
                                        @foreach($order->items as $item)
                                            <div class="flex justify-between gap-3 text-xs text-gray-600">
                                                <span class="truncate">{{ $item->Productname }} ({{ $item->quantity }}x)</span>
                                                <span class="shrink-0 font-semibold">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if($order->proof_status === 'rejected' && $order->rejection_reason)
                                <div class="mt-5 rounded-2xl border border-red-100 bg-red-50 px-4 py-3">
                                    <p class="text-[9px] font-black uppercase tracking-widest text-red-500">Alasan Penolakan</p>
                                    <p class="mt-1 text-xs leading-relaxed text-red-700">{{ $order->rejection_reason }}</p>
                                    <p class="mt-2 text-[10px] text-red-500/80">Menunggu customer mengunggah ulang bukti.</p>
                                </div>
                            @endif

                            <div class="mt-5 flex flex-wrap gap-3">
                                <a href="{{ $order->proof_url }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-xl bg-[#005691] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#F68B1E]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                    Lihat Bukti Transfer
                                </a>
                                <a href="{{ route('chat.start', $order->buyer_id) }}?order={{ $order->order_id }}"
                                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-xs font-bold text-[#005691] transition hover:border-[#005691] hover:bg-blue-50">
                                    Chat Customer
                                </a>
                            </div>

                            @if($order->proof_status === 'submitted')
                                <div class="mt-5 grid grid-cols-1 gap-3 border-t border-gray-100 pt-5 md:grid-cols-2">
                                    <form method="POST"
                                          action="{{ route('seller.payments.review', ['id' => $order->order_id]) }}"
                                          onsubmit="return confirm('Konfirmasi bahwa pembayaran ini sudah diterima?')">
                                        @csrf
                                        <input type="hidden" name="decision" value="approve">
                                        <button type="submit"
                                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-xs font-black uppercase tracking-wider text-white transition hover:bg-emerald-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                            </svg>
                                            Sudah Dibayar
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('seller.payments.review', ['id' => $order->order_id]) }}"
                                          class="space-y-2">
                                        @csrf
                                        <input type="hidden" name="decision" value="reject">
                                        <input type="text"
                                               name="rejection_reason"
                                               required
                                               maxlength="500"
                                               placeholder="Contoh: nominal tidak sesuai"
                                               class="w-full rounded-xl border border-red-100 bg-red-50/50 px-4 py-2.5 text-xs text-red-700 outline-none placeholder:text-red-300 focus:border-red-300 focus:ring-0">
                                        <button type="submit"
                                                class="w-full rounded-xl border border-red-200 bg-white px-5 py-2.5 text-xs font-black uppercase tracking-wider text-red-500 transition hover:bg-red-50">
                                            Belum Valid
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass-card flex flex-col items-center rounded-[2.5rem] bg-white px-8 py-20 text-center">
                    <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                        <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 7V5h16v2M5 7v12h14V7M9 11h6" />
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-600">Belum ada bukti transfer</h2>
                    <p class="mt-2 max-w-md text-sm leading-relaxed text-gray-400">
                        Bukti pembayaran akan muncul di sini setelah customer mengunggahnya saat menyelesaikan pembayaran.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
