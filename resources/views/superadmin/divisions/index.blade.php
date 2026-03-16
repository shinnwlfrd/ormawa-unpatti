@extends('layouts.app')
@section('page-title', 'Semua Divisi')
@section('page-subtitle', 'Divisi dari seluruh organisasi aktif')

@section('content')
<!-- Filters -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('superadmin.divisions.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
        <div class="flex-1">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari Divisi</label>
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Nama divisi..."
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
                <a href="{{ route('superadmin.divisions.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg hover:bg-gray-200 transition">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Info -->
<div class="mb-4">
    <p class="text-sm text-gray-600">Total {{ $divisions->total() }} divisi</p>
</div>

<!-- Divisions Table -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Divisi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Organisasi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($divisions as $index => $division)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ ($divisions->currentPage() - 1) * $divisions->perPage() + $index + 1 }}
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $division->name }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold">
                                {{ $division->organization->initials ?? '-' }}
                            </div>
                            <span class="text-sm text-gray-700">{{ $division->organization->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $division->period->name ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $division->members_count }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $division->description ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Tidak ada divisi ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($divisions->hasPages())
<div class="mt-6 flex items-center justify-center gap-2">
    {{-- Previous Page --}}
    @if($divisions->currentPage() > 1)
        <a href="{{ $divisions->previousPageUrl() }}"
           class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Sebelumnya
        </a>
    @endif

    {{-- Page Numbers --}}
    @php
        $start = max(1, $divisions->currentPage() - 2);
        $end = min($divisions->lastPage(), $divisions->currentPage() + 2);
    @endphp

    @for($p = $start; $p <= $end; $p++)
        <a href="{{ $divisions->url($p) }}"
           class="inline-flex items-center justify-center w-10 h-10 text-sm font-medium rounded-lg transition {{ $p == $divisions->currentPage() ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50' }}">
            {{ $p }}
        </a>
    @endfor

    {{-- Next Page --}}
    @if($divisions->hasMorePages())
        <a href="{{ $divisions->nextPageUrl() }}"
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
