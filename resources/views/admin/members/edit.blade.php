@extends('layouts.app')
@section('page-title', 'Edit Anggota')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.members.update', $member->id) }}">
        @csrf @method('PUT')
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                <input type="text" value="{{ $member->nim }}" disabled class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-gray-50 text-gray-500">
                <input type="hidden" name="nim" value="{{ $member->nim }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                <select name="role" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                    @foreach(\App\Models\Member::ROLE_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ old('role', $member->role) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                <select name="division_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Tidak Ada Divisi</option>
                    @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ old('division_id', $member->division_id) == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                    @foreach(\App\Models\Member::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ old('status', $member->status) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('admin.members.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection