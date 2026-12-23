<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Portal Ruangan' }} - Logistik RSMM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rsmm.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-50 flex flex-col justify-between">
    <div>
        <header class="bg-emerald-700 text-white border-b border-emerald-800 sticky top-0 z-30">
            <div class="max-w-5xl mx-auto px-4 sm:px-5 py-3.5 flex items-center justify-between">
                <div>
                    <h1 class="text-lg sm:text-xl font-bold leading-tight text-white">{{ $unit->name ?? 'Unit Ruangan' }}</h1>
                    <p class="text-xs text-emerald-100 mt-0.5">Portal Logistik Ruangan &bull; Kelompok <span class="capitalize font-semibold text-white">{{ $unit->group ?? '-' }}</span></p>
                </div>
                <div class="flex items-center gap-3">
                    @if(auth('unit')->check() && auth('unit')->user()->isUnit())
                        <form action="{{ route('ruangan.portal.logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 border border-white/25 text-xs font-semibold text-white transition cursor-pointer">
                                Keluar / Ganti Unit
                            </button>
                        </form>
                    @else
                        <img src="{{ asset('images/logo-rsmm.png') }}" alt="Logo RSMM" class="w-9 h-9 object-contain shrink-0">
                    @endif
                </div>
            </div>
            @if(isset($unit))
            <nav class="max-w-5xl mx-auto px-5 flex overflow-x-auto border-t border-emerald-600/70 text-sm">
                <a href="{{ route('ruangan.form', ['token' => $unit->qr_token]) }}" class="py-3 px-4 min-h-[48px] flex items-center shrink-0 border-b-2 transition {{ request()->routeIs('ruangan.form') ? 'border-white text-white font-bold' : 'border-transparent text-emerald-100 hover:text-white font-medium' }}">
                    Form Pengajuan
                </a>
                <a href="{{ route('ruangan.stok-alat', ['token' => $unit->qr_token]) }}" class="py-3 px-4 min-h-[48px] flex items-center shrink-0 border-b-2 transition {{ request()->routeIs('ruangan.stok-alat') ? 'border-white text-white font-bold' : 'border-transparent text-emerald-100 hover:text-white font-medium' }}">
                    Status Stok &amp; Alat
                </a>
                <a href="{{ route('ruangan.riwayat', ['token' => $unit->qr_token]) }}" class="py-3 px-4 min-h-[48px] flex items-center shrink-0 border-b-2 transition {{ request()->routeIs('ruangan.riwayat') ? 'border-white text-white font-bold' : 'border-transparent text-emerald-100 hover:text-white font-medium' }}">
                    Riwayat Tiket
                </a>
            </nav>
            @endif
        </header>

        <main class="max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    <footer class="max-w-5xl mx-auto px-5 py-6 text-center text-xs text-slate-500 font-medium">
        &copy; {{ date('Y') }} RS Muhammadiyah Mardhatillah Randudongkal
    </footer>

    @livewireScripts
    @include('layouts.partials.loading-button-script')
</body>
</html>