<x-layouts.admin title="Manajemen Konsultasi - Admin Mental Guide">
    <x-slot name="pageTitle">Kelola Konsultasi Medis</x-slot>
    <x-slot name="pageSubtitle">Pantau seluruh slot jadwal konsultasi dari mitra dokter dan status booking pasien</x-slot>

    <!-- Session Notifications -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 text-sm flex items-start gap-3 shadow-sm animate-fade-in">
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
        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-8 text-sm flex items-start gap-3 shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <p class="font-semibold">Gagal!</p>
                <p class="text-red-600/90 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-5 gap-6 mb-8">
        <!-- Stats: Total Slots -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg">Semua</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalSlots }}</p>
            <p class="text-sm font-semibold text-gray-500">Total Slot Jadwal</p>
        </div>

        <!-- Stats: Available Slots -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-lg">Tersedia</span>
            </div>
            <p class="text-3xl font-extrabold text-green-600 mb-1">{{ $availableSlots }}</p>
            <p class="text-sm font-semibold text-gray-500">Slot Tersedia</p>
        </div>

        <!-- Stats: Booked Slots -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-lg">Dipesan</span>
            </div>
            <p class="text-3xl font-extrabold text-amber-500 mb-1">{{ $bookedSlots }}</p>
            <p class="text-sm font-semibold text-gray-500">Slot Telah Dipesan</p>
        </div>

        <!-- Stats: Completed Slots -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-lg">Selesai</span>
            </div>
            <p class="text-3xl font-extrabold text-indigo-500 mb-1">{{ $completedSlots }}</p>
            <p class="text-sm font-semibold text-gray-500">Slot Telah Selesai</p>
        </div>

        <!-- Stats: Total Revenue -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-[#0c5959] bg-teal-50 px-2 py-0.5 rounded-lg">Omset</span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-sm font-semibold text-gray-500">Estimasi Pendapatan</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.consultations.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3 flex-1">
            <!-- Search -->
            <div class="relative flex-1 max-w-lg">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dokter..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
            </div>

            <!-- Status Filter -->
            <select name="status" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all cursor-pointer">
                <option value="">Semua Status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>

            <!-- Reset Button -->
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.consultations.index') }}" 
                   class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-colors flex items-center justify-center shadow-sm">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider bg-gray-50/60 border-b border-gray-100">
                        <th class="px-6 py-4">Dokter</th>
                        <th class="px-6 py-4">Tanggal Konsultasi</th>
                        <th class="px-6 py-4">Waktu / Jam</th>
                        <th class="px-6 py-4">Biaya Tarif</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($schedules as $schedule)
                    <tr class="hover:bg-gray-50/30 transition-colors group">
                        <!-- Doctor info -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 text-[#0c5959] flex items-center justify-center font-bold text-xs shadow-sm flex-shrink-0">
                                    {{ substr($schedule->doctor->name ?? 'D', 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-800 line-clamp-1">{{ $schedule->doctor->name ?? 'Dokter Terhapus' }}</p>
                                    <p class="text-[11px] text-gray-400 truncate">{{ $schedule->doctor->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Date -->
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600">
                            {{ $schedule->date ? $schedule->date->format('d M Y') : '-' }}
                        </td>

                        <!-- Time -->
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600">
                            {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }} WIB
                        </td>

                        <!-- Price -->
                        <td class="px-6 py-4 text-xs font-bold text-gray-700">
                            Rp {{ number_format($schedule->price, 0, ',', '.') }}
                        </td>

                        <!-- Status badge -->
                        <td class="px-6 py-4 text-center">
                            @if($schedule->status === 'available')
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-green-700 bg-green-50 border border-green-150 px-2 py-0.5 rounded-lg shadow-sm">
                                    Tersedia
                                </span>
                            @elseif($schedule->status === 'booked')
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-150 px-2 py-0.5 rounded-lg shadow-sm animate-pulse">
                                    Dipesan
                                </span>
                            @elseif($schedule->status === 'completed')
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-700 bg-indigo-50 border border-indigo-150 px-2 py-0.5 rounded-lg shadow-sm">
                                    Selesai
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end md:opacity-0 md:group-hover:opacity-100 transition-opacity duration-200">
                                @if($schedule->status === 'available')
                                    <button type="button" title="Hapus Slot"
                                        onclick="openDeleteModal({{ $schedule->id }}, '{{ addslashes($schedule->doctor->name ?? 'Dokter') }}', '{{ $schedule->date->format('d M Y') }}')"
                                        class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-500 transition-colors cursor-pointer shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @else
                                    <button type="button" disabled title="Jadwal yang telah dibooking tidak dapat dihapus"
                                        class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-300 cursor-not-allowed shadow-sm border border-gray-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-400">Jadwal konsultasi tidak ditemukan</p>
                                <p class="text-xs text-gray-300">
                                    @if(request()->anyFilled(['search', 'status']))
                                        Hasil pencarian tidak cocok dengan filter Anda. <a href="{{ route('admin.consultations.index') }}" class="text-[#0c5959] font-bold hover:underline">Reset pencarian</a>
                                    @else
                                        Belum ada jadwal konsultasi yang dibuka oleh mitra dokter saat ini.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Section -->
        @if($schedules->hasPages())
        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-400">
                Menampilkan <span class="font-semibold text-gray-700">{{ $schedules->firstItem() }}</span>–<span class="font-semibold text-gray-700">{{ $schedules->lastItem() }}</span>
                dari <span class="font-semibold text-gray-700">{{ $schedules->total() }}</span> jadwal slot
            </p>
            <div class="flex items-center gap-1">
                {{-- Prev --}}
                @if($schedules->onFirstPage())
                    <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed bg-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $schedules->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors bg-white shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Pages --}}
                @foreach($schedules->getUrlRange(max(1, $schedules->currentPage() - 2), min($schedules->lastPage(), $schedules->currentPage() + 2)) as $page => $url)
                    @if($page == $schedules->currentPage())
                        <span class="w-8 h-8 rounded-lg bg-[#0c5959] text-white text-sm font-semibold flex items-center justify-center shadow-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors flex items-center justify-center bg-white shadow-sm">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if($schedules->hasMorePages())
                    <a href="{{ $schedules->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors bg-white shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed bg-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>
        </div>
        @else
        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100">
            <p class="text-sm text-gray-400">Total: <span class="font-semibold text-gray-700">{{ $schedules->total() }}</span> jadwal slot</p>
        </div>
        @endif
    </div>

    <!-- DELETE SCHEDULE MODAL -->
    <div id="delete-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-md w-full mx-4 transform scale-95 transition-transform duration-300">
            <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-5 text-red-500">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Slot Jadwal?</h3>
            <p class="text-sm text-gray-500 text-center mb-1">Anda akan membatalkan/menghapus slot jadwal:</p>
            <p id="delete-info" class="text-sm font-bold text-gray-800 text-center mb-6 bg-gray-50 px-4 py-2.5 rounded-xl border border-gray-100"></p>
            
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer text-center">
                    Batal
                </button>
                <form id="delete-form" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition-colors cursor-pointer">
                        Ya, Hapus Slot
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        function toggleModalEl(modalId, show) {
            const modal = document.getElementById(modalId);
            if (!modal) return;

            if (show) {
                modal.classList.remove('hidden');
                modal.offsetHeight; 
                modal.classList.add('opacity-100');
                modal.firstElementChild.classList.remove('scale-95');
                modal.firstElementChild.classList.add('scale-100');
            } else {
                modal.classList.remove('opacity-100');
                modal.firstElementChild.classList.remove('scale-100');
                modal.firstElementChild.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }
        }

        function openDeleteModal(id, doctorName, date) {
            document.getElementById('delete-info').textContent = doctorName + ' (' + date + ')';
            document.getElementById('delete-form').action = '/admin/consultations/' + id;
            toggleModalEl('delete-modal', true);
        }

        function closeDeleteModal() {
            toggleModalEl('delete-modal', false);
        }

        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>

    <!-- Custom CSS Animation -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</x-layouts.admin>
