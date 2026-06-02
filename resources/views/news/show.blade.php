<x-layouts.app title="{{ $article->title }} - Mental Guide">
    
    <!-- Top Decorative Gradient Header -->
    <div class="bg-gradient-to-br from-[#0c5959]/5 to-[#9ad6c1]/10 border-b border-gray-100 py-10 px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Back to Articles -->
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0c5959] hover:underline mb-6 group">
                <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Articles
            </a>

            <!-- Badges -->
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="bg-[#0c5959] text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider capitalize shadow-sm">
                    {{ $article->category }}
                </span>
                @if($article->is_highlight)
                <span class="bg-amber-500 text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                    ⭐ Highlight
                </span>
                @endif
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight mb-4 tracking-tight">
                {{ $article->title }}
            </h1>

            @if($article->subtitle)
            <p class="text-base text-gray-500 font-medium mb-6 italic leading-relaxed">
                {{ $article->subtitle }}
            </p>
            @endif

            <!-- Author & Date -->
            <div class="flex items-center gap-3 pt-2">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#0c5959] to-[#1a8a8a] flex items-center justify-center text-white text-sm font-bold shadow-md">
                    {{ strtoupper(substr($article->author, 0, 1)) }}
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-800">By {{ $article->author }}</p>
                    <p class="text-[10px] text-gray-400 font-semibold mt-0.5">
                        Published on {{ $article->published_at ? $article->published_at->format('M d, Y • H:i') : $article->created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="space-y-8">
            
            <!-- Thumbnail / Main Image -->
            <div class="bg-white p-2 rounded-[2.5rem] border border-gray-100 shadow-[0_8px_30px_rgba(0,0,0,0.03)] overflow-hidden">
                <div class="relative w-full h-[250px] md:h-[450px] rounded-[2rem] bg-gray-50 overflow-hidden">
                    @if($article->thumbnail)
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-[#0c5959]/5 to-[#9ad6c1]/10 flex items-center justify-center">
                            <svg class="w-20 h-20 text-[#0c5959]/10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Article Body -->
            <div class="prose max-w-none text-gray-700 leading-relaxed space-y-6 text-[15px]">
                {!! $article->content !!}
            </div>

            <!-- Tags Display -->
            @if($article->tags)
            <div class="pt-6 border-t border-gray-100 flex flex-wrap gap-2 items-center">
                <span class="text-xs font-bold text-gray-400 mr-2 uppercase tracking-wider">Tags:</span>
                @foreach($article->tags_array as $tag)
                <a href="{{ route('news.index', ['tag' => $tag]) }}" 
                   class="bg-gray-100 hover:bg-[#0c5959]/10 text-gray-600 hover:text-[#0c5959] text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                    #{{ $tag }}
                </a>
                @endforeach
            </div>
            @endif

            <!-- Related Articles Section -->
            <div class="pt-12 border-t border-gray-100 mt-16">
                <h3 class="text-xl font-bold text-gray-900 mb-8">Related Articles You Might Like</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedArticles as $item)
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.01)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.04)] transition-all duration-300 flex flex-col h-full group">
                        <!-- Thumbnail -->
                        <div class="relative h-36 bg-gray-50 overflow-hidden flex-shrink-0">
                            @if($item->thumbnail)
                                <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-teal-50 to-[#9ad6c1]/10 flex items-center justify-center">
                                    <svg class="w-10 h-10 text-[#0c5959]/10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-2 left-2">
                                <span class="bg-white/95 backdrop-blur-md text-[#0c5959] text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider capitalize shadow-sm">
                                    {{ $item->category }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4 flex flex-col justify-between flex-1">
                            <div class="space-y-2">
                                <span class="text-[9px] font-semibold text-gray-400">{{ $item->published_at ? $item->published_at->format('M d, Y') : $item->created_at->format('M d, Y') }}</span>
                                <h4 class="font-bold text-gray-900 group-hover:text-[#0c5959] transition-colors leading-snug line-clamp-2 text-xs">
                                    <a href="{{ route('news.show', $item->id) }}">{{ $item->title }}</a>
                                </h4>
                            </div>
                            <div class="pt-3 border-t border-gray-50 mt-4 flex items-center justify-between flex-shrink-0">
                                <span class="text-[10px] font-semibold text-gray-600">By {{ $item->author }}</span>
                                <a href="{{ route('news.show', $item->id) }}" class="inline-flex items-center gap-0.5 text-[11px] font-bold text-[#0c5959] hover:underline">
                                    Read
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
