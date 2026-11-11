<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Portal Ruangan' }} - Logistik RSMM</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-100 flex flex-col justify-between">
    <div>
        <header class="bg-emerald-700 text-white shadow-lg sticky top-0 z-30">
            <div class="max-w-3xl mx-auto px-5 py-4 flex items-center justify-between">
                <div>
                    <span class="text-xs font-black tracking-wider uppercase text-emerald-200">PORTAL LOGISTIK RUANGAN</span>
                    <h1 class="text-xl sm:text-2xl font-black leading-tight tracking-tight text-white mt-0.5">{{ $unit->name ?? 'Unit Ruangan' }}</h1>
                    <p class="text-xs text-emerald-100 font-medium mt-0.5">Kelompok: <span class="capitalize font-bold text-white">{{ $unit->group ?? '-' }}</span></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center font-bold text-white text-2xl shadow-sm">
                    🏥
                </div>
            </div>
            @if(isset($unit))
            <nav class="max-w-3xl mx-auto px-5 flex border-t border-emerald-600/70 text-sm">
                <a href="{{ route('ruangan.form', ['token' => $unit->qr_token]) }}" class="py-3 px-4 min-h-[48px] flex items-center border-b-2 transition {{ request()->routeIs('ruangan.form') ? 'border-white text-white font-bold' : 'border-transparent text-emerald-100 hover:text-white font-medium' }}">
                    Form Pengajuan
                </a>
                <a href="{{ route('ruangan.riwayat', ['token' => $unit->qr_token]) }}" class="py-3 px-4 min-h-[48px] flex items-center border-b-2 transition {{ request()->routeIs('ruangan.riwayat') ? 'border-white text-white font-bold' : 'border-transparent text-emerald-100 hover:text-white font-medium' }}">
                    Riwayat Tiket
                </a>
            </nav>
            @endif
        </header>

        <main class="max-w-3xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    <footer class="max-w-3xl mx-auto px-5 py-6 text-center text-xs text-slate-500 font-medium">
        &copy; {{ date('Y') }} RS Muhammadiyah Mardhatillah Randudongkal
    </footer>

    @livewireScripts
</body>
</html>