@extends('layouts.app')

@section('title', 'Pembayaran - Binusian Market')

@section('content')
<div class="container mx-auto max-w-4xl">
    <div class="flex items-center justify-center mb-12 gap-4">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-[#005691] text-white flex items-center justify-center text-xs font-bold shadow-lg">1</span>
            <span class="text-xs font-bold text-[#005691] uppercase">Checkout</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-[#F68B1E] text-white flex items-center justify-center text-xs font-bold shadow-lg animate-bounce">2</span>
            <span class="text-xs font-bold text-gray-800 uppercase">Pembayaran</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2 opacity-40">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">3</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Selesai</span>
        </div>
    </div>

    <div class="mb-8 flex flex-col gap-3 rounded-2xl border border-orange-100 bg-orange-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F68B1E] text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </span>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-[#F68B1E]">Status Pembayaran</p>
                <p class="mt-0.5 text-sm font-bold text-gray-800">
                    {{ $order->proof_status === 'rejected' ? 'Bukti sebelumnya belum valid' : 'Belum dibayar' }}
                </p>
            </div>
        </div>
        <a href="{{ route('payment.status', ['id' => $order->order_id]) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#F68B1E]/30 bg-white px-4 py-2 text-[10px] font-black uppercase tracking-wider text-[#F68B1E] transition hover:bg-orange-50">
            Cek Status Pembayaran
        </a>
    </div>

    @if($order->proof_status === 'rejected' && $order->proof_rejection_reason)
        <div class="mb-8 rounded-2xl border border-red-100 bg-red-50 px-5 py-4">
            <p class="text-[10px] font-black uppercase tracking-widest text-red-500">Bukti Perlu Diperbaiki</p>
            <p class="mt-1 text-sm font-semibold text-red-700">{{ $order->proof_rejection_reason }}</p>
            <p class="mt-1 text-xs text-red-500">Silakan unggah bukti pembayaran yang baru.</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

        <div class="flex flex-col gap-6">
            @foreach($payments as $payment)
                <div class="glass-card p-8 rounded-[3rem] text-center border-2 border-[#005691]/10">
                    <h2 class="text-xl font-bold text-gray-800 mb-1">Scan QRIS Penjual</h2>
                    <p class="text-xs text-gray-500 font-semibold mb-6">{{ $payment->shop_name ?? $payment->seller_name }}</p>

                    <div class="relative inline-block p-4 bg-white rounded-[2rem] shadow-inner mb-6">
                        @if(!empty($payment->qris))
                            <img src="{{ \App\Support\Media::url($payment->qris) }}"
                                 alt="QRIS {{ $payment->seller_name }}"
                                 class="w-64 h-64 object-contain rounded-xl">
                        @else
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode('QRIS-' . $order->order_id . '-' . $payment->seller_id) }}"
                                 alt="QRIS Pembayaran"
                                 class="w-64 h-64 object-contain rounded-xl">
                        @endif

                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-10 h-10 bg-white p-1 rounded-lg shadow-md opacity-20 italic font-black text-[8px] text-[#005691]">
                                BINUSIAN
                            </div>
                        </div>
                    </div>

                    <div class="mb-6 text-left bg-gray-50/60 rounded-2xl p-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Rincian Penjual</p>
                        @foreach($payment->items as $line)
                            <div class="flex justify-between text-xs text-gray-600 py-0.5">
                                <span class="truncate pr-3">{{ $line->Productname }} ({{ $line->quantity }}x)</span>
                                <span class="font-semibold whitespace-nowrap">Rp {{ number_format($line->total_price, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div class="flex justify-between text-xs font-bold text-[#005691] mt-2 pt-2 border-t border-gray-200">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($payment->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest px-4">
                        Scan menggunakan aplikasi m-banking atau e-wallet (GoPay, OVO, Dana, dll)
                    </p>

                    <a href="{{ route('chat.start', $payment->seller_id) }}?order={{ $order->order_id }}"
                       class="mt-4 inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-gray-200 text-[#005691] text-xs font-bold rounded-2xl hover:border-[#005691] transition uppercase tracking-widest">
                        Chat Penjual
                    </a>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col gap-6">
            <div class="glass-card p-8 rounded-[3rem]">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Detail Tagihan</h3>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 font-medium">Order ID</span>
                        <span class="text-gray-800 font-bold">#{{ $order->order_id ?? $order->id }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 font-medium">Penjual</span>
                        <span class="text-gray-800 font-bold text-right">
                            {{ $payments->pluck('seller_name')->filter()->unique()->implode(', ') ?: 'Binusian Store' }}
                        </span>
                    </div>
                    <hr class="border-gray-50">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 font-medium text-sm">Total Pembayaran</span>
                        <span class="text-2xl font-black text-[#005691]">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('payment.finish', $order->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-8">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-3 tracking-widest italic">Upload Bukti Transfer (Screenshot)</label>
                        <label class="relative group block cursor-pointer">
                            <input type="file"
                                   name="payment_proof"
                                   accept="image/jpeg,image/png,image/webp"
                                   required
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <span class="py-4 border-2 border-dashed border-gray-200 rounded-2xl flex flex-col items-center justify-center group-hover:border-[#005691] transition bg-gray-50/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 group-hover:text-[#005691] mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[10px] font-bold text-gray-400">Pilih gambar bukti transfer</span>
                                <span data-payment-proof-name class="mt-1 max-w-full truncate px-4 text-[10px] text-[#005691]">JPG, PNG, atau WEBP maksimal 5MB</span>
                            </span>
                        </label>
                        @error('payment_proof')
                            <p class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="w-full py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-xl shadow-[#005691]/20 flex items-center justify-center gap-3">
                        Kirim Bukti ke Penjual
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="glass-card p-6 rounded-[2rem] bg-[#005691]/5 border-none">
                <h4 class="text-xs font-bold text-[#005691] uppercase mb-2">Tips Cepat:</h4>
                <ul class="text-[10px] text-gray-600 space-y-2 leading-relaxed italic">
                    <li>1. Screenshot atau simpan gambar QRIS di atas.</li>
                    <li>2. Lakukan pembayaran sesuai nominal tepat (sampai digit terakhir).</li>
                    <li>3. Jangan lupa simpan bukti pembayaran untuk verifikasi penjual.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.querySelector('input[name="payment_proof"]');
        const label = document.querySelector('[data-payment-proof-name]');

        input?.addEventListener('change', function () {
            if (!label) return;

            label.textContent = input.files?.[0]?.name
                || 'JPG, PNG, atau WEBP maksimal 5MB';
        });
    });
</script>
@endpush
