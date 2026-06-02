<x-layouts.doctor title="Pengaturan Profil - Panel Dokter">
    <x-slot name="pageTitle">Pengaturan Profil Anda</x-slot>
    <x-slot name="pageSubtitle">Perbarui informasi profil akun dan lakukan perubahan kata sandi secara aman</x-slot>

    <div class="space-y-8">

        <!-- Alerts for success/errors -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl text-sm flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-bold">Sukses!</p>
                    <p class="text-green-600/90 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl text-sm flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="font-bold">Gagal Menyimpan Perubahan!</p>
                    <ul class="list-disc list-inside text-red-600/90 mt-1 space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form Layout Grid -->
        <form action="{{ route('doctor.settings.update') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf
            @method('PUT')

            <!-- Left Form Side: Profile Info (Span 2) -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-6 relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-teal-500 to-teal-700"></div>

                    <div>
                        <h3 class="font-extrabold text-gray-800 text-lg">Informasi Profil</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Kelola data dasar identitas Anda sebagai dokter praktik</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5.5">

                        <!-- Name Input -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap & Gelar</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $doctor->name) }}" required
                                   class="w-full bg-gray-50 border border-gray-200/80 rounded-xl px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-teal-500 focus:bg-white transition-all shadow-[0_2px_6px_rgba(0,0,0,0.01)]" />
                        </div>

                        <!-- Email Input (Readonly) -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Alamat Email</label>
                            <input type="email" id="email" value="{{ $doctor->email }}" readonly
                                   class="w-full bg-gray-100 border border-gray-200/80 rounded-xl px-4 py-3 text-sm text-gray-400 cursor-not-allowed focus:outline-none shadow-none" />
                            <p class="text-[10px] text-gray-400 mt-1.5 font-medium">Email tidak dapat diubah setelah pendaftaran.</p>
                        </div>

                        <!-- Phone Input -->
                        <div>
                            <label for="phone_number" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $doctor->phone_number) }}" required
                                   class="w-full bg-gray-50 border border-gray-200/80 rounded-xl px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-teal-500 focus:bg-white transition-all shadow-[0_2px_6px_rgba(0,0,0,0.01)]" />
                        </div>

                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 cursor-pointer text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Form Side: Password Change (Span 1) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-6 relative overflow-hidden h-full">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-teal-600/60 to-teal-800/60"></div>

                    <div>
                        <h3 class="font-extrabold text-gray-800 text-lg">Keamanan Akun</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Ubah kata sandi Anda secara periodik untuk keamanan data</p>
                    </div>

                    <div class="space-y-4.5">

                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password" placeholder="••••••••"
                                   class="w-full bg-gray-50 border border-gray-200/80 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:bg-white transition-all shadow-[0_2px_6px_rgba(0,0,0,0.01)]" />
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password Baru</label>
                            <input type="password" id="new_password" name="new_password" placeholder="Minimal 8 karakter"
                                   class="w-full bg-gray-50 border border-gray-200/80 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:bg-white transition-all shadow-[0_2px_6px_rgba(0,0,0,0.01)]" />
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label for="new_password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Konfirmasi Password Baru</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Ulangi password baru"
                                   class="w-full bg-gray-50 border border-gray-200/80 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-teal-500 focus:bg-white transition-all shadow-[0_2px_6px_rgba(0,0,0,0.01)]" />
                        </div>

                    </div>
                </div>
            </div>

        </form>

    </div>
</x-layouts.doctor>
