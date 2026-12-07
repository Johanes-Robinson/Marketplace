@extends('layouts.app')

@section('title', 'Status Pembayaran - Binusian Market')

@section('content')
    @php
        $isCompleted = $order->status === 'completed';
        $isPending = $order->status === 'pending';
        $isSubmitted = $order->proof_status === 'submitted';
        $isRejected = $order->proof_status === 'rejected';
        $isWaiting = $isPending && ! $isSubmitted && ! $isRejected;
        $statusLabel = match (true) {
            $isCompleted => 'Pembayaran Selesai',
            $isRejected => 'Bukti Pembayaran Belum Valid',
            $isSubmitted => 'Menunggu Konfirmasi Seller',
            $isPending => 'Menunggu Pembayaran',
            default => 'Pembayaran Gagal',
        };
        $statusDescription = match (true) {
            $isCompleted => 'Seller sudah menerima dan mengonfirmasi bukti pembayaran Anda.',
            $isRejected => 'Bukti pembayaran belum dapat diterima seller. Periksa alasannya lalu unggah ulang.',
            $isSubmitted => 'Bukti sudah diterima sistem dan sedang menunggu keputusan seller.',
            $isPending => 'Pesanan belum dibayar. Lakukan pembayaran lalu unggah bukti transfer.',
            default => 'Status pembayaran perlu diperiksa kembali bersama penjual.',
        };
    @endphp

    <div class="mx-auto w-full max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
        <div class="mb-8 flex items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-gray-500 transition hover:text-[#005691]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Kembali ke Dashboard
            </a>
            <a href="{{ route('payment.status', ['id' => $order->order_id]) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-[10px] font-black uppercase tracking-wider text-[#005691] transition hover:border-[#005691]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 11a8 8 0 1 0-2.34 5.66M20 4v7h-7" />
                </svg>
                Perbarui Status
            </a>
        </div>

        @if(session('status'))
            <div class="mb-6 rounded-2xl border border-green-100 bg-green-50 px-5 py-4 text-sm font-semibold text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <section class="glass-card overflow-hidden rounded-[3rem] bg-white shadow-xl">
            <div class="relative overflow-hidden bg-[#005691] p-8 text-white sm:p-10">
                <div class="absolute -right-12 -top-16 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
                <div class="relative flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.25em] text-white/65">Status Pembayaran</p>
                        <h1 class="mt-2 text-3xl font-black">{{ $statusLabel }}</h1>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-white/80">{{ $statusDescription }}</p>
                    </div>
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-[1.75rem] {{ $isCompleted ? 'bg-green-400/20 text-green-100' : ($isRejected ? 'bg-red-400/20 text-red-100' : 'bg-orange-300/20 text-orange-100') }}">
                        @if($isCompleted)
                            <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        @elseif(! $isRejected)
                            <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        @else
                            <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 4.2 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 4.2a2 2 0 0 0-3.4 0Z" />
                            </svg>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-10">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Order ID</p>
                        <p class="mt-2 break-all text-sm font-black text-gray-800">#{{ $order->order_id }}</p>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5">
                        <p class="text-[9px] font-black uppercase tracking-widest text-gray-400">Tanggal Pesanan</p>
                        <p class="mt-2 text-sm font-bold text-gray-800">
                            {{ $order->ordered_at ? \Carbon\Carbon::parse($order->ordered_at)->format('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="rounded-2xl border border-[#005691]/10 bg-blue-50/70 p-5">
                        <p class="text-[9px] font-black uppercase tracking-widest text-[#005691]/60">Total Pembayaran</p>
                        <p class="mt-2 text-lg font-black text-[#005691]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>

                @if($isRejected && $order->proof_rejection_reason)
                    <div class="mt-6 rounded-2xl border border-red-100 bg-red-50 p-5">
                        <p class="text-[9px] font-black uppercase tracking-widest text-red-500">Alasan Dari Seller</p>
                        <p class="mt-2 text-sm font-semibold leading-relaxed text-red-700">{{ $order->proof_rejection_reason }}</p>
                    </div>
                @endif

                <div class="mt-8 flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $isCompleted ? 'bg-green-500' : 'bg-[#F68B1E]' }} text-white">
                        @if($isCompleted)
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        @else
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                        @endif
                    </span>
                    <div class="h-px flex-1 {{ $isCompleted ? 'bg-green-200' : 'bg-orange-200' }}"></div>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $isCompleted ? 'bg-green-500' : 'bg-gray-200' }} text-white">
                        @if($isCompleted)
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        @else
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                        @endif
                    </span>
                </div>
                <div class="mt-2 flex justify-between text-[9px] font-black uppercase tracking-wider text-gray-400">
                    <span>Pesanan dibuat</span>
                    <span>
                        {{ $isCompleted ? 'Dikonfirmasi seller' : ($isSubmitted ? 'Menunggu seller' : ($isRejected ? 'Perlu upload ulang' : 'Belum dikirim')) }}
                    </span>
                </div>

                <div class="mt-9">
                    <h2 class="text-lg font-black text-gray-800">Rincian Pesanan</h2>
                    <div class="mt-4 overflow-hidden rounded-2xl border border-gray-100">
                        @foreach($payments as $payment)
                            <div class="border-b border-gray-100 bg-gray-50/70 px-5 py-4 last:border-b-0">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-bold text-gray-800">{{ $payment->shop_name ?? $payment->seller_name }}</p>
                                        <p class="mt-0.5 text-[10px] text-gray-400">Penjual: {{ $payment->seller_name }}</p>
                                    </div>
                                    <p class="shrink-0 text-sm font-black text-[#005691]">Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</p>
                                </div>

                                <div class="mt-3 space-y-1.5">
                                    @foreach($payment->items as $line)
                                        <div class="flex justify-between gap-4 text-xs text-gray-600">
                                            <span class="truncate">{{ $line->Productname }} ({{ $line->quantity }}x)</span>
                                            <span class="shrink-0 font-semibold">Rp {{ number_format($line->total_price, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @if($isWaiting || $isRejected)
                        <a href="{{ route('payment.page', ['id' => $order->order_id]) }}"
                           class="flex flex-1 items-center justify-center rounded-2xl bg-[#005691] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#F68B1E]">
                            {{ $isRejected ? 'Upload Ulang Bukti' : 'Lanjut ke Pembayaran' }}
                        </a>
                    @elseif($isSubmitted)
                        <a href="{{ route('payment.status', ['id' => $order->order_id]) }}"
                           class="flex flex-1 items-center justify-center rounded-2xl bg-[#F68B1E] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#e57a10]">
                            Cek Konfirmasi Seller
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}"
                           class="flex flex-1 items-center justify-center rounded-2xl bg-[#005691] px-6 py-4 text-sm font-bold text-white transition hover:bg-[#F68B1E]">
                            Kembali Belanja
                        </a>
                    @endif

                    @foreach($payments as $payment)
                        <a href="{{ route('chat.start', $payment->seller_id) }}?order={{ $order->order_id }}"
                           class="flex flex-1 items-center justify-center rounded-2xl border border-gray-200 bg-white px-6 py-4 text-sm font-bold text-[#005691] transition hover:border-[#005691] hover:bg-blue-50">
                            Chat {{ $payment->seller_name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
