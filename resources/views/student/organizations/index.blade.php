@extends('layouts.app')
@section('page-title', 'Organisasi Saya')
@section('page-subtitle', 'Organisasi yang Anda ikuti')

@section('content')
<!-- Organizations Grid -->
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($organizations as $org)
    <a href="{{ route('student.organizations.show', $org->slug) }}" class="group overflow-hidden rounded-lg border border-line bg-surface transition-colors hover:border-brand-300">
        <div class="relative flex h-28 items-center justify-center border-b border-line bg-canvas">
            @if($org->logo_url)
            <img src="{{ $org->logo_url }}" alt="{{ $org->name }}" class="h-16 w-16 rounded-lg border border-line bg-surface object-cover">
            @else
            <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-brand-700 text-xl font-bold text-white">
                {{ $org->initials }}
            </div>
            @endif
        </div>
        <div class="p-5">
            <h3 class="break-words font-semibold text-ink group-hover:text-brand-700 transition-colors">{{ $org->name }}</h3>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $org->category_badge_color }}">{{ $org->category }}</span>
                @if($org->faculty)
                <span class="text-xs text-ink-muted">{{ $org->faculty }}</span>
                @endif
            </div>
            @if($org->description)
            <p class="text-sm text-ink-muted mt-3 line-clamp-2">{{ $org->description }}</p>
            @endif
            <div class="flex items-center gap-4 mt-4 pt-3 border-t border-line">
                <span class="flex items-center gap-1 text-xs text-ink-muted">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $org->members_count }} anggota
                </span>
            </div>
        </div>
    </a>
    @empty
    <div class="py-16 text-center sm:col-span-2 lg:col-span-3">
        <svg class="w-16 h-16 text-ink-soft mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
        </svg>
        <p class="text-ink-muted">Anda belum tergabung dalam organisasi manapun.</p>
    </div>
    @endforelse
</div>
@endsection
