
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-8 py-10">
    
    <!-- Header & Progress -->
    <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">Wadah <span class="text-[#005691]">Pelatihan</span></h1>
            <p class="text-gray-500 mt-2 font-medium italic">Selesaikan 10 modul dan hadiri sesi yang telah ditutup dosen untuk mendapatkan status Certified Seller.</p>
        </div>
        
        <!-- Progress Tracker -->
        <div class="w-full md:w-80">
            <div class="flex justify-between mb-2">
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Progres</span>
                <span class="text-sm font-black text-[#005691]">{{ $progress }}%</span>
            </div>
            <div class="h-3 w-full bg-gray-200 rounded-full overflow-hidden shadow-inner">
                <div class="h-full bg-gradient-to-r from-[#005691] to-[#F68B1E] transition-all duration-1000" style="width: {{ $progress }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        
        <!-- Menu Samping (Sertifikasi) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-card p-6 rounded-[2rem] border-2 {{ $progress >= 100 ? 'border-green-400 shadow-green-100' : 'border-gray-100' }} shadow-xl">
                <div class="w-12 h-12 mb-4 bg-gray-50 rounded-2xl flex items-center justify-center text-2xl">
                    {{ $progress >= 100 ? '🎓' : '🔒' }}
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Sertifikasi Binus</h3>
                <p class="text-xs text-gray-500 leading-relaxed mb-6 italic">
                    @if($progress < 100)
                        Capai progres 100% untuk membuka akses pembuatan toko.
                    @elseif($certificateAvailable)
                        Selamat! Pelatihan selesai dan sertifikatmu sudah tersedia.
                    @else
                        Pelatihan selesai. Sertifikat sedang disiapkan oleh dosen.
                    @endif
                </p>
                
                @if($progress >= 100 && $certificateAvailable)
                    <a href="{{ route('seller.certificate.download', auth()->user()->custom_id) }}" class="block w-full py-3 bg-green-500 text-white text-center text-xs font-bold rounded-xl hover:bg-green-600 transition shadow-lg shadow-green-200 uppercase tracking-widest">
                        Download PDF
                    </a>
                @elseif($progress >= 100)
                    <div class="block w-full py-3 bg-green-50 text-green-600 text-center text-xs font-bold rounded-xl border border-green-100 uppercase tracking-widest">
                        Certified
                    </div>
                @else
                    <button class="w-full py-3 bg-gray-100 text-gray-400 text-xs font-bold rounded-xl cursor-not-allowed uppercase tracking-widest">
                        Terkunci
                    </button>
                @endif
            </div>
        </div>

        <!-- List Pelatihan -->
        <div class="lg:col-span-3">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                Pelatihan Tersedia 
                <span class="px-2 py-1 bg-blue-100 text-[#005691] text-[10px] rounded-lg">{{ count($trainings) }}</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($trainings as $item)
                    <div class="glass-card p-6 rounded-[2.5rem] hover:shadow-2xl hover:-translate-y-1 transition duration-300 group border border-white">
                        <div class="flex justify-between items-start mb-4">
                            <span class="px-3 py-1 bg-[#F68B1E]/10 text-[#F68B1E] text-[9px] font-bold rounded-full uppercase">Bobot 10%</span>
                            <div class="text-right">
                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Modul #{{ $item['id'] }}</span>
                                <span class="mt-1 block rounded-full px-2 py-1 text-[8px] font-black uppercase tracking-wider {{ $item['session_status'] === 'closed' ? 'bg-gray-100 text-gray-500' : 'bg-blue-50 text-[#005691]' }}">
                                    {{ $item['session_status'] === 'closed' ? 'Sesi ditutup' : 'Sesi dibuka' }}
                                </span>
                            </div>
                        </div>
                        
                        <a href="{{ route('seller.training.show', $item['id']) }}" class="block">
                            <h3 class="text-lg font-bold text-gray-800 group-hover:text-[#005691] transition mb-4">{{ $item['nama'] }}</h3>
                        </a>
                        
                        <!-- Info Detail -->
                        <div class="space-y-3 mb-8">
                            <div class="flex items-center gap-3">
                                <span class="text-sm">👨‍🏫</span>
                                <p class="text-xs text-gray-600 font-medium">{{ $item['dosen'] }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm">📍</span>
                                <p class="text-xs text-gray-600 font-medium">{{ $item['tempat'] }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm">⏰</span>
                                <p class="text-xs text-gray-600 font-medium">{{ $item['waktu'] }}</p>
                            </div>
                        </div>

                        @if($item['is_joined'])
                            @if($item['attendance_status'] === 'present')
                                <div class="w-full py-4 text-center rounded-2xl text-xs font-bold border {{ $item['counted'] ? 'bg-green-50 text-green-600 border-green-100' : 'bg-blue-50 text-[#005691] border-blue-100' }}">
                                    <span class="block">✓ Hadir</span>
                                    <span class="mt-1 block text-[9px] font-medium opacity-70">
                                        {{ $item['counted'] ? 'Modul dihitung dalam progres' : 'Menunggu sesi ditutup dosen' }}
                                    </span>
                                </div>
                            @elseif($item['attendance_status'] === 'absent')
                                <div class="w-full py-4 bg-red-50 text-red-600 text-center rounded-2xl text-xs font-bold border border-red-100">
                                    Tidak Hadir
                                    <span class="mt-1 block text-[9px] font-medium opacity-70">Modul ini tidak menambah progres</span>
                                </div>
                            @else
                                <div class="w-full py-4 bg-orange-50 text-[#F68B1E] text-center rounded-2xl text-xs font-bold border border-orange-100">
                                    Terdaftar
                                    <span class="mt-1 block text-[9px] font-medium opacity-70">Menunggu absensi dosen</span>
                                </div>
                            @endif
                        @elseif($item['session_status'] === 'closed')
                            <div class="w-full py-4 bg-gray-100 text-gray-400 text-center rounded-2xl text-xs font-bold border border-gray-200">
                                Sesi Ditutup
                            </div>
                        @else
                            <form method="POST" action="{{ route('seller.training.join', $item['id']) }}">
                                @csrf
                                <button class="w-full py-4 bg-[#005691] text-white text-center rounded-2xl text-xs font-bold hover:bg-[#F68B1E] transition shadow-lg shadow-[#005691]/20 uppercase tracking-widest">
                                    Join Pelatihan
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <!-- KONDISI JIKA TIDAK ADA PELATIHAN -->
                    <div class="col-span-full py-20 glass-card rounded-[3rem] text-center border-dashed border-2 border-gray-200">
                        <div class="text-5xl mb-4">📭</div>
                        <h3 class="text-xl font-bold text-gray-800">Tidak Ada Pelatihan</h3>
                        <p class="text-sm text-gray-400 mt-2">Belum ada pelatihan baru yang diadakan oleh dosen saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
