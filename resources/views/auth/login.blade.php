<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Petugas - Logistik RSMM</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 bg-linear-to-br from-emerald-50 via-slate-50 to-slate-100 font-sans antialiased text-slate-800">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex w-14 h-14 rounded-2xl bg-emerald-600 text-white items-center justify-center font-bold text-2xl shadow-lg shadow-emerald-600/20 mb-3">
                M
            </div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Logistik RSMM</h2>
            <p class="text-sm text-slate-500 mt-1">RS Muhammadiyah Mardhatillah Randudongkal</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-8">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-800">Masuk Akun</h3>
                <p class="text-xs text-slate-500">Khusus Petugas Admin Logistik</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition bg-slate-50/50 focus:bg-white"
                        placeholder="Masukkan username">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Password</label>
                    </div>
                    <input type="password" id="password" name="password" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-hidden transition bg-slate-50/50 focus:bg-white"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                    <label for="remember" class="ml-2 block text-xs text-slate-600">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white text-sm font-semibold shadow-md shadow-emerald-600/25 transition">
                    Masuk ke Sistem
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            Untuk pemohon unit ruangan, silakan scan barcode QR yang terpasang di ruangan masing-masing tanpa perlu login.
        </p>
    </div>
</body>
</html>
