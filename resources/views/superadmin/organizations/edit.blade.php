@extends('layouts.app')
@section('page-title', 'Edit Organisasi')
@section('page-subtitle', $organization->name)

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('superadmin.organizations.update', $organization->id) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $organization->name) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                <select name="category" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category', $organization->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                <input type="text" name="faculty" value="{{ old('faculty', $organization->faculty) }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">{{ old('description', $organization->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                @if($organization->logo_url)
                <img src="{{ $organization->logo_url }}" class="w-16 h-16 rounded-xl object-cover mb-2">
                @endif
                <input type="file" name="logo" accept="image/*" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>
            <div x-data="{ admins: {{ json_encode($organization->admins->map(fn($a) => ['email' => $a->sso_email, 'name' => $a->sso_name])->values()->toArray() ?: [['email' => '', 'name' => '']]) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Admin SSO</label>
                <div class="space-y-3">
                    <div class="flex gap-3">
                        <span class="flex-1 text-xs font-medium text-gray-500 pl-1">Email</span>
                        <span class="flex-1 text-xs font-medium text-gray-500 pl-1">Nama</span>
                        <span class="w-10" x-show="admins.length > 1"></span>
                    </div>
                    <template x-for="(admin, index) in admins" :key="index">
                        <div class="flex gap-3">
                            <input type="email" :name="'admin_emails[' + index + ']'" x-model="admin.email" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="email@unpatti.ac.id">
                            <input type="text" :name="'admin_names[' + index + ']'" x-model="admin.name" class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="Nama admin">
                            <button type="button" @click="admins.splice(index, 1)" x-show="admins.length > 1" class="p-2.5 text-red-500 hover:bg-red-50 rounded-lg">✕</button>
                        </div>
                    </template>
                    <button type="button" @click="admins.push({email:'',name:''})" class="text-sm text-blue-600 hover:text-blue-800 font-medium">+ Tambah Admin</button>
                </div>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">Perbarui</button>
            <a href="{{ route('superadmin.organizations.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection