<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Organisasi Mahasiswa Unpatti' }}</title>
    <meta name="description" content="Sistem Manajemen Organisasi Mahasiswa Universitas Pattimura">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- PWA / Mobile Meta -->
    <meta name="theme-color" content="#0B58A2">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.faculty-theme')

    <style>
        [x-cloak] { display: none !important; }

        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }

        body {
            font-family: 'Public Sans', ui-sans-serif, system-ui, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        .sidebar-link.active {
            background: transparent;
            color: #064480;
            font-weight: 600;
            box-shadow: inset 4px 0 0 #0b58a2;
        }

        .sidebar-link:hover:not(.active) {
            background: #f4f6f9;
        }

        .stat-card {
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .stat-card:hover {
            border-color: #c4dff9;
            box-shadow: 0 1px 2px 0 rgb(19 26 34 / 0.06);
        }

        .glass {
            background: #ffffff;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 0.75rem;
            padding-right: 2.5rem !important;
            max-width: 100%;
            box-sizing: border-box;
        }

        /* Mobile responsive tweaks */
        @media (max-width: 639px) {
            table th, table td {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
                font-size: 0.8125rem;
            }
            .pagination-wrap {
                flex-wrap: wrap;
            }
            select option {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>

    @stack('styles')
</head>

<body class="h-full bg-canvas" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <div class="flex h-dvh overflow-hidden">
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" x-cloak x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-ink/40 z-40 lg:hidden" @click="sidebarOpen = false">
        </div>

        <!-- Sidebar (tetap; hanya daftar navigasinya yang menggulir) -->
        <aside id="sidebar" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col border-r border-line bg-surface transition-transform duration-300 ease-in-out lg:translate-x-0"
            aria-label="Navigasi utama">

            <!-- Logo -->
            @php
                $availableRoles = session('available_roles', []);
                if ($availableRoles === [] && session('user_role')) {
                    $availableRoles = [session('user_role')];
                }
                $isSuperAdmin = in_array('super_admin', $availableRoles, true);
                $showSidebarOrg = (bool) session('admin_organization_id')
                    && (request()->routeIs('admin.*') || session('user_role') === 'org_admin');
            @endphp
            <div class="flex items-center gap-3 px-6 py-5 border-b border-line">
                @if($showSidebarOrg)
                    @php $sidebarOrg = $sidebarOrg ?? \App\Models\Organization::find(session('admin_organization_id')); @endphp
                    @if($sidebarOrg?->logo_url)
                    <button type="button" aria-label="Perbesar logo {{ $sidebarOrg->name }}"
                        aria-haspopup="dialog" aria-controls="logoModal"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg hover:bg-canvas"
                        onclick="document.getElementById('logoModal').showModal()">
                        <img src="{{ $sidebarOrg->logo_url }}" alt=""
                            class="h-10 w-10 rounded-lg border border-line object-cover">
                    </button>
                    @php $sidebarLogoUrl = $sidebarOrg->logo_url; $sidebarLogoName = $sidebarOrg->name; @endphp
                    @else
                    <div class="w-10 h-10 bg-brand-700 rounded-lg flex items-center justify-center text-white text-sm font-bold">
                        {{ $sidebarOrg->initials ?? 'O' }}
                    </div>
                    @endif
                @else
                <div class="w-10 h-10">
                    <img src="{{ asset('storage/logo/logo_unpatti.png') }}" alt="Universitas Pattimura" class="h-full w-full object-contain drop-shadow-sm" onerror="this.style.display='none'">
                </div>
                @endif
                <div>
                    @if($showSidebarOrg)
                    <p class="text-sm font-bold text-ink leading-tight">{{ $sidebarOrg->name ?? 'Organisasi' }}</p>
                    <p class="text-xs text-ink-muted">Universitas Pattimura</p>
                    @else
                    <p class="text-sm font-bold text-ink leading-tight">Organisasi Mahasiswa</p>
                    <p class="text-xs text-ink-muted">Universitas Pattimura</p>
                    @endif
                </div>
                <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu navigasi" class="ml-auto inline-flex h-11 w-11 items-center justify-center text-ink-muted hover:text-ink lg:hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
                @if($isSuperAdmin)
                <a href="{{ route('superadmin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('superadmin.organizations.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('superadmin.organizations.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Organisasi
                </a>
                <a href="{{ route('superadmin.students.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('superadmin.students.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    Mahasiswa
                </a>
                <a href="{{ route('superadmin.divisions.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('superadmin.divisions.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    Divisi
                </a>
                <a href="{{ route('superadmin.programs.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('superadmin.programs.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Program Kerja
                </a>
                @endif
                @if(($isSuperAdmin || in_array('org_admin', $availableRoles, true)) && session('admin_organization_id'))
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.members.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Anggota
                </a>
                <a href="{{ route('admin.divisions.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('admin.divisions.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    Divisi
                </a>
                <a href="{{ route('admin.programs.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Program Kerja
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Pengaturan
                </a>
                @endif
                @if($isSuperAdmin || in_array('student', $availableRoles, true))
                <a href="{{ route('student.organizations.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('student.organizations.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Organisasi
                </a>
                @endif
                <a href="{{ route('profile.index') }}" class="sidebar-link flex min-h-11 items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-ink-soft {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profil
                </a>
            </nav>

            <!-- User Info -->
            <div class="border-t border-line px-4 py-4">
                <div class="flex items-center gap-3 px-2">
                    <img src="{{ session('sso_user.photo') ?: session('sso_user.avatar') ?: asset('images/avatar-character.svg') }}"
                        data-fallback="{{ asset('images/avatar-character.svg') }}" onerror="this.onerror=null;this.src=this.dataset.fallback"
                        alt="" width="36" height="36" class="h-9 w-9 shrink-0 rounded-full bg-brand-50 object-cover">
                    <a href="{{ route('profile.index') }}" class="flex min-h-11 flex-1 flex-col justify-center min-w-0" aria-label="Buka halaman profil {{ session('user_name', 'User') }}">
                        <span class="text-sm font-medium text-ink truncate">{{ session('user_name', 'User') }}</span>
                        <span class="text-xs text-ink-muted truncate">{{ session('user_email', '') }}</span>
                    </a>
                </div>
                <form method="POST" action="{{ route('sso.logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-bg rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content (yang menggulir; sidebar dan header tetap) -->
        <div class="flex min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-72">
            <header class="sticky top-0 z-30 flex flex-wrap items-center gap-3 border-b border-line bg-surface px-4 py-4 sm:gap-4 sm:px-6 lg:px-8">
                <button type="button" @click="sidebarOpen = true" aria-label="Buka menu navigasi"
                    aria-controls="sidebar" :aria-expanded="sidebarOpen.toString()" class="-ml-2 inline-flex h-11 w-11 flex-shrink-0 items-center justify-center text-ink-muted hover:text-ink-soft lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="flex-1 min-w-0">
                    <h1 class="text-base font-semibold text-ink sm:text-lg truncate">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                    <p class="text-xs sm:text-sm text-ink-muted truncate">@yield('page-subtitle')</p>
                    @endif
                </div>
                <div class="flex-shrink-0">
                    @yield('header-actions')
                </div>
            </header>

            <main class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                <div class="ui-alert ui-alert-success mb-6" x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="w-5 h-5 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-success">{{ session('success') }}</p>
                    <button type="button" @click="show = false" aria-label="Tutup pemberitahuan" class="ml-auto inline-flex h-11 w-11 shrink-0 items-center justify-center text-success/70 hover:text-success"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg></button>
                </div>
                @endif

                @if(session('error'))
                <div class="ui-alert ui-alert-danger mb-6" x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="w-5 h-5 text-danger flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-danger">{{ session('error') }}</p>
                    <button type="button" @click="show = false" aria-label="Tutup pemberitahuan" class="ml-auto inline-flex h-11 w-11 shrink-0 items-center justify-center text-danger/80 hover:text-danger"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg></button>
                </div>
                @endif

                @if($errors->any())
                <div class="ui-alert ui-alert-danger mb-6" role="alert">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="min-w-0">
                    <p class="text-sm font-medium text-danger mb-2">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside text-sm text-danger space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    </div>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Logo Lightbox Modal (outside sidebar transform context) -->
    @if(isset($sidebarLogoUrl))
    <dialog id="logoModal" aria-label="Logo {{ $sidebarLogoName }}"
        class="m-auto w-[min(250px,calc(100vw-2rem))] overflow-visible rounded-lg bg-surface p-4 shadow-lg backdrop:bg-black/70"
        onkeydown="if(event.key === 'Escape') event.stopPropagation()"
        onclick="if(event.target===this) this.close()">
        <div class="relative">
            <img src="{{ $sidebarLogoUrl }}" alt="{{ $sidebarLogoName }}"
                class="w-full rounded-lg bg-surface">
            <button type="button" aria-label="Tutup tampilan logo" autofocus onclick="document.getElementById('logoModal').close()"
                class="absolute -top-3 -right-3 flex h-11 w-11 items-center justify-center rounded-full border border-line bg-surface text-ink-muted shadow-sm transition-colors hover:text-ink">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </dialog>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
    
    <!-- Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(registration => {
                        console.log('SW registered with scope:', registration.scope);
                    })
                    .catch(error => {
                        console.error('SW registration failed:', error);
                    });
            });
        }
    </script>
</body>

</html>
