@extends('layouts.app')

@section('title', 'Checkout - Binusian Market')

@section('content')
@php
    $stockIssueItems = $cartItems->filter(fn ($item) => (int) $item->Quantity > (int) $item->Stock);
@endphp
<div class="container mx-auto max-w-6xl">
    <div class="flex items-center justify-center mb-12 gap-4">
        <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-[#F68B1E] text-white flex items-center justify-center text-xs font-bold shadow-lg animate-pulse">1</span>
            <span class="text-xs font-bold text-gray-800 uppercase">Checkout</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2 opacity-40">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">2</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Pembayaran</span>
        </div>
        <div class="w-12 h-px bg-gray-300"></div>
        <div class="flex items-center gap-2 opacity-40">
            <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center text-xs font-bold">3</span>
            <span class="text-xs font-bold text-gray-400 uppercase">Selesai</span>
        </div>
    </div>

    <form method="POST" action="{{ route('checkout.process') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            <div class="glass-card p-8 rounded-[3rem]">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-[#005691]/10 text-[#005691] rounded-2xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Detail Pengiriman</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="checkout-name" value="{{ old('nama_lengkap', auth()->user()->name) }}" placeholder="Binusian User" required autocomplete="name"
                            aria-invalid="{{ $errors->has('nama_lengkap') ? 'true' : 'false' }}"
                            @if($errors->has('nama_lengkap')) aria-describedby="checkout-name-error" @endif
                            class="w-full px-5 py-3 bg-gray-50 border rounded-2xl outline-none focus:ring-2 focus:ring-[#005691] transition text-sm {{ $errors->has('nama_lengkap') ? 'border-red-500' : 'border-gray-100' }}">
                        @error('nama_lengkap')
                            <p id="checkout-name-error" class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Nomor WA (Aktif)</label>
                        <input type="text" name="nomor_wa" id="checkout-phone" value="{{ old('nomor_wa', auth()->user()->phoneNumber) }}" placeholder="0812xxxxxxxxxx" required inputmode="numeric" autocomplete="tel"
                            aria-invalid="{{ $errors->has('nomor_wa') ? 'true' : 'false' }}"
                            @if($errors->has('nomor_wa')) aria-describedby="checkout-phone-error" @endif
                            class="w-full px-5 py-3 bg-gray-50 border rounded-2xl outline-none focus:ring-2 focus:ring-[#005691] transition text-sm {{ $errors->has('nomor_wa') ? 'border-red-500' : 'border-gray-100' }}">
                        @error('nomor_wa')
                            <p id="checkout-phone-error" class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-widest">Lokasi Kampus / Alamat</label>
                        <input type="text" name="alamat" id="checkout-address" value="{{ old('alamat') }}" placeholder="Contoh: Kampus BINUS Kemanggisan, Jakarta" required autocomplete="street-address"
                            aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}"
                            @if($errors->has('alamat')) aria-describedby="checkout-address-error" @endif
                            class="w-full px-5 py-3 bg-gray-50 border rounded-2xl outline-none focus:ring-2 focus:ring-[#005691] transition text-sm {{ $errors->has('alamat') ? 'border-red-500' : 'border-gray-100' }}">
                        @error('alamat')
                            <p id="checkout-address-error" class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="glass-card p-8 rounded-[3rem]">
                <h3 class="text-lg font-bold text-gray-800 mb-6">Review Pesanan</h3>
                @if($stockIssueItems->isNotEmpty())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                        <p class="text-xs font-black uppercase tracking-wider text-red-600">Stok Tidak Mencukupi</p>
                        <div class="mt-2 space-y-1">
                            @foreach($stockIssueItems as $item)
                                <p class="text-xs text-red-700">
                                    {{ $item->Productname }}: diminta {{ $item->Quantity }}, tersedia {{ $item->Stock }}.
                                </p>
                            @endforeach
                        </div>
                        <p class="mt-2 text-[10px] text-red-500">
                            Tombol checkout dinonaktifkan karena jumlahnya melebihi stok.
                            <a href="{{ route('cart.index') }}" class="font-bold underline">Kurangi jumlah di keranjang</a>
                            sebelum mencoba lagi.
                        </p>
                    </div>
                @endif
                <div class="space-y-6">
                    @foreach($cartItems as $item)
                    <div class="flex items-center gap-5 pb-6 border-b border-gray-50 last:border-0">
                        <img src="{{ \App\Support\Media::url($item->PictureURL, 'https://via.placeholder.com/100') }}" class="w-20 h-20 object-cover rounded-2xl">
                        <div class="flex-grow">
                            <h4 class="font-bold text-gray-800 text-sm">{{ $item->Productname }}</h4>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $item->ProductCategory }}</p>
                            <p class="text-xs text-gray-500 mt-1 italic">Toko: {{ $item->Shopname }}</p>
                            <p class="mt-1 text-[10px] font-bold {{ $item->Quantity > $item->Stock ? 'text-red-500' : 'text-emerald-600' }}">
                                Stok tersedia: {{ $item->Stock }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-800">{{ $item->Quantity }}x</p>
                            <p class="text-sm font-bold text-[#F68B1E]">Rp {{ number_format($item->Price * $item->Quantity, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="glass-card p-8 rounded-[3rem] sticky top-28">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h2>
                
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal Barang</span>
                        <span class="text-gray-800 font-bold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Biaya Layanan</span>
                        <span class="text-gray-800 font-bold">Rp {{ number_format($serviceFee ?? 2000, 0, ',', '.') }}</span>
                    </div>
                    <hr class="border-gray-50">
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-gray-800 font-bold">Total Tagihan</span>
                        <span class="text-2xl font-black text-[#005691]">Rp {{ number_format($totalPrice + ($serviceFee ?? 2000), 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="p-4 bg-orange-50 rounded-2xl mb-8 flex gap-3">
                    <span class="text-lg">⚠️</span>
                    <p class="text-[9px] text-orange-700 leading-relaxed italic">
                        Pastikan data pengiriman sudah benar. Setelah klik tombol di bawah, kamu akan diarahkan ke halaman pembayaran QRIS penjual.
                    </p>
                </div>

                <button type="submit"
                        @disabled($stockIssueItems->isNotEmpty())
                        class="w-full py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-xl shadow-[#005691]/20 flex items-center justify-center gap-3 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:hover:bg-gray-300">
                    {{ $stockIssueItems->isNotEmpty() ? 'Stok Tidak Mencukupi' : 'Lanjut ke Pembayaran' }}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
