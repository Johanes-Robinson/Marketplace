@extends('layouts.base')

@section('title', 'Registrasi - Binusian Market')

@section('body-class', 'bg-binus-gradient min-h-screen flex items-center justify-center py-12 px-4 overflow-x-hidden')

@section('content')

    <div class="bg-shape shape-orange"></div>
    <div class="bg-shape shape-blue"></div>

    <div x-data="{ role: @js(old('role', 'customer')) }" class="relative z-10 bg-white/90 backdrop-blur-md p-10 rounded-[2.5rem] shadow-2xl w-full max-w-[600px] border border-white">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tight">
                <span class="text-[#005691]">Join</span> 
                <span class="text-[#F68B1E]">Binusian</span> 
                <span class="text-[#005691]">Market</span>
            </h1>
            <p class="text-gray-500 font-medium mt-2">Daftarkan akun Anda untuk berpartisipasi dalam ekosistem perdagangan kampus</p>
        </div>

        <!-- POINT PENTING: Action ke route register dan method POST -->
        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
            @csrf

            <x-form-feedback title="Pendaftaran belum dapat diproses" />
             
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pengguna</label>
                    <!-- name ganti jadi 'name' agar cocok dengan database User default -->
                    <input type="text" name="name" id="register-name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required autocomplete="name"
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                        @if($errors->has('name')) aria-describedby="register-name-error" @endif
                        class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm @error('name') border-red-500 @enderror">
                    @error('name') <p id="register-name-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Peran Pengguna</label>
                    <select x-model="role" name="role" id="register-role" required
                        aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm bg-white cursor-pointer font-medium text-gray-700 @error('role') border-red-500 @enderror">
                        <option value="customer" @selected(old('role', 'customer') === 'customer')>Pelanggan (Customer)</option>
                        <option value="seller" @selected(old('role') === 'seller')>Penjual (Seller)</option>
                        <option value="lecturer" @selected(old('role') === 'lecturer')>Dosen (Lecturer)</option>
                    </select>
                    @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                <input type="email" name="email" id="register-email" value="{{ old('email') }}" required autocomplete="email"
                    :placeholder="role === 'lecturer' ? 'Wajib @binus.ac.id atau @binus.edu' : 'Alamat email aktif Anda'"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @if($errors->has('email')) aria-describedby="register-email-error" @endif
                    class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm @error('email') border-red-500 @enderror">
                @error('email') <p id="register-email-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Bagian Dosen (Field ini perlu ditambah ke Migration User kalau mau disimpan) -->
            <div x-show="role === 'lecturer'" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-5 p-5 bg-blue-50/50 rounded-3xl border border-blue-100 mt-2">
                <div>
                    <label class="block text-sm font-bold text-[#005691] mb-2">Kode Dosen</label>
                    <input type="text" name="lecturer_id" id="register-lecturer-id" value="{{ old('lecturer_id') }}" placeholder="Contoh: D1234" maxlength="5"
                        aria-invalid="{{ $errors->has('lecturer_id') ? 'true' : 'false' }}"
                        @if($errors->has('lecturer_id')) aria-describedby="register-lecturer-id-error" @endif
                        class="w-full px-4 py-2.5 border border-blue-200 rounded-xl outline-none transition shadow-sm @error('lecturer_id') border-red-500 @enderror">
                    @error('lecturer_id') <p id="register-lecturer-id-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#005691] mb-2">Jurusan</label>
                    <select name="faculty" id="register-faculty"
                        aria-invalid="{{ $errors->has('faculty') ? 'true' : 'false' }}"
                        @if($errors->has('faculty')) aria-describedby="register-faculty-error" @endif
                        class="w-full px-4 py-2.5 border border-blue-200 rounded-xl outline-none transition shadow-sm bg-white text-sm @error('faculty') border-red-500 @enderror">
                        <option value="" disabled {{ old('faculty') ? '' : 'selected' }}>-- Pilih Jurusan --</option>
                        @foreach ($faculties as $faculty)
                            <option value="{{ $faculty }}" @selected(old('faculty') === $faculty)>{{ $faculty }}</option>
                        @endforeach
                    </select>
                    @error('faculty') <p id="register-faculty-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nomor WhatsApp Aktif</label>
                <input type="text" name="phone" id="register-phone" value="{{ old('phone') }}" placeholder="Contoh: 0812XXXXXXXX"
                    required inputmode="numeric" autocomplete="tel"
                    aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                    @if($errors->has('phone')) aria-describedby="register-phone-error" @endif
                    class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm @error('phone') border-red-500 @enderror">
                @error('phone') <p id="register-phone-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kata Sandi</label>
                    <input type="password" name="password" id="register-password" placeholder="••••••••" required autocomplete="new-password"
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        @if($errors->has('password')) aria-describedby="register-password-error" @endif
                        class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm @error('password') border-red-500 @enderror">
                    @error('password') <p id="register-password-error" class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="register-password-confirmation" placeholder="••••••••" required autocomplete="new-password"
                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        class="w-full px-4 py-3 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#005691] outline-none transition shadow-sm">
                </div>
            </div>

            <div class="flex items-start gap-4 py-2 text-sm text-gray-600 leading-relaxed">
                <input type="checkbox" id="register-terms" required class="mt-1 w-5 h-5 rounded border-gray-300 text-[#F68B1E] focus:ring-[#F68B1E] cursor-pointer">
                <label for="register-terms">Saya menyatakan setuju dengan <a href="#" class="text-[#005691] font-bold hover:underline">Syarat & Ketentuan</a> yang berlaku.</label>
            </div>

            <button type="submit" 
                class="w-full py-4 bg-[#F68B1E] text-white font-bold text-lg rounded-2xl hover:bg-[#e57a10] transform transition active:scale-[0.98] shadow-lg shadow-orange-100 uppercase tracking-widest">
                Daftar Sekarang 
            </button>

            <p class="text-center text-gray-600 mt-6 font-medium">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-[#005691] font-bold hover:underline">Masuk di sini</a>
            </p>

        </form>
    </div>


@endsection
