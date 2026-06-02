<x-layouts.admin title="Manajemen Pengguna - Admin Mental Guide">
    <x-slot name="pageTitle">Manajemen Pengguna</x-slot>
    <x-slot name="pageSubtitle">Kelola akun administrator, mitra dokter, dan pengguna umum platform Mental Guide</x-slot>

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
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Total Users -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg">Semua</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalUsers }}</p>
            <p class="text-sm font-semibold text-gray-500">Total Pengguna</p>
        </div>

        <!-- Card 2: Administrator -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-lg">Admin</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalAdmins }}</p>
            <p class="text-sm font-semibold text-gray-500">Administrator</p>
        </div>

        <!-- Card 3: Mitra Dokter -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-[#0c5959] bg-teal-50 px-2 py-0.5 rounded-lg">Dokter</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalDoctors }}</p>
            <p class="text-sm font-semibold text-gray-500">Mitra Dokter</p>
        </div>

        <!-- Card 4: Pengguna Umum -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">User</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $totalRegularUsers }}</p>
            <p class="text-sm font-semibold text-gray-500">Pengguna Umum</p>
        </div>
    </div>

    <!-- Header Action Bar & Filter -->
    <div class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3 flex-1">
            <!-- Search -->
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, nomor HP..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
            </div>

            <!-- Role Filter -->
            <select name="role" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all cursor-pointer">
                <option value="">Semua Peran (Role)</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="doctor" {{ request('role') === 'doctor' ? 'selected' : '' }}>Mitra Dokter</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Pengguna Umum</option>
            </select>

            <!-- Status Filter -->
            <select name="status" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all cursor-pointer">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <!-- Reset Button -->
            @if(request()->anyFilled(['search', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}" 
                   class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                    Reset
                </a>
            @endif
        </form>

        <button type="button" onclick="openCreateModal()"
            class="inline-flex items-center justify-center gap-2 bg-[#0c5959] hover:bg-[#0a4747] text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-sm whitespace-nowrap cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            Tambah Pengguna
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider bg-gray-50/60 border-b border-gray-100">
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">Kontak HP</th>
                        <th class="px-6 py-4">Peran (Role)</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4">Bergabung</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/30 transition-colors group">
                        <!-- User Name & Email -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <!-- Avatar -->
                                <div class="w-10 h-10 rounded-xl flex-shrink-0 flex items-center justify-center font-bold text-sm shadow-sm
                                    @if($user->role === 'admin')
                                        bg-indigo-50 text-indigo-600 border border-indigo-100
                                    @elseif($user->role === 'doctor')
                                        bg-teal-50 text-[#0c5959] border border-teal-100
                                    @else
                                        bg-emerald-50 text-emerald-700 border border-emerald-100
                                    @endif">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-800 line-clamp-1 flex items-center gap-1.5">
                                        {{ $user->name }}
                                        @if($user->id === auth()->id())
                                            <span class="text-[9px] bg-gray-150 text-gray-500 px-1.5 py-0.5 rounded-full font-medium">Anda</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Phone Number -->
                        <td class="px-6 py-4 text-xs font-semibold text-gray-600">
                            {{ $user->phone_number ?? '-' }}
                        </td>

                        <!-- Role Badge -->
                        <td class="px-6 py-4">
                            @if($user->role === 'admin')
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-lg">
                                    🛡️ Admin
                                </span>
                            @elseif($user->role === 'doctor')
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#0c5959] bg-teal-50 border border-teal-100 px-2.5 py-1 rounded-lg">
                                    🩺 Dokter
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-lg">
                                    👤 User
                                </span>
                            @endif
                        </td>

                        <!-- Status Checkbox Toggle -->
                        <td class="px-6 py-4 text-center">
                            @if($user->id === auth()->id())
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-green-700 bg-green-50 px-3 py-1.5 rounded-full shadow-sm cursor-not-allowed">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Aktif
                                </span>
                            @else
                                <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                        class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm cursor-pointer transition-all duration-250
                                            @if($user->is_active)
                                                text-green-700 bg-green-50 border border-green-150 hover:bg-green-100
                                            @else
                                                text-gray-500 bg-gray-50 border border-gray-200 hover:bg-gray-100
                                            @endif"
                                        title="Klik untuk mengubah status">
                                        <span class="w-1.5 h-1.5 rounded-full @if($user->is_active) bg-green-500 @else bg-gray-400 @endif"></span>
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            @endif
                        </td>

                        <!-- Created At -->
                        <td class="px-6 py-4 text-xs text-gray-400 whitespace-nowrap">
                            {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                        </td>

                        <!-- Action Buttons -->
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 md:opacity-0 md:group-hover:opacity-100 transition-opacity duration-200">
                                <!-- Edit Button -->
                                <button type="button" title="Edit Pengguna"
                                    onclick="openEditModal({{ json_encode([
                                        'id' => $user->id,
                                        'name' => $user->name,
                                        'email' => $user->email,
                                        'role' => $user->role,
                                        'phone_number' => $user->phone_number,
                                        'is_active' => $user->is_active ? 1 : 0
                                    ]) }})"
                                    class="w-8 h-8 rounded-lg bg-teal-50 hover:bg-teal-100 flex items-center justify-center text-[#0c5959] transition-colors cursor-pointer shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>

                                <!-- Delete Button -->
                                @if($user->id === auth()->id())
                                    <button type="button" disabled title="Tidak dapat menghapus diri sendiri"
                                        class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @else
                                    <button type="button" title="Hapus Pengguna"
                                        onclick="openDeleteModal({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                        class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-500 transition-colors cursor-pointer shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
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
                                <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-400">Pengguna tidak ditemukan</p>
                                <p class="text-xs text-gray-300">
                                    @if(request()->anyFilled(['search', 'role', 'status']))
                                        Hasil pencarian tidak cocok dengan filter Anda. <a href="{{ route('admin.users.index') }}" class="text-[#0c5959] font-bold hover:underline">Reset pencarian</a>
                                    @else
                                        Mulai dengan menambahkan data pengguna pertama Anda.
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
        @if($users->hasPages())
        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-400">
                Menampilkan <span class="font-semibold text-gray-700">{{ $users->firstItem() }}</span>–<span class="font-semibold text-gray-700">{{ $users->lastItem() }}</span>
                dari <span class="font-semibold text-gray-700">{{ $users->total() }}</span> pengguna
            </p>
            <div class="flex items-center gap-1">
                {{-- Prev --}}
                @if($users->onFirstPage())
                    <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed bg-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors bg-white shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Pages --}}
                @foreach($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                    @if($page == $users->currentPage())
                        <span class="w-8 h-8 rounded-lg bg-[#0c5959] text-white text-sm font-semibold flex items-center justify-center shadow-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors flex items-center justify-center bg-white shadow-sm">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors bg-white shadow-sm">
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
            <p class="text-sm text-gray-400">Total: <span class="font-semibold text-gray-700">{{ $users->total() }}</span> pengguna</p>
        </div>
        @endif
    </div>

    <!-- ===================== MODALS ===================== -->

    <!-- CREATE USER MODAL -->
    <div id="create-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-lg w-full mx-4 transform scale-95 transition-transform duration-300 overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-50 rounded-xl flex items-center justify-center text-[#0c5959]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Tambah Pengguna Baru</h3>
                        <p class="text-xs text-gray-400">Daftarkan akun administrator, dokter atau pengguna umum</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateModal()" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Validation Errors Specific to Create -->
            @if($errors->any() && session('modal_open') === 'create')
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-xs mb-6 space-y-1">
                    <p class="font-bold">Harap perbaiki kesalahan berikut:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="modal_type" value="create">

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ session('modal_open') === 'create' ? old('name') : '' }}" required placeholder="Contoh: dr. John Doe, M.Psi"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" value="{{ session('modal_open') === 'create' ? old('email') : '' }}" required placeholder="email@contoh.com"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nomor HP / WhatsApp (Opsional)</label>
                    <input type="text" name="phone_number" value="{{ session('modal_open') === 'create' ? old('phone_number') : '' }}" placeholder="08xxxxxxxxxx"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Peran (Role)</label>
                    <select name="role" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all cursor-pointer">
                        <option value="user" {{ (session('modal_open') === 'create' && old('role') === 'user') ? 'selected' : '' }}>Pengguna Umum</option>
                        <option value="doctor" {{ (session('modal_open') === 'create' && old('role') === 'doctor') ? 'selected' : '' }}>Mitra Dokter</option>
                        <option value="admin" {{ (session('modal_open') === 'create' && old('role') === 'admin') ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>

                <!-- Is Active -->
                <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-150">
                    <input type="checkbox" name="is_active" id="create-is-active" value="1" checked
                        class="w-4 h-4 text-[#0c5959] border-gray-300 rounded focus:ring-[#0c5959] cursor-pointer">
                    <div>
                        <label for="create-is-active" class="text-xs font-bold text-gray-800 cursor-pointer block select-none">Aktifkan Akun</label>
                        <span class="text-[10px] text-gray-400 block select-none">Akun langsung aktif dan dapat masuk ke platform setelah dibuat.</span>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex gap-3 border-t border-gray-100 pt-6 mt-6">
                    <button type="button" onclick="closeCreateModal()" class="flex-1 py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-semibold transition-colors cursor-pointer text-center">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-2.5 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-xl text-sm font-semibold transition-all shadow-sm cursor-pointer">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT USER MODAL -->
    <div id="edit-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-lg w-full mx-4 transform scale-95 transition-transform duration-300 overflow-y-auto max-h-[90vh]">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-50 rounded-xl flex items-center justify-center text-[#0c5959]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Ubah Data Pengguna</h3>
                        <p class="text-xs text-gray-400">Modifikasi informasi profil dan otorisasi pengguna</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Validation Errors Specific to Edit -->
            @if($errors->any() && session('modal_open') === 'edit')
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-xs mb-6 space-y-1">
                    <p class="font-bold">Harap perbaiki kesalahan berikut:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="edit-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="modal_type" value="edit">

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" id="edit-name" required placeholder="Contoh: dr. John Doe, M.Psi"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" id="edit-email" required placeholder="email@contoh.com"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin diubah"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                    <span class="text-[10px] text-gray-400 mt-1 block">Minimal 8 karakter. Biarkan kosong untuk tetap memakai password lama.</span>
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nomor HP / WhatsApp (Opsional)</label>
                    <input type="text" name="phone_number" id="edit-phone" placeholder="08xxxxxxxxxx"
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all">
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Peran (Role)</label>
                    <select name="role" id="edit-role" required
                        class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] focus:bg-white transition-all cursor-pointer">
                        <option value="user">Pengguna Umum</option>
                        <option value="doctor">Mitra Dokter</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <!-- Is Active -->
                <div class="flex items-center gap-3 bg-gray-50 p-4 rounded-xl border border-gray-150" id="edit-active-container">
                    <input type="checkbox" name="is_active" id="edit-is-active" value="1"
                        class="w-4 h-4 text-[#0c5959] border-gray-300 rounded focus:ring-[#0c5959] cursor-pointer">
                    <div>
                        <label for="edit-is-active" class="text-xs font-bold text-gray-800 cursor-pointer block select-none">Aktifkan Akun</label>
                        <span class="text-[10px] text-gray-400 block select-none">Tandai untuk membolehkan pengguna mengakses platform.</span>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex gap-3 border-t border-gray-100 pt-6 mt-6">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl text-sm font-semibold transition-colors cursor-pointer text-center">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-2.5 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-xl text-sm font-semibold transition-all shadow-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE USER MODAL -->
    <div id="delete-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-md w-full mx-4 transform scale-95 transition-transform duration-300">
            <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-5 text-red-500">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Akun Pengguna?</h3>
            <p class="text-sm text-gray-500 text-center mb-1">Anda akan menghapus akun pengguna berikut secara permanen:</p>
            <p id="delete-user-name" class="text-sm font-bold text-gray-800 text-center mb-6 line-clamp-1 bg-gray-50 px-4 py-2 rounded-xl border border-gray-100"></p>
            <p class="text-xs text-red-500 text-center mb-6 font-semibold flex items-center justify-center gap-1">
                ⚠️ Peringatan: Tindakan ini tidak dapat dibatalkan!
            </p>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer text-center">
                    Batal
                </button>
                <form id="delete-form" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition-colors cursor-pointer">
                        Ya, Hapus Akun
                    </button>
                </form>
            </div>
        </div>
    </div>


    <!-- ===================== JAVASCRIPT ===================== -->
    <script>
        // Modal Helper Functions
        function toggleModalEl(modalId, show) {
            const modal = document.getElementById(modalId);
            if (!modal) return;

            if (show) {
                modal.classList.remove('hidden');
                // Force layout reflow before triggering CSS transitions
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
                }, 300); // matches the transition-opacity duration
            }
        }

        // --- Create Modal ---
        function openCreateModal() {
            toggleModalEl('create-modal', true);
        }
        function closeCreateModal() {
            toggleModalEl('create-modal', false);
        }

        // --- Edit Modal ---
        function openEditModal(userData) {
            document.getElementById('edit-form').action = '/admin/users/' + userData.id;
            document.getElementById('edit-name').value = userData.name;
            document.getElementById('edit-email').value = userData.email;
            document.getElementById('edit-role').value = userData.role;
            document.getElementById('edit-phone').value = userData.phone_number || '';
            
            const checkbox = document.getElementById('edit-is-active');
            checkbox.checked = parseInt(userData.is_active) === 1;

            // Prevent self deactivation toggle
            const currentUserId = {{ auth()->id() }};
            const activeContainer = document.getElementById('edit-active-container');
            if (parseInt(userData.id) === currentUserId) {
                activeContainer.classList.add('hidden');
                checkbox.checked = true; // force active
            } else {
                activeContainer.classList.remove('hidden');
            }

            toggleModalEl('edit-modal', true);
        }
        function closeEditModal() {
            toggleModalEl('edit-modal', false);
        }

        // --- Delete Modal ---
        function openDeleteModal(id, name) {
            document.getElementById('delete-user-name').textContent = name;
            document.getElementById('delete-form').action = '/admin/users/' + id;
            toggleModalEl('delete-modal', true);
        }
        function closeDeleteModal() {
            toggleModalEl('delete-modal', false);
        }

        // Clicking outside modal closes it
        ['create-modal', 'edit-modal', 'delete-modal'].forEach(id => {
            const modal = document.getElementById(id);
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        if (id === 'create-modal') closeCreateModal();
                        if (id === 'edit-modal') closeEditModal();
                        if (id === 'delete-modal') closeDeleteModal();
                    }
                });
            }
        });

        // AUTO-OPEN MODALS ON VALIDATION ERRORS
        document.addEventListener('DOMContentLoaded', function() {
            @if($errors->any())
                @if(session('modal_open') === 'create')
                    openCreateModal();
                @elseif(session('modal_open') === 'edit' && session('edit_user_id'))
                    // Prepopulate with old input
                    openEditModal({
                        id: "{{ session('edit_user_id') }}",
                        name: "{{ old('name') }}",
                        email: "{{ old('email') }}",
                        role: "{{ old('role') }}",
                        phone_number: "{{ old('phone_number') }}",
                        is_active: "{{ old('is_active') ? 1 : 0 }}"
                    });
                @endif
            @endif
        });
    </script>

    <!-- Custom CSS Animation for smooth fade in -->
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
