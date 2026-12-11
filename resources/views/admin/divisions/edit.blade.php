@extends('layouts.app')
@section('page-title', 'Edit Divisi')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.divisions.update', $division->id) }}">
        @csrf @method('PUT')
        <div class="bg-surface rounded-lg border border-line shadow-sm p-6 space-y-5">
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Nama Divisi <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $division->name) }}" required
                    class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">{{ old('description', $division->description) }}</textarea>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800">Perbarui</button>
            <a href="{{ route('admin.divisions.index') }}" class="px-6 py-2.5 bg-sunken text-ink-soft text-sm font-medium rounded-lg hover:bg-line">Batal</a>
        </div>
    </form>
</div>
@endsection