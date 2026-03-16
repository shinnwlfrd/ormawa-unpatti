@extends('layouts.app')
@section('page-title', 'Semua Program Kerja')
@section('page-subtitle', 'Program kerja dari seluruh organisasi aktif')

@section('content')
<!-- Filters -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('superadmin.programs.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
        <div class="flex-1">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari Program</label>
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Judul program..."
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div class="flex-1">
            <label class="block text-xs font-medium text-gray-500 mb-1">Organisasi</label>
            <select name="organization_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">Semua Organisasi</option>
                @foreach($organizations as $org)
                    <option value="{{ $org->id }}" {{ $filters['organization_id'] == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari
            </button>
            @if(!empty($filters['search']) || !empty($filters['organization_id']))
                <a href="{{ route('superadmin.programs.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Info -->
<div class="mb-4">
    <p class="text-sm text-gray-600">Total {{ $programs->total() }} program kerja</p>
</div>

<!-- Programs Table -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Organisasi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tahun</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Divisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($programs as $index => $program)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ ($programs->currentPage() - 1) * $programs->perPage() + $index + 1 }}
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $program->title }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                                {{ $program->organization->initials ?? '-' }}
                            </div>
                            <span class="text-sm text-gray-700">{{ $program->organization->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full {{ $program->program_type === 'general' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $program->program_type_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $program->year }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $program->period->name ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($program->divisions->isNotEmpty())
                            <div class="flex flex-wrap gap-1">
                                @foreach($program->divisions->take(3) as $div)
                                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-600">{{ $div->name }}</span>
                                @endforeach
                                @if($program->divisions->count() > 3)
                                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-400">+{{ $program->divisions->count() - 3 }}</span>
                                @endif
                            </div>
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Tidak ada program kerja ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($programs->hasPages())
<div class="mt-6 flex items-center justify-center gap-2">
    {{-- Previous Page --}}
    @if($programs->currentPage() > 1)
        <a href="{{ $programs->previousPageUrl() }}"
           class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Sebelumnya
        </a>
    @endif

    {{-- Page Numbers --}}
    @php
        $start = max(1, $programs->currentPage() - 2);
        $end = min($programs->lastPage(), $programs->currentPage() + 2);
    @endphp

    @for($p = $start; $p <= $end; $p++)
        <a href="{{ $programs->url($p) }}"
           class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg transition {{ $p == $programs->currentPage() ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' }}">
            {{ $p }}
        </a>
    @endfor

    {{-- Next Page --}}
    @if($programs->hasMorePages())
        <a href="{{ $programs->nextPageUrl() }}"
           class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            Selanjutnya
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    @endif
</div>
@endif
@endsection
