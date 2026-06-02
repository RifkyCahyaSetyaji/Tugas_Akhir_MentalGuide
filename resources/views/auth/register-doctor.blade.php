<x-layouts.guest title="Mental Guide - Register Doctor">
    <div class="max-w-3xl w-full bg-white rounded-[2rem] shadow-2xl overflow-hidden relative my-8 p-8 md:p-12">
        
        <!-- Header Section -->
        <div class="text-center mb-8 relative">
            <div class="inline-flex items-center bg-[#EAEFEF]/60 px-5 py-2.5 rounded-2xl shadow-sm mb-5 border border-teal-50/50">
                <img src="{{ asset('src/Logo(Nama).svg') }}" alt="Mental Guide Logo" class="h-8 w-auto object-contain" />
            </div>
            
            <h2 class="text-[30px] font-bold text-[#0c5959] mb-1.5">Registrasi Mitra Dokter</h2>
            <p class="text-[#207a7a] text-[15px] font-medium leading-relaxed max-w-lg mx-auto">
                Bantu ribuan orang mendapatkan akses layanan kesehatan mental yang berkualitas dan tepercaya.
            </p>
        </div>

        <!-- Verification Notice Banner -->
        <div class="bg-teal-50/50 border border-teal-100/80 rounded-2xl p-4 mb-8 flex items-start gap-3">
            <div class="w-8 h-8 rounded-lg bg-teal-100 flex items-center justify-center text-[#0c5959] flex-shrink-0">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="text-xs text-[#207a7a] leading-relaxed">
                <p class="font-bold">Informasi Verifikasi Medis:</p>
                <p class="mt-0.5 text-[#5a8e8e]">Proses verifikasi dokumen legalitas praktisi membutuhkan waktu 1-3 hari kerja sejak pengiriman. Anda akan dapat masuk menggunakan akun ini setelah status diaktifkan oleh administrator.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl mb-8 text-sm shadow-sm">
                <p class="font-bold mb-1.5 flex items-center gap-1.5">
                    <svg class="w-4.5 h-4.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Oops, mohon periksa kembali isian Anda:
                </p>
                <ul class="list-disc list-inside space-y-0.5 pl-2 text-red-600/90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/register/doctor" enctype="multipart/form-data">
            @csrf
            
            <!-- Section: Informasi Pribadi -->
            <div class="mb-8">
                <h3 class="text-[14px] font-bold text-[#0c5959] uppercase tracking-wider border-b border-gray-100 pb-2 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-teal-50 flex items-center justify-center text-[11px] text-[#0c5959]">1</span>
                    Informasi Kredensial Pribadi
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <x-forms.label for="name">Nama Lengkap</x-forms.label>
                        <x-forms.input id="name" type="text" name="name" placeholder="Contoh: dr. John Doe, Sp.KJ" required autofocus value="{{ old('name') }}" />
                        @error('name')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-forms.label for="phone_number">Nomor HP</x-forms.label>
                        <x-forms.input id="phone_number" type="text" name="phone_number" placeholder="Contoh: 08123456789" required value="{{ old('phone_number') }}" />
                        @error('phone_number')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-forms.label for="email">Email Praktik</x-forms.label>
                        <x-forms.input id="email" type="email" name="email" placeholder="Contoh: nama@domain.com" required value="{{ old('email') }}" />
                        @error('email')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-forms.label for="password">Password</x-forms.label>
                        <x-forms.input id="password" type="password" name="password" placeholder="Min. 8 karakter" required />
                        @error('password')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Dokumen Legalitas (Upload File) -->
            <div class="mb-8">
                <h3 class="text-[14px] font-bold text-[#0c5959] uppercase tracking-wider border-b border-gray-100 pb-2 mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-teal-50 flex items-center justify-center text-[11px] text-[#0c5959]">2</span>
                    Unggah Dokumen Legalitas (Maks 2MB per file)
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- CV Upload -->
                    <div class="bg-gray-50/50 p-4 rounded-[20px] border border-dashed border-gray-200 hover:border-[#0c5959]/50 hover:bg-teal-50/10 transition-all duration-200">
                        <x-forms.label for="cv" class="flex items-center gap-2 text-[#0c5959]">
                            <svg class="w-4 h-4 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Curriculum Vitae (CV)
                        </x-forms.label>
                        <input type="file" id="cv" name="cv" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 cursor-pointer mt-2" accept=".pdf,.png,.jpg,.jpeg">
                        @error('cv')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- KTP Upload -->
                    <div class="bg-gray-50/50 p-4 rounded-[20px] border border-dashed border-gray-200 hover:border-[#0c5959]/50 hover:bg-teal-50/10 transition-all duration-200">
                        <x-forms.label for="ktp" class="flex items-center gap-2 text-[#0c5959]">
                            <svg class="w-4 h-4 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                            Salinan KTP
                        </x-forms.label>
                        <input type="file" id="ktp" name="ktp" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 cursor-pointer mt-2" accept=".pdf,.png,.jpg,.jpeg">
                        @error('ktp')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- STR Upload -->
                    <div class="bg-gray-50/50 p-4 rounded-[20px] border border-dashed border-gray-200 hover:border-[#0c5959]/50 hover:bg-teal-50/10 transition-all duration-200">
                        <x-forms.label for="str" class="flex items-center gap-2 text-[#0c5959]">
                            <svg class="w-4 h-4 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            STR (Surat Tanda Registrasi) Aktif
                        </x-forms.label>
                        <input type="file" id="str" name="str" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 cursor-pointer mt-2" accept=".pdf,.png,.jpg,.jpeg">
                        @error('str')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- SIP Upload -->
                    <div class="bg-gray-50/50 p-4 rounded-[20px] border border-dashed border-gray-200 hover:border-[#0c5959]/50 hover:bg-teal-50/10 transition-all duration-200">
                        <x-forms.label for="sip" class="flex items-center gap-2 text-[#0c5959]">
                            <svg class="w-4 h-4 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            SIP (Surat Izin Praktik) Aktif
                        </x-forms.label>
                        <input type="file" id="sip" name="sip" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 cursor-pointer mt-2" accept=".pdf,.png,.jpg,.jpeg">
                        @error('sip')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- NPWP & Buku Tabungan Upload -->
                    <div class="bg-gray-50/50 p-4 rounded-[20px] border border-dashed border-gray-200 hover:border-[#0c5959]/50 hover:bg-teal-50/10 transition-all duration-200 md:col-span-2">
                        <x-forms.label for="npwp_tabungan" class="flex items-center gap-2 text-[#0c5959]">
                            <svg class="w-4 h-4 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            NPWP & Buku Tabungan (Gabung dalam 1 file PDF/Gambar)
                        </x-forms.label>
                        <input type="file" id="npwp_tabungan" name="npwp_tabungan" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0c5959]/10 file:text-[#0c5959] hover:file:bg-[#0c5959]/20 cursor-pointer mt-2" accept=".pdf,.png,.jpg,.jpeg">
                        @error('npwp_tabungan')
                            <p class="text-red-500 text-[12px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Agreement Checkbox -->
            <div class="mb-8 flex items-start gap-3">
                <input type="checkbox" id="terms" required class="rounded text-[#0c5959] focus:ring-[#0c5959] border-gray-300 mt-1 cursor-pointer">
                <label for="terms" class="text-xs text-[#5a8e8e] leading-relaxed cursor-pointer select-none">
                    Saya menyatakan bahwa seluruh berkas dan informasi yang saya unggah adalah asli, benar, dan sah secara hukum medis di Indonesia. Saya bersedia menanggung konsekuensi hukum apabila berkas terbukti palsu.
                </label>
            </div>

            <!-- Submit Button -->
            <div class="space-y-4">
                <button type="submit" class="w-full bg-[#0c5959] hover:bg-[#0a4747] text-white font-bold py-3.5 px-6 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Kirim Registrasi Dokter
                </button>
            </div>
        </form>

        <div class="mt-8 text-center text-[14px]">
            <p class="text-sm text-[#0c5959] mt-2">
                Bukan seorang medis? <a href="/register" class="font-bold hover:underline">Daftar Sebagai User</a>
            </p>
            <p class="text-[#0c5959]">
                Sudah terdaftar sebagai mitra? <a href="/login" class="font-bold hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</x-layouts.guest>
