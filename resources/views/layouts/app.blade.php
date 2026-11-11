<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Logistik RSMM' }} - RS Muhammadiyah Mardhatillah</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 12mm 12mm 12mm;
            }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                font-size: 11pt !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print\:hidden {
                display: none !important;
            }
            .print\:block {
                display: block !important;
            }
            .print\:p-0 {
                padding: 0 !important;
            }
            .print\:m-0 {
                margin: 0 !important;
            }
            .print\:pl-0 {
                padding-left: 0 !important;
            }
            .print\:max-w-none {
                max-width: 100% !important;
                width: 100% !important;
            }
            thead {
                display: table-header-group !important;
            }
            tr {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-100" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
        $isSuperAdmin = $user?->isSuperAdmin() ?? false;
        $pendingCount = \App\Models\Request::whereIn('status', ['diajukan', 'diproses'])->count();
    @endphp

    <!-- Mobile Sidebar Backdrop & Drawer -->
    <div x-show="sidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs"></div>

        <div class="fixed inset-0 flex">
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 @click.away="sidebarOpen = false"
                 class="relative mr-16 flex w-full max-w-xs flex-1">
                <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-slate-900 px-6 pb-6">
                    <!-- Mobile Logo & Close -->
                    <div class="flex h-20 shrink-0 items-center justify-between border-b border-slate-800">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-600 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                                M
                            </div>
                            <div>
                                <h1 class="text-base font-bold text-white leading-tight">Logistik RSMM</h1>
                                <p class="text-xs text-slate-400">RSM Mardhatillah</p>
                            </div>
                        </div>
                        <button type="button" @click="sidebarOpen = false" class="text-slate-400 hover:text-white p-2 rounded-xl hover:bg-slate-800 text-lg">
                            ✕
                        </button>
                    </div>

                    <!-- Side Menu Links (Mobile) -->
                    <nav class="flex flex-1 flex-col py-2">
                        @include('layouts.partials.sidebar-nav')
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Static Sidebar (280px Fixed Width) -->
    <aside class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-[280px] lg:flex-col bg-slate-900 border-r border-slate-800 text-slate-300 print:hidden">
        <!-- Brand Header (280px x 80px) -->
        <div class="flex h-20 shrink-0 items-center gap-3.5 px-6 border-b border-slate-800 bg-slate-950/60">
            <div class="w-12 h-12 rounded-2xl bg-emerald-600 flex items-center justify-center text-white font-black text-xl shadow-md shadow-emerald-900/40">
                M
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-lg font-bold text-white tracking-tight leading-tight">Logistik RSMM</h1>
                    <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-md bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        {{ $isSuperAdmin ? 'SUPER ADMIN' : 'LOGISTIK' }}
                    </span>
                </div>
                <p class="text-xs text-slate-400 font-medium">RSM Mardhatillah</p>
            </div>
        </div>

        <!-- Sidebar Navigation Scroll Area -->
        <div class="flex flex-1 flex-col overflow-y-auto px-4 py-6 scrollbar-thin">
            @include('layouts.partials.sidebar-nav')
        </div>

        <!-- User Profile & Logout at Bottom -->
        @auth
        <div class="p-4 border-t border-slate-800 bg-slate-950/60">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3.5 truncate">
                    <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-white font-bold text-sm shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-sm font-bold text-white truncate">{{ $user->name }}</p>
                        <p class="text-xs text-slate-400 font-mono">@<span>{{ $user->username }}</span></p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar dari sistem" 
                        class="p-2.5 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
        @endauth
    </aside>

    <!-- Main Content Area with Left Padding for 280px Sidebar -->
    <div class="lg:pl-[280px] print:pl-0 flex flex-col min-h-screen print:min-h-0 print:bg-white">
        <!-- Top Sticky Header -->
        <header class="sticky top-0 z-30 flex h-20 shrink-0 items-center gap-x-4 border-b border-slate-200/90 bg-white/95 backdrop-blur-md px-6 lg:px-10 shadow-xs justify-between print:hidden">
            <!-- Mobile Toggle Button -->
            <button type="button" @click="sidebarOpen = true" class="lg:hidden -m-2.5 p-2.5 text-slate-700 hover:text-slate-900 focus:outline-hidden">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <!-- Top Header Breadcrumb / Hospital Identity -->
            <div class="flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></span>
                <span class="text-sm font-bold text-slate-800">RS Muhammadiyah Mardhatillah Randudongkal</span>
            </div>

            <!-- Top Right Indicators -->
            <div class="flex items-center gap-4">
                <!-- Live Queue Quick Button (Larger Counter Pill) -->
                <a href="{{ route('gudang.queue') }}" 
                    class="relative inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold {{ $pendingCount > 0 ? 'bg-amber-50 text-amber-900 border border-amber-300 hover:bg-amber-100 shadow-xs' : 'bg-slate-50 text-slate-700 border border-slate-200 hover:bg-slate-100' }} transition">
                    @if($pendingCount > 0)
                        <span class="flex h-2.5 w-2.5 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                        </span>
                    @endif
                    <span>Antrean Masuk: <strong class="text-amber-800">{{ $pendingCount }}</strong></span>
                </a>

                @auth
                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-slate-200">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Mode:</span>
                    <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-emerald-100 text-emerald-800">
                        {{ $isSuperAdmin ? 'Super Admin' : 'Petugas Loket Gudang' }}
                    </span>
                </div>
                @endauth
            </div>
        </header>

        <!-- Global Notifications Banner -->
        @if(session('success'))
            <div class="w-full max-w-[1600px] mx-auto px-6 lg:px-10 mt-6 print:hidden">
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm font-semibold flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="w-full max-w-[1600px] mx-auto px-6 lg:px-10 mt-6 print:hidden">
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-900 text-sm font-semibold flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Workspace: Full-width container max-w-[1600px] with generous padding -->
        <main class="flex-1 w-full max-w-[1600px] mx-auto px-6 lg:px-10 py-8 print:p-0 print:m-0 print:max-w-none">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="bg-white border-t border-slate-200 py-4 px-6 lg:px-10 text-center text-xs text-slate-500 font-medium print:hidden">
            <p>&copy; {{ date('Y') }} RS Muhammadiyah Mardhatillah Randudongkal &bull; Sistem Informasi Logistik Terpadu & Inventaris ASPAK Kemenkes</p>
        </footer>
    </div>

    @livewireScripts
</body>
</html>
