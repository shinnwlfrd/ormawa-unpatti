@extends('layouts.app')
@section('page-title', isset($division) ? 'Edit Divisi' : 'Tambah Divisi')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ isset($division) ? route('admin.divisions.update', $division->id) : route('admin.divisions.store') }}">
        @csrf
        @if(isset($division)) @method('PUT') @endif
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Divisi <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $division->name ?? '') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Bidang Akademik">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="Deskripsi tugas dan fungsi divisi...">{{ old('description', $division->description ?? '') }}</textarea>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">{{ isset($division) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('admin.divisions.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection