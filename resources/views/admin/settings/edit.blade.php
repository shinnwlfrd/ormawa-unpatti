@extends('layouts.app')
@section('page-title', 'Pengaturan Organisasi')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="bg-surface rounded-lg border border-line shadow-sm p-6 space-y-6">
            <!-- Current Logo -->
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 text-center sm:text-left">
                @if($organization->logo_url)
                <img src="{{ $organization->logo_url }}" alt="{{ $organization->name }}"
                    class="w-20 h-20 rounded-lg object-cover border border-line cursor-pointer hover:opacity-80 transition-opacity"
                    onclick="document.getElementById('settingsLogoModal').classList.remove('hidden')">
                <!-- Settings Logo Lightbox -->
                <div id="settingsLogoModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm"
                    onclick="if(event.target===this) this.classList.add('hidden')">
                    <div class="relative max-w-[250px] w-full mx-4 animate-[fadeIn_0.2s_ease-out]">
                        <img src="{{ $organization->logo_url }}" alt="{{ $organization->name }}"
                            class="w-full rounded-lg shadow-2xl border border-white/20 bg-surface">
                        <button onclick="document.getElementById('settingsLogoModal').classList.add('hidden')"
                            class="absolute -top-3 -right-3 w-8 h-8 bg-surface rounded-full shadow-lg flex items-center justify-center text-ink-muted hover:text-ink transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                @else
                <div class="w-20 h-20 bg-brand-700 rounded-lg flex items-center justify-center text-white text-2xl font-bold">{{ $organization->initials }}</div>
                @endif
                <div>
                    <h3 class="font-semibold text-ink">{{ $organization->name }}</h3>
                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full {{ $organization->category_badge_color }}">{{ $organization->category }}</span>
                </div>
            </div>

            <hr class="border-line">

            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Nama Organisasi</label>
                <input type="text" name="name" value="{{ old('name', $organization->name) }}"
                    class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">{{ old('description', $organization->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Ganti Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full px-4 py-2.5 border border-line rounded-lg text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700">
            </div>

            <!-- Contact Info -->
            <div x-data="{ emails: {{ json_encode(old('email', $organization->email ?? [['email' => '', 'description' => '']])) }}, phones: {{ json_encode(old('phone', $organization->phone ?? [['phone' => '', 'description' => '']])) }} }">
                <label class="block text-sm font-medium text-ink-soft mb-2">Email Kontak</label>
                <template x-for="(e, i) in emails" :key="i">
                    <div class="flex flex-col sm:flex-row gap-2 mb-2">
                        <input type="email" :name="'email['+i+'][email]'" x-model="e.email" placeholder="Email" class="flex-1 px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                        <input type="text" :name="'email['+i+'][description]'" x-model="e.description" placeholder="Keterangan" class="flex-1 px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                        <button type="button" @click="emails.splice(i,1)" x-show="emails.length>1" class="text-danger hover:text-danger px-2">✕</button>
                    </div>
                </template>
                <button type="button" @click="emails.push({email:'',description:''})" class="text-sm text-brand-700 font-medium">+ Email</button>

                <label class="block text-sm font-medium text-ink-soft mb-2 mt-4">Telepon/WhatsApp</label>
                <template x-for="(p, i) in phones" :key="i">
                    <div class="flex flex-col sm:flex-row gap-2 mb-2">
                        <input type="text" :name="'phone['+i+'][phone]'" x-model="p.phone" placeholder="Nomor" class="flex-1 px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                        <input type="text" :name="'phone['+i+'][description]'" x-model="p.description" placeholder="Keterangan" class="flex-1 px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                        <button type="button" @click="phones.splice(i,1)" x-show="phones.length>1" class="text-danger hover:text-danger px-2">✕</button>
                    </div>
                </template>
                <button type="button" @click="phones.push({phone:'',description:''})" class="text-sm text-brand-700 font-medium">+ Telepon</button>
            </div>
        </div>
        <div class="flex gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection