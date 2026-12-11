@extends('layouts.app')
@section('page-title', 'Kelola Organisasi')
@section('header-actions')
<a href="{{ route('superadmin.organizations.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambah Organisasi
</a>
@endsection

@section('content')
<!-- Search & Filter -->
<div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm p-3 sm:p-4 mb-4 sm:mb-6">
    <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:items-end">
        <div class="w-full sm:w-80">
            <label class="block text-xs font-medium text-ink-muted mb-1">Cari Organisasi</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama organisasi..."
                class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
        </div>
        <div class="w-full sm:w-64">
            <label class="block text-xs font-medium text-ink-muted mb-1">Kategori</label>
            <select name="category" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </button>
            @if(request('search') || request('category'))
                <a href="{{ route('superadmin.organizations.index') }}" class="inline-flex items-center px-3 py-2 bg-sunken text-ink-muted text-sm rounded-lg hover:bg-line transition">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Organizations Table -->
<div class="bg-surface rounded-lg border border-line shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-canvas">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Organisasi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Fakultas</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-ink-muted uppercase">Anggota</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-ink-muted uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($organizations as $index => $org)
                <tr class="hover:bg-canvas transition-colors cursor-pointer" onclick="window.location='{{ route('superadmin.organizations.show', $org->id) }}'">
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $organizations->firstItem() + $index }}</td>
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
                    <td class="px-6 py-4 text-center text-sm font-medium text-ink">{{ $org->members_count }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('superadmin.organizations.show', $org->id) }}" class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-brand-50 hover:text-brand-700" title="Lihat">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="{{ route('superadmin.organizations.edit', $org->id) }}" class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-warning-bg hover:text-warning" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('superadmin.organizations.destroy', $org->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus organisasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-danger-bg hover:text-danger" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-ink-muted">Tidak ada organisasi ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($organizations->hasPages())
    <div class="mt-6 flex items-center justify-center gap-2">
        {{-- Previous Page --}}
        @if($organizations->currentPage() > 1)
            <a href="{{ $organizations->previousPageUrl() }}"
               class="inline-flex min-h-11 items-center px-3 py-2 text-sm font-medium text-ink-soft bg-surface border border-line rounded-sm hover:bg-canvas transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Sebelumnya
            </a>
        @endif

        {{-- Page Numbers --}}
        @php
            $start = max(1, $organizations->currentPage() - 2);
            $end = min($organizations->lastPage(), $organizations->currentPage() + 2);
        @endphp

        @for($p = $start; $p <= $end; $p++)
            <a href="{{ $organizations->url($p) }}"
               class="inline-flex items-center justify-center h-11 w-11 text-sm font-medium rounded-lg transition {{ $p == $organizations->currentPage() ? 'bg-brand-700 text-white shadow-sm' : 'text-ink-soft bg-surface border border-line hover:bg-canvas' }}">
                {{ $p }}
            </a>
        @endfor

        {{-- Next Page --}}
        @if($organizations->hasMorePages())
            <a href="{{ $organizations->nextPageUrl() }}"
               class="inline-flex min-h-11 items-center px-3 py-2 text-sm font-medium text-ink-soft bg-surface border border-line rounded-sm hover:bg-canvas transition">
                Selanjutnya
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @endif
    </div>
    @endif
</div>
@endsection