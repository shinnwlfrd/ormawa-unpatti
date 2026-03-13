@extends('layouts.app')
@section('page-title', 'Dashboard Super Admin')
@section('page-subtitle', 'Ringkasan data seluruh organisasi mahasiswa')

@section('content')
<!-- Period Filter -->
<div class="mb-6">
    <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        <label class="text-sm font-medium text-gray-700">Filter Periode:</label>
        <select name="period_name" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Semua Periode</option>
            @foreach($periods as $name)
            <option value="{{ $name }}" {{ $periodName == $name ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
    </form>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 mb-8">
    <a href="{{ route('superadmin.organizations.index') }}" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalOrganizations }}</p>
                <p class="text-xs text-gray-500">Organisasi</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.students.index') }}" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-green-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-200 transition-colors">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m6 5.197V20" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                <p class="text-xs text-gray-500">Mahasiswa</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.organizations.index') }}" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-purple-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalMembers }}</p>
                <p class="text-xs text-gray-500">Anggota Aktif</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.organizations.index') }}" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-yellow-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalDivisions }}</p>
                <p class="text-xs text-gray-500">Divisi</p>
            </div>
        </div>
    </a>
    <a href="{{ route('superadmin.organizations.index') }}" class="stat-card bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:shadow-md hover:border-pink-200 transition-all cursor-pointer group">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center group-hover:bg-pink-200 transition-colors">
                <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalWorkPrograms }}</p>
                <p class="text-xs text-gray-500">Program Kerja</p>
            </div>
        </div>
    </a>
</div>

<!-- Latest Organizations -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">10 Organisasi Terbaru</h3>
        <a href="{{ route('superadmin.organizations.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Organisasi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Fakultas</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($latestOrganizations as $org)
                <tr class="hover:bg-gray-50 transition-colors cursor-pointer" onclick="window.location='{{ route('superadmin.organizations.show', $org->id) }}'">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($org->logo_url)
                            <img src="{{ $org->logo_url }}" alt="{{ $org->name }}" class="w-10 h-10 rounded-xl object-cover">
                            @else
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center text-white text-sm font-bold">
                                {{ $org->initials }}
                            </div>
                            @endif
                            <span class="font-medium text-gray-900">{{ $org->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full {{ $org->category_badge_color }}">{{ $org->category }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $org->faculty ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center gap-1 text-sm font-medium text-gray-900">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $org->members_count }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada organisasi terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection