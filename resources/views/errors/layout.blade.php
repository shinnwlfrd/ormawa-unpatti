<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Terjadi Kesalahan') - Organisasi Mahasiswa Unpatti</title>
    <meta name="description" content="Terjadi kesalahan pada aplikasi Organisasi Mahasiswa Unpatti">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-950 text-slate-100">
    <div class="min-h-full flex flex-col items-center justify-center px-4 py-10">
        <div class="max-w-lg w-full text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-900/80 ring-1 ring-slate-700/80 shadow-lg mb-6">
                <span class="text-2xl font-extrabold text-blue-400">@yield('code', 'Err')</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-semibold mb-2">
                @yield('heading', 'Terjadi Kesalahan')
            </h1>

            <p class="text-sm sm:text-base text-slate-300 mb-6">
                @yield('message', 'Maaf, terjadi kesalahan tak terduga pada sistem.')
            </p>

            @hasSection('extra')
                <div class="mb-6 text-sm text-slate-300">
                    @yield('extra')
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-medium bg-blue-500 hover:bg-blue-600 text-white shadow-lg shadow-blue-500/30 transition">
                    Kembali
                </a>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-medium border border-slate-600/80 text-slate-100 hover:bg-slate-900/60 transition">
                    Ke Beranda
                </a>
            </div>

            @if(config('app.debug'))
                <p class="mt-6 text-[11px] text-slate-500">
                    Mode debug aktif. Detail lengkap error dapat dilihat di log aplikasi.
                </p>
            @endif
        </div>
    </div>
</body>
</html>

