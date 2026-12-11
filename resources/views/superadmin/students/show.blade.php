@extends('layouts.app')
@section('page-title', $student['name'] ?? 'Detail Mahasiswa')
@section('page-subtitle', 'NIM: ' . ($student['nim'] ?? '-'))

@section('content')
<div class="mb-6">
    <a href="{{ route('superadmin.students.index') }}" class="inline-flex items-center gap-2 text-sm text-brand-700 hover:text-brand-800 font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Daftar Mahasiswa
    </a>
</div>

<div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm overflow-hidden">
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-line bg-canvas">
        <h2 class="text-lg font-semibold text-ink">Informasi Mahasiswa</h2>
    </div>

    <div class="p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6 mb-6 sm:mb-8 text-center sm:text-left">
            @if(!empty($student['foto_url']))
                <img src="{{ $student['foto_url'] }}" alt="{{ $student['name'] }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg object-cover border border-line">
            @else
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-brand-700 rounded-lg flex items-center justify-center text-white text-xl sm:text-2xl font-bold flex-shrink-0">
                    {{ strtoupper(substr($student['name'] ?? 'M', 0, 2)) }}
                </div>
            @endif
            <div>
                <h3 class="text-xl font-bold text-ink">{{ $student['name'] ?? '-' }}</h3>
                <p class="text-sm text-ink-muted mt-1">
                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-brand-100 text-brand-700">
                        {{ $student['nim'] ?? '-' }}
                    </span>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">NIM</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['nim'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">Nama Lengkap</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['name'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">Jenis Kelamin</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['jenis_kelamin'] ?? '-' }}</p>
                </div>
                @if(!empty($student['email']))
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">Email</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['email'] }}</p>
                </div>
                @endif
            </div>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">Program Studi</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['prodi'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">Jurusan</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['jurusan'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-ink-muted uppercase">Fakultas</label>
                    <p class="mt-1 text-sm text-ink">{{ $student['fakultas'] ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Organisasi yang diikuti --}}
@if($memberships->isNotEmpty())
<div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm overflow-hidden mt-4 sm:mt-6">
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-line bg-canvas">
        <h2 class="text-lg font-semibold text-ink">Organisasi yang Diikuti</h2>
        <p class="text-sm text-ink-muted mt-0.5">{{ $memberships->count() }} organisasi</p>
    </div>

    <div class="divide-y divide-line">
        @foreach($memberships as $membership)
        <div class="px-4 sm:px-6 py-3 sm:py-4 hover:bg-canvas transition-colors cursor-pointer"
             onclick="window.location='{{ route('superadmin.organizations.show', $membership->organization_id) }}'">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 sm:gap-4">
                    @if($membership->organization->logo_url)
                        <img src="{{ $membership->organization->logo_url }}" alt="{{ $membership->organization->name }}" class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg object-cover flex-shrink-0">
                    @else
                        <div class="w-12 h-12 bg-brand-700 rounded-lg flex items-center justify-center text-white text-sm font-bold">
                            {{ $membership->organization->initials }}
                        </div>
                    @endif
                    <div>
                        <h4 class="font-semibold text-ink">{{ $membership->organization->name }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $membership->organization->category_badge_color }}">
                                {{ $membership->organization->category }}
                            </span>
                            @if($membership->organization->faculty)
                                <span class="text-xs text-ink-muted">{{ $membership->organization->faculty }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-success-bg text-success capitalize">
                        {{ str_replace('_', ' ', $membership->role) }}
                    </span>
                    @if($membership->period)
                        <p class="text-xs text-ink-muted mt-1">Periode {{ $membership->period->name }}</p>
                    @endif
                    @if($membership->division)
                        <p class="text-xs text-ink-muted">{{ $membership->division->name }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
