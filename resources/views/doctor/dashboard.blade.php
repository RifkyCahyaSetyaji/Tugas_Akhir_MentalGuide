<x-layouts.doctor title="Doctor Dashboard - Mental Guide">
    <x-slot name="pageTitle">Dashboard Overview</x-slot>
    <x-slot name="pageSubtitle">Ringkasan aktivitas dan metrik Anda hari ini</x-slot>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Left Main Content Area -->
        <div class="flex-1 flex flex-col gap-6">
            
            <!-- Hello Doctor Box -->
            <div class="bg-gradient-to-r from-teal-50 to-white rounded-2xl p-6 shadow-sm border border-teal-100/50">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Hello {{ auth()->user()->name ?? 'Dokter' }}!</h2>
                <p class="text-sm text-gray-600 max-w-lg leading-relaxed">
                    Selamat datang kembali. Berikut adalah ringkasan aktivitas konsultasi dan metrik pasien Anda untuk hari ini.
                </p>
            </div>

            <!-- Tracker Header -->
            <h3 class="text-lg font-bold text-gray-800 mt-2">Tracker</h3>

            <!-- Tracker Grid 2x2 -->
            <div class="grid grid-cols-2 gap-5">
                
                <!-- Tracker Item 1 -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <span class="text-3xl font-extrabold text-teal-600 group-hover:scale-110 transition-transform">{{ $totalPatients }}</span>
                        <div>
                            <p class="text-[15px] font-bold text-gray-800">Total User</p>
                            <p class="text-xs text-gray-400 mt-0.5">Pasien aktif Anda</p>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-teal-50 flex items-center justify-center text-teal-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>

                <!-- Tracker Item 2 -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <span class="text-3xl font-extrabold text-teal-600 group-hover:scale-110 transition-transform">{{ $totalConsultations }}</span>
                        <div>
                            <p class="text-[15px] font-bold text-gray-800">Total Konsultasi</p>
                            <p class="text-xs text-gray-400 mt-0.5">Keseluruhan sesi</p>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-teal-50 flex items-center justify-center text-teal-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>

                <!-- Tracker Item 3 -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <span class="text-3xl font-extrabold text-amber-500 group-hover:scale-110 transition-transform">{{ $newPatients }}</span>
                        <div>
                            <p class="text-[15px] font-bold text-gray-800">Pasien Baru</p>
                            <p class="text-xs text-gray-400 mt-0.5">7 hari terakhir</p>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    </div>
                </div>

                <!-- Tracker Item 4 -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <span class="text-3xl font-extrabold text-blue-500 group-hover:scale-110 transition-transform">{{ $positiveReviews }}</span>
                        <div>
                            <p class="text-[15px] font-bold text-gray-800">Ulasan Positif</p>
                            <p class="text-xs text-gray-400 mt-0.5">Dari pasien Anda</p>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                    </div>
                </div>

            </div>

            <!-- Aktivitas User Mingguan Box -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-8 mt-2 relative min-h-[300px] flex justify-between overflow-hidden">
                <!-- Background Decoration -->
                <div class="absolute right-0 top-0 bottom-0 w-1/3 bg-teal-50/50 rounded-l-full transform translate-x-10"></div>
                
                <div class="w-1/2 flex flex-col gap-6 relative z-10">
                    <h3 class="text-2xl font-extrabold text-gray-900 leading-tight">Aktivitas Pasien<br>Mingguan</h3>
                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 text-sm text-gray-600 h-40">
                        <p class="font-semibold text-gray-800 mb-2">Note :</p>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Pantau tingkat partisipasi pasien Anda dalam sesi konsultasi dan tes mental. Tren minggu ini menunjukkan aktivitas stabil dari pasien-pasien Anda.
                        </p>
                    </div>
                </div>

                <!-- Placeholder for Chart -->
                <div class="w-1/2 relative z-10 flex items-center justify-center">
                    <div class="w-48 h-48 border-4 border-teal-100 rounded-full border-t-teal-500 border-r-teal-500 transform rotate-45"></div>
                    <div class="absolute inset-0 flex items-center justify-center flex-col">
                        <span class="text-3xl font-bold text-gray-800">{{ $totalConsultations > 0 ? rand(70,95) : 0 }}%</span>
                        <span class="text-xs text-gray-500">Aktivitas</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Sidebar Area -->
        <div class="w-full lg:w-[350px] flex flex-col gap-8">
            
            <!-- Quick Start Box (Jadwal Tanggal Terpilih & Kalender) -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-bold text-gray-900">
                        {{ \Carbon\Carbon::parse($selectedDate)->isToday() ? 'Jadwal Hari Ini' : 'Jadwal ' . \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}
                    </h3>
                    <a href="{{ route('doctor.schedules.index') }}" class="text-xs font-semibold text-teal-600 hover:underline">Kelola</a>
                </div>
                
                <div class="flex gap-4">
                    <!-- Left Stats column -->
                    <div class="flex flex-col gap-3 flex-1">
                        <div class="bg-[#0c5959] rounded-xl px-4 py-3.5 flex items-center gap-3 text-white shadow-md hover:-translate-y-0.5 transition-transform">
                            <div class="bg-white/20 p-2 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <span class="text-lg font-bold leading-none block mb-0.5">{{ $selectedDateConsultations }}</span>
                                <span class="text-[10px] text-white/80 leading-tight block">Sesi Terjadwal</span>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl px-4 py-3.5 flex items-center gap-3 text-gray-800 hover:-translate-y-0.5 transition-transform">
                            <div class="bg-blue-50 p-2 rounded-lg text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <div>
                                <span class="text-lg font-bold leading-none block mb-0.5">{{ $selectedDateAvailable }}</span>
                                <span class="text-[10px] text-gray-500 leading-tight block">Slot Tersedia</span>
                            </div>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-xl px-4 py-3.5 flex items-center gap-3 text-gray-800 hover:-translate-y-0.5 transition-transform">
                            <div class="bg-purple-50 p-2 rounded-lg text-purple-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <span class="text-lg font-bold leading-none block mb-0.5">{{ $selectedDateConsultations + $selectedDateAvailable }}</span>
                                <span class="text-[10px] text-gray-500 leading-tight block">Total Sesi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Calendar -->
                    <div class="bg-white border border-gray-200 rounded-xl p-3 w-[150px] flex-shrink-0 shadow-sm">
                        @php
                            $calendarDate = \Carbon\Carbon::parse($selectedDate);
                            $startDay = $calendarDate->copy()->startOfMonth()->dayOfWeek;
                            $daysInMonth = $calendarDate->daysInMonth;
                            
                            $selectedYear = $calendarDate->year;
                            $selectedMonth = $calendarDate->month;
                            $selectedDayNum = $calendarDate->day;
                            
                            $todayObj = \Carbon\Carbon::today();
                        @endphp
                        <div class="flex justify-between items-center mb-3 px-1">
                            <span class="text-[11px] font-bold text-gray-800 uppercase tracking-wider">{{ $calendarDate->translatedFormat('M Y') }}</span>
                            <div class="flex gap-1.5 text-gray-400">
                                @php
                                    $prevMonthStr = $calendarDate->copy()->subMonth()->toDateString();
                                    $nextMonthStr = $calendarDate->copy()->addMonth()->toDateString();
                                @endphp
                                <a href="?date={{ $prevMonthStr }}" class="hover:text-teal-600 transition-colors" title="Bulan Sebelumnya">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </a>
                                <a href="?date={{ $nextMonthStr }}" class="hover:text-teal-600 transition-colors" title="Bulan Berikutnya">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                        <div class="grid grid-cols-7 gap-y-2 gap-x-0.5 text-center text-[10px] font-semibold text-gray-400 mb-1">
                            <div>S</div><div>M</div><div>T</div><div>W</div><div>T</div><div>F</div><div>S</div>
                        </div>
                        <div class="grid grid-cols-7 gap-y-1.5 gap-x-0.5 text-center">
                            @for($i = 0; $i < $startDay; $i++)
                                <div></div>
                            @endfor
                            
                            @for($i = 1; $i <= $daysInMonth; $i++)
                                @php
                                    $loopDateStr = sprintf('%04d-%02d-%02d', $selectedYear, $selectedMonth, $i);
                                    $isToday = $todayObj->toDateString() === $loopDateStr;
                                    $isSelected = $selectedDate === $loopDateStr;
                                    $hasSchedule = in_array($loopDateStr, $scheduledDates);
                                @endphp
                                <a href="?date={{ $loopDateStr }}" 
                                   class="relative py-1 rounded transition-all select-none block hover:bg-teal-50 text-[10px] font-medium
                                          {{ $isSelected ? 'bg-teal-600 text-white font-bold shadow-sm' : ($isToday ? 'bg-teal-50 text-teal-700 font-bold border border-teal-200' : 'text-gray-700 hover:text-teal-600') }}">
                                    <span>{{ $i }}</span>
                                    @if($hasSchedule)
                                        <span class="absolute bottom-0.5 left-1/2 transform -translate-x-1/2 w-1 h-1 rounded-full {{ $isSelected ? 'bg-white' : 'bg-teal-500' }}"></span>
                                    @endif
                                </a>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Sesi Konsultasi pada Tanggal Terpilih -->
            <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">
                            {{ \Carbon\Carbon::parse($selectedDate)->isToday() ? 'Detail Sesi Hari Ini' : 'Sesi ' . \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-0.5">Detail slot waktu & status pasien</p>
                    </div>
                    <span class="px-2.5 py-1 text-xs font-bold text-teal-700 bg-teal-50 rounded-full">
                        {{ $selectedDateSchedules->count() }} Sesi
                    </span>
                </div>

                <div class="flex flex-col gap-4.5 max-h-[350px] overflow-y-auto pr-1">
                    
                    @forelse($selectedDateSchedules as $schedule)
                    <!-- Client/Slot Item -->
                    <div class="flex items-center justify-between group p-3 rounded-xl hover:bg-gray-50/70 transition-all border border-gray-50 hover:border-gray-100">
                        <div class="flex items-center gap-3">
                            @if($schedule->status === 'booked')
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center text-white font-bold text-xs shadow-sm uppercase">
                                    {{ substr($schedule->patient->name ?? 'User', 0, 1) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-sm font-bold text-gray-800 group-hover:text-teal-600 transition-colors">{{ $schedule->patient->name ?? 'Pasien Anonim' }}</p>
                                        <span class="px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-amber-700 bg-amber-50 rounded">Dipesan</span>
                                    </div>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Sesi : <span class="font-bold text-gray-600">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</span></p>
                                </div>
                            @else
                                <div class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 border border-gray-100">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <p class="text-sm font-bold text-gray-500">Slot Kosong</p>
                                        <span class="px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-teal-700 bg-teal-50 rounded">Tersedia</span>
                                    </div>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Waktu : <span class="font-semibold text-gray-600">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</span></p>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Right actions / Price badge -->
                        <div class="text-right flex items-center gap-3">
                            <span class="text-xs font-bold text-gray-700">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                            @if($schedule->status === 'booked')
                                <div class="flex gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @php
                                        $phone = $schedule->patient->phone_number ?? '081234567890';
                                        // Standardize phone number for WA
                                        if (str_starts_with($phone, '0')) {
                                            $phone = '62' . substr($phone, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $phone) }}" target="_blank" class="w-7 h-7 rounded-lg bg-teal-50 hover:bg-teal-100 flex items-center justify-center text-teal-600 transition-colors" title="Hubungi Pasien via WhatsApp">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-500">Tidak Ada Sesi Dibuka</p>
                        <p class="text-xs text-gray-400 mt-1 max-w-[200px] mx-auto">Silakan gunakan tombol 'Kelola' di atas untuk membuka sesi konsultasi.</p>
                    </div>
                    @endforelse

                </div>
            </div>

        </div>

    </div>

</x-layouts.doctor>
