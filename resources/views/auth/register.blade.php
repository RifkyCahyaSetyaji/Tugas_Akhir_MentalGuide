<x-layouts.guest title="Mental Guide - Register">
    <div class="max-w-5xl w-full bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col md:flex-row relative">
        
        <!-- Left Panel -->
        <div class="w-full md:w-[45%] bg-[#519f9f] p-10 md:p-14 text-white relative flex flex-col justify-center overflow-hidden">
            <!-- Decorative circles -->
            <div class="absolute -top-[15%] -right-[15%] w-[400px] h-[400px] bg-[#428f8f] rounded-full opacity-60"></div>
            <div class="absolute -bottom-[10%] -left-[10%] w-[300px] h-[300px] bg-[#68b8b8] rounded-full opacity-40"></div>
            <div class="absolute top-[50%] -left-[8%] w-[120px] h-[120px] bg-[#68b8b8] rounded-full opacity-30"></div>
            
            <div class="relative z-10 h-full flex flex-col">
                <!-- Logo -->
                <div class="mb-12">
                    <div class="inline-flex items-center bg-white px-4 py-2 rounded-md shadow-sm">
                        <img src="{{ asset('src/Logo(Nama).svg') }}" alt="Mental Guide Logo" class="h-8 w-auto object-contain" />
                    </div>
                </div>

                <div class="mt-auto mb-auto">
                    <h1 class="text-[2.6rem] md:text-[3.2rem] font-bold mb-4 leading-[1.1]">Kamu tidak sendiri</h1>
                    <p class="text-[17px] text-teal-50 mb-12 leading-relaxed pr-4">
                        Kami di sini untuk menemanumu dalam setiap langkah menuju kesehatan mental yang lebih baik
                    </p>

                    <ul class="space-y-5">
                        <li class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-[26px] h-[26px] rounded-full bg-[#ffffff33] border border-white/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-[15px] text-white">Konsultasi dengan psikologi profesional</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-[26px] h-[26px] rounded-full bg-[#ffffff33] border border-white/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-[15px] text-white">Konsultasi dengan psikologi profesional</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <div class="flex-shrink-0 w-[26px] h-[26px] rounded-full bg-[#ffffff33] border border-white/20 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-[15px] text-white">Konsultasi dengan psikologi profesional</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="w-full md:w-[55%] p-10 md:p-16 flex flex-col justify-center bg-white relative z-10 rounded-[2rem] md:rounded-l-none md:rounded-r-[2rem]">
            <div class="max-w-[420px] w-full mx-auto">
                <h2 class="text-[32px] font-bold text-[#0c5959] mb-1">Daftarkan Akunmu</h2>
                <p class="text-[#207a7a] mb-8 text-[15px] font-medium">Silahkan daftar untuk melanjutkan perjalanan</p>

                <form method="POST" action="/register">
                    @csrf
                    
                    <div class="mb-4">
                        <x-forms.label for="name">Nama Lengkap</x-forms.label>
                        <x-forms.input id="name" type="text" name="name" placeholder="Masukkan Nama Lengkap" required autofocus value="{{ old('name') }}" />
                        @error('name')
                            <p class="text-red-500 text-[13px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <x-forms.label for="email">Email</x-forms.label>
                        <x-forms.input id="email" type="email" name="email" placeholder="Masukkan Email" required value="{{ old('email') }}" />
                        @error('email')
                            <p class="text-red-500 text-[13px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <x-forms.label for="password">Password</x-forms.label>
                        <x-forms.input id="password" type="password" name="password" placeholder="Masukkan Password" required />
                        @error('password')
                            <p class="text-red-500 text-[13px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <x-forms.label for="phone_number">No. Handphone (WhatsApp)</x-forms.label>
                        <x-forms.input id="phone_number" type="text" name="phone_number" placeholder="Contoh: 081234567890" required value="{{ old('phone_number') }}" />
                        @error('phone_number')
                            <p class="text-red-500 text-[13px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-4">
                        <x-buttons.primary>
                            Register
                        </x-buttons.primary>

                        <x-buttons.google>
                            Lanjutkan dengan Google
                        </x-buttons.google>
                    </div>
                </form>

                <div class="mt-8 text-center text-[15px]">
                    <p class="text-[#0c5959] mb-3">
                        Sudah punya akun? <a href="/login" class="font-bold hover:underline">Login sekarang</a>
                    </p>

                    <p class="text-[#0c5959] mb-3">
                        Apakah Anda seorang profesional? <a href="/register/doctor" class="font-bold text-[#207a7a] hover:underline">Daftar sebagai Dokter</a>
                    </p>
                    
                    <p class="text-[12px] text-[#5a8e8e] mt-6 leading-relaxed max-w-[90%] mx-auto">
                        Dengan masuk, kamu menyetujui <a href="#" class="underline hover:text-[#0c5959]">Syarat & Ketentuan</a> serta <a href="#" class="underline hover:text-[#0c5959]">Kebijakan Privasi</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
