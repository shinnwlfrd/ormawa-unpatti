@extends('layouts.app')
@section('page-title', 'Dashboard Super Admin')
@section('page-subtitle', 'Ringkasan data seluruh organisasi mahasiswa')

@section('content')
<!-- Period Filter -->
<div class="mb-4 sm:mb-6">
    <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        <label class="text-sm font-medium text-ink-soft">Filter Periode:</label>
        <select name="period_name" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
            <option value="">Semua Periode</option>
            @foreach($periods as $name)
            <option value="{{ $name }}" {{ $periodName == $name ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
    </form>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4 mb-6 sm:mb-8">
    <a href="{{ route('superadmin.organizations.index') }}" class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm hover:shadow-md hover:border-brand-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center group-hover:bg-line transition-colors flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalOrganizations }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Organisasi</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.students.index') }}" class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm hover:shadow-md hover:border-brand-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center group-hover:bg-line transition-colors flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalStudents }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Mahasiswa</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.divisions.index') }}" class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm hover:shadow-md hover:border-warning-line transition-all cursor-pointer group">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center group-hover:bg-line transition-colors flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalDivisions }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Divisi</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.programs.index') }}" class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm hover:shadow-md hover:border-pink-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-pink-100 rounded-lg sm:rounded-lg flex items-center justify-center group-hover:bg-pink-200 transition-colors flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalWorkPrograms }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Program Kerja</p>
            </div>
        </div>
    </a>
</div>

<!-- Latest Organizations -->
<div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm">
    <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-line flex items-center justify-between">
        <h3 class="font-semibold text-ink text-sm sm:text-base">10 Organisasi Terbaru</h3>
        <a href="{{ route('superadmin.organizations.index') }}" class="inline-flex min-h-11 items-center px-2 -mr-2 text-xs font-medium text-brand-700 hover:text-brand-800 sm:text-sm">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-canvas">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Organisasi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Fakultas</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-ink-muted uppercase">Anggota</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($latestOrganizations as $org)
                <tr class="hover:bg-canvas transition-colors cursor-pointer" onclick="window.location='{{ route('superadmin.organizations.show', $org->id) }}'">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($org->logo_url)
                            <img src="{{ $org->logo_url }}" alt="{{ $org->name }}" class="w-10 h-10 rounded-lg object-cover">
                            @else
                            <div class="w-10 h-10 bg-brand-700 rounded-lg flex items-center justify-center text-white text-sm font-bold">
                                {{ $org->initials }}
                            </div>
                            @endif
                            <span class="font-medium text-ink">{{ $org->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full {{ $org->category_badge_color }}">{{ $org->category }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $org->faculty ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center gap-1 text-sm font-medium text-ink">
                            <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $org->members_count }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-ink-muted">Belum ada organisasi terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection