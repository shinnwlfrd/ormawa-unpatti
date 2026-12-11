@extends('layouts.app')
@section('page-title', $organization->name ?? 'Dashboard')
@section('page-subtitle', 'Dashboard')

@section('content')
<!-- Period Selector -->
<div class="mb-4 sm:mb-6">
    <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        <label class="text-sm font-medium text-ink-soft">Periode:</label>
        <select name="period_id" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
            @foreach($periods as $p)
            <option value="{{ $p->id }}" {{ $currentPeriod && $currentPeriod->id == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4 mb-6 sm:mb-8">
    <div class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalMembers }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Anggota Aktif</p>
            </div>
        </div>
    </div>
    <div class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalDivisions }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Divisi</p>
            </div>
        </div>
    </div>
    <div class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalPrograms }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Program Kerja</p>
            </div>
        </div>
    </div>
    <div class="stat-card bg-surface rounded-lg sm:rounded-lg p-3 sm:p-5 border border-line shadow-sm">
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-lg sm:text-2xl font-bold text-ink">{{ $totalBudget }}</p>
                <p class="text-[10px] sm:text-xs text-ink-muted truncate">Total Anggaran</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-2 md:grid-cols-3 gap-2 sm:gap-4 mb-6 sm:mb-8">
    <a href="{{ route('admin.members.create') }}" class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm p-4 sm:p-6 hover:shadow-md transition-shadow group">
        <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center mb-2 sm:mb-3 group-hover:bg-line transition-colors">
            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
        </div>
        <h3 class="font-semibold text-ink text-sm sm:text-base">Tambah Anggota</h3>
        <p class="text-xs sm:text-sm text-ink-muted mt-1 hidden sm:block">Daftarkan anggota baru ke organisasi</p>
    </a>
    <a href="{{ route('admin.divisions.create') }}" class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm p-4 sm:p-6 hover:shadow-md transition-shadow group">
        <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center mb-2 sm:mb-3 group-hover:bg-line transition-colors">
            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </div>
        <h3 class="font-semibold text-ink text-sm sm:text-base">Tambah Divisi</h3>
        <p class="text-xs sm:text-sm text-ink-muted mt-1 hidden sm:block">Buat divisi baru dalam organisasi</p>
    </a>
    <a href="{{ route('admin.programs.create') }}" class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm p-4 sm:p-6 hover:shadow-md transition-shadow group col-span-2 md:col-span-1">
        <div class="w-9 h-9 sm:w-12 sm:h-12 bg-sunken rounded-sm flex items-center justify-center mb-2 sm:mb-3 group-hover:bg-line transition-colors">
            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-ink-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
        </div>
        <h3 class="font-semibold text-ink text-sm sm:text-base">Buat Program Kerja</h3>
        <p class="text-xs sm:text-sm text-ink-muted mt-1 hidden sm:block">Susun program kerja baru</p>
    </a>
</div>

<!-- Member List -->
<div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm">
    <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-line flex items-center justify-between">
        <h3 class="font-semibold text-ink text-sm sm:text-base">Daftar Anggota</h3>
        <a href="{{ route('admin.members.index') }}" class="inline-flex min-h-11 items-center px-2 -mr-2 text-xs font-medium text-brand-700 hover:text-brand-800 sm:text-sm">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-canvas">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Nama / NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Divisi</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-ink-muted uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($members as $member)
                <tr class="hover:bg-canvas transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-sunken rounded-full flex items-center justify-center text-xs font-bold text-ink-muted">{{ strtoupper(substr($member->user->name ?? $member->nim, 0, 2)) }}</div>
                            <div>
                                <p class="text-sm font-medium text-ink">{{ $member->user->name ?? $member->nim }}</p>
                                <p class="text-xs text-ink-muted">{{ $member->nim }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->role_badge_color }}">{{ $member->role_label }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $member->division->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-right">
                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->status_badge_color }}">{{ $member->status_label }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-sm text-ink-muted">Belum ada anggota.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection