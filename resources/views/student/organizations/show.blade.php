@extends('layouts.app')
@section('page-title', $organization->name)
@section('page-subtitle', $organization->category . ($organization->faculty ? ' · ' . $organization->faculty : ''))

@section('content')
<div x-data="{ tab: 'info' }">
    <div class="flex flex-col gap-4 mb-6">
        <!-- Tabs -->
        <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
            <div class="flex gap-1 bg-surface rounded-lg border border-line p-1 w-max sm:w-fit">
                <button @click="tab = 'info'" :class="tab === 'info' ? 'bg-brand-700 text-white' : 'text-ink-muted hover:bg-sunken'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Informasi</button>
                <button @click="tab = 'structure'" :class="tab === 'structure' ? 'bg-brand-700 text-white' : 'text-ink-muted hover:bg-sunken'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Struktur</button>
                <button @click="tab = 'members'" :class="tab === 'members' ? 'bg-brand-700 text-white' : 'text-ink-muted hover:bg-sunken'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Anggota</button>
                <button @click="tab = 'programs'" :class="tab === 'programs' ? 'bg-brand-700 text-white' : 'text-ink-muted hover:bg-sunken'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Program Kerja</button>
            </div>
        </div>

        <!-- Period Filter -->
        <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2">
            <label class="text-sm font-medium text-ink-soft">Periode:</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ $selectedPeriod && $selectedPeriod->id == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Info Tab -->
    <div x-show="tab === 'info'" x-transition>
        <div class="bg-surface rounded-lg sm:rounded-lg border border-line shadow-sm p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-5 mb-6 text-center sm:text-left">
                @if($organization->logo_url)
                <img src="{{ $organization->logo_url }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-lg object-cover shadow flex-shrink-0">
                @else
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-brand-700 rounded-lg flex items-center justify-center text-white text-2xl sm:text-3xl font-bold flex-shrink-0">{{ $organization->initials }}</div>
                @endif
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-ink">{{ $organization->name }}</h2>
                    <div class="flex items-center justify-center sm:justify-start gap-2 mt-2 flex-wrap">
                        <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full {{ $organization->category_badge_color }}">{{ $organization->category }}</span>
                        @if($organization->faculty)
                        <span class="text-sm text-ink-muted">{{ $organization->faculty }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @if($organization->description)
            <p class="text-ink-muted leading-relaxed">{{ $organization->description }}</p>
            @endif

            @if($organization->email || $organization->phone)
            <div class="mt-6 pt-6 border-t border-line grid sm:grid-cols-2 gap-4">
                @if($organization->email)
                <div>
                    <h4 class="text-sm font-medium text-ink-soft mb-2">Email</h4>
                    @foreach($organization->email as $e)
                    <p class="text-sm text-ink-muted">{{ $e['email'] }} <span class="text-ink-muted">({{ $e['description'] ?? '' }})</span></p>
                    @endforeach
                </div>
                @endif
                @if($organization->phone)
                <div>
                    <h4 class="text-sm font-medium text-ink-soft mb-2">Telepon</h4>
                    @foreach($organization->phone as $p)
                    <p class="text-sm text-ink-muted">{{ $p['phone'] }} <span class="text-ink-muted">({{ $p['description'] ?? '' }})</span></p>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Structure Tab -->
    <div x-show="tab === 'structure'" x-transition>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($divisions as $div)
            <div class="bg-surface rounded-lg border border-line shadow-sm p-5">
                <h3 class="font-semibold text-ink mb-2">{{ $div->name }}</h3>
                @if($div->description)
                <p class="text-sm text-ink-muted mb-3">{{ Str::limit($div->description, 80) }}</p>
                @endif
                <p class="text-xs text-ink-muted">{{ $div->members->count() }} anggota</p>
                <div class="mt-3 space-y-1">
                    @foreach($div->members->take(5) as $m)
                    <div class="flex items-center gap-2">
                        @if($m->user->photo_url)
                        <img src="{{ $m->user->photo_url }}" class="w-6 h-6 rounded-full object-cover">
                        @else
                        <div class="w-6 h-6 bg-sunken rounded-full flex items-center justify-center text-[10px] font-bold text-ink-muted">{{ strtoupper(substr($m->user->name ?? $m->nim, 0, 1)) }}</div>
                        @endif
                        <span class="text-xs text-ink-muted">{{ $m->user->name ?? $m->nim }}</span>
                    </div>
                    @endforeach
                    @if($div->members->count() > 5)
                    <p class="text-xs text-ink-muted pl-8">+{{ $div->members->count() - 5 }} lainnya</p>
                    @endif
                </div>
            </div>
            @empty
            <p class="md:col-span-3 text-center py-8 text-ink-muted">Belum ada divisi pada periode ini.</p>
            @endforelse
        </div>
    </div>

    <!-- Members Tab -->
    <div x-show="tab === 'members'" x-transition>
        <div class="bg-surface rounded-lg border border-line shadow-sm overflow-hidden overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-canvas">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">NIM</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Jabatan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-ink-muted uppercase">Divisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($members as $i => $m)
                    <tr class="hover:bg-canvas {{ session('user_id') == $m->user_id ? 'bg-brand-50' : '' }}">
                        <td class="px-6 py-3 text-sm text-ink-muted">{{ $i + 1 }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                @if($m->user->photo_url)
                                <img src="{{ $m->user->photo_url }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                <div class="w-8 h-8 bg-sunken rounded-full flex items-center justify-center text-xs font-bold text-ink-muted">{{ strtoupper(substr($m->user->name ?? $m->nim, 0, 2)) }}</div>
                                @endif
                                <span class="text-sm font-medium text-ink">{{ $m->user->name ?? $m->nim }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-sm text-ink-muted">{{ $m->nim }}</td>
                        <td class="px-6 py-3"><span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $m->role_badge_color }}">{{ $m->role_label }}</span></td>
                        <td class="px-6 py-3 text-sm text-ink-muted">{{ $m->division->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-ink-muted">Belum ada anggota pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Programs Tab -->
    <div x-show="tab === 'programs'" x-transition>
        <div class="space-y-4">
            @forelse($workPrograms as $prog)
            <div class="bg-surface rounded-lg border border-line shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-ink">{{ $prog->title }}</h3>
                        <p class="text-sm text-ink-muted mt-1">Tahun {{ $prog->year }}</p>
                    </div>
                    <a href="{{ route('student.organizations.pdf', [$organization->slug, $prog->id]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-success-bg text-success text-xs font-medium rounded-lg hover:bg-success-bg self-start flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        PDF
                    </a>
                </div>
                
                @if($prog->priorityPrograms->isNotEmpty())
                <div class="mt-4">
                    <h4 class="text-xs font-semibold uppercase text-ink-muted mb-2">Program Prioritas</h4>
                    <ul class="space-y-1">
                        @foreach($prog->priorityPrograms as $pp)
                        <li class="text-sm text-ink-soft list-disc list-inside">{{ $pp->program_name }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            @empty
            <p class="text-center py-8 text-ink-muted">Belum ada program kerja pada periode ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection