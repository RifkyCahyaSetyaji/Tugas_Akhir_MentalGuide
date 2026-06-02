<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'Doctor Panel - Mental Guide' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            /* Sidebar transition */
            .sidebar-link {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.65rem 1rem;
                border-radius: 0.75rem;
                font-size: 0.875rem;
                font-weight: 500;
                color: #94a3b8;
                transition: all 0.2s ease;
                text-decoration: none;
                white-space: nowrap;
            }
            .sidebar-link:hover {
                background: rgba(12, 89, 89, 0.08);
                color: #0c5959;
            }
            .sidebar-link.active {
                background: rgba(12, 89, 89, 0.12);
                color: #0c5959;
                font-weight: 600;
            }
            .sidebar-link .icon {
                width: 1.25rem;
                height: 1.25rem;
                flex-shrink: 0;
            }
            /* Scrollbar */
            ::-webkit-scrollbar { width: 6px; height: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 3px; }
            ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f8fafc] text-gray-900">

        <div class="flex min-h-screen">

            <!-- ===================== SIDEBAR ===================== -->
            <aside id="doctor-sidebar" class="w-64 bg-white border-r border-gray-100 shadow-sm flex flex-col fixed inset-y-0 left-0 z-40 transition-transform duration-300 -translate-x-full md:translate-x-0">

                <!-- Logo Area -->
                <div class="px-6 py-5 border-b border-gray-50">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('src/Logo(Nama).svg') }}" alt="Mental Guide Logo" class="h-10 w-auto">
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-1">

                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest px-3 mb-3">Menu Utama</p>

                    <a href="{{ route('doctor.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('doctor.schedules.index') ?? '#' }}"
                       class="sidebar-link {{ request()->routeIs('doctor.schedules.*') ? 'active' : '' }}">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Jadwal & Pasien
                    </a>

                    <a href="{{ route('doctor.consultations') }}"
                       class="sidebar-link {{ request()->routeIs('doctor.consultations') ? 'active' : '' }}">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                        </svg>
                        Konsultasi
                    </a>

                    <a href="{{ route('doctor.patients') }}"
                       class="sidebar-link {{ request()->routeIs('doctor.patients') ? 'active' : '' }}">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Daftar Pasien
                    </a>

                    <div class="pt-4">
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-widest px-3 mb-3">Lainnya</p>
                    </div>

                    <a href="{{ route('doctor.settings') }}"
                       class="sidebar-link {{ request()->routeIs('doctor.settings') ? 'active' : '' }}">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Pengaturan Profil
                    </a>
                </nav>

                <!-- User Profile Bottom -->
                <div class="px-4 py-4 border-t border-gray-50">
                    <div class="flex items-center gap-3 px-2">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-[#0c5959] to-[#1a8a8a] flex items-center justify-center text-white font-bold text-sm shadow-md flex-shrink-0">
                            {{ substr(auth()->user()->name ?? 'D', 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name ?? 'Dr. Smith' }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email ?? 'Dokter Spesialis' }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" title="Logout" class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- ===================== MAIN CONTENT ===================== -->
            <div class="flex-1 flex flex-col md:ml-64">

                <!-- Top Header Bar -->
                <header class="bg-white border-b border-gray-100 px-4 md:px-8 py-4 flex items-center justify-between sticky top-0 z-30 shadow-sm">
                    <div class="flex items-center">
                        <button id="doctor-sidebar-toggle" class="md:hidden mr-3 p-2 rounded-lg bg-gray-50 hover:bg-gray-100 text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">{{ $pageTitle ?? 'Dashboard' }}</h1>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $pageSubtitle ?? 'Selamat datang di panel dokter' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Notification Bell -->
                        <button class="relative w-9 h-9 rounded-xl bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full border border-white"></span>
                        </button>
                        <button class="relative w-9 h-9 rounded-xl bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-500 transition-colors">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 px-4 md:px-8 py-8 overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script>
            (function(){
                var btn = document.getElementById('doctor-sidebar-toggle');
                var sidebar = document.getElementById('doctor-sidebar');
                if(btn && sidebar){
                    btn.addEventListener('click', function(){
                        sidebar.classList.toggle('-translate-x-full');
                    });
                }
            })();
        </script>

    </body>
</html>
