<x-layouts.app title="News & Articles - Mental Guide">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-br from-[#0c5959] via-[#116a6a] to-[#217070] text-white py-16 px-6">
        <!-- Background Grid Decoration -->
        <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 60px 60px;"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-teal-400/20 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 rounded-full bg-[#9ad6c1]/20 blur-3xl"></div>

        <div class="max-w-7xl mx-auto text-center relative z-10">
            <span class="px-4 py-1.5 bg-white/10 backdrop-blur-md rounded-full text-xs font-semibold tracking-wider text-[#9ad6c1] uppercase mb-4 inline-block">Mental Guide Blog</span>
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
                Explore Our Mental Wellness Articles
            </h1>
            <p class="text-base md:text-lg text-white/80 max-w-2xl mx-auto leading-relaxed">
                Stay updated with the latest psychological insights, wellness tips, and AI-driven health resources handpicked for your mindfulness journey.
            </p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- LEFT CONTENT: Search, Categories, Filters -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Search Box -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                    <h3 class="font-bold text-gray-800 mb-4 text-sm tracking-wide uppercase">Search Article</h3>
                    <form action="{{ route('news.index') }}" method="GET" class="relative">
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Type keywords..." 
                            class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#0c5959]/20 focus:border-[#0c5959] transition-all"
                        >
                        <span class="absolute left-3 top-3.5 text-gray-400">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('tag'))
                            <input type="hidden" name="tag" value="{{ request('tag') }}">
                        @endif
                    </form>
                </div>

                <!-- Categories -->
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                    <h3 class="font-bold text-gray-800 mb-4 text-sm tracking-wide uppercase">Categories</h3>
                    <div class="space-y-2">
                        <a href="{{ route('news.index', request()->except(['category', 'page'])) }}" 
                           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ !request('category') ? 'bg-[#0c5959]/10 text-[#0c5959] font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                            <span>All Categories</span>
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">
                                {{ \App\Models\News::where('status', 'published')->count() }}
                            </span>
                        </a>
                        @foreach($categories as $cat)
                        <a href="{{ route('news.index', array_merge(request()->query(), ['category' => $cat->category, 'page' => 1])) }}" 
                           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request('category') === $cat->category ? 'bg-[#0c5959]/10 text-[#0c5959] font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                            <span class="capitalize">{{ $cat->category }}</span>
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-bold">{{ $cat->count }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Clear Filters Button -->
                @if(request('search') || request('category') || request('tag'))
                <a href="{{ route('news.index') }}" 
                   class="w-full flex items-center justify-center gap-2 py-3 border border-dashed border-red-200 hover:border-red-400 text-red-500 hover:bg-red-50/30 rounded-xl text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Clear Filters
                </a>
                @endif
            </div>

            <!-- RIGHT CONTENT: News Listing -->
            <div class="lg:col-span-3 space-y-8">
                
                <!-- FEATURED / HERO ARTICLE SECTION (Only on first page and when no searching) -->
                @if($featuredNews && !request('search') && !request('category') && !request('tag') && (!request('page') || request('page') == 1))
                <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.03)] hover:shadow-[0_12px_40px_rgb(0,0,0,0.06)] transition-all duration-300 group">
                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <!-- Image -->
                        <div class="relative min-h-[250px] md:min-h-[350px] bg-gray-50 overflow-hidden">
                            @if($featuredNews->thumbnail)
                                <img src="{{ asset('storage/' . $featuredNews->thumbnail) }}" alt="{{ $featuredNews->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-teal-50 to-[#9ad6c1]/20 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-[#0c5959]/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span class="bg-[#0c5959] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Featured</span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8 flex flex-col justify-between">
                            <div class="space-y-4">
                                <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                                    <span class="text-[#0c5959] font-bold uppercase tracking-wider capitalize">{{ $featuredNews->category }}</span>
                                    <span>•</span>
                                    <span>{{ $featuredNews->published_at ? $featuredNews->published_at->format('M d, Y') : $featuredNews->created_at->format('M d, Y') }}</span>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 group-hover:text-[#0c5959] transition-colors leading-tight">
                                    <a href="{{ route('news.show', $featuredNews->id) }}">{{ $featuredNews->title }}</a>
                                </h2>
                                <p class="text-sm text-gray-600 line-clamp-3 leading-relaxed">
                                    {{ $featuredNews->subtitle ?? strip_tags($featuredNews->content) }}
                                </p>
                            </div>

                            <div class="pt-6 border-t border-gray-50 flex items-center justify-between mt-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#0c5959]/10 flex items-center justify-center font-bold text-xs text-[#0c5959]">
                                        {{ strtoupper(substr($featuredNews->author, 0, 1)) }}
                                    </div>
                                    <span class="text-xs font-semibold text-gray-700">{{ $featuredNews->author }}</span>
                                </div>
                                <a href="{{ route('news.show', $featuredNews->id) }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#0c5959] hover:underline">
                                    Read Article
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- ARTICLES GRID -->
                <div>
                    @if(!request('search') && !request('category') && !request('tag'))
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Latest Articles</h3>
                    @else
                    <h3 class="text-lg font-bold text-gray-800 mb-6">
                        Search results for 
                        @if(request('search')) '<span class="text-[#0c5959]">{{ request('search') }}</span>' @endif
                        @if(request('category')) in category '<span class="text-[#0c5959] capitalize">{{ request('category') }}</span>' @endif
                        @if(request('tag')) with tag '<span class="text-[#0c5959]">#{{ request('tag') }}</span>' @endif
                    </h3>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($news as $item)
                        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 transition-all duration-300 flex flex-col h-full group">
                            <!-- Thumbnail -->
                            <div class="relative h-48 bg-gray-50 overflow-hidden flex-shrink-0">
                                @if($item->thumbnail)
                                    <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-teal-50 to-[#9ad6c1]/10 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-[#0c5959]/10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="bg-white/95 backdrop-blur-md text-[#0c5959] text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider shadow-sm capitalize">
                                        {{ $item->category }}
                                    </span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6 flex flex-col justify-between flex-1">
                                <div class="space-y-3">
                                    <span class="text-[10px] font-semibold text-gray-400">
                                        {{ $item->published_at ? $item->published_at->format('M d, Y') : $item->created_at->format('M d, Y') }}
                                    </span>
                                    <h4 class="font-bold text-gray-900 group-hover:text-[#0c5959] transition-colors leading-snug line-clamp-2">
                                        <a href="{{ route('news.show', $item->id) }}">{{ $item->title }}</a>
                                    </h4>
                                    <p class="text-xs text-gray-500 line-clamp-3 leading-relaxed">
                                        {{ $item->subtitle ?? strip_tags($item->content) }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-gray-50 mt-6 flex items-center justify-between flex-shrink-0">
                                    <span class="text-[11px] font-medium text-gray-600">By {{ $item->author }}</span>
                                    <a href="{{ route('news.show', $item->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0c5959] hover:underline">
                                        Read
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-2 bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-800 mb-1">No articles found</h4>
                            <p class="text-xs text-gray-500 max-w-sm mx-auto">
                                We couldn't find any articles matching your filters. Try widening your search keywords or resetting categories.
                            </p>
                            <a href="{{ route('news.index') }}" class="mt-4 inline-block px-5 py-2.5 bg-[#0c5959] hover:bg-[#0a4747] text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                                Reset Filters
                            </a>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- PAGINATION -->
                @if($news->hasPages())
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        Showing {{ $news->firstItem() ?? 0 }} to {{ $news->lastItem() ?? 0 }} of {{ $news->total() }} articles
                    </p>
                    <div class="flex items-center gap-1.5">
                        {{-- Prev --}}
                        @if($news->onFirstPage())
                            <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        @else
                            <a href="{{ $news->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-[#0c5959] hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </a>
                        @endif

                        {{-- Pages --}}
                        @foreach($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                            @if($page == $news->currentPage())
                                <span class="w-8 h-8 rounded-lg bg-[#0c5959] text-white text-xs font-bold flex items-center justify-center shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-[#0c5959] hover:text-white transition-all flex items-center justify-center">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Next --}}
                        @if($news->hasMorePages())
                            <a href="{{ $news->nextPageUrl() }}" class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-500 hover:bg-[#0c5959] hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <span class="w-8 h-8 rounded-lg border border-gray-100 flex items-center justify-center text-gray-300 cursor-not-allowed">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        @endif
                    </div>
                </div>
                @endif

            </div>

        </div>
    </div>
</x-layouts.app>
