@extends('layouts.app')
@section('page-title', 'Pengaturan Organisasi')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">
            <!-- Current Logo -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 text-center sm:text-left">
                @if($organization->logo_url)
                <img src="{{ $organization->logo_url }}" alt="{{ $organization->name }}"
                    class="w-20 h-20 rounded-2xl object-cover border border-gray-200 cursor-pointer hover:opacity-80 transition-opacity"
                    onclick="document.getElementById('settingsLogoModal').classList.remove('hidden')">
                <!-- Settings Logo Lightbox -->
                <div id="settingsLogoModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm"
                    onclick="if(event.target===this) this.classList.add('hidden')">
                    <div class="relative max-w-[250px] w-full mx-4 animate-[fadeIn_0.2s_ease-out]">
                        <img src="{{ $organization->logo_url }}" alt="{{ $organization->name }}"
                            class="w-full rounded-2xl shadow-2xl border border-white/20 bg-white">
                        <button onclick="document.getElementById('settingsLogoModal').classList.add('hidden')"
                            class="absolute -top-3 -right-3 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-500 hover:text-gray-800 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                @else
                <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">{{ $organization->initials }}</div>
                @endif
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $organization->name }}</h3>
                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full {{ $organization->category_badge_color }}">{{ $organization->category }}</span>
                </div>
            </div>

            <hr class="border-gray-100">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Organisasi</label>
                <input type="text" name="name" value="{{ old('name', $organization->name) }}"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">{{ old('description', $organization->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>

            <!-- Contact Info -->
            <div x-data="{ emails: {{ json_encode(old('email', $organization->email ?? [['email' => '', 'description' => '']])) }}, phones: {{ json_encode(old('phone', $organization->phone ?? [['phone' => '', 'description' => '']])) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Kontak</label>
                <template x-for="(e, i) in emails" :key="i">
                    <div class="flex flex-col sm:flex-row gap-2 mb-2">
                        <input type="email" :name="'email['+i+'][email]'" x-model="e.email" placeholder="Email" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <input type="text" :name="'email['+i+'][description]'" x-model="e.description" placeholder="Keterangan" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <button type="button" @click="emails.splice(i,1)" x-show="emails.length>1" class="text-red-400 hover:text-red-600 px-2">✕</button>
                    </div>
                </template>
                <button type="button" @click="emails.push({email:'',description:''})" class="text-sm text-blue-600 font-medium">+ Email</button>

                <label class="block text-sm font-medium text-gray-700 mb-2 mt-4">Telepon/WhatsApp</label>
                <template x-for="(p, i) in phones" :key="i">
                    <div class="flex flex-col sm:flex-row gap-2 mb-2">
                        <input type="text" :name="'phone['+i+'][phone]'" x-model="p.phone" placeholder="Nomor" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <input type="text" :name="'phone['+i+'][description]'" x-model="p.description" placeholder="Keterangan" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <button type="button" @click="phones.splice(i,1)" x-show="phones.length>1" class="text-red-400 hover:text-red-600 px-2">✕</button>
                    </div>
                </template>
                <button type="button" @click="phones.push({phone:'',description:''})" class="text-sm text-blue-600 font-medium">+ Telepon</button>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection