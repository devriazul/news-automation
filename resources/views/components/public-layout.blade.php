<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Libre+Franklin:wght@300;400;500;700&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Merriweather:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .font-logo { font-family: 'UnifrakturMaguntia', cursive; }
            .font-headline { font-family: 'Playfair Display', serif; }
            .font-body { font-family: 'Merriweather', serif; }
            .font-ui { font-family: 'Libre Franklin', sans-serif; }
        </style>
    </head>
    <body class="font-body antialiased bg-white text-gray-900">
        <div class="min-h-screen flex flex-col">
            
            <!-- NYT Header -->
            <header class="border-b border-gray-300 mb-6">
                <!-- Top Bar -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex justify-between items-center text-[11px] font-ui font-bold text-gray-600 uppercase tracking-wider">
                    <div class="flex items-center space-x-4">
                        <span>{{ now()->format('l, F j, Y') }}</span>
                        <span class="hidden sm:inline">Today’s Paper</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-black">Account</a>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-black">Log in</a>
                        @endauth
                    </div>
                </div>

                <!-- Logo Section -->
                <div class="text-center py-4">
                    <a href="{{ route('home') }}" class="inline-block group">
                        <h1 class="text-4xl md:text-6xl lg:text-7xl font-logo text-black leading-none group-hover:opacity-80 transition-opacity">
                            The Daily News
                        </h1>
                    </a>
                </div>

                <!-- Navigation -->
                <div class="border-t border-b border-double border-gray-300 py-2">
                    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-center flex-wrap gap-x-6 gap-y-2">
                        @foreach(\App\Models\Category::take(8)->get() as $category)
                            <a href="#" class="text-[13px] font-ui font-bold text-gray-700 hover:bg-gray-100 px-2 py-1 rounded transition">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-grow">
                {{ $slot }}
            </main>

            <!-- Classic Footer -->
            <footer class="border-t border-gray-300 mt-12 bg-white pt-8 pb-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-8 mb-8">
                        <div class="col-span-2 md:col-span-1">
                            <h3 class="font-logo text-2xl mb-4">The Daily News</h3>
                        </div>
                        <div>
                            <h4 class="font-ui font-bold text-xs uppercase mb-3">News</h4>
                            <ul class="space-y-2 text-xs font-ui text-gray-600">
                                <li><a href="#" class="hover:underline">World</a></li>
                                <li><a href="#" class="hover:underline">Politics</a></li>
                                <li><a href="#" class="hover:underline">Business</a></li>
                                <li><a href="#" class="hover:underline">Tech</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-ui font-bold text-xs uppercase mb-3">Opinion</h4>
                            <ul class="space-y-2 text-xs font-ui text-gray-600">
                                <li><a href="#" class="hover:underline">Editorials</a></li>
                                <li><a href="#" class="hover:underline">Columnists</a></li>
                                <li><a href="#" class="hover:underline">Letters</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-ui font-bold text-xs uppercase mb-3">Arts</h4>
                            <ul class="space-y-2 text-xs font-ui text-gray-600">
                                <li><a href="#" class="hover:underline">Movies</a></li>
                                <li><a href="#" class="hover:underline">Music</a></li>
                                <li><a href="#" class="hover:underline">Books</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-ui font-bold text-xs uppercase mb-3">Living</h4>
                            <ul class="space-y-2 text-xs font-ui text-gray-600">
                                <li><a href="#" class="hover:underline">Style</a></li>
                                <li><a href="#" class="hover:underline">Food</a></li>
                                <li><a href="#" class="hover:underline">Travel</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4 text-center">
                        <p class="text-xs font-ui text-gray-500">&copy; {{ date('Y') }} The Daily News Company. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
