@extends('layouts.base')

@section('title', 'Dashboard - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
        <x-form-feedback />
    </div>

    <nav class="glass-nav sticky top-0 z-50 px-4 py-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <a href="{{ route('customer.dashboard') }}" class="text-2xl font-bold italic tracking-tighter">
                <span class="text-[#005691]">Binusian</span><span class="text-[#F68B1E]">Market</span>
            </a>

            <div class="w-full md:w-1/3 relative" id="search-container">
                <form action="{{ route('customer.dashboard') }}" method="GET">
                    <input type="text" id="search-input" name="search" value="{{ request('search') }}" autocomplete="off"
                        placeholder="Cari produk kreatif..."
                        class="w-full px-6 py-3 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
                </form>
                <div id="search-results" class="absolute left-0 right-0 mt-2 bg-white border border-gray-100 rounded-2xl shadow-xl hidden z-50 overflow-hidden text-sm font-semibold"></div>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative" id="notif-container">
                    <button id="notif-btn" class="p-3 bg-white rounded-2xl border border-gray-100 text-gray-600 hover:text-[#F68B1E] transition relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(auth()->user() && auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                        @endif
                    </button>

                    <div id="notif-dropdown" class="absolute right-0 mt-3 w-80 bg-white border border-gray-100 rounded-2xl shadow-2xl hidden z-50 overflow-hidden">
                        <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                            <h3 class="font-bold text-gray-800 text-sm">Notifikasi</h3>
                            @if(auth()->user() && auth()->user()->unreadNotifications->count() > 0)
                                <form method="POST" action="{{ route('customer.notifications.readAll') }}">
                                    @csrf
                                    <button class="text-[10px] font-bold text-[#005691] uppercase">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-64 overflow-y-auto custom-scroll">
                            @if(isset($notifications) && $notifications->count() > 0)
                                @foreach($notifications as $notification)
                                    <form method="POST" action="{{ route('customer.notifications.read', $notification->id) }}" class="p-4 hover:bg-gray-50 border-b border-gray-50 cursor-pointer transition block">
                                        @csrf
                                        <button class="w-full text-left">
                                            <p class="text-xs font-semibold text-gray-800">{{ $notification->data['title'] ?? 'Info Baru' }}</p>
                                            <p class="text-[10px] text-gray-500 mt-1">{{ $notification->data['message'] ?? $notification->data['body'] ?? '' }}</p>
                                            <p class="text-[8px] text-[#005691] mt-2 uppercase font-bold">{{ $notification->created_at->diffForHumans() }}</p>
                                        </button>
                                    </form>
                                @endforeach
                            @else
                                <div class="p-8 text-center">
                                    <div class="text-3xl mb-2">!</div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Tidak ada notifikasi</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <a href="{{ route('chat.index') }}" class="p-3 bg-white rounded-2xl border border-gray-100 text-gray-600 hover:text-[#005691] transition group relative" title="Pesan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    @if(($chatUnread ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold flex items-center justify-center">{{ $chatUnread }}</span>
                    @endif
                </a>

                <a href="{{ route('cart.index') }}" class="p-3 bg-white rounded-2xl border border-gray-100 text-gray-600 hover:text-[#005691] transition group relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if(($cartCount ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-[#F68B1E] text-white text-[10px] font-bold flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                <div class="h-8 w-px bg-gray-200 mx-1 hidden sm:block"></div>

                <a href="{{ route('customer.profile') }}" class="group flex items-center gap-3 transition">
                    <div class="w-12 h-12 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-[#005691] font-bold text-xl group-hover:border-[#F68B1E] transition">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                </a>
            </div>
        </div>
    </nav>

    <main class="mx-auto w-full max-w-[1440px] px-4 py-8 sm:px-6 sm:py-10 lg:px-10 lg:py-14">
        <section class="mb-16 text-center">
            <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Katalog Kategori</h2>
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-7 gap-4 mt-10">
                @foreach($categories ?? [] as $category)
                    <a href="{{ route('customer.products.category', \Illuminate\Support\Str::slug($category['name'])) }}" class="category-card p-5 rounded-[2rem] flex flex-col items-center">
                        <span class="text-xl font-black text-[#005691] mb-2">{{ $category['icon'] }}</span>
                        <h3 class="text-[10px] font-bold text-gray-700 uppercase tracking-tighter">{{ $category['name'] }}</h3>
                    </a>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Rekomendasi Produk</h2>
                <a href="{{ route('customer.products') }}" class="text-xs font-bold text-[#005691] uppercase tracking-widest hover:text-[#F68B1E]">Lihat semua</a>
            </div>
            @if(isset($products) && $products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <a href="{{ route('customer.products.show', $product->ProductID) }}" class="category-card p-4 rounded-[2rem] bg-white block">
                            <img src="{{ \App\Support\Media::url($product->PictureURL, 'https://via.placeholder.com/300') }}" class="w-full aspect-square object-cover rounded-[1.5rem] mb-4">
                            <h4 class="font-bold text-gray-800 truncate text-sm">{{ $product->Productname }}</h4>
                            <p class="text-[#F68B1E] font-bold mt-1">Rp {{ number_format($product->Price, 0, ',', '.') }}</p>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white/40 border-2 border-dashed border-gray-200 rounded-[3rem] py-20 flex flex-col items-center text-center">
                    <h3 class="text-lg font-bold text-gray-400 uppercase tracking-widest leading-none">Belum Ada Produk</h3>
                    <p class="text-gray-400 text-xs mt-2 italic font-medium">Cek kembali nanti ya, Binusian!</p>
                </div>
            @endif
        </section>
    </main>

    <footer class="mt-20 py-12 border-t border-gray-100 text-center">
        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.3em]">(c) 2026 Binusian Market - Authorized by BINUS University</p>
    </footer>

    <script src="{{ asset('js/Customer_Dashboard.js') }}"></script>

@endsection
