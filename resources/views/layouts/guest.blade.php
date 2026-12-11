<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Organisasi Mahasiswa Unpatti') }}</title>
    <meta name="theme-color" content="#0B58A2">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-canvas">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-8">
        <a href="/" wire:navigate class="mb-6 flex items-center gap-3">
            <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Universitas Pattimura" onerror="this.style.display='none'"
                class="h-11 w-11 object-contain">
            <span class="text-sm font-semibold text-ink">Organisasi Mahasiswa</span>
        </a>

        <div class="w-full max-w-md rounded-lg border border-line bg-surface p-6 sm:p-8">
            {{ $slot }}
        </div>

        <p class="mt-5 text-xs text-ink-muted">&copy; {{ date('Y') }} Universitas Pattimura</p>
    </div>
</body>

</html>
