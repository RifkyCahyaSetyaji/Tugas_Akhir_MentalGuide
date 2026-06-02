<x-layouts.app title="Riwayat Konsultasi - Mental Guide">
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Riwayat Konsultasi</h1>
            <p class="text-gray-600">Kelola dan lihat semua riwayat konsultasi Anda</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Konsultasi</dt>
                            <dd class="text-3xl font-extrabold text-gray-900">{{ $statistics['total'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Selesai</dt>
                            <dd class="text-3xl font-extrabold text-gray-900">{{ $statistics['completed'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-yellow-500 text-white">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Akan Datang</dt>
                            <dd class="text-3xl font-extrabold text-gray-900">{{ $statistics['upcoming'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form method="GET" action="{{ route('consultation.history') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Sort Filter -->
                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">Urutkan Berdasarkan</label>
                    <select name="sort" id="sort" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="date_desc" @if($sortBy === 'date_desc') selected @endif>Tanggal Terbaru</option>
                        <option value="date_asc" @if($sortBy === 'date_asc') selected @endif>Tanggal Terlama</option>
                        <option value="doctor_name" @if($sortBy === 'doctor_name') selected @endif>Nama Dokter (A-Z)</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" id="status" class="w-full rounded-lg border-gray-300 border px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="all" @if($statusFilter === 'all') selected @endif>Semua</option>
                        <option value="booked" @if($statusFilter === 'booked') selected @endif>Dijadwalkan</option>
                        <option value="completed" @if($statusFilter === 'completed') selected @endif>Selesai</option>
                        <option value="cancelled" @if($statusFilter === 'cancelled') selected @endif>Dibatalkan</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Consultation List -->
        <div class="space-y-4">
            @forelse($consultations as $consultation)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition duration-200 overflow-hidden">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="flex-1">
                                <!-- Doctor Info -->
                                <div class="flex items-start mb-3">
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-900">Dr. {{ $consultation->doctor->name }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <span class="inline-block mr-4">
                                                <svg class="inline h-4 w-4 text-gray-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v2H4a2 2 0 00-2 2v2h16V7a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v2H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h12a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $consultation->date->format('d M Y') }}
                                            </span>
                                            <span class="inline-block">
                                                <svg class="inline h-4 w-4 text-gray-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00-.447.894l1.341 1.341a1 1 0 001.414-1.414L10 9.059V6z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ substr($consultation->start_time, 0, 5) }} - {{ substr($consultation->end_time, 0, 5) }}
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <div class="mt-3">
                                    @if($consultation->status === 'booked')
                                        <span class="inline-block px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-200 rounded-full">Dijadwalkan</span>
                                    @elseif($consultation->status === 'completed')
                                        <span class="inline-block px-3 py-1 text-xs font-semibold text-green-700 bg-green-200 rounded-full">Selesai</span>
                                    @elseif($consultation->status === 'cancelled')
                                        <span class="inline-block px-3 py-1 text-xs font-semibold text-red-700 bg-red-200 rounded-full">Dibatalkan</span>
                                    @endif
                                </div>

                                <!-- Rating Info -->
                                @if($consultation->rating)
                                    <div class="mt-3 flex items-center">
                                        <span class="text-sm font-semibold text-gray-700 mr-2">Rating Anda:</span>
                                        <div class="flex text-yellow-400">
                                            @for($i = 0; $i < 5; $i++)
                                                @if($i < $consultation->rating->rating)
                                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                @else
                                                    <svg class="h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    @if($consultation->rating->comment)
                                        <div class="mt-2 text-sm text-gray-600 italic">
                                            "{{ $consultation->rating->comment }}"
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-4 md:mt-0 md:ml-4 flex flex-col gap-2">
                                @if($consultation->status === 'completed' && !$consultation->rating)
                                    <a href="{{ route('consultation.rating.form', $consultation) }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition duration-200">
                                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        Berikan Rating
                                    </a>
                                @elseif($consultation->status === 'completed' && $consultation->rating)
                                    <span class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-600 bg-gray-50">
                                        ✓ Sudah Dinilai
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada konsultasi</h3>
                    <p class="mt-2 text-gray-600">Mulai pesan konsultasi dengan dokter kami sekarang!</p>
                    <a href="{{ route('consultation.index') }}" class="mt-4 inline-block px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200">
                        Pesan Konsultasi
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($consultations->hasPages())
            <div class="mt-8">
                {{ $consultations->links() }}
            </div>
        @endif
    </div>
</div>
</x-layouts.app>
