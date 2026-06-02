<x-layouts.doctor title="Jadwal Konsultasi - Panel Dokter">
    <x-slot name="pageTitle">Jadwal Praktik & Konsultasi</x-slot>
    <x-slot name="pageSubtitle">Atur ketersediaan sesi praktik dan pantau pendaftaran pasien</x-slot>

    <div class="mb-6">
        <!-- Success and Error Notifications -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 text-sm flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="font-semibold">Sukses!</p>
                    <p class="text-green-600/90 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-8 text-sm flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="font-semibold">Terjadi Kesalahan!</p>
                    <p class="text-red-600/90 mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Side: Form to open new slots -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-6 relative overflow-hidden h-full">
                    <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-teal-500 to-teal-700"></div>
                    
                    <div>
                        <h3 class="font-extrabold text-gray-800 text-lg">Buka Jadwal Baru</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Tentukan tanggal, waktu sesi, dan biaya konsultasi</p>
                    </div>

                    <!-- Preset Slot Quick Selection -->
                    <div class="space-y-2.5">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Preset Waktu Cepat</p>
                        <div class="grid grid-cols-1 gap-2.5">
                            <button type="button" onclick="setPresetTimes('09:00', '10:00')" class="w-full bg-white hover:bg-teal-50 px-4 py-3 rounded-xl transition-all border border-gray-100 hover:border-teal-300 cursor-pointer flex flex-col justify-center items-start group shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-md">
                                <span class="block text-gray-800 font-extrabold text-[13px] group-hover:text-teal-800 transition-colors">Sesi Pagi</span>
                                <span class="block text-gray-400 font-medium text-[11px] mt-0.5 group-hover:text-teal-600 transition-colors">09:00 - 10:00 WIB</span>
                            </button>
                            <button type="button" onclick="setPresetTimes('13:00', '14:00')" class="w-full bg-white hover:bg-teal-50 px-4 py-3 rounded-xl transition-all border border-gray-100 hover:border-teal-300 cursor-pointer flex flex-col justify-center items-start group shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-md">
                                <span class="block text-gray-800 font-extrabold text-[13px] group-hover:text-teal-800 transition-colors">Sesi Siang</span>
                                <span class="block text-gray-400 font-medium text-[11px] mt-0.5 group-hover:text-teal-600 transition-colors">13:00 - 14:00 WIB</span>
                            </button>
                            <button type="button" onclick="setPresetTimes('19:00', '20:00')" class="w-full bg-white hover:bg-teal-50 px-4 py-3 rounded-xl transition-all border border-gray-100 hover:border-teal-300 cursor-pointer flex flex-col justify-center items-start group shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-md">
                                <span class="block text-gray-800 font-extrabold text-[13px] group-hover:text-teal-800 transition-colors">Sesi Malam</span>
                                <span class="block text-gray-400 font-medium text-[11px] mt-0.5 group-hover:text-teal-600 transition-colors">19:00 - 20:00 WIB</span>
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('doctor.schedules.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Date Picker -->
                        <div>
                            <x-forms.label for="date">Tanggal Praktik</x-forms.label>
                            <x-forms.input id="date" type="date" name="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required />
                            @error('date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Time inputs -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-forms.label for="start_time">Jam Mulai</x-forms.label>
                                <x-forms.input id="start_time" type="time" name="start_time" required />
                                @error('start_time')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <x-forms.label for="end_time">Jam Selesai</x-forms.label>
                                <x-forms.input id="end_time" type="time" name="end_time" required />
                                @error('end_time')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Price / Rate -->
                        <div>
                            <x-forms.label for="price">Biaya Konsultasi (IDR)</x-forms.label>
                            <x-forms.input id="price" type="number" name="price" placeholder="Contoh: 50000" value="50000" min="10000" required />
                            @error('price')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 mt-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Buka Sesi Jadwal
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Side: Opened slots list -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-6 md:p-8 border border-gray-100 shadow-sm space-y-6 min-h-full">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-extrabold text-gray-800 text-lg">Daftar Jadwal & Pasien Terdaftar</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Pantau status pemesanan dan nama pasien yang mendaftar</p>
                        </div>
                    </div>

                    @php
                        // Group active schedules by Date
                        $groupedSchedules = $schedules->groupBy(function($schedule) {
                            return $schedule->date->format('Y-m-d');
                        });
                    @endphp

                    @if($groupedSchedules->count() > 0)
                        <div class="space-y-6">
                            @foreach($groupedSchedules as $dateString => $slots)
                                @php
                                    $dateObj = \Carbon\Carbon::parse($dateString);
                                    $dateLabel = $dateObj->isToday() ? 'Hari Ini' : ($dateObj->isTomorrow() ? 'Besok' : $dateObj->format('d F Y'));
                                @endphp
                                <div class="relative pl-6 pb-8 border-l-2 border-gray-100 last:border-transparent last:pb-0">
                                    <div class="absolute left-[-9px] top-0 w-4 h-4 rounded-full border-[3px] border-white bg-teal-500 shadow-sm"></div>
                                    <h4 class="font-extrabold text-gray-800 text-sm mb-4 leading-none pt-0.5">
                                        {{ $dateLabel }}
                                    </h4>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                        @foreach($slots as $slot)
                                            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex flex-col shadow-[0_2px_10px_rgba(0,0,0,0.02)] hover:shadow-lg hover:border-teal-200 transition-all group relative overflow-hidden">
                                                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-teal-500 to-teal-700 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                                
                                                <div class="flex items-start justify-between gap-4">
                                                    <div>
                                                        <p class="font-extrabold text-gray-800 text-sm flex items-center gap-1.5 group-hover:text-teal-700 transition-colors">
                                                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            {{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}
                                                        </p>
                                                        <div class="mt-2.5">
                                                            @if($slot->status === 'available')
                                                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-green-700 bg-green-50 px-2.5 py-1 rounded-lg border border-green-100/50 shadow-sm">
                                                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                                                    Slot Tersedia
                                                                </span>
                                                            @elseif($slot->status === 'booked')
                                                                <div class="flex flex-col gap-2">
                                                                    <span class="inline-flex w-max items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-100/50 shadow-sm">
                                                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                                                        Dipesan Pasien
                                                                    </span>
                                                                    <span class="text-xs font-bold text-gray-700 flex items-center gap-1.5">
                                                                        <div class="w-5 h-5 bg-teal-50 rounded-full flex items-center justify-center text-teal-700 text-[9px] uppercase shadow-sm">
                                                                            {{ substr($slot->patient->name ?? 'A', 0, 1) }}
                                                                        </div>
                                                                        <span class="truncate max-w-[120px]">{{ $slot->patient->name ?? 'Anonim' }}</span>
                                                                    </span>
                                                                </div>
                                                            @elseif($slot->status === 'completed')
                                                                <div class="flex flex-col gap-2">
                                                                    <span class="inline-flex w-max items-center gap-1 text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100/50 shadow-sm">
                                                                        <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span>
                                                                        Selesai
                                                                    </span>
                                                                    <span class="text-xs font-bold text-gray-500 flex items-center gap-1.5">
                                                                        <div class="w-5 h-5 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 text-[9px] uppercase shadow-sm">
                                                                            {{ substr($slot->patient->name ?? 'A', 0, 1) }}
                                                                        </div>
                                                                        <span class="truncate max-w-[120px]">{{ $slot->patient->name ?? 'Anonim' }}</span>
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Actions -->
                                                    <div class="flex-shrink-0 mt-0.5">
                                                        @if($slot->status === 'available')
                                                            <form action="{{ route('doctor.schedules.destroy', $slot->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan sesi jam {{ substr($slot->start_time, 0, 5) }} ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="w-8 h-8 bg-white border border-red-100 hover:bg-red-50 hover:border-red-200 text-red-500 rounded-xl flex items-center justify-center transition-all cursor-pointer shadow-sm hover:shadow" title="Batalkan Jadwal Sesi">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        @elseif($slot->status === 'booked')
                                                            <button class="w-8 h-8 bg-teal-50 border border-teal-100 hover:bg-teal-600 hover:text-white text-teal-600 rounded-xl flex items-center justify-center transition-all cursor-pointer shadow-sm hover:shadow" title="Mulai Konsultasi">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                                </svg>
                                                            </button>
                                                        @elseif($slot->status === 'completed')
                                                            <div class="w-8 h-8 bg-gray-50 border border-gray-100 text-gray-400 rounded-xl flex items-center justify-center shadow-sm cursor-not-allowed" title="Sesi Selesai">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                                </svg>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="bg-gray-50 rounded-2xl py-12 px-6 text-center border border-gray-100 flex flex-col items-center justify-center h-48">
                            <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center text-gray-400 mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-700 text-sm mb-1">Belum Ada Jadwal Terbuka</h4>
                            <p class="text-xs text-gray-400 max-w-xs text-center">Gunakan form di sebelah kiri untuk menentukan dan membuka jam praktik Anda.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- Scripting for preset timers -->
    <script>
        function setPresetTimes(start, end) {
            document.getElementById('start_time').value = start;
            document.getElementById('end_time').value = end;
        }
    </script>
</x-layouts.doctor>
