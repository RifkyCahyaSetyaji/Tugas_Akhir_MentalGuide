<x-layouts.admin title="Riwayat Tes Mental - Admin Mental Guide">
    <x-slot name="pageTitle">Riwayat Tes Mental</x-slot>
    <x-slot name="pageSubtitle">Pantau dan analisis hasil tes kesehatan mental seluruh pengguna platform</x-slot>

    {{-- ===================== STATS CARDS ===================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        {{-- Total Tests --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-lg">Total</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ number_format($totalTests) }}</p>
            <p class="text-sm font-semibold text-gray-500">Total Tes Dilakukan</p>
        </div>

        {{-- Normal Count --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-lg">Normal</span>
            </div>
            <p class="text-3xl font-extrabold text-green-600 mb-1">{{ $normalCount }}</p>
            <p class="text-sm font-semibold text-gray-500">Hasil Kondisi Normal</p>
        </div>

        {{-- Critical Count --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded-lg">Kritis</span>
            </div>
            <p class="text-3xl font-extrabold text-red-500 mb-1">{{ $criticalCount }}</p>
            <p class="text-sm font-semibold text-gray-500">Kasus Berat & Parah</p>
        </div>

        {{-- Average Score --}}
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#0c5959]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-[#0c5959] bg-teal-50 px-2 py-0.5 rounded-lg">Rata-rata</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 mb-1">{{ $avgScore }}<span class="text-lg text-gray-400 font-semibold">/100</span></p>
            <p class="text-sm font-semibold text-gray-500">Skor Rata-rata</p>
        </div>
    </div>

    {{-- ===================== SEVERITY DISTRIBUTION ===================== --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Distribusi Tingkat Keparahan</h3>
                <p class="text-xs text-gray-400 mt-0.5">Persentase hasil tes berdasarkan kategori keparahan</p>
            </div>
            <div class="text-xs text-gray-400 bg-gray-50 px-3 py-1.5 rounded-lg font-medium">{{ $totalTests }} total tes</div>
        </div>

        @php
            $severityConfig = [
                'Normal'  => ['bar' => 'bg-green-500',  'text' => 'text-green-700',  'bg' => 'bg-green-50'],
                'Ringan'  => ['bar' => 'bg-blue-500',   'text' => 'text-blue-700',   'bg' => 'bg-blue-50'],
                'Sedang'  => ['bar' => 'bg-amber-400',  'text' => 'text-amber-700',  'bg' => 'bg-amber-50'],
                'Berat'   => ['bar' => 'bg-orange-500', 'text' => 'text-orange-700', 'bg' => 'bg-orange-50'],
                'Parah'   => ['bar' => 'bg-red-500',    'text' => 'text-red-700',    'bg' => 'bg-red-50'],
            ];
        @endphp

        <div class="space-y-3">
            @foreach($severityDistribution as $label => $count)
            @php
                $pct = $totalTests > 0 ? round(($count / $totalTests) * 100, 1) : 0;
                $cfg = $severityConfig[$label] ?? ['bar'=>'bg-gray-400','text'=>'text-gray-700','bg'=>'bg-gray-50'];
            @endphp
            <div class="flex items-center gap-4">
                <span class="w-16 text-xs font-semibold {{ $cfg['text'] }} text-right flex-shrink-0">{{ $label }}</span>
                <div class="flex-1 bg-gray-100 rounded-full h-2.5 overflow-hidden">
                    <div class="{{ $cfg['bar'] }} h-full rounded-full transition-all duration-700"
                         style="width: {{ $pct }}%"></div>
                </div>
                <div class="w-20 flex items-center justify-end gap-2 flex-shrink-0">
                    <span class="text-xs font-bold text-gray-700">{{ $count }}</span>
                    <span class="text-[10px] font-semibold {{ $cfg['text'] }} {{ $cfg['bg'] }} px-1.5 py-0.5 rounded-md">{{ $pct }}%</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ===================== FILTER BAR ===================== --}}
    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.mental-tests.index') }}" class="flex flex-col md:flex-row items-stretch md:items-center gap-3 flex-1">

            {{-- Search --}}
            <div class="relative flex-1 max-w-lg">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengguna..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all">
            </div>

            {{-- Severity Filter --}}
            <select name="severity" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all cursor-pointer">
                <option value="">Semua Keparahan</option>
                @foreach(['Normal','Ringan','Sedang','Berat','Parah'] as $sev)
                    <option value="{{ $sev }}" {{ request('severity') === $sev ? 'selected' : '' }}>{{ $sev }}</option>
                @endforeach
            </select>

            {{-- Category Filter --}}
            <select name="category" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#0c5959]/30 focus:border-[#0c5959] transition-all cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach(['Depresi','Kecemasan','Stres','Bipolar','PTSD'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            {{-- Search button --}}
            <button type="submit"
                class="px-5 py-2.5 bg-[#0c5959] hover:bg-[#0a4747] text-white text-sm font-semibold rounded-xl transition-colors shadow-sm flex items-center gap-2 justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cari
            </button>

            {{-- Reset --}}
            @if(request()->anyFilled(['search', 'severity', 'category']))
                <a href="{{ route('admin.mental-tests.index') }}"
                   class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-colors flex items-center justify-center shadow-sm">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ===================== TABLE ===================== --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Log Hasil Tes Mental</h3>
                <p class="text-xs text-gray-400 mt-0.5">Menampilkan {{ $tests->firstItem() ?? 0 }}–{{ $tests->lastItem() ?? 0 }} dari {{ $tests->total() }} hasil tes</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider bg-gray-50/60 border-b border-gray-100">
                        <th class="px-6 py-4">#</th>
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">Kategori Tes</th>
                        <th class="px-6 py-4 text-center">Skor</th>
                        <th class="px-6 py-4 text-center">Tingkat Keparahan</th>
                        <th class="px-6 py-4">Rekomendasi</th>
                        <th class="px-6 py-4">Waktu Tes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tests as $test)
                    @php
                        $severityStyles = [
                            'Normal'  => 'text-green-700 bg-green-50 border-green-200',
                            'Ringan'  => 'text-blue-700 bg-blue-50 border-blue-200',
                            'Sedang'  => 'text-amber-700 bg-amber-50 border-amber-200',
                            'Berat'   => 'text-orange-700 bg-orange-50 border-orange-200',
                            'Parah'   => 'text-red-700 bg-red-50 border-red-200',
                        ];
                        $scoreBarColors = [
                            'Normal'  => 'bg-green-500',
                            'Ringan'  => 'bg-blue-500',
                            'Sedang'  => 'bg-amber-400',
                            'Berat'   => 'bg-orange-500',
                            'Parah'   => 'bg-red-500',
                        ];
                        $style    = $severityStyles[$test['severity']] ?? 'text-gray-700 bg-gray-50 border-gray-200';
                        $barColor = $scoreBarColors[$test['severity']] ?? 'bg-gray-400';
                    @endphp
                    <tr class="hover:bg-gray-50/30 transition-colors group">

                        {{-- Row number --}}
                        <td class="px-6 py-4 text-xs text-gray-400 font-medium">
                            {{ ($tests->currentPage() - 1) * $tests->perPage() + $loop->iteration }}
                        </td>

                        {{-- User --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0c5959] to-[#1a8a8a] flex items-center justify-center text-white font-bold text-xs shadow-sm flex-shrink-0">
                                    {{ strtoupper(substr($test['user_name'], 0, 1)) }}
                                </div>
                                <p class="text-sm font-semibold text-gray-800 whitespace-nowrap">{{ $test['user_name'] }}</p>
                            </div>
                        </td>

                        {{-- Category --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0c5959] bg-teal-50 border border-teal-100 px-2.5 py-1 rounded-lg">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                {{ $test['category'] }}
                            </span>
                        </td>

                        {{-- Score with mini bar --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-col items-center gap-1">
                                <span class="text-sm font-extrabold text-gray-800">{{ $test['score'] }}</span>
                                <div class="w-14 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="{{ $barColor }} h-full rounded-full" style="width:{{ $test['score'] }}%"></div>
                                </div>
                            </div>
                        </td>

                        {{-- Severity Badge --}}
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1 text-xs font-bold border px-2.5 py-1 rounded-lg {{ $style }}">
                                @if($test['severity'] === 'Normal') ✅
                                @elseif($test['severity'] === 'Ringan') 🔵
                                @elseif($test['severity'] === 'Sedang') 🟡
                                @elseif($test['severity'] === 'Berat') 🟠
                                @else 🔴
                                @endif
                                {{ $test['severity'] }}
                            </span>
                        </td>

                        {{-- Recommendation --}}
                        <td class="px-6 py-4 max-w-xs">
                            <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $test['recommendation'] }}</p>
                        </td>

                        {{-- Taken At --}}
                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($test['taken_at'])->translatedFormat('d M Y') }}<br>
                            <span class="text-gray-400">{{ \Carbon\Carbon::parse($test['taken_at'])->format('H:i') }} WIB</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-300">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-400">Tidak ada data tes ditemukan</p>
                                @if(request()->anyFilled(['search', 'severity', 'category']))
                                    <a href="{{ route('admin.mental-tests.index') }}" class="text-xs text-[#0c5959] font-bold hover:underline">Reset filter</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===================== CUSTOM PAGINATION ===================== --}}
        @if($tests->hasPages())
        <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-400">
                Menampilkan <span class="font-semibold text-gray-700">{{ $tests->firstItem() }}</span>–<span class="font-semibold text-gray-700">{{ $tests->lastItem() }}</span>
                dari <span class="font-semibold text-gray-700">{{ $tests->total() }}</span> hasil tes
            </p>
            <div class="flex items-center gap-1">
                {{-- Prev --}}
                @if($tests->onFirstPage())
                    <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed bg-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <a href="{{ $tests->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors bg-white shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                @endif

                {{-- Page numbers --}}
                @foreach($tests->getUrlRange(max(1, $tests->currentPage() - 2), min($tests->lastPage(), $tests->currentPage() + 2)) as $page => $url)
                    @if($page == $tests->currentPage())
                        <span class="w-8 h-8 rounded-lg bg-[#0c5959] text-white text-sm font-semibold flex items-center justify-center shadow-md">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors flex items-center justify-center bg-white shadow-sm">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next --}}
                @if($tests->hasMorePages())
                    <a href="{{ $tests->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-gray-50 transition-colors bg-white shadow-sm">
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
            <p class="text-sm text-gray-400">Total: <span class="font-semibold text-gray-700">{{ $tests->total() }}</span> hasil tes</p>
        </div>
        @endif
    </div>

    {{-- ===================== CUSTOM STYLES ===================== --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    </style>

</x-layouts.admin>
