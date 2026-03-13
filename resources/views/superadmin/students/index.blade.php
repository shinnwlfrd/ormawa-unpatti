@extends('layouts.app')
@section('page-title', 'Data Mahasiswa UNPATTI')
@section('page-subtitle', 'Data dari SIAKAD API')

@section('content')
<!-- Search & Filters -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('superadmin.students.index') }}">
        <!-- Search Bar -->
        <div class="relative mb-4">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari berdasarkan NIM atau nama mahasiswa..."
                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
        </div>

        <!-- Filter Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
            <!-- Angkatan -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Angkatan</label>
                <select name="angkatan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Angkatan</option>
                    @foreach($angkatanOptions as $year)
                        <option value="{{ $year }}" {{ ($filters['angkatan'] ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Prodi -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Program Studi</label>
                <input
                    type="text"
                    name="prodi"
                    value="{{ $filters['prodi'] ?? '' }}"
                    placeholder="Cari prodi..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Fakultas -->
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Fakultas</label>
                <input
                    type="text"
                    name="fakultas"
                    value="{{ $filters['fakultas'] ?? '' }}"
                    placeholder="Cari fakultas..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>
                @if(!empty($search) || !empty($filters['angkatan']) || !empty($filters['prodi']) || !empty($filters['fakultas']))
                    <a href="{{ route('superadmin.students.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </div>

        <!-- Active Filters -->
        @if(!empty($search) || !empty($filters['angkatan']) || !empty($filters['prodi']) || !empty($filters['fakultas']))
        <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-100">
            <span class="text-xs text-gray-500 py-1">Filter aktif:</span>
            @if(!empty($search))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                    🔍 "{{ $search }}"
                </span>
            @endif
            @if(!empty($filters['angkatan']))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                    📅 Angkatan {{ $filters['angkatan'] }}
                </span>
            @endif
            @if(!empty($filters['prodi']))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                    🎓 {{ $filters['prodi'] }}
                </span>
            @endif
            @if(!empty($filters['fakultas']))
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                    🏛️ {{ $filters['fakultas'] }}
                </span>
            @endif
        </div>
        @endif
    </form>
</div>

<!-- Info Bar -->
<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-gray-600">
        Menampilkan halaman {{ $currentPage }} dari {{ $totalPages }}
        — total {{ $total }} mahasiswa
    </p>
</div>

<!-- Students Table -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Angkatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Program Studi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Fakultas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $index => $student)
                <tr class="hover:bg-gray-50 transition-colors {{ $student['id'] ? 'cursor-pointer' : '' }}"
                    @if($student['id']) onclick="window.location='{{ route('superadmin.students.show', $student['id']) }}'" @endif>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ ($currentPage - 1) * ($meta['per_page'] ?? 15) + $index + 1 }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                            {{ $student['nim'] ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $student['name'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $student['angkatan'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $student['prodi'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $student['fakultas'] ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        @if(!empty($search) || !empty($filters['angkatan']) || !empty($filters['prodi']) || !empty($filters['fakultas']))
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Tidak ada mahasiswa yang cocok dengan filter yang dipilih.
                        @else
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m6 5.197V20" />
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
           class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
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
           class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg transition {{ $p == $currentPage ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' }}">
            {{ $p }}
        </a>
    @endfor

    {{-- Next Page --}}
    @if($currentPage < $totalPages)
        <a href="{{ route('superadmin.students.index', array_merge($paginationParams, ['page' => $currentPage + 1])) }}"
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
