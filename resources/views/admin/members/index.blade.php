@extends('layouts.app')
@section('page-title', 'Anggota')
@section('header-actions')
@if(!($isReadOnly ?? false))
<div class="flex flex-wrap gap-2">
    <a href="{{ route('admin.members.create') }}" class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span class="hidden sm:inline">Tambah</span>
        <span class="sm:hidden">+</span>
    </a>
    <a href="{{ route('admin.members.bulk-create') }}" class="inline-flex items-center gap-2 px-3 sm:px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <span class="hidden sm:inline">Tambah Massal</span>
        <span class="sm:hidden">Massal</span>
    </a>
</div>
@endif
@endsection

@section('content')
{{-- Period selector --}}
<div class="mb-4">
    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Periode</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                @foreach($periods as $period)
                <option value="{{ $period->id }}" {{ $periodId == $period->id ? 'selected' : '' }}>{{ $period->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIM..."
                class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Jabatan</label>
            <select name="role" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Jabatan</option>
                @foreach(\App\Models\Member::ROLE_LABELS as $key => $label)
                <option value="{{ $key }}" {{ request('role') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="w-full sm:w-auto px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200">Cari</button>
    </form>
</div>

@if($isReadOnly ?? false)
<div class="mb-4 p-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl text-sm">
    <strong>Periode ini sudah berakhir.</strong> Data bersifat read-only dan tidak dapat diubah.
</div>
@endif

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jabatan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Divisi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Bergabung</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    @if(!($isReadOnly ?? false))
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($members as $i => $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $i + 1 }}</td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-900">{{ $member->user->name ?? $member->nim }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $member->nim }}</td>
                    <td class="px-6 py-4"><span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->role_badge_color }}">{{ $member->role_label }}</span></td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $member->division->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $member->join_date?->format('d/m/Y') ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $member->status_badge_color }}">{{ $member->status_label }}</span>
                        @if($member->status === 'keluar' && $member->exit_date)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $member->exit_date->format('d/m/Y') }}</p>
                        @endif
                    </td>
                    @if(!($isReadOnly ?? false))
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-1">
                            @if($member->status === 'active')
                            <a href="{{ route('admin.members.edit', $member->id) }}" class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            {{-- Keluarkan anggota --}}
                            <form method="POST" action="{{ route('admin.members.remove', $member->id) }}"
                                onsubmit="return confirm('Keluarkan anggota ini dari organisasi?')" class="inline">
                                @csrf
                                <button class="p-2 text-gray-500 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg" title="Keluarkan">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">Belum ada anggota pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection