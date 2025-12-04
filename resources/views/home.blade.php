<x-public-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Featured Hero Section -->
        @if($featured->count() > 0)
            @php $mainArticle = $featured->first(); @endphp
            <div class="mb-16 group cursor-pointer">
                <a href="{{ route('articles.show', $mainArticle) }}" class="block">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                        <div class="aspect-video w-full overflow-hidden rounded-lg shadow-sm">
                            @if($mainArticle->image_url)
                                <img src="{{ $mainArticle->image_url }}" alt="{{ $mainArticle->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-in-out">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                            @endif
                        </div>
                        <div class="space-y-4">
                            <span class="inline-block px-3 py-1 bg-red-600 text-white text-xs font-bold uppercase tracking-wider rounded-full">
                                {{ $mainArticle->category->name ?? 'Top Story' }}
                            </span>
                            <h1 class="font-headline font-bold text-4xl md:text-5xl text-gray-900 leading-tight group-hover:text-gray-700 transition">
                                {{ $mainArticle->title }}
                            </h1>
                            <p class="font-body text-lg text-gray-600 leading-relaxed line-clamp-3">
                                {{ Str::limit(strip_tags($mainArticle->content), 200) }}
                            </p>
                            <div class="flex items-center text-sm text-gray-500 font-ui pt-2">
                                <span class="font-bold text-gray-900 mr-2">{{ $mainArticle->author ?? 'Editorial' }}</span>
                                <span>&bull; {{ $mainArticle->published_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endif

        <!-- Main News Grid -->
        <div class="mb-16">
            <div class="flex items-center justify-between mb-8 border-b border-gray-200 pb-4">
                <h2 class="font-headline font-bold text-3xl text-gray-900">Latest News</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featured->skip(1) as $article)
                    <article class="flex flex-col group h-full">
                        <a href="{{ route('articles.show', $article) }}" class="block flex-grow">
                            <div class="aspect-video w-full mb-4 overflow-hidden rounded-lg bg-gray-100 relative">
                                @if($article->image_url)
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-10 h-10 opacity-20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="px-2 py-1 bg-white/90 backdrop-blur-sm text-red-700 text-[10px] font-bold uppercase tracking-wider rounded shadow-sm">
                                        {{ $article->category->name ?? 'News' }}
                                    </span>
                                </div>
                            </div>
                            
                            <h3 class="font-headline font-bold text-xl text-gray-900 leading-snug mb-2 group-hover:text-red-700 transition-colors">
                                {{ $article->title }}
                            </h3>
                            
                            <p class="font-body text-sm text-gray-600 leading-relaxed line-clamp-3 mb-4">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>
                        </a>
                        
                        <div class="flex items-center justify-between text-xs text-gray-400 font-ui mt-auto pt-4 border-t border-gray-100">
                            <span>{{ $article->author ?? 'Staff Writer' }}</span>
                            <span class="flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $article->published_at->diffForHumans() }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

    </div>
</x-public-layout>
