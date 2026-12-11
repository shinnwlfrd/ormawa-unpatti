@extends('layouts.app')
@section('page-title', 'Data Mahasiswa UNPATTI')
@section('page-subtitle', 'Data dari SIAKAD API')

@section('content')
<!-- Search & Filters -->
<div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm p-3 sm:p-4 mb-4 sm:mb-6">
    <form method="GET" action="{{ route('superadmin.students.index') }}">
        <!-- Search Bar -->
        <div class="relative mb-3">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari berdasarkan NIM atau nama..."
                class="w-full pl-10 pr-4 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
        </div>

        <!-- Filter Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Angkatan</label>
                <select name="angkatan" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
                    <option value="">Semua Angkatan</option>
                    @foreach($angkatanOptions as $year)
                        <option value="{{ $year }}" {{ ($filters['angkatan'] ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Program Studi</label>
                <select name="prodi" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
                    <option value="">Semua Prodi</option>
                    @foreach($prodiOptions as $fakultas => $prodiList)
                        <optgroup label="{{ $fakultas }}">
                            @foreach($prodiList as $prodi)
                                <option value="{{ $prodi }}" {{ ($filters['prodi'] ?? '') == $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-ink-muted mb-1">Fakultas</label>
                <select name="fakultas" onchange="this.form.submit()" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600">
                    <option value="">Semua Fakultas</option>
                    @foreach($fakultasOptions as $fak)
                        <option value="{{ $fak }}" {{ ($filters['fakultas'] ?? '') == $fak ? 'selected' : '' }}>{{ $fak }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 transition shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Cari
                </button>
                @if(!empty($search) || !empty($filters['angkatan']) || !empty($filters['prodi']) || !empty($filters['fakultas']))
                    <a href="{{ route('superadmin.students.index') }}" class="inline-flex items-center px-3 py-2 bg-sunken text-ink-muted text-sm rounded-lg hover:bg-line transition">Reset</a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- Info Bar -->
<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-ink-muted">
        Menampilkan halaman {{ $currentPage }} dari {{ $totalPages }}
        — total {{ $total }} mahasiswa
    </p>
</div>

<!-- Students Table -->
<div class="bg-surface rounded-lg border border-line shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-canvas">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Angkatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Program Studi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Fakultas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($students as $index => $student)
                <tr class="hover:bg-canvas transition-colors {{ ($student['id'] ?? null) ? 'cursor-pointer' : '' }}"
                    @if($student['id'] ?? null) onclick="window.location='{{ route('superadmin.students.show', $student['id']) }}'" @endif>
                    <td class="px-6 py-4 text-sm text-ink-muted">
                        {{ ($currentPage - 1) * ($meta['per_page'] ?? 15) + $index + 1 }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-brand-100 text-brand-700">
                            {{ $student['nim'] ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-medium text-ink">{{ $student['name'] ?? $student['nama_mahasiswa'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $student['angkatan'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $student['prodi'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-ink-muted">{{ $student['fakultas'] ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-ink-muted">
                        @if(!empty($search) || !empty($filters['angkatan']) || !empty($filters['prodi']) || !empty($filters['fakultas']))
                            <svg class="w-12 h-12 mx-auto text-ink-soft mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Tidak ada mahasiswa yang cocok dengan filter yang dipilih.
                        @else
                            <svg class="w-12 h-12 mx-auto text-ink-soft mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            Tidak ada data mahasiswa.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if($totalPages > 1)
<div class="mt-6 flex items-center justify-center gap-2">
    @php
        $paginationParams = ['search' => $search, 'angkatan' => $filters['angkatan'] ?? '', 'prodi' => $filters['prodi'] ?? '', 'fakultas' => $filters['fakultas'] ?? ''];
        $paginationParams = array_filter($paginationParams);
    @endphp

    {{-- Previous Page --}}
    @if($currentPage > 1)
        <a href="{{ route('superadmin.students.index', array_merge($paginationParams, ['page' => $currentPage - 1])) }}"
           class="inline-flex min-h-11 items-center px-3 py-2 text-sm font-medium text-ink-soft bg-surface border border-line rounded-sm hover:bg-canvas transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Sebelumnya
        </a>
    @endif

    {{-- Page Numbers --}}
    @php
        $start = max(1, $currentPage - 2);
        $end = min($totalPages, $currentPage + 2);
    @endphp

    @for($p = $start; $p <= $end; $p++)
        <a href="{{ route('superadmin.students.index', array_merge($paginationParams, ['page' => $p])) }}"
           class="inline-flex items-center justify-center h-11 w-11 text-sm font-medium rounded-lg transition {{ $p == $currentPage ? 'bg-brand-700 text-white shadow-sm' : 'text-ink-soft bg-surface border border-line hover:bg-canvas' }}">
            {{ $p }}
        </a>
    @endfor

    {{-- Next Page --}}
    @if($currentPage < $totalPages)
        <a href="{{ route('superadmin.students.index', array_merge($paginationParams, ['page' => $currentPage + 1])) }}"
           class="inline-flex min-h-11 items-center px-3 py-2 text-sm font-medium text-ink-soft bg-surface border border-line rounded-sm hover:bg-canvas transition">
            Selanjutnya
            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    @endif
</div>
@endif
@endsection
