@extends('layouts.app')
@section('page-title', $student['name'] ?? 'Detail Mahasiswa')
@section('page-subtitle', 'NIM: ' . ($student['nim'] ?? '-'))

@section('content')
<div class="mb-6">
    <a href="{{ route('superadmin.students.index') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-800 font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Daftar Mahasiswa
    </a>
</div>

<div class="bg-white rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50">
        <h2 class="text-lg font-semibold text-gray-900">Informasi Mahasiswa</h2>
    </div>

    <div class="p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6 mb-6 sm:mb-8 text-center sm:text-left">
            @if(!empty($student['foto_url']))
                <img src="{{ $student['foto_url'] }}" alt="{{ $student['name'] }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover border border-gray-200">
            @else
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white text-xl sm:text-2xl font-bold flex-shrink-0">
                    {{ strtoupper(substr($student['name'] ?? 'M', 0, 2)) }}
                </div>
            @endif
            <div>
                <h3 class="text-xl font-bold text-gray-900">{{ $student['name'] ?? '-' }}</h3>
                <p class="text-sm text-gray-500 mt-1">
                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                        {{ $student['nim'] ?? '-' }}
                    </span>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">NIM</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['nim'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Nama Lengkap</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['name'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Jenis Kelamin</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['jenis_kelamin'] ?? '-' }}</p>
                </div>
                @if(!empty($student['email']))
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Email</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['email'] }}</p>
                </div>
                @endif
            </div>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Program Studi</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['prodi'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Jurusan</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['jurusan'] ?? '-' }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-500 uppercase">Fakultas</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $student['fakultas'] ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Organisasi yang diikuti --}}
@if($memberships->isNotEmpty())
<div class="bg-white rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm overflow-hidden mt-4 sm:mt-6">
    <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 bg-gray-50">
        <h2 class="text-lg font-semibold text-gray-900">Organisasi yang Diikuti</h2>
        <p class="text-sm text-gray-500 mt-0.5">{{ $memberships->count() }} organisasi</p>
    </div>

    <div class="divide-y divide-gray-100">
        @foreach($memberships as $membership)
        <div class="px-4 sm:px-6 py-3 sm:py-4 hover:bg-gray-50 transition-colors cursor-pointer"
             onclick="window.location='{{ route('superadmin.organizations.show', $membership->organization_id) }}'">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3 sm:gap-4">
                    @if($membership->organization->logo_url)
                        <img src="{{ $membership->organization->logo_url }}" alt="{{ $membership->organization->name }}" class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover flex-shrink-0">
                    @else
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center text-white text-sm font-bold">
                            {{ $membership->organization->initials }}
                        </div>
                    @endif
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $membership->organization->name }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $membership->organization->category_badge_color }}">
                                {{ $membership->organization->category }}
                            </span>
                            @if($membership->organization->faculty)
                                <span class="text-xs text-gray-500">{{ $membership->organization->faculty }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700 capitalize">
                        {{ str_replace('_', ' ', $membership->role) }}
                    </span>
                    @if($membership->period)
                        <p class="text-xs text-gray-500 mt-1">Periode {{ $membership->period->name }}</p>
                    @endif
                    @if($membership->division)
                        <p class="text-xs text-gray-400">{{ $membership->division->name }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
