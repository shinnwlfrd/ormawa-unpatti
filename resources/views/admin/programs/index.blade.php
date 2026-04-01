@extends('layouts.app')
@section('page-title', 'Program Kerja')
@section('header-actions')
@if(!($isReadOnly ?? false))
<a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">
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
            <label class="block text-xs font-medium text-gray-500 mb-1">Periode</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ $periodId == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Program type filter --}}
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Tipe Program</label>
            <select name="filter_type" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                <option value="all" {{ $filterType == 'all' ? 'selected' : '' }}>Semua Program</option>
                <option value="general" {{ $filterType == 'general' ? 'selected' : '' }}>Program Umum</option>
                <option value="division" {{ $filterType == 'division' ? 'selected' : '' }}>Program Divisi</option>
            </select>
        </div>

        {{-- Division filter (shown when filter_type is division) --}}
        @if($filterType === 'division' && $divisions->isNotEmpty())
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Divisi</label>
            <select name="division_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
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
<div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl text-sm">
    <strong>Periode ini sudah berakhir.</strong> Data bersifat read-only dan tidak dapat diubah.
</div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-gray-500 text-xs font-medium uppercase">Total Program</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $programs->count() }}</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-gray-500 text-xs font-medium uppercase">Program Umum</p>
        <p class="text-2xl font-bold text-blue-600 mt-1">{{ $programs->where('program_type', 'general')->count() }}</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
        <p class="text-gray-500 text-xs font-medium uppercase">Program Divisi</p>
        <p class="text-2xl font-bold text-purple-600 mt-1">{{ $programs->where('program_type', 'division')->count() }}</p>
    </div>
</div>

{{-- Programs list --}}
<div class="space-y-4">
    @forelse($programs as $program)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md transition-shadow">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-2">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $program->title }}</h3>
                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $program->program_type === 'general' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $program->program_type_label }}
                    </span>
                </div>
                <p class="text-sm text-gray-500">Tahun {{ $program->year }}</p>
                @if($program->divisions->isNotEmpty())
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach($program->divisions as $div)
                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-700">{{ $div->name }}</span>
                    @endforeach
                </div>
                @endif
                <p class="text-sm text-gray-500 mt-2">Total Anggaran: <span class="font-semibold text-gray-900">Rp {{ number_format($program->total_budget, 0, ',', '.') }}</span></p>
            </div>
            <div class="flex items-center gap-1 flex-shrink-0 self-start">
                <a href="{{ route('admin.programs.pdf', $program->id) }}" class="p-2 text-gray-500 hover:text-green-600 hover:bg-green-50 rounded-lg" title="Download PDF">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </a>
                @if(!($isReadOnly ?? false))
                <a href="{{ route('admin.programs.edit', $program->id) }}" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </a>
                <form method="POST" action="{{ route('admin.programs.destroy', $program->id) }}" onsubmit="return confirm('Hapus program kerja ini?')" class="inline">
                    @csrf @method('DELETE')
                    <button class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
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
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
        <p class="text-gray-500">Belum ada program kerja pada periode ini.</p>
    </div>
    @endforelse
</div>
@endsection