@extends('layouts.app')

@section('title', 'Keranjang Belanja - Binusian Market')

@section('content')
<div class="container mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Keranjang Belanja</h1>
        <p class="text-gray-500 mt-2 font-medium italic">Kelola produk kreatif pilihanmu sebelum checkout.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 flex flex-col gap-4">
            @if(isset($cartItems) && count($cartItems) > 0)
                @foreach($cartItems as $item)
                <div class="glass-card p-6 rounded-[2.5rem] flex flex-col sm:flex-row items-center gap-6 group">
                    <div class="w-24 h-24 sm:w-32 sm:h-32 overflow-hidden rounded-[1.5rem] flex-shrink-0">
                        <img src="{{ \App\Support\Media::url($item->PictureURL, 'https://via.placeholder.com/150') }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>

                    <div class="flex-grow text-center sm:text-left">
                        <p class="text-[10px] font-bold text-[#005691] uppercase tracking-widest mb-1">{{ $item->ProductCategory }}</p>
                        <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $item->Productname }}</h3>
                        <p class="text-xs text-gray-400 mb-3 italic">Toko: {{ $item->Shopname }}</p>
                        <p class="text-[#F68B1E] font-bold">Rp {{ number_format($item->Price, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex flex-col items-center sm:items-end gap-4">
                        <div class="flex items-center bg-gray-100 rounded-xl p-1 border border-gray-200">
                            <form method="POST" action="{{ route('cart.update', $item->CartID) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ max(1, $item->Quantity - 1) }}">
                                <button class="w-8 h-8 flex items-center justify-center hover:text-[#005691] transition text-xl font-bold">-</button>
                            </form>
                            <input type="text" value="{{ $item->Quantity }}" class="w-10 bg-transparent text-center text-sm font-bold outline-none" readonly>
                            <form method="POST" action="{{ route('cart.update', $item->CartID) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $item->Quantity + 1 }}">
                                <button class="w-8 h-8 flex items-center justify-center hover:text-[#005691] transition text-xl font-bold">+</button>
                            </form>
                        </div>
                        <form method="POST" action="{{ route('cart.remove', $item->CartID) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 transition p-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            @else
                <div class="glass-card border-2 border-dashed border-gray-200 rounded-[3rem] py-20 flex flex-col items-center justify-center text-center">
                    <div class="text-5xl mb-4">🛒</div>
                    <h3 class="text-xl font-bold text-gray-400 uppercase tracking-widest leading-none">Keranjang Masih Kosong</h3>
                    <p class="text-gray-400 text-xs mt-3 italic">Belum ada produk yang kamu tambahkan nih.</p>
                    <a href="{{ route('dashboard') }}" class="mt-8 px-8 py-3 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-lg">Mulai Belanja</a>
                </div>
            @endif
        </div>

        <div class="lg:col-span-1">
            <div class="glass-card p-8 rounded-[3rem] sticky top-28">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Belanja</h2>
                
                <div class="flex flex-col gap-4 text-sm font-medium">
                    <div class="flex justify-between text-gray-500">
                        <span>Total Harga ({{ count($cartItems ?? []) }} barang)</span>
                        <span>Rp {{ number_format($totalPrice ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Diskon Binusian</span>
                        <span class="text-green-500">- Rp 0</span>
                    </div>
                    <hr class="my-2 border-gray-100">
                    <div class="flex justify-between text-lg font-bold text-gray-800">
                        <span>Total Bayar</span>
                        <span class="text-[#005691]">Rp {{ number_format($totalPrice ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="w-full mt-8 py-4 bg-[#005691] text-white font-bold rounded-2xl hover:bg-[#F68B1E] transition shadow-xl shadow-[#005691]/20 flex items-center justify-center gap-2">
                    Checkout Sekarang
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>

                <p class="text-[10px] text-gray-400 text-center mt-6 font-bold uppercase tracking-wider">
                    💳 Pembayaran Aman via QRIS
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
