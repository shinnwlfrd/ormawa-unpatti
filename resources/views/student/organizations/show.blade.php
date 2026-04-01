@extends('layouts.app')
@section('page-title', $organization->name)
@section('page-subtitle', $organization->category . ($organization->faculty ? ' · ' . $organization->faculty : ''))

@section('content')
<div x-data="{ tab: 'info' }">
    <div class="flex flex-col gap-4 mb-6">
        <!-- Tabs -->
        <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
            <div class="flex gap-1 bg-white rounded-xl border border-gray-200 p-1 w-max sm:w-fit">
                <button @click="tab = 'info'" :class="tab === 'info' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Informasi</button>
                <button @click="tab = 'structure'" :class="tab === 'structure' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Struktur</button>
                <button @click="tab = 'members'" :class="tab === 'members' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Anggota</button>
                <button @click="tab = 'programs'" :class="tab === 'programs' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'" class="px-3 sm:px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap">Program Kerja</button>
            </div>
        </div>

        <!-- Period Filter -->
        <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2">
            <label class="text-sm font-medium text-gray-700">Periode:</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full sm:w-auto px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ $selectedPeriod && $selectedPeriod->id == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Info Tab -->
    <div x-show="tab === 'info'" x-transition>
        <div class="bg-white rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-5 mb-6 text-center sm:text-left">
                @if($organization->logo_url)
                <img src="{{ $organization->logo_url }}" class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl object-cover shadow flex-shrink-0">
                @else
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl sm:text-3xl font-bold flex-shrink-0">{{ $organization->initials }}</div>
                @endif
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $organization->name }}</h2>
                    <div class="flex items-center justify-center sm:justify-start gap-2 mt-2 flex-wrap">
                        <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full {{ $organization->category_badge_color }}">{{ $organization->category }}</span>
                        @if($organization->faculty)
                        <span class="text-sm text-gray-500">{{ $organization->faculty }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @if($organization->description)
            <p class="text-gray-600 leading-relaxed">{{ $organization->description }}</p>
            @endif

            @if($organization->email || $organization->phone)
            <div class="mt-6 pt-6 border-t border-gray-100 grid sm:grid-cols-2 gap-4">
                @if($organization->email)
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Email</h4>
                    @foreach($organization->email as $e)
                    <p class="text-sm text-gray-600">{{ $e['email'] }} <span class="text-gray-400">({{ $e['description'] ?? '' }})</span></p>
                    @endforeach
                </div>
                @endif
                @if($organization->phone)
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Telepon</h4>
                    @foreach($organization->phone as $p)
                    <p class="text-sm text-gray-600">{{ $p['phone'] }} <span class="text-gray-400">({{ $p['description'] ?? '' }})</span></p>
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
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-semibold text-gray-900 mb-2">{{ $div->name }}</h3>
                @if($div->description)
                <p class="text-sm text-gray-500 mb-3">{{ Str::limit($div->description, 80) }}</p>
                @endif
                <p class="text-xs text-gray-400">{{ $div->members->count() }} anggota</p>
                <div class="mt-3 space-y-1">
                    @foreach($div->members->take(5) as $m)
                    <div class="flex items-center gap-2">
                        @if($m->user->photo_url)
                        <img src="{{ $m->user->photo_url }}" class="w-6 h-6 rounded-full object-cover">
                        @else
                        <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-[10px] font-bold text-gray-500">{{ strtoupper(substr($m->user->name ?? $m->nim, 0, 1)) }}</div>
                        @endif
                        <span class="text-xs text-gray-600">{{ $m->user->name ?? $m->nim }}</span>
                    </div>
                    @endforeach
                    @if($div->members->count() > 5)
                    <p class="text-xs text-gray-400 pl-8">+{{ $div->members->count() - 5 }} lainnya</p>
                    @endif
                </div>
            </div>
            @empty
            <p class="md:col-span-3 text-center py-8 text-gray-500">Belum ada divisi pada periode ini.</p>
            @endforelse
        </div>
    </div>

    <!-- Members Tab -->
    <div x-show="tab === 'members'" x-transition>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">NIM</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jabatan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Divisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($members as $i => $m)
                    <tr class="hover:bg-gray-50 {{ session('user_id') == $m->user_id ? 'bg-blue-50' : '' }}">
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                @if($m->user->photo_url)
                                <img src="{{ $m->user->photo_url }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-xs font-bold text-gray-600">{{ strtoupper(substr($m->user->name ?? $m->nim, 0, 2)) }}</div>
                                @endif
                                <span class="text-sm font-medium text-gray-900">{{ $m->user->name ?? $m->nim }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $m->nim }}</td>
                        <td class="px-6 py-3"><span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $m->role_badge_color }}">{{ $m->role_label }}</span></td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $m->division->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada anggota pada periode ini.</td>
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
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $prog->title }}</h3>
                        <p class="text-sm text-gray-500 mt-1">Tahun {{ $prog->year }}</p>
                    </div>
                    <a href="{{ route('student.organizations.pdf', [$organization->slug, $prog->id]) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 text-green-700 text-xs font-medium rounded-lg hover:bg-green-100 self-start flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        PDF
                    </a>
                </div>
                
                @if($prog->priorityPrograms->isNotEmpty())
                <div class="mt-4">
                    <h4 class="text-xs font-semibold uppercase text-gray-500 mb-2">Program Prioritas</h4>
                    <ul class="space-y-1">
                        @foreach($prog->priorityPrograms as $pp)
                        <li class="text-sm text-gray-700 list-disc list-inside">{{ $pp->program_name }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            @empty
            <p class="text-center py-8 text-gray-500">Belum ada program kerja pada periode ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection