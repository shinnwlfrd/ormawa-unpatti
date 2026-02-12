@extends('layouts.app')
@section('page-title', 'Tambah Organisasi')
@section('page-subtitle', 'Buat organisasi baru')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('superadmin.organizations.store') }}" enctype="multipart/form-data" x-data="{ adminCount: 1 }">
        @csrf

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Organisasi <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: BEM Fakultas Teknik">
            </div>

            <!-- Category -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                <select name="category" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Faculty -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fakultas</label>
                <input type="text" name="faculty" value="{{ old('faculty') }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Fakultas Teknik (opsional)">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="Deskripsi singkat organisasi...">{{ old('description') }}</textarea>
            </div>

            <!-- Logo -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Organisasi</label>
                <input type="file" name="logo" accept="image/*"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WebP. Maks 5MB. Akan dikonversi ke WebP.</p>
            </div>

            <!-- Admin Emails -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Admin SSO</label>
                <div class="space-y-3" x-data="{ admins: [{ email: '', name: '' }] }">
                    <template x-for="(admin, index) in admins" :key="index">
                        <div class="flex gap-3 items-start">
                            <div class="flex-1">
                                <input type="email" :name="'admin_emails[' + index + ']'" x-model="admin.email"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="email@unpatti.ac.id">
                            </div>
                            <div class="flex-1">
                                <input type="text" :name="'admin_names[' + index + ']'" x-model="admin.name"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" placeholder="Nama Admin">
                            </div>
                            <button type="button" @click="admins.splice(index, 1)" x-show="admins.length > 1"
                                class="p-2.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="admins.push({ email: '', name: '' })"
                        class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-800 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Admin
                    </button>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition-colors">Simpan Organisasi</button>
            <a href="{{ route('superadmin.organizations.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200 transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection