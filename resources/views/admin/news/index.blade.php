<x-layouts.admin title="Kelola Berita - Admin Mental Guide">
    <x-slot name="pageTitle">Kelola Berita</x-slot>
    <x-slot name="pageSubtitle">Manajemen artikel dan konten berita kesehatan mental</x-slot>

    <!-- Header Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.news.index') }}" class="flex items-center gap-3 flex-1 max-w-xl" id="filter-form">
            <!-- Search -->
            <div class="relative flex-1">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, kategori..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all"
                    oninput="debounceSubmit()">
            </div>
            <!-- Category Filter -->
            <select name="category" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach(['kesehatan' => 'Kesehatan', 'tips' => 'Tips & Trik', 'teknologi' => 'Teknologi', 'wellness' => 'Wellness', 'edukasi' => 'Edukasi', 'inspirasi' => 'Inspirasi'] as $val => $label)
                    <option value="{{ $val }}" {{ request('category') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <!-- Hidden status from tab -->
            <input type="hidden" name="status" id="filter-status-input" value="{{ request('status') }}">
        </form>

        <a href="{{ route('admin.news.create') }}"
            class="inline-flex items-center gap-2 bg-[#0c5959] hover:bg-[#0a4747] text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-sm whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Berita
        </a>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-3.5 rounded-xl text-sm font-medium">
        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-xl text-sm font-medium">
        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('error') }}
    </div>
    @endif

    <!-- News Table Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <!-- Status Tabs -->
        <div class="flex items-center gap-0 px-6 pt-5 border-b border-gray-100">
            @php
                $currentStatus = request('status', '');
                $tabs = [
                    ''          => "Semua ({$totalAll})",
                    'published' => "Published ({$totalPublished})",
                    'draft'     => "Draft ({$totalDraft})",
                ];
            @endphp
            @foreach($tabs as $statusVal => $label)
            <button
                onclick="setStatusTab('{{ $statusVal }}')"
                class="tab-btn text-sm font-semibold pb-3 px-4 border-b-2 transition-colors
                    {{ $currentStatus === $statusVal
                        ? 'border-[#0c5959] text-[#0c5959]'
                        : 'border-transparent text-gray-400 hover:text-gray-600' }}">
                {{ $label }}
            </button>
            @endforeach
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider bg-gray-50/60">
                        <th class="px-6 py-3.5">Berita</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Penulis</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($news as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-start gap-3">
                                <!-- Thumbnail -->
                                <div class="w-12 h-12 rounded-xl flex-shrink-0 overflow-hidden bg-gradient-to-br from-teal-100 to-teal-200 flex items-center justify-center">
                                    @if($item->thumbnail)
                                        <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-5 h-5 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 mb-0.5 flex-wrap">
                                        <p class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $item->title }}</p>
                                        @if($item->is_highlight)
                                        <span class="inline-flex items-center text-[10px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded-md flex-shrink-0">
                                            Highlight
                                        </span>
                                        @endif
                                    </div>
                                    @if($item->subtitle)
                                    <p class="text-xs text-gray-400 line-clamp-1">{{ $item->subtitle }}</p>
                                    @endif
                                    <!-- Tags -->
                                    @if($item->tags)
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($item->tags_array as $tag)
                                        <span class="text-[10px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded-md">#{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs bg-teal-50 text-[#0c5959] px-2.5 py-1 rounded-full font-medium capitalize">{{ $item->category }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#0c5959] to-[#1a8a8a] flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ strtoupper(substr($item->author, 0, 1)) }}
                                </div>
                                <span class="text-sm text-gray-600 truncate max-w-[120px]">{{ $item->author }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->status === 'published')
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>Published
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                            {{ $item->published_at ? $item->published_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <!-- Edit -->
                                <a href="{{ route('admin.news.edit', $item->id) }}" title="Edit"
                                    class="w-8 h-8 rounded-lg bg-teal-50 hover:bg-teal-100 flex items-center justify-center text-[#0c5959] transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <!-- Toggle Status -->
                                <form action="{{ route('admin.news.update', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="title" value="{{ $item->title }}">
                                    <input type="hidden" name="subtitle" value="{{ $item->subtitle }}">
                                    <input type="hidden" name="category" value="{{ $item->category }}">
                                    <input type="hidden" name="tags" value="{{ $item->tags }}">
                                    <input type="hidden" name="author" value="{{ $item->author }}">
                                    <input type="hidden" name="published_at" value="{{ $item->published_at?->format('Y-m-d\TH:i') }}">
                                    <input type="hidden" name="content" value="{{ $item->content }}">
                                    <input type="hidden" name="status" value="{{ $item->status === 'published' ? 'draft' : 'published' }}">
                                    <input type="hidden" name="is_highlight" value="{{ $item->is_highlight ? '1' : '0' }}">
                                    <button type="submit" title="{{ $item->status === 'published' ? 'Jadikan Draft' : 'Publish' }}"
                                        class="w-8 h-8 rounded-lg {{ $item->status === 'published' ? 'bg-amber-50 hover:bg-amber-100 text-amber-600' : 'bg-green-50 hover:bg-green-100 text-green-600' }} flex items-center justify-center transition-colors">
                                        @if($item->status === 'published')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        @endif
                                    </button>
                                </form>
                                <!-- Delete -->
                                <button type="button" title="Hapus" onclick="confirmDelete({{ $item->id }}, '{{ addslashes($item->title) }}')"
                                    class="w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 flex items-center justify-center text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-400">Belum ada berita</p>
                                <p class="text-xs text-gray-300">
                                    @if(request('search') || request('status') || request('category'))
                                        Tidak ada hasil yang cocok. <a href="{{ route('admin.news.index') }}" class="text-[#0c5959] hover:underline">Reset filter</a>
                                    @else
                                        Mulai dengan menambahkan berita pertama Anda.
                                    @endif
                                </p>
                                <a href="{{ route('admin.news.create') }}" class="mt-2 px-5 py-2 bg-[#0c5959] text-white rounded-xl text-sm font-semibold hover:bg-[#0a4747] transition-colors">
                                    + Tambah Berita
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($news->hasPages())
        <div class="px-6 py-4 border-t border-gray-50 flex items-center justify-between">
            <p class="text-sm text-gray-400">
                Menampilkan <span class="font-semibold text-gray-700">{{ $news->firstItem() }}</span>–<span class="font-semibold text-gray-700">{{ $news->lastItem() }}</span>
                dari <span class="font-semibold text-gray-700">{{ $news->total() }}</span> berita
            </p>
            <div class="flex items-center gap-1">
                {{-- Prev --}}
                @if($news->onFirstPage())
                    <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $news->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Pages --}}
                @foreach($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                    @if($page == $news->currentPage())
                        <span class="w-8 h-8 rounded-lg bg-[#0c5959] text-white text-sm font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors flex items-center justify-center">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if($news->hasMorePages())
                    <a href="{{ $news->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>
        </div>
        @else
        <div class="px-6 py-4 border-t border-gray-50">
            <p class="text-sm text-gray-400">Total: <span class="font-semibold text-gray-700">{{ $news->total() }}</span> berita</p>
        </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full mx-4 transform transition-all">
            <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Hapus Berita?</h3>
            <p class="text-sm text-gray-500 text-center mb-1">Anda akan menghapus:</p>
            <p id="delete-news-title" class="text-sm font-semibold text-gray-800 text-center mb-6 line-clamp-2 px-4"></p>
            <p class="text-xs text-red-500 text-center mb-6">Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex gap-3">
                <button onclick="closeModal()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <form id="delete-form" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition-colors">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Status tab filter
        function setStatusTab(status) {
            document.getElementById('filter-status-input').value = status;
            document.getElementById('filter-form').submit();
        }

        // Delete modal
        function confirmDelete(id, title) {
            document.getElementById('delete-news-title').textContent = title;
            document.getElementById('delete-form').action = '/admin/news/' + id;
            document.getElementById('delete-modal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Debounce search
        let searchTimer;
        function debounceSubmit() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                document.getElementById('filter-form').submit();
            }, 500);
        }
    </script>
</x-layouts.admin>
