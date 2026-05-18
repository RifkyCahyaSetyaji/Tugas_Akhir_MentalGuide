<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'Mental Guide' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans antialiased text-gray-900 bg-white">
        <!-- Navigation -->
        <nav class="sticky top-4 z-50 flex items-center justify-between py-4 px-8 border border-white/50 max-w-7xl mx-auto w-[95%] bg-white/60 backdrop-blur-lg shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-2xl">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('src/Logo(Nama).svg') }}" alt="Mental Guide" class="h-8 w-auto">
                </a>
            </div>

            <!-- Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-[#0c5959]">
                <a href="#" class="hover:text-teal-700 transition-colors">Home</a>
                <a href="#" class="hover:text-teal-700 transition-colors">Consultation</a>
                <a href="#" class="hover:text-teal-700 transition-colors">News</a>
                <a href="#" class="hover:text-teal-700 transition-colors">InnerPeace</a>
                <a href="#" class="hover:text-teal-700 transition-colors">About</a>
            </div>

            <!-- Auth -->
            <div class="flex items-center">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-[#0c5959] hover:bg-[#0a4747] text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-[#0c5959] hover:bg-[#0a4747] text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                        Log in
                    </a>
                @endauth
            </div>
        </nav>

        <main>
            {{ $slot }}
        </main>
        
        <!-- Footer area -->
        <footer class="bg-[#0c5959] text-white py-12 px-10">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="bg-white p-1 rounded-sm flex items-center justify-center">
                            <img src="{{ asset('src/Logo.svg') }}" alt="JobHive" class="w-6 h-6">
                        </div>
                        <span class="font-bold text-xl tracking-tight">JobHive</span>
                    </div>
                    <p class="text-xs text-white/70 leading-relaxed pr-4">
                        Discover peace and inner balance with the help of AI that understands you. Explore your mental health journey today.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4 text-sm">AI Training</h4>
                    <ul class="text-xs text-white/70 space-y-2">
                        <li><a href="#" class="hover:text-white transition-colors">Model Guidelines</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Speaking</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Data Collection</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4 text-sm">Company</h4>
                    <ul class="text-xs text-white/70 space-y-2">
                        <li><a href="#" class="hover:text-white transition-colors">CV Templates</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">CV Check</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Statistics</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-semibold mb-4 text-sm">Learning Path</h4>
                    <ul class="text-xs text-white/70 space-y-2">
                        <li><a href="#" class="hover:text-white transition-colors">Jobs</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Skill Trainer</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Personality Test</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="max-w-7xl mx-auto mt-12 pt-6 border-t border-white/10 flex flex-col md:flex-row items-center justify-between">
                <p class="text-xs text-white/50">&copy; 2024. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
        </footer>
    </body>
</html>
