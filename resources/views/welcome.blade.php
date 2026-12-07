@extends('layouts.base')

@section('title', 'Binusian Market - Pemberdayaan Lokal, Inovasi Digital')

@section('body-class', 'bg-binus-gradient min-h-screen text-gray-800')

@section('content')

    <!-- NAVIGATION (Glassmorphism) -->
    <nav class="glass-nav px-8 py-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <!-- Logo -->
            <a href="#" class="text-2xl font-black italic tracking-tight">
                <span class="text-[#005691]">Binusian</span><span class="text-[#F68B1E]">Market</span>
            </a>
            
            <!-- Menu Kanan -->
            <div class="flex items-center gap-8">
                <a href="#about" class="text-xs font-bold uppercase tracking-widest text-gray-500 hover:text-[#005691] transition">About Us</a>
                <a href="{{ route('register') }}" class="px-6 py-3 btn-gradient text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:scale-105 transition transform shadow-lg shadow-blue-100">
                    Register Account
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION (Judul & Video Gede) -->
    <header class="max-w-7xl mx-auto px-8 pt-16 pb-24 text-center">
        <!-- Tagline -->
        <p class="text-[10px] font-black text-[#F68B1E] uppercase tracking-[0.3em] mb-3">Official Platform UMKM Binaan BINUS</p>
        <h1 class="text-4xl md:text-6xl font-black tracking-tight text-gray-900 max-w-3xl mx-auto leading-tight mb-8">
            Pemberdayaan Lokal, <br><span class="text-[#005691]">Inovasi Digital.</span>
        </h1>

        <!-- AREA VIDEO GEDE -->
        <div class="max-w-5xl mx-auto mt-12">
            <div class="glass-card p-4 rounded-[2.5rem] shadow-2xl shadow-slate-300">
                <div class="relative aspect-video w-full rounded-[2rem] overflow-hidden bg-slate-900 shadow-inner group">
                    
                    <!-- Kamu tinggal ganti src video/youtube di bawah ini, bro -->
                    <iframe 
                        class="w-full h-full absolute inset-0" 
                        src="https://www.youtube.com/embed/QICcEn3Gpjk" 
                        title="Binusian Market Video" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                    
                </div>
            </div>
        </div>
    </header>

    <!-- ABOUT US SECTION -->
    <section id="about" class="max-w-7xl mx-auto px-8 py-20 border-t border-gray-200/60">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-center">
            
            <!-- Judul Section -->
            <div class="lg:col-span-1">
                <p class="text-[10px] font-black text-[#005691] uppercase tracking-[0.2em] mb-2">Siapa Kami?</p>
                <h2 class="text-3xl font-black text-gray-800 tracking-tight">Mengenal <br>Binusian Market</h2>
            </div>
            
            <!-- Konten Deskripsi -->
            <div class="lg:col-span-2 space-y-6 text-gray-600 text-sm leading-relaxed">
                <p>
                    <strong class="text-gray-800">Binusian Market</strong> merupakan platform ekosistem digital resmi yang diotorisasi oleh BINUS University. Wadah ini dirancang khusus untuk memfasilitasi, melatih, dan memasarkan produk-produk unggulan dari <strong class="text-[#F68B1E]">UMKM Binaan BINUS</strong> agar mampu bersaing di pasar digital nasional.
                </p>
                <p>
                    Melalui integrasi program pelatihan intensif bersama para dosen pakar dan sistem verifikasi toko yang ketat, kami memastikan setiap produk kuliner, kriya, fesyen, hingga jasa yang dipublikasikan di platform ini memiliki kualitas terbaik dan berdampak nyata bagi pertumbuhan ekonomi masyarakat.
                </p>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white/40 border-t border-gray-200 py-8 text-center">
        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em]">
            &copy; 2026 Binusian Market • Authorized by BINUS University
        </p>
    </footer>


@endsection
