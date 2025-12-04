<x-public-layout>
    <article class="bg-white">
        <!-- Hero Section -->
        <div class="w-full bg-gray-50 border-b border-gray-200">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
                <a href="{{ route('home') }}" class="inline-block mb-6 text-red-600 font-bold text-xs uppercase tracking-widest hover:underline">
                    &larr; Back to News
                </a>
                
                <div class="mb-6">
                    <span class="inline-block px-3 py-1 bg-red-100 text-red-800 text-xs font-bold uppercase tracking-wider rounded-full mb-4">
                        {{ $article->category->name ?? 'News' }}
                    </span>
                    <h1 class="font-headline font-black text-3xl md:text-5xl text-gray-900 leading-tight mb-6">
                        {{ $article->title }}
                    </h1>
                    <div class="flex items-center justify-center space-x-4 text-sm text-gray-500 font-ui">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold mr-2">
                                {{ substr($article->author ?? 'A', 0, 1) }}
                            </div>
                            <span class="font-bold text-gray-900">{{ $article->author ?? 'The Editorial Board' }}</span>
                        </div>
                        <span>&bull;</span>
                        <time datetime="{{ $article->published_at }}">{{ $article->published_at->format('F j, Y') }}</time>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Image -->
        @if($article->image_url)
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 mb-12">
                <div class="aspect-video w-full overflow-hidden rounded-xl shadow-lg">
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
                @if($article->source)
                    <p class="text-right text-xs text-gray-400 mt-2 font-ui">Image: {{ $article->source }}</p>
                @endif
            </div>
        @endif

        <!-- Content -->
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="prose prose-lg prose-red mx-auto font-body text-gray-800 leading-relaxed">
                <p class="lead text-xl text-gray-600 font-medium mb-8 border-l-4 border-red-600 pl-4 italic">
                    {{ Str::limit(strip_tags($article->content), 150) }}
                </p>
                
                {!! nl2br(e($article->content)) !!}
            </div>

            <!-- Share / Tags -->
            <div class="mt-12 pt-8 border-t border-gray-200 flex justify-between items-center">
                <div class="flex space-x-2">
                    <span class="text-sm font-bold text-gray-900">Share:</span>
                    <a href="#" class="text-gray-400 hover:text-blue-600"><span class="sr-only">Facebook</span>FB</a>
                    <a href="#" class="text-gray-400 hover:text-blue-400"><span class="sr-only">Twitter</span>TW</a>
                    <a href="#" class="text-gray-400 hover:text-green-600"><span class="sr-only">WhatsApp</span>WA</a>
                </div>
            </div>
        </div>

        <!-- Read Next Section -->
        <div class="bg-gray-50 border-t border-gray-200 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h3 class="font-headline font-bold text-2xl text-gray-900 mb-8">Read Next</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach(\App\Models\Article::where('id', '!=', $article->id)->latest()->take(3)->get() as $related)
                        <a href="{{ route('articles.show', $related) }}" class="group block">
                            <div class="aspect-video w-full mb-4 overflow-hidden rounded-lg bg-white shadow-sm">
                                @if($related->image_url)
                                    <img src="{{ $related->image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-full bg-gray-200"></div>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2 block">{{ $related->category->name ?? 'News' }}</span>
                            <h4 class="font-headline font-bold text-lg text-gray-900 group-hover:text-red-700 transition">
                                {{ $related->title }}
                            </h4>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </article>
</x-public-layout>
