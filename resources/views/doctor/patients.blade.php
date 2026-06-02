<x-layouts.doctor title="Daftar Pasien - Panel Dokter">
    <x-slot name="pageTitle">Daftar Pasien Aktif</x-slot>
    <x-slot name="pageSubtitle">Kelola dan pantau rekam medis serta riwayat sesi pasien aktif Anda</x-slot>

    <div class="space-y-8">
        
        <!-- Header Card with Summary Info -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Manajemen Pasien</h3>
                <p class="text-xs text-gray-400 mt-0.5">Berikut adalah daftar lengkap pasien unik yang pernah memesan jadwal praktik Anda</p>
            </div>
            
            <div class="flex items-center gap-4 text-xs font-bold">
                <span class="px-4 py-2.5 bg-teal-50 text-teal-700 rounded-2xl flex items-center gap-2 border border-teal-100/50">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Total: {{ $patients->count() }} Pasien Terdaftar
                </span>
            </div>
        </div>

        <!-- Patients Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($patients as $patient)
                <!-- Patient Card -->
                <div class="bg-white border border-gray-100 rounded-3xl p-6 transition-all shadow-[0_2px_12px_rgba(0,0,0,0.01)] hover:shadow-md hover:border-teal-100 flex flex-col justify-between gap-5 relative overflow-hidden group">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-teal-500/80 to-teal-700/80 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    
                    <!-- Avatar and Identity -->
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center text-white font-extrabold text-lg uppercase shadow-sm">
                            {{ substr($patient->name ?? 'P', 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-extrabold text-gray-800 text-base truncate group-hover:text-teal-700 transition-colors">{{ $patient->name }}</h4>
                            <p class="text-[11px] text-gray-400 truncate mt-0.5">{{ $patient->email }}</p>
                        </div>
                    </div>

                    <!-- Contact Details / Info List -->
                    <div class="space-y-2 border-t border-b border-gray-100/80 py-4 text-xs">
                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">No. Telepon:</span>
                            <span class="text-gray-700 font-bold">{{ $patient->phone_number ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">Total Sesi Anda:</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold text-teal-700 bg-teal-50 rounded-full border border-teal-100/30">
                                {{ $patient->total_sessions }} Kali
                            </span>
                        </div>
                        @if($patient->last_session)
                            <div class="flex justify-between">
                                <span class="text-gray-400 font-medium">Sesi Terakhir:</span>
                                <span class="text-gray-600 font-semibold">
                                    {{ $patient->last_session->date->format('d M Y') }} ({{ substr($patient->last_session->start_time, 0, 5) }})
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- CTA Actions -->
                    <div class="flex items-center justify-between gap-3 mt-1">
                        @php
                            $phone = $patient->phone_number ?? '081234567890';
                            if (str_starts_with($phone, '0')) {
                                $phone = '62' . substr($phone, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $phone) }}" target="_blank" class="flex-1 bg-teal-50 hover:bg-teal-600 text-teal-700 hover:text-white font-bold py-2.5 px-4 rounded-xl text-center text-xs transition-all border border-teal-100 hover:border-teal-600 flex items-center justify-center gap-1.5 cursor-pointer shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            Hubungi WhatsApp
                        </a>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full bg-white rounded-3xl py-16 px-6 text-center border border-gray-100 shadow-sm flex flex-col items-center justify-center">
                    <div class="w-14 h-14 bg-gray-50 shadow-sm rounded-full flex items-center justify-center text-gray-400 mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h4 class="font-extrabold text-gray-700 text-base mb-1">Belum Ada Pasien Terdaftar</h4>
                    <p class="text-xs text-gray-400 max-w-sm">Jadwal Anda belum dipesan oleh pasien manapun. Segera buka slot jadwal baru di menu 'Jadwal & Pasien'.</p>
                </div>
            @endforelse
        </div>

    </div>
</x-layouts.doctor>
