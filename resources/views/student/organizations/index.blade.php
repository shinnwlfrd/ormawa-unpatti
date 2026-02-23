@extends('layouts.app')
@section('page-title', 'Organisasi Mahasiswa')
@section('page-subtitle', 'Jelajahi organisasi mahasiswa di Universitas Pattimura')

@section('content')
<!-- Search & Filter -->
<div class="mb-6 flex flex-col sm:flex-row gap-3">
    <form method="GET" class="flex-1 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari organisasi..."
            class="w-full sm:flex-1 sm:min-w-[200px] px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
        <select name="category" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="faculty" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Fakultas</option>
            @foreach($faculties as $fac)
            <option value="{{ $fac }}" {{ request('faculty') == $fac ? 'selected' : '' }}>{{ $fac }}</option>
            @endforeach
        </select>
        <button class="w-full sm:w-auto px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200">Cari</button>
    </form>
</div>

<!-- Organizations Grid -->
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($organizations as $org)
    <a href="{{ route('student.organizations.show', $org->slug) }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-lg transition-all group">
        <div class="h-32 bg-gradient-to-br from-blue-500 to-blue-700 relative flex items-center justify-center">
            @if($org->logo_url)
            <img src="{{ $org->logo_url }}" alt="{{ $org->name }}" class="w-20 h-20 rounded-2xl object-cover shadow-lg border-2 border-white/50">
            @else
            <div class="w-20 h-20 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center text-white text-2xl font-bold border border-white/30">
                {{ $org->initials }}
            </div>
            @endif
        </div>
        <div class="p-5">
            <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $org->name }}</h3>
            <div class="flex items-center gap-2 mt-2">
                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $org->category_badge_color }}">{{ $org->category }}</span>
                @if($org->faculty)
                <span class="text-xs text-gray-500">{{ $org->faculty }}</span>
                @endif
            </div>
            @if($org->description)
            <p class="text-sm text-gray-500 mt-3 line-clamp-2">{{ $org->description }}</p>
            @endif
            <div class="flex items-center gap-4 mt-4 pt-3 border-t border-gray-100">
                <span class="flex items-center gap-1 text-xs text-gray-500">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $org->members_count }} anggota
                </span>
            </div>
        </div>
    </a>
    @empty
    <div class="sm:col-span-3 text-center py-16">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
        </svg>
        <p class="text-gray-500">Tidak ada organisasi ditemukan.</p>
    </div>
    @endforelse
</div>

@if($organizations->hasPages())
<div class="mt-6">{{ $organizations->links() }}</div>
@endif
@endsection