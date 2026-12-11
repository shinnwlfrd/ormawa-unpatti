<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Mahasiswa - Organisasi Mahasiswa</title>
    <meta name="description" content="Sistem Informasi Organisasi Mahasiswa Universitas Pattimura Ambon">

    <!-- PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#0B58A2">
    <link rel="apple-touch-icon" href="{{ asset('storage/logo/logo_unpatti.png') }}">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Gaya inti tetap terbaca walau aset Vite belum dibangun ulang. */
        .login-shell { background-color: #f4f6f9; }
        .login-header { background-color: #064480; }
        .login-card { background-color: #ffffff; border: 1px solid #d7dee6; border-radius: 8px; }
        .login-card-head { background-color: #0b58a2; border-radius: 8px 8px 0 0; }
        .login-sso {
            background-color: #0b58a2;
            border: 1px solid #064480;
            color: #ffffff;
            border-radius: 6px;
        }
        .login-sso:hover { background-color: #064480; }
        .login-sso:focus-visible { outline: 3px solid #176fc1; outline-offset: 3px; }
    </style>
</head>

<body class="login-shell min-h-screen flex flex-col antialiased text-ink">
    <!-- Header -->
    <header class="login-header border-b border-brand-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Logo Universitas Pattimura"
                        class="w-8 h-8 md:w-10 md:h-10 object-contain">
                    <span class="text-sm md:text-lg font-semibold text-white leading-tight">Organisasi Mahasiswa</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-8 md:py-12 px-4">
        <div class="w-full max-w-md mx-auto">
            <div class="login-card overflow-hidden">
                <!-- Card Header -->
                <div class="login-card-head px-6 py-8 md:px-8 md:py-10 text-center">
                    <div class="flex flex-col items-center justify-center mb-6">
                        <div class="mb-3 h-20 w-20">
                            <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Logo Universitas Pattimura"
                                class="h-20 w-20 object-contain">
                        </div>
                        <span class="text-lg md:text-xl font-semibold text-white tracking-wide">Universitas Pattimura</span>
                    </div>
                    <h1 class="text-2xl font-semibold text-white">Login Mahasiswa</h1>
                    <p class="mt-2 text-sm text-brand-100">Masuk untuk melihat organisasi Anda</p>
                </div>

                <!-- Card Body -->
                <div class="bg-surface px-6 py-6 md:px-8 md:py-8">
                    @if (session('error'))
                        <div class="ui-alert ui-alert-danger mb-4" role="alert">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="font-medium">Terjadi kesalahan</p>
                                <p class="text-sm">{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- SSO Login Button -->
                    <a href="{{ route('sso.login') }}"
                        class="login-sso flex w-full items-center justify-center gap-2 px-4 py-3 font-semibold transition-colors duration-150">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                        Login dengan SSO UNPATTI
                    </a>

                    <p class="mt-4 text-center text-sm text-ink-muted">
                        Gunakan akun SSO Universitas Pattimura untuk masuk
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="login-header mt-auto py-6 border-t border-brand-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
                <div class="flex items-center gap-3 justify-center md:justify-start">
                    <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Logo Universitas Pattimura"
                        class="w-8 h-8 object-contain">
                    <span class="text-xs md:text-sm text-white">Organisasi Mahasiswa</span>
                </div>
                <p class="text-xs md:text-sm text-white/70">&copy; {{ date('Y') }} Universitas Pattimura. All
                    rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>
