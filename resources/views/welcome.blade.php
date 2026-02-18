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
    <meta name="theme-color" content="#002855">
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col antialiased">
    <!-- Header -->
    <header class="shadow-sm" style="background-color: #002855;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Logo" class="w-8 h-8 md:w-10 md:h-10 object-contain">
                    <span class="text-sm md:text-xl font-bold text-white leading-tight">Organisasi Mahasiswa</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-8 md:py-12 px-4">
        <div style="width: 100%; max-width: 28rem; margin: 0 auto;">
            <div class="bg-white shadow-lg overflow-hidden" style="border-radius: 1rem;">
                <!-- Card Header - Blue Gradient -->
                <div class="px-6 py-8 md:px-8 md:py-10 text-center" style="background: linear-gradient(to right, #2563eb, #1d4ed8); border-radius: 1rem 1rem 0 0;">
                    <div class="flex flex-col items-center justify-center mb-6">
                        <div class="mb-3" style="width: 80px; height: 80px;">
                            <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Logo Unpatti" style="width: 80px; height: 80px; object-fit: contain;">
                        </div>
                        <span class="text-lg md:text-xl font-bold text-white tracking-wide">Universitas Pattimura</span>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Login Mahasiswa</h2>
                    <p style="color: #bfdbfe;" class="mt-2">Masuk untuk melihat organisasi Anda</p>
                </div>

                <!-- Card Body -->
                <div class="bg-white px-6 py-6 md:px-8 md:py-8">
                    @if(session('error'))
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg">
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-medium">Terjadi kesalahan</span>
                        </div>
                        <p class="text-sm">{{ session('error') }}</p>
                    </div>
                    @endif

                    <!-- SSO Login Button -->
                    <a href="{{ route('sso.login') }}"
                        class="flex items-center justify-center gap-2 font-semibold transition"
                        style="width: 100%; padding: 12px 16px; background: linear-gradient(to right, #2563eb, #1d4ed8); color: white; border-radius: 0.5rem; text-decoration: none; display: flex;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        Login dengan SSO UNPATTI
                    </a>

                    <p class="text-center text-sm mt-4" style="color: #6b7280;">
                        Gunakan akun SSO Universitas Pattimura untuk masuk
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-6 mt-auto" style="background-color: #002855;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
                <div class="flex items-center gap-3 justify-center md:justify-start">
                    <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                    <span class="text-xs md:text-sm text-white">Organisasi Mahasiswa</span>
                </div>
                <p class="text-xs md:text-sm" style="color: rgba(255,255,255,0.7);">&copy; {{ date('Y') }} Universitas Pattimura. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>