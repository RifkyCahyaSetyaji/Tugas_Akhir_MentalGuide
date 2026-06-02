<x-layouts.doctor title="Sesi Konsultasi - Panel Dokter">
    <x-slot name="pageTitle">Riwayat & Jadwal Konsultasi</x-slot>
    <x-slot name="pageSubtitle">Pantau seluruh sesi konsultasi pasien Anda yang telah berlalu maupun mendatang</x-slot>

    <div class="space-y-8">
        
        <!-- Tab Navigation and Header Card -->
        <div class="bg-white border border-gray-100 rounded-3xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-100 pb-5">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Sesi Booking</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Filter berdasarkan jadwal mendatang atau riwayat selesai</p>
                </div>
                
                <!-- Quick Filter Info -->
                <div class="flex items-center gap-4.5 text-xs font-semibold">
                    <span class="px-3 py-1.5 bg-teal-50 text-teal-700 rounded-full flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-teal-500 rounded-full"></span>
                        {{ $upcomingConsultations->count() }} Sesi Mendatang
                    </span>
                    <span class="px-3 py-1.5 bg-gray-50 text-gray-500 rounded-full flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                        {{ $pastConsultations->count() }} Riwayat Selesai
                    </span>
                </div>
            </div>

            <!-- Tab Headers -->
            <div class="flex gap-4 mt-5" x-data="{ activeTab: 'upcoming' }">
                <!-- Javascript-less simple layout: we can just show both sections or group them beautifully in structured columns/grids so the doctor sees everything at once without needing complicated state, or use a basic Alpine.js which is extremely standard in Laravel. Wait, let's just make it a beautiful, responsive grid layout showing both Upcoming and Past side-by-side or stacked with headers. This is super robust, works 100% without extra JS dependencies, and is incredibly functional! -->
                
                <div class="w-full grid grid-cols-1 xl:grid-cols-2 gap-8">
                    
                    <!-- LEFT COLUMN: UPCOMING SESSIONS -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                            <span class="w-2.5 h-2.5 bg-teal-600 rounded-full"></span>
                            <h4 class="font-extrabold text-gray-800 text-base">Sesi Mendatang</h4>
                        </div>

                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-1">
                            @forelse($upcomingConsultations as $session)
                                <div class="bg-[#f8fafc]/50 hover:bg-white border border-gray-100 hover:border-teal-100 rounded-2xl p-4.5 transition-all shadow-[0_2px_12px_rgba(0,0,0,0.01)] hover:shadow-md group flex items-start justify-between gap-4">
                                    <div class="flex gap-3.5">
                                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center text-white font-extrabold text-sm uppercase shadow-sm">
                                            {{ substr($session->patient->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h5 class="font-bold text-gray-800 group-hover:text-teal-700 transition-colors text-sm md:text-base">{{ $session->patient->name ?? 'Pasien Anonim' }}</h5>
                                                <span class="px-2 py-0.5 text-[9px] font-extrabold tracking-wider uppercase text-teal-700 bg-teal-50 rounded">Mendatang</span>
                                            </div>
                                            <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ $session->date->format('d M Y') }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1 font-semibold flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Sesi: {{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right flex flex-col items-end justify-between h-full min-h-[70px]">
                                        <span class="text-xs font-extrabold text-gray-700">Rp {{ number_format($session->price, 0, ',', '.') }}</span>
                                        
                                        <!-- Call to Action -->
                                        @php
                                            $phone = $session->patient->phone_number ?? '081234567890';
                                            if (str_starts_with($phone, '0')) {
                                                $phone = '62' . substr($phone, 1);
                                            }
                                        @endphp
                                        <div class="flex items-center gap-2 mt-2">
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $phone) }}" target="_blank" class="px-3.5 py-1.5 bg-teal-50 hover:bg-teal-600 text-teal-600 hover:text-white font-bold text-xs rounded-xl transition-all flex items-center gap-1.5 shadow-sm border border-teal-100 hover:border-teal-600" title="Hubungi Pasien (WhatsApp)">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                                Hubungi
                                            </a>
                                            <form action="{{ route('doctor.consultations.complete', $session->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin sesi konsultasi ini sudah selesai?');">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-3.5 py-1.5 bg-green-50 hover:bg-green-600 text-green-600 hover:text-white font-bold text-xs rounded-xl transition-all flex items-center gap-1.5 shadow-sm border border-green-100 hover:border-green-600" title="Selesaikan Sesi">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Selesai
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-gray-50 rounded-2xl py-12 px-6 text-center border border-dashed border-gray-200">
                                    <div class="w-11 h-11 bg-white shadow-sm rounded-full flex items-center justify-center text-gray-400 mx-auto mb-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <h5 class="font-bold text-gray-700 text-sm mb-0.5">Belum Ada Sesi Mendatang</h5>
                                    <p class="text-xs text-gray-400 max-w-xs mx-auto">Pasien belum memesan jadwal praktik Anda untuk hari-hari berikutnya.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: PAST SESSIONS -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 border-b border-gray-100 pb-3">
                            <span class="w-2.5 h-2.5 bg-gray-400 rounded-full"></span>
                            <h4 class="font-extrabold text-gray-800 text-base">Riwayat Selesai</h4>
                        </div>

                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-1">
                            @forelse($pastConsultations as $session)
                                <div class="bg-gray-50/40 hover:bg-white border border-gray-100 rounded-2xl p-4.5 transition-all shadow-[0_2px_12px_rgba(0,0,0,0.01)] hover:shadow-md group flex items-start justify-between gap-4">
                                    <div class="flex gap-3.5">
                                        <div class="w-11 h-11 rounded-2xl bg-gray-200 flex items-center justify-center text-gray-500 font-extrabold text-sm uppercase">
                                            {{ substr($session->patient->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h5 class="font-bold text-gray-700 text-sm md:text-base">{{ $session->patient->name ?? 'Pasien Anonim' }}</h5>
                                                <span class="px-2 py-0.5 text-[9px] font-extrabold tracking-wider uppercase text-gray-500 bg-gray-100 rounded">Selesai</span>
                                            </div>
                                            <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ $session->date->format('d M Y') }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1 font-semibold flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Sesi: {{ substr($session->start_time, 0, 5) }} - {{ substr($session->end_time, 0, 5) }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right flex flex-col items-end justify-between h-full min-h-[70px]">
                                        <span class="text-xs font-bold text-gray-500">Rp {{ number_format($session->price, 0, ',', '.') }}</span>
                                        <span class="text-[10px] text-green-600 bg-green-50 px-2 py-1 rounded font-bold mt-2">Selesai</span>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-gray-50 rounded-2xl py-12 px-6 text-center border border-dashed border-gray-200">
                                    <div class="w-11 h-11 bg-white shadow-sm rounded-full flex items-center justify-center text-gray-400 mx-auto mb-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2H-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                    </div>
                                    <h5 class="font-bold text-gray-700 text-sm mb-0.5">Belum Ada Riwayat Sesi</h5>
                                    <p class="text-xs text-gray-400 max-w-xs mx-auto">Anda belum memiliki riwayat sesi konsultasi yang telah diselesaikan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>
</x-layouts.doctor>
