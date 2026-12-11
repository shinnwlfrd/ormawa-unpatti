@extends('layouts.app')
@section('page-title', 'Anggota')
@section('header-actions')
@if(!($isReadOnly ?? false))
<div class="flex flex-wrap gap-2">
    <a href="{{ route('admin.members.create') }}" class="ui-btn-primary px-3 sm:px-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span class="hidden sm:inline">Tambah</span>
        <span class="sm:hidden">+</span>
    </a>
    <a href="{{ route('admin.members.bulk-create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-sm bg-success px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-success sm:px-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <span class="hidden sm:inline">Tambah Massal</span>
        <span class="sm:hidden">Massal</span>
    </a>
</div>
@endif
@endsection

@section('content')
{{-- Period selector --}}
<div class="mb-4">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-ink-muted mb-1">Periode</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ $periodId == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-ink-muted mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIM..."
                class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
        </div>
        <div>
            <label class="block text-xs font-medium text-ink-muted mb-1">Jabatan</label>
            <select name="role" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                <option value="">Semua Jabatan</option>
                @foreach(\App\Models\Member::ROLE_LABELS as $key => $label)
                <option value="{{ $key }}" {{ request('role') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="w-full sm:w-auto px-4 py-2 bg-sunken text-ink-soft rounded-lg text-sm font-medium hover:bg-line">Cari</button>
    </form>
</div>

@if($isReadOnly ?? false)
<div class="mb-4 p-3 bg-warning-bg border border-warning-line text-warning rounded-lg text-sm">
    <strong>Periode ini sudah berakhir.</strong> Data bersifat read-only dan tidak dapat diubah.
</div>
@endif

<div class="bg-surface rounded-lg border border-line shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-canvas">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Divisi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Tgl Bergabung</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Status</th>
                    @if(!($isReadOnly ?? false))
                    <th class="px-6 py-3 text-center text-xs font-semibold text-ink-muted uppercase">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($members as $i => $member)
                <tr class="hover:bg-canvas">
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $i + 1 }}</td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-ink">{{ $member->user->name ?? $member->nim }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $member->nim }}</td>
                    <td class="px-6 py-4"><span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->role_badge_color }}">{{ $member->role_label }}</span></td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $member->division->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $member->join_date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->status_badge_color }}">{{ $member->status_label }}</span>
                        @if($member->status === 'keluar' && $member->exit_date)
                        <p class="text-xs text-ink-muted mt-0.5">{{ $member->exit_date->format('d/m/Y') }}</p>
                        @endif
                    </td>
                    @if(!($isReadOnly ?? false))
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-1">
                            @if($member->status === 'active')
                            <a href="{{ route('admin.members.edit', $member->id) }}" class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-brand-50 hover:text-brand-700" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            {{-- Keluarkan anggota --}}
                            <form method="POST" action="{{ route('admin.members.remove', $member->id) }}"
                                onsubmit="return confirm('Keluarkan anggota ini dari organisasi?')" class="inline">
                                @csrf
                                <button class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-warning-bg hover:text-warning" title="Keluarkan">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-ink-muted">Belum ada anggota pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection