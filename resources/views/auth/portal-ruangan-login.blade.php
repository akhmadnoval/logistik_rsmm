<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Permintaan Barang Ruangan - Logistik RSMM</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rsmm.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col justify-between p-4 sm:p-6 bg-slate-50 font-sans antialiased text-slate-800">
    <div class="my-auto w-full max-w-md mx-auto">
        <!-- Header Branding -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo-rsmm.png') }}" alt="Logo RSMM" class="w-16 h-16 mx-auto object-contain mb-3">
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Portal Permintaan Barang Unit</h1>
            <p class="text-sm text-slate-500 mt-0.5">RS Muhammadiyah Mardhatillah Randudongkal</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 sm:p-7">
            <div class="mb-6 pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Masuk Akun Ruangan / Unit</h2>
                <p class="text-xs text-slate-500 mt-1">Masukkan username & password unit Anda untuk membuka form pengajuan barang.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-semibold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('ruangan.portal.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Username Unit
                    </label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocapitalize="none" autocomplete="username"
                        class="w-full px-4 py-3 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden transition bg-slate-50/50 focus:bg-white"
                        placeholder="Contoh: unit_igd">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            class="w-full px-4 py-3 pr-12 min-h-[48px] rounded-xl border border-slate-300 text-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-hidden transition bg-slate-50/50 focus:bg-white"
                            placeholder="••••••••">
                        <button type="button" onclick="const i = document.getElementById('password'); const s = i.type === 'password'; i.type = s ? 'text' : 'password'; this.querySelector('[data-eye=open]').classList.toggle('hidden', s); this.querySelector('[data-eye=closed]').classList.toggle('hidden', !s);"
                            title="Lihat / sembunyikan password" aria-label="Lihat / sembunyikan password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                            <svg data-eye="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg data-eye="closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded text-emerald-700 focus:ring-emerald-600 border-slate-300">
                    <label for="remember" class="ml-2 block text-xs text-slate-600">Ingat sesi di perangkat ini</label>
                </div>

                <button type="submit"
                    class="w-full py-3 px-5 min-h-[48px] rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition cursor-pointer">
                    Masuk &amp; Buat Pengajuan Barang
                </button>
            </form>
        </div>

        <div class="mt-6 text-center space-y-2">
            <p class="text-xs text-slate-500">
                Lupa username atau password unit? Hubungi petugas <strong>Logistik / Gudang</strong>.
            </p>
            <a href="{{ route('login') }}" class="inline-block text-xs font-semibold text-emerald-700 hover:underline">
                Masuk sebagai Admin / Petugas Gudang &rarr;
            </a>
        </div>
    </div>

    <footer class="mt-8 text-center text-xs text-slate-400 font-medium">
        &copy; {{ date('Y') }} RS Muhammadiyah Mardhatillah Randudongkal
    </footer>
</body>
</html>
