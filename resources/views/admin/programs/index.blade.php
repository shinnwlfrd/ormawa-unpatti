@extends('layouts.app')
@section('page-title', 'Program Kerja')
@section('header-actions')
@if(!($isReadOnly ?? false))
<a href="{{ route('admin.programs.create') }}" class="ui-btn-primary">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
    </svg>
    Tambah Program
</a>
@endif
@endsection

@section('content')
{{-- Filters --}}
<div class="mb-4">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-3 items-end">
        {{-- Period selector --}}
        <div>
            <label class="block text-xs font-medium text-ink-muted mb-1">Periode</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ $periodId == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Program type filter --}}
        <div>
            <label class="block text-xs font-medium text-ink-muted mb-1">Tipe Program</label>
            <select name="filter_type" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                <option value="all" {{ $filterType == 'all' ? 'selected' : '' }}>Semua Program</option>
                <option value="general" {{ $filterType == 'general' ? 'selected' : '' }}>Program Umum</option>
                <option value="division" {{ $filterType == 'division' ? 'selected' : '' }}>Program Divisi</option>
            </select>
        </div>

        {{-- Division filter (shown when filter_type is division) --}}
        @if($filterType === 'division' && $divisions->isNotEmpty())
        <div>
            <label class="block text-xs font-medium text-ink-muted mb-1">Divisi</label>
            <select name="division_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                <option value="">Pilih Divisi</option>
                @foreach($divisions as $division)
                <option value="{{ $division->id }}" {{ ($filterDivisionId ?? '') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
    </form>
</div>

@if($isReadOnly ?? false)
<div class="mb-4 p-3 bg-warning-bg border border-warning-line text-warning rounded-lg text-sm">
    <strong>Periode ini sudah berakhir.</strong> Data bersifat read-only dan tidak dapat diubah.
</div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-surface p-4 rounded-lg border border-line shadow-sm">
        <p class="text-ink-muted text-xs font-medium uppercase">Total Program</p>
        <p class="text-2xl font-bold text-ink mt-1">{{ $programs->count() }}</p>
    </div>
    <div class="bg-surface p-4 rounded-lg border border-line shadow-sm">
        <p class="text-ink-muted text-xs font-medium uppercase">Program Umum</p>
        <p class="text-2xl font-bold text-brand-700 mt-1">{{ $programs->where('program_type', 'general')->count() }}</p>
    </div>
    <div class="bg-surface p-4 rounded-lg border border-line shadow-sm">
        <p class="text-ink-muted text-xs font-medium uppercase">Program Divisi</p>
        <p class="text-2xl font-bold text-brand-700 mt-1">{{ $programs->where('program_type', 'division')->count() }}</p>
    </div>
</div>

{{-- Programs list --}}
<div class="space-y-4">
    @forelse($programs as $program)
    <div class="bg-surface rounded-lg border border-line shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-2">
                    <h3 class="text-lg font-semibold text-ink">{{ $program->title }}</h3>
                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $program->program_type === 'general' ? 'bg-brand-100 text-brand-800' : 'bg-brand-100 text-brand-800' }}">
                        {{ $program->program_type_label }}
                    </span>
                </div>
                <p class="text-sm text-ink-muted">Tahun {{ $program->year }}</p>
                @if($program->divisions->isNotEmpty())
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach($program->divisions as $div)
                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-sunken text-ink-soft">{{ $div->name }}</span>
                    @endforeach
                </div>
                @endif
                <p class="text-sm text-ink-muted mt-2">Total Anggaran: <span class="font-semibold text-ink">Rp {{ number_format($program->total_budget, 0, ',', '.') }}</span></p>
            </div>
            <div class="flex items-center gap-1 flex-shrink-0 self-start">
                <a href="{{ route('admin.programs.pdf', $program->id) }}" class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-success-bg hover:text-success" title="Download PDF">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </a>
                @if(!($isReadOnly ?? false))
                <a href="{{ route('admin.programs.edit', $program->id) }}" class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-brand-50 hover:text-brand-700" title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </a>
                <form method="POST" action="{{ route('admin.programs.destroy', $program->id) }}" onsubmit="return confirm('Hapus program kerja ini?')" class="inline">
                    @csrf @method('DELETE')
                    <button class="inline-flex h-11 w-11 items-center justify-center rounded-sm p-2 text-ink-muted transition-colors hover:bg-danger-bg hover:text-danger" title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="bg-surface rounded-lg border border-line shadow-sm p-12 text-center">
        <p class="text-ink-muted">Belum ada program kerja pada periode ini.</p>
    </div>
    @endforelse
</div>
@endsection