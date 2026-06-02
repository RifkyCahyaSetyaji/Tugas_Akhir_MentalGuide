<x-layouts.app title="Konsultasi Psikolog & Dokter Jiwa - Mental Guide">
    <div class="max-w-7xl mx-auto px-6 py-12">

        <!-- Header Banner -->
        <div class="bg-gradient-to-br from-[#0c5959] to-[#167d7d] rounded-[2rem] p-8 md:p-12 text-white shadow-xl relative overflow-hidden mb-12">
            <!-- Decorative elements -->
            <div class="absolute -top-[20%] -right-[10%] w-[350px] h-[350px] bg-[#ffffff11] rounded-full"></div>
            <div class="absolute -bottom-[20%] -left-[10%] w-[250px] h-[250px] bg-[#ffffff11] rounded-full"></div>

            <div class="relative z-10 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 bg-[#ffffff22] px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider mb-4 border border-white/10">
                    Chat Konsultasi Medis
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold mb-4 leading-tight">Hubungi Psikolog & Dokter Spesialis Kesehatan Jiwa</h1>
                <p class="text-sm md:text-base text-teal-50/90 leading-relaxed mb-6">
                    Konsultasi privat, aman, dan tanpa stigma bersama mitra psikolog klinis berlisensi kami. Pilih jadwal terbaik Anda seperti di Halodoc.
                </p>
            </div>
        </div>

        <!-- Success Notification Modal (Triggered after booking) -->
        @if(session('booking_success'))
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-md">
                <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl border border-gray-100 text-center relative overflow-hidden animate-in fade-in zoom-in duration-300">
                    <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-green-400 to-emerald-500"></div>

                    <!-- Checkmark -->
                    <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center text-green-500 mx-auto mb-6 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <h3 class="text-xl font-extrabold text-gray-900 mb-2">Pemesanan Berhasil!</h3>
                    <p class="text-sm text-gray-500 mb-6">Jadwal konsultasi Anda telah resmi terdaftar dalam database sistem kami.</p>

                    <!-- Ticket Card Details -->
                    <div class="bg-gray-50 rounded-2xl p-5 text-left border border-gray-100 text-sm space-y-3 mb-6 relative">
                        <!-- Left/Right Ticket Punches -->
                        <div class="absolute top-1/2 -left-3 w-6 h-6 bg-white rounded-full border border-gray-100 -translate-y-1/2"></div>
                        <div class="absolute top-1/2 -right-3 w-6 h-6 bg-white rounded-full border border-gray-100 -translate-y-1/2"></div>

                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">Dokter:</span>
                            <span class="font-bold text-gray-800">{{ session('booking_success.doctor_name') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">Tanggal:</span>
                            <span class="font-bold text-gray-800">{{ session('booking_success.date') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400 font-medium">Jam Sesi:</span>
                            <span class="font-bold text-[#0c5959]">{{ session('booking_success.time') }} WIB</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-dashed border-gray-200">
                            <span class="text-gray-400 font-medium">Tarif Konsultasi:</span>
                            <span class="font-bold text-gray-800">Rp {{ session('booking_success.price') }}</span>
                        </div>
                    </div>

                    <div class="bg-teal-50 border border-teal-100/50 rounded-xl p-3.5 text-xs text-[#207a7a] leading-relaxed mb-6 text-left">
                        💡 **Tips**: Silahkan login dan bersiap pada waktu tersebut. Tautan chat konsultasi aktif akan terkirim sesuai jadwal sesi.
                    </div>

                    <button onclick="this.closest('.fixed').remove()" class="w-full bg-[#0c5959] hover:bg-[#0a4747] text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md">
                        Selesai & Tutup
                    </button>
                </div>
            </div>
        @endif

        <!-- General Error Alert -->
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-8 text-sm flex items-start gap-3 shadow-sm">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div>
                    <p class="font-bold">Transaksi Gagal</p>
                    <p class="text-red-600/90 mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Search Bar Section -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm mb-10 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="w-full md:w-auto">
                <h3 class="font-extrabold text-gray-800 text-[18px]">Cari Dokter Terbaik Anda</h3>
                <p class="text-xs text-gray-400 mt-0.5">Dapatkan layanan psikologi profesional dengan mudah</p>
            </div>

            <form action="{{ route('consultation.index') }}" method="GET" class="w-full md:w-1/2 flex gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama dokter (contoh: Budi, Siti)..."
                           class="w-full pl-11 pr-4 py-3 rounded-2xl bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#0c5959] focus:bg-white text-sm transition-all">
                </div>
                <button type="submit" class="bg-[#0c5959] hover:bg-[#0a4747] text-white font-bold px-6 py-3 rounded-2xl text-sm transition-all shadow-sm">
                    Cari
                </button>
            </form>

            @auth
                <a href="{{ route('consultation.history') }}" class="w-full md:w-auto bg-blue-100 hover:bg-blue-200 text-blue-700 font-bold px-6 py-3 rounded-2xl text-sm transition-all shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Riwayat Konsultasi
                </a>
            @endauth
        </div>

        <!-- Doctor Directory List -->
        <div class="space-y-6">
            @forelse($doctors as $doctor)
                <div class="bg-white rounded-[2.2rem] p-6 md:p-8 border border-gray-100 shadow-sm flex flex-col xl:flex-row justify-between gap-8 hover:shadow-md transition-shadow relative overflow-hidden">

                    <!-- Doctor Professional Profile Info -->
                    <div class="flex-1 flex gap-5 items-start">
                        <!-- Left Avatar with Online Dot -->
                        <div class="relative flex-shrink-0">
                            <div class="w-16 h-16 md:w-20 md:h-20 rounded-2xl bg-gradient-to-br from-[#0c5959] to-[#167d7d] flex items-center justify-center text-white font-extrabold text-2xl md:text-3xl shadow-md">
                                {{ substr($doctor->name, 0, 1) }}
                            </div>
                            <!-- Online indicator -->
                            <span class="absolute -bottom-1 -right-1 w-[16px] h-[16px] bg-green-500 rounded-full border-4 border-white" title="Dokter Aktif & Online"></span>
                        </div>

                        <!-- Professional bio details -->
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-gray-800 text-lg md:text-xl">{{ $doctor->name }}</h3>
                                <span class="bg-teal-50 text-[#0c5959] text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wide">
                                    {{ $doctor->specialization }}
                                </span>
                            </div>

                            <!-- Mock credentials details -->
                            <div class="flex flex-wrap gap-4 text-xs font-semibold text-gray-500">
                                <span class="flex items-center gap-1">
                                    Rating: <span class="text-amber-500">{{ number_format($doctor->rating, 1) }}</span>
                                </span>
                                <span class="text-gray-300">|</span>
                                <span class="flex items-center gap-1 text-[#0c5959]">
                                    Pengalaman: <span>{{ $doctor->experience }} Tahun</span>
                                </span>
                                <span class="text-gray-300">|</span>
                                <span class="flex items-center gap-1 text-teal-600">
                                    Konsultasi: <span>50 Orang   </span>
                                </span>
                            </div>

                            <p class="text-xs text-gray-400 font-medium flex items-center gap-1">
                                Lokasi: {{ $doctor->hospital }}
                            </p>

                            <!-- Price Display -->
                            <div class="pt-3">
                                <p class="text-xs text-gray-400 font-medium">Biaya Sesi Konsultasi:</p>
                                <p class="text-xl font-extrabold text-[#0c5959] mt-0.5">
                                    Rp {{ number_format($doctor->schedules->first()->price ?? 50000, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Available Consultation Slots (Halodoc Style Slots Scroller) -->
                    <div class="xl:w-[45%] flex flex-col justify-center border-t xl:border-t-0 xl:border-l border-gray-100 pt-6 xl:pt-0 xl:pl-8">
                        <h4 class="font-bold text-gray-700 text-xs uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-3 bg-[#0c5959] rounded-full"></span>
                            Jadwal Chat yang Tersedia
                        </h4>

                        @php
                            // Group available schedules by Date
                            $groupedSchedules = $doctor->schedules->groupBy(function($schedule) {
                                return $schedule->date->format('Y-m-d');
                            });
                        @endphp

                        @if($groupedSchedules->count() > 0)
                            <div class="space-y-4 max-h-[180px] overflow-y-auto pr-2">
                                @foreach($groupedSchedules as $dateString => $slots)
                                    @php
                                        $dateObj = \Carbon\Carbon::parse($dateString);
                                        $dateLabel = $dateObj->isToday() ? 'Hari Ini' : ($dateObj->isTomorrow() ? 'Besok' : $dateObj->format('d M Y'));
                                    @endphp
                                    <div>
                                        <p class="text-[11px] font-bold text-gray-400 mb-2">{{ $dateLabel }}</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($slots as $slot)
                                                <button onclick="triggerBookingModal('{{ $doctor->name }}', '{{ $dateLabel }} ({{ $dateObj->format('d M Y') }})', '{{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}', '{{ number_format($slot->price, 0, ',', '.') }}', '{{ route('consultation.book', $slot->id) }}')"
                                                        class="text-xs font-bold text-[#0c5959] bg-teal-50 hover:bg-[#0c5959] hover:text-white border border-[#0c5959]/10 px-3.5 py-2 rounded-xl transition-all duration-200 shadow-sm cursor-pointer"
                                                        title="Klik untuk booking jam ini">
                                                    {{ substr($slot->start_time, 0, 5) }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-gray-50 rounded-2xl p-6 text-center border border-gray-100">
                                <p class="text-xs font-bold text-gray-500">Jadwal Sesi Belum Tersedia</p>
                                <p class="text-[10px] text-gray-400 mt-0.5">Dokter belum membuka jadwal konsultasi dalam waktu dekat.</p>
                            </div>
                        @endif
                    </div>

                </div>
            @empty
                <div class="bg-white rounded-[2rem] p-16 text-center border border-gray-100 shadow-sm">
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300 mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-gray-700 text-lg mb-1">Dokter Tidak Ditemukan</h4>
                    <p class="text-sm text-gray-400 max-w-sm mx-auto">Kami tidak dapat menemukan nama dokter medis berstatus aktif dengan kata kunci tersebut.</p>
                </div>
            @endforelse
        </div>

    </div>

    <!-- Booking Confirmation Modal (Hidden by Default) -->
    <div id="bookingModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-md hidden">
        <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl border border-gray-100 relative overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-[#0c5959] to-[#207a7a]"></div>

            <h3 class="text-xl font-extrabold text-gray-900 mb-2 flex items-center gap-2">
                🩺 Konfirmasi Konsultasi
            </h3>
            <p class="text-xs text-gray-400 mb-6">Mohon periksa kembali rincian jadwal konsultasi privat Anda:</p>

            <!-- Details list -->
            <div class="space-y-4 text-sm bg-gray-50 p-5 rounded-2xl border border-gray-100 mb-6">
                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Psikolog / Dokter Jiwa:</span>
                    <span id="modalDoctorName" class="font-extrabold text-gray-800 mt-0.5 block text-base">-</span>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Tanggal:</span>
                        <span id="modalDate" class="font-bold text-gray-800 mt-0.5 block">-</span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Waktu Sesi:</span>
                        <span id="modalTime" class="font-bold text-[#0c5959] mt-0.5 block">-</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-dashed border-gray-200">
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Tarif Konsultasi:</span>
                    <span class="font-extrabold text-gray-900 text-lg mt-0.5 block">Rp <span id="modalPrice">-</span></span>
                </div>
            </div>

            <p class="text-[10px] text-gray-400 leading-relaxed mb-6">
                * Dengan mengonfirmasi, Anda menyetujui syarat konsultasi Mental Guide. Tautan chat interaktif akan aktif saat jam sesi dimulai.
            </p>

            <!-- Trigger form -->
            <form id="bookingForm" method="POST" action="">
                @csrf
                <div class="flex gap-3">
                    <button type="button" onclick="closeBookingModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-3.5 px-6 rounded-xl transition-all text-sm">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-[#0c5959] hover:bg-[#0a4747] text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-md text-sm">
                        Bayar & Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripting for triggering confirm overlay -->
    <script>
        function triggerBookingModal(doctorName, date, time, price, actionUrl) {
            document.getElementById('modalDoctorName').innerText = doctorName;
            document.getElementById('modalDate').innerText = date;
            document.getElementById('modalTime').innerText = time + ' WIB';
            document.getElementById('modalPrice').innerText = price;

            document.getElementById('bookingForm').setAttribute('action', actionUrl);

            document.getElementById('bookingModal').classList.remove('hidden');
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
        }
    </script>
</x-layouts.app>
