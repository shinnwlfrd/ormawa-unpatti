@php
$title = 'Pilih Organisasi';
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-slate-900">Pilih Organisasi</h1>
                <p class="text-sm text-slate-500 mt-1">Anda mengelola lebih dari satu organisasi.<br>Silakan pilih organisasi yang ingin dikelola.</p>
            </div>

            {{-- Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                    <h2 class="text-base font-semibold text-slate-900">
                        Pilih organisasi untuk sesi ini
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Anda dapat beralih ke organisasi lain dengan logout dan login kembali.
                    </p>
                </div>

                <form method="POST" action="{{ route('sso.choose-organization.store') }}" class="px-6 py-5 space-y-4">
                    @csrf

                    <div class="space-y-3">
                        @foreach ($organizations as $org)
                        <label
                            class="flex items-center gap-3 px-4 py-3 rounded-xl border border-slate-200 cursor-pointer hover:border-blue-500/70 hover:bg-blue-50/40 transition {{ $loop->first ? 'border-blue-500 bg-blue-50/60' : '' }}">
                            <input type="radio" name="organization_id" value="{{ $org->id }}"
                                class="text-blue-600 focus:ring-blue-500"
                                {{ $loop->first ? 'checked' : '' }}>

                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                @if($org->logo_url)
                                <img src="{{ $org->logo_url }}" class="w-10 h-10 rounded-xl object-cover flex-shrink-0">
                                @else
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                    {{ $org->initials }}
                                </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-900 truncate">
                                        {{ $org->name }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        <span class="inline-flex px-1.5 py-0.5 rounded text-xs font-medium {{ $org->category_badge_color ?? 'bg-gray-100 text-gray-600' }}">{{ $org->category }}</span>
                                        @if($org->faculty)
                                        <span class="ml-1">{{ $org->faculty }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>

                    @if ($errors->any())
                    <p class="text-xs text-red-600">
                        {{ $errors->first('organization_id') ?? 'Terjadi kesalahan pada pilihan organisasi.' }}
                    </p>
                    @endif

                    <div class="pt-2 flex items-center justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 shadow-sm shadow-blue-500/30 transition">
                            Masuk ke Organisasi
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