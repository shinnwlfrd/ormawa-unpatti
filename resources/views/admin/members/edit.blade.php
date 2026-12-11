@extends('layouts.app')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.members.update', $member->id) }}">
        @csrf @method('PUT')
        <div class="bg-surface rounded-lg border border-line shadow-sm p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">NIM</label>
                <input type="text" value="{{ $member->nim }}" disabled class="w-full px-4 py-2.5 border border-line rounded-lg text-sm bg-canvas text-ink-muted">
                <input type="hidden" name="nim" value="{{ $member->nim }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Jabatan <span class="text-danger">*</span></label>
                <select name="role" required class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    @foreach(\App\Models\Member::ROLE_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ old('role', $member->role) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Divisi</label>
                <select name="division_id" class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    <option value="">Tidak Ada Divisi</option>
                    @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ old('division_id', $member->division_id) == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    @foreach(\App\Models\Member::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ old('status', $member->status) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800">Perbarui</button>
            <a href="{{ route('admin.members.index') }}" class="px-6 py-2.5 bg-sunken text-ink-soft text-sm font-medium rounded-lg hover:bg-line">Batal</a>
        </div>
    </form>
</div>
@endsection