<x-layouts.admin title="Admin Dashboard - Mental Guide">
    <x-slot name="pageTitle">Dashboard</x-slot>
    <x-slot name="pageSubtitle">Ringkasan aktivitas platform Mental Guide</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

        <!-- Card: Total Berita -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-teal-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-lg">{{ $totalPublished }} published</span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mb-1">{{ $totalNews }}</p>
            <p class="text-sm text-gray-500">Total Berita</p>
        </div>

        <!-- Card: Draft -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-gray-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mb-1">{{ $totalDraft }}</p>
            <p class="text-sm text-gray-500">Berita Draft</p>
        </div>

        <!-- Card: Pengguna -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mb-1">{{ \App\Models\User::count() }}</p>
            <p class="text-sm text-gray-500">Total Pengguna</p>
        </div>

        <!-- Card: Dokter Mitra -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 bg-teal-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                @if($pendingDoctors->count() > 0)
                    <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">{{ $pendingDoctors->count() }} pending</span>
                @endif
            </div>
            <p class="text-2xl font-extrabold text-gray-900 mb-1">{{ $totalDoctors }}</p>
            <p class="text-sm text-gray-500">Total Mitra Dokter</p>
        </div>
    </div>

    <!-- Recent News + Quick Actions -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Recent News Table -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Berita Terbaru</h3>
                <a href="{{ route('admin.news.index') }}" class="text-xs text-[#0c5959] font-semibold hover:underline">Lihat Semua →</a>
            </div>
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider bg-gray-50/60">
                        <th class="px-6 py-3">Judul</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentNews as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-3.5">
                            <p class="text-sm font-medium text-gray-800 line-clamp-1">{{ $item->title }}</p>
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="text-xs bg-teal-50 text-[#0c5959] px-2.5 py-1 rounded-full font-medium capitalize">{{ $item->category }}</span>
                        </td>
                        <td class="px-6 py-3.5">
                            @if($item->status === 'published')
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Published
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-xs text-gray-400">
                            {{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">Belum ada berita.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pending Doctors Table -->
        <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-50 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800">Menunggu Verifikasi Dokter</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Daftar pengajuan mitra dokter yang membutuhkan persetujuan</p>
                </div>
                <a href="{{ route('admin.doctors.index') }}" class="text-xs text-[#0c5959] font-semibold hover:underline">Kelola Semua →</a>
            </div>
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider bg-gray-50/60">
                        <th class="px-6 py-3">Nama Dokter</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">No. HP</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($pendingDoctors as $doctor)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-teal-50 flex items-center justify-center text-[#0c5959] font-extrabold text-[12px] shadow-sm">
                                    {{ substr($doctor->name, 0, 1) }}
                                </div>
                                <p class="text-sm font-semibold text-gray-800">{{ $doctor->name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-xs text-gray-600">
                            {{ $doctor->email }}
                        </td>
                        <td class="px-6 py-3.5 text-xs text-gray-600">
                            {{ $doctor->phone_number ?? '-' }}
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <a href="{{ route('admin.doctors.show', $doctor) }}" class="inline-block text-xs bg-teal-50 text-[#0c5959] px-3 py-1.5 rounded-lg font-bold hover:bg-teal-100 transition-colors">
                                Verifikasi Berkas
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">Tidak ada pengajuan verifikasi dokter saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Quick Actions Panel -->
        <div class="space-y-5">
            <div class="bg-gradient-to-br from-[#0c5959] to-[#1a8a8a] rounded-2xl p-6 text-white shadow-md">
                <h3 class="font-bold text-lg mb-2">Tambah Berita Baru</h3>
                <p class="text-sm text-white/70 mb-5">Publikasikan artikel atau informasi kesehatan mental terbaru.</p>
                <a href="{{ route('admin.news.create') }}"
                    class="inline-flex items-center gap-2 bg-white text-[#0c5959] px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-white/90 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Berita
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4">Ringkasan Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>
                            <span class="text-sm text-gray-600">Published</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $totalPublished }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                        <div class="bg-green-500 h-1.5 rounded-full transition-all"
                            style="width: {{ $totalNews > 0 ? ($totalPublished / $totalNews * 100) : 0 }}%"></div>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-gray-400 rounded-full"></span>
                            <span class="text-sm text-gray-600">Draft</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $totalDraft }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                        <div class="bg-gray-400 h-1.5 rounded-full transition-all"
                            style="width: {{ $totalNews > 0 ? ($totalDraft / $totalNews * 100) : 0 }}%"></div>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-amber-400 rounded-full"></span>
                            <span class="text-sm text-gray-600">Highlight</span>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ \App\Models\News::where('is_highlight', true)->count() }}</span>
                    </div>
                </div>
                <a href="{{ route('admin.news.index') }}"
                    class="mt-5 w-full flex items-center justify-center gap-2 py-2.5 border border-gray-200 hover:bg-gray-50 rounded-xl text-sm font-semibold text-gray-700 transition-colors">
                    Kelola Semua Berita →
                </a>
            </div>
        </div>
    </div>

</x-layouts.admin>
