@php
    $dashboardRoute = match (auth()->user()->role) {
        'seller' => 'seller.dashboard',
        'lecturer' => 'lecturer.dashboard',
        default => 'customer.dashboard',
    };
@endphp

<nav class="glass-nav sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route($dashboardRoute) }}" class="text-xl font-black italic tracking-tight">
                <span class="text-[#005691]">Binusian</span><span class="text-[#F68B1E]">Market</span>
            </a>

            <div class="relative" x-data="{ open: false }">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-3 text-sm font-bold text-gray-700 hover:text-[#005691] transition">
                    <span class="hidden sm:block">{{ auth()->user()->name }}</span>
                    <span class="w-10 h-10 rounded-2xl bg-[#005691] text-white flex items-center justify-center font-bold shadow-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </button>

                <div x-show="open" x-cloak @click.outside="open = false"
                     class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-50">
                    <a href="{{ route($dashboardRoute) }}" class="block px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Dashboard
                    </a>
                    @if(auth()->user()->role === 'seller')
                        <a href="{{ route('discussion.index') }}" class="block px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Ruang Diskusi UMKM
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="block px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-5 py-3 text-sm font-semibold text-red-500 hover:bg-red-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
