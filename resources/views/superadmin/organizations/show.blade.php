@extends('layouts.app')
@section('page-title', $organization->name)
@section('page-subtitle', $organization->category . ($organization->faculty ? ' · ' . $organization->faculty : ''))

@section('header-actions')
<a href="{{ route('superadmin.organizations.edit', $organization->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white text-sm font-medium rounded-xl hover:bg-yellow-600">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
    </svg>
    Edit
</a>
@endsection

@section('content')
<!-- Period Filter -->
<div class="mb-4 sm:mb-6">
    <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
        <label class="text-sm font-medium text-gray-700">Filter Periode:</label>
        <select name="period_id" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            @foreach($periods as $period)
            <option value="{{ $period->id }}" {{ $periodId == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="grid lg:grid-cols-3 gap-4 sm:gap-6">
    <div class="lg:col-span-2 space-y-4 sm:space-y-6">
        <!-- Info Card -->
        <div class="bg-white rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
            <div class="flex items-start gap-4 mb-4">
                @if($organization->logo_url)
                <img src="{{ $organization->logo_url }}" class="w-20 h-20 rounded-2xl object-cover">
                @else
                <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">{{ $organization->initials }}</div>
                @endif
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $organization->name }}</h3>
                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full {{ $organization->category_badge_color }} mt-1">{{ $organization->category }}</span>
                </div>
            </div>
            @if($organization->description)
            <p class="text-sm text-gray-600 leading-relaxed">{{ $organization->description }}</p>
            @endif
            
            <div class="grid grid-cols-3 gap-2 sm:gap-4 mt-4 sm:mt-6 border-t border-gray-100 pt-4 sm:pt-6">
                <div class="text-center">
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $stats['members'] }}</p>
                    <p class="text-xs text-gray-500">Anggota</p>
                </div>
                <div class="text-center">
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $stats['divisions'] }}</p>
                    <p class="text-xs text-gray-500">Divisi</p>
                </div>
                <div class="text-center">
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $stats['programs'] }}</p>
                    <p class="text-xs text-gray-500">Program</p>
                </div>
            </div>
        </div>

        <!-- Members -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="px-6 py-4 font-semibold text-gray-900 border-b border-gray-100">Anggota ({{ $members->count() }})</h3>
            <div class="divide-y divide-gray-100">
                @forelse($members as $member)
                <div class="px-6 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-xs font-bold text-gray-600">{{ strtoupper(substr($member->user->name ?? $member->nim, 0, 2)) }}</div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $member->user->name ?? $member->nim }}</p>
                            <p class="text-xs text-gray-500">{{ $member->nim }}</p>
                        </div>
                    </div>
                    <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->role_badge_color }}">{{ $member->role_label }}</span>
                </div>
                @empty
                <p class="px-6 py-8 text-center text-sm text-gray-500">Belum ada anggota pada periode ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar info -->
    <div class="space-y-6">
        <!-- Admins -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-900 mb-3">Admin Organisasi</h3>
            @forelse($organization->admins as $admin)
            <div class="flex items-center gap-2 py-2">
                <div class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center text-xs font-bold text-blue-600">{{ strtoupper(substr($admin->sso_name ?? 'A', 0, 1)) }}</div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $admin->sso_name ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $admin->sso_email }}</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-500">Belum ada admin.</p>
            @endforelse
        </div>

        <!-- Periods -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-900 mb-3">Daftar Periode</h3>
            @forelse($organization->periods as $period)
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-700 {{ $periodId == $period->id ? 'font-bold text-blue-600' : '' }}">{{ $period->name }}</span>
                @if($period->is_active)
                <span class="inline-flex px-2 py-0.5 text-xs font-medium bg-green-100 text-green-700 rounded-full">Aktif</span>
                @endif
            </div>
            @empty
            <p class="text-sm text-gray-500">Belum ada periode.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection