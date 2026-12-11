@extends('layouts.app')
@section('page-title', 'Divisi')
@section('header-actions')
<a href="{{ route('admin.divisions.create') }}" class="ui-btn-primary">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambah Divisi
</a>
@endsection

@section('content')
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($divisions as $div)
    <div class="bg-surface rounded-lg border border-line shadow-sm p-6">
        <div class="flex items-start justify-between mb-3">
            <h3 class="font-semibold text-ink">{{ $div->name }}</h3>
            <div class="flex gap-1">
                <a href="{{ route('admin.divisions.edit', $div->id) }}" class="p-1.5 text-ink-muted hover:text-brand-700 hover:bg-brand-50 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </a>
                <form method="POST" action="{{ route('admin.divisions.destroy', $div->id) }}" onsubmit="return confirm('Hapus divisi ini?')">
                    @csrf @method('DELETE')
                    <button class="p-1.5 text-ink-muted hover:text-danger hover:bg-danger-bg rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        @if($div->description)
        <p class="text-sm text-ink-muted mb-3">{{ Str::limit($div->description, 80) }}</p>
        @endif
        <div class="flex items-center gap-2 text-sm text-ink-muted">
            <svg class="w-4 h-4 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            {{ $div->members_count ?? $div->members->count() }} anggota
        </div>
    </div>
    @empty
    <div class="md:col-span-3 text-center py-12 text-ink-muted">Belum ada divisi. <a href="{{ route('admin.divisions.create') }}" class="text-brand-700 hover:underline">Buat sekarang</a></div>
    @endforelse
</div>
@endsection