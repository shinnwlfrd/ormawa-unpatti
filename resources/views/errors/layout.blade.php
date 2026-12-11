<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Terjadi Kesalahan') - Organisasi Mahasiswa Unpatti</title>
    <meta name="description" content="Terjadi kesalahan pada aplikasi Organisasi Mahasiswa Unpatti">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-canvas text-ink">
    <div class="min-h-full flex flex-col items-center justify-center px-4 py-10">
        <div class="max-w-lg w-full text-center">
            <div class="mb-6 inline-flex h-16 w-16 items-center justify-center rounded-sm border border-line bg-surface">
                <span class="text-2xl font-extrabold text-brand-700">@yield('code', 'Err')</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-semibold mb-2">
                @yield('heading', 'Terjadi Kesalahan')
            </h1>

            <p class="text-sm sm:text-base text-ink-soft mb-6">
                @yield('message', 'Maaf, terjadi kesalahan tak terduga pada sistem.')
            </p>

            @hasSection('extra')
                <div class="mb-6 text-sm text-ink-soft">
                    @yield('extra')
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
                   class="ui-btn-primary px-4 py-2.5 text-sm font-medium">
                    Kembali
                </a>
                <a href="{{ route('home') }}"
                   class="ui-btn-secondary px-4 py-2.5 text-sm font-medium">
                    Ke Beranda
                </a>
            </div>

            @if(config('app.debug'))
                <p class="mt-6 text-[11px] text-ink-muted">
                    Mode debug aktif. Detail lengkap error dapat dilihat di log aplikasi.
                </p>
            @endif
        </div>
    </div>
</body>
</html>

