@php
    $title = 'Pilih Peran Login';
@endphp

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Organisasi Mahasiswa Unpatti</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-100">
    <div class="min-h-full flex items-center justify-center p-4">
        <div class="w-full max-w-lg">
            {{-- Header --}}
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-blue-600 text-white mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-slate-900">Pilih Peran</h1>
                <p class="text-sm text-slate-500 mt-1">Akun SSO Anda memiliki lebih dari satu peran.<br>Silakan pilih ingin masuk sebagai apa.</p>
            </div>

            {{-- Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                    <h2 class="text-base font-semibold text-slate-900">
                        Pilih peran untuk sesi ini
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Anda akan menggunakan satu peran pada satu waktu. Peran lain tetap dapat dipilih lagi setelah logout
                        dan login kembali.
                    </p>
                </div>

                <form method="POST" action="{{ route('sso.choose-role.store') }}" class="px-6 py-5 space-y-4">
                    @csrf

                    <div class="space-y-3">
                        @foreach ($availableRoles as $role)
                            <label
                                class="flex items-center gap-3 px-4 py-3 rounded-xl border border-slate-200 cursor-pointer hover:border-blue-500/70 hover:bg-blue-50/40 transition {{ old('role', $loop->first ? $role : null) === $role ? 'border-blue-500 bg-blue-50/60' : '' }}">
                                <input type="radio" name="role" value="{{ $role }}"
                                    class="text-blue-600 focus:ring-blue-500"
                                    {{ old('role', $loop->first ? $role : null) === $role ? 'checked' : '' }}>

                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-900">
                                        {{ $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role)) }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        @switch($role)
                                            @case('super_admin')
                                                Akses penuh sebagai pengelola sistem organisasi mahasiswa.
                                            @break

                                            @case('org_admin')
                                                Mengelola keanggotaan, divisi, dan program kerja organisasi Anda.
                                            @break

                                            @case('student')
                                                Melihat informasi organisasi, pengurus, dan program kerja.
                                            @break

                                            @default
                                                Peran tambahan pada sistem organisasi.
                                        @endswitch
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    @if ($errors->any())
                        <p class="text-xs text-red-600">
                            {{ $errors->first('role') ?? 'Terjadi kesalahan pada pilihan peran.' }}
                        </p>
                    @endif

                    <div class="pt-2 flex items-center justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 shadow-sm shadow-blue-500/30 transition">
                            Lanjutkan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <p class="text-center text-xs text-slate-400 mt-6">
                &copy; {{ date('Y') }} Universitas Pattimura &middot; Sistem Informasi Kemahasiswaan
            </p>
        </div>
    </div>
</body>
</html>
