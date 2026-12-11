@extends('layouts.app')
@section('page-title', 'Profil')
@section('page-subtitle', 'Akun SSO dan navigasi area aplikasi Anda')

@section('content')
<div class="space-y-6">
    {{-- Identitas akun SSO --}}
    <section class="rounded-lg border border-line bg-surface p-5 sm:p-6" aria-labelledby="profil-akun">
        <div class="flex items-center gap-4">
            <img src="{{ $user?->photo_url ?: asset('images/avatar-character.svg') }}" alt="" width="72" height="72"
                data-fallback="{{ asset('images/avatar-character.svg') }}" onerror="this.onerror=null;this.src=this.dataset.fallback"
                class="h-[72px] w-[72px] shrink-0 rounded-full border border-line bg-brand-50 object-cover">
            <div class="min-w-0">
                <h2 id="profil-akun" class="text-base font-semibold text-ink">Informasi Akun</h2>
                <p class="mt-1 text-sm text-ink-muted">
                    Data akun berasal dari SSO Universitas Pattimura dan tidak dapat diubah dari aplikasi ini.
                </p>
            </div>
        </div>

        <dl class="mt-5 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-medium text-ink-muted">Nama</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $user?->name ?? session('user_name', '-') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-ink-muted">Email SSO</dt>
                <dd class="mt-1 text-sm font-medium text-ink break-all">{{ $user?->email ?? session('user_email', '-') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-ink-muted">NIM</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $user?->nim ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-ink-muted">Nomor HP (SSO)</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $user?->mobile ?? $user?->raw_data['mobile'] ?? '-' }}</dd>
            </div>
            @if($siakadStudent['fakultas'] ?? null)
            <div>
                <dt class="text-xs font-medium text-ink-muted">Fakultas (SIAKAD)</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $siakadStudent['fakultas'] }}</dd>
            </div>
            @endif
            @if($siakadStudent['prodi'] ?? null)
            <div>
                <dt class="text-xs font-medium text-ink-muted">Program Studi (SIAKAD)</dt>
                <dd class="mt-1 text-sm font-medium text-ink">{{ $siakadStudent['prodi'] }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-xs font-medium text-ink-muted">Peran Akun</dt>
                <dd class="mt-2 flex flex-wrap gap-2">
                    @forelse($availableRoles as $role)
                        <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700">
                            {{ $roleLabels[$role] ?? ucfirst(str_replace('_', ' ', $role)) }}
                        </span>
                    @empty
                        <span class="text-sm text-ink-muted">-</span>
                    @endforelse
                </dd>
            </div>
        </dl>
    </section>

    {{-- Role dan permission yang dikirim SSO untuk aplikasi ini --}}
    <section class="rounded-lg border border-line bg-surface p-5 sm:p-6" aria-labelledby="sso-role">
        <h2 id="sso-role" class="text-base font-semibold text-ink">Role dan Permission SSO</h2>
        <p class="mt-1 text-sm text-ink-muted">
            Data berikut dikirim SSO untuk aplikasi ini saat login dan dipakai sebagai dasar role aplikasi di atas.
        </p>

        <div class="mt-5 space-y-4">
            @if($ssoMeProfile)
            <div>
                <h3 class="text-sm font-medium text-ink">Jenis akun (userinfo `/api/me`)</h3>
                <p class="mt-1 text-sm text-ink-muted">
                    @if($ssoMeProfile['role'] ?? null)
                        Role sumber: <span class="font-medium text-ink">{{ $ssoMeProfile['role'] }}</span>.
                    @endif
                    @if($ssoMeProfile['ldapUnit'] ?? null)
                        Unit LDAP: <span class="break-all">{{ $ssoMeProfile['ldapUnit'] }}</span>
                    @endif
                </p>
            </div>
            @endif

            <div>
                <h3 class="text-sm font-medium text-ink">Role SSO</h3>
                @forelse($ssoRoles as $ssoRole)
                    <span class="mt-2 inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700">{{ $ssoRole }}</span>
                @empty
                    <p class="mt-1 text-sm text-ink-muted">SSO tidak mengirim role untuk aplikasi ini pada login ini. Role akun berasal dari pengaturan lokal aplikasi.</p>
                @endforelse
            </div>

            <div>
                <h3 class="text-sm font-medium text-ink">Permission SSO</h3>
                @forelse(array_slice($ssoPermissions, 0, 20) as $permission)
                    <span class="mt-2 inline-flex items-center rounded-full bg-sunken px-2.5 py-1 text-xs font-medium text-ink-soft">{{ $permission }}</span>
                @empty
                    <p class="mt-1 text-sm text-ink-muted">SSO tidak mengirim permission untuk aplikasi ini pada login ini.</p>
                @endforelse
                @if(count($ssoPermissions) > 20)
                    <p class="mt-2 text-xs text-ink-muted">dan {{ count($ssoPermissions) - 20 }} permission lainnya.</p>
                @endif
            </div>

            <div>
                <h3 class="text-sm font-medium text-ink">Hasil pemetaan ke role aplikasi</h3>
                @forelse($ssoMappedRoles as $mappedRole)
                    <span class="mt-2 inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700">{{ $roleLabels[$mappedRole] ?? $mappedRole }}</span>
                @empty
                    <p class="mt-1 text-sm text-ink-muted">Tidak ada role SSO yang dapat dipetakan ke role aplikasi ini pada login ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if($ssoAppAccess)
    {{-- Registrasi aplikasi dan katalog role/permission di SSO --}}
    <section class="rounded-lg border border-line bg-surface p-5 sm:p-6" aria-labelledby="sso-app-access">
        <h2 id="sso-app-access" class="text-base font-semibold text-ink">Registrasi Aplikasi di SSO</h2>
        <p class="mt-1 text-sm text-ink-muted">
            Aplikasi ini terdaftar di OPAC SSO sebagai
            <span class="font-medium text-ink">{{ $ssoAppAccess['app']['name'] ?? '-' }}</span>
            dengan client ID <span class="break-all">{{ $ssoAppAccess['app']['client_id'] ?? '-' }}</span>.
            Role dan permission di bawah adalah katalog yang didefinisikan untuk aplikasi ini di SSO;
            payload login pengguna hanya terisi setelah role tersebut ditugaskan ke pengguna.
        </p>

        @php
            $definedRoles = collect($ssoAppAccess['roles'] ?? [])->map(fn ($role) => is_array($role) ? ($role['name'] ?? null) : $role)->filter()->values();
            $definedPermissions = collect($ssoAppAccess['permissions'] ?? [])->map(fn ($permission) => is_array($permission) ? ($permission['name'] ?? null) : $permission)->filter()->values();
        @endphp

        <div class="mt-5 space-y-4">
            <div>
                <h3 class="text-sm font-medium text-ink">Role yang didefinisikan ({{ $definedRoles->count() }})</h3>
                @forelse($definedRoles as $definedRole)
                    <span class="mt-2 inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700">{{ $definedRole }}</span>
                @empty
                    <p class="mt-1 text-sm text-ink-muted">Belum ada role yang didefinisikan untuk aplikasi ini di SSO.</p>
                @endforelse
            </div>

            <div>
                <h3 class="text-sm font-medium text-ink">Permission yang didefinisikan ({{ $definedPermissions->count() }})</h3>
                @forelse($definedPermissions->take(20) as $definedPermission)
                    <span class="mt-2 inline-flex items-center rounded-full bg-sunken px-2.5 py-1 text-xs font-medium text-ink-soft">{{ $definedPermission }}</span>
                @empty
                    <p class="mt-1 text-sm text-ink-muted">Belum ada permission yang didefinisikan untuk aplikasi ini di SSO.</p>
                @endforelse
                @if($definedPermissions->count() > 20)
                    <p class="mt-2 text-xs text-ink-muted">dan {{ $definedPermissions->count() - 20 }} permission lainnya.</p>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- Navigasi area aplikasi --}}
    <section aria-labelledby="akses-cepat">
        <h2 id="akses-cepat" class="text-base font-semibold text-ink">Akses Cepat</h2>
        <p class="mt-1 text-sm text-ink-muted">Pindah langsung ke area yang boleh dibuka akun Anda.</p>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @if($isSuperAdmin)
            <a href="{{ route('superadmin.dashboard') }}" class="block rounded-lg border border-line bg-surface p-5 transition-colors hover:border-brand-300">
                <h3 class="font-semibold text-ink">Super Admin</h3>
                <p class="mt-1 text-sm text-ink-muted">Kelola organisasi, mahasiswa, divisi, dan program kerja seluruh aplikasi.</p>
            </a>
            @endif

            @if($isOrgAdmin || $isSuperAdmin)
            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg border border-line bg-surface p-5 transition-colors hover:border-brand-300">
                <h3 class="font-semibold text-ink">Admin Organisasi</h3>
                <p class="mt-1 text-sm text-ink-muted">
                    @if($selectedOrganization)
                        Mengelola {{ $selectedOrganization->name }}.
                    @else
                        Pilih organisasi aktif terlebih dahulu pada bagian di bawah.
                    @endif
                </p>
            </a>
            @endif

            @if($isStudent || $isSuperAdmin)
            <a href="{{ route('student.organizations.index') }}" class="block rounded-lg border border-line bg-surface p-5 transition-colors hover:border-brand-300">
                <h3 class="font-semibold text-ink">Mahasiswa</h3>
                <p class="mt-1 text-sm text-ink-muted">Lihat organisasi yang Anda ikuti beserta pengurus dan program kerjanya.</p>
            </a>
            @endif
        </div>
    </section>

    {{-- Organisasi aktif untuk area admin --}}
    @if($isOrgAdmin || $isSuperAdmin)
    <section class="rounded-lg border border-line bg-surface p-5 sm:p-6" aria-labelledby="organisasi-aktif">
        <h2 id="organisasi-aktif" class="text-base font-semibold text-ink">Organisasi Aktif</h2>
        <p class="mt-1 text-sm text-ink-muted">
            Organisasi ini menjadi konteks halaman anggota, divisi, program kerja, dan pengaturan organisasi.
            @if($selectedOrganization)
                Saat ini: <span class="font-medium text-ink">{{ $selectedOrganization->name }}</span>.
            @endif
        </p>

        @if($manageableOrganizations->isNotEmpty())
        <form method="POST" action="{{ route('profile.organization.store') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf
            <div class="flex-1">
                <label for="organization_id" class="text-sm font-medium text-ink">Pilih organisasi</label>
                <select id="organization_id" name="organization_id" required class="mt-1 block min-h-11 w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-ink">
                    @foreach($manageableOrganizations as $organization)
                        <option value="{{ $organization->id }}" @selected((int) old('organization_id', $selectedOrganization?->id) === $organization->id)>
                            {{ $organization->name }}
                        </option>
                    @endforeach
                </select>
                @error('organization_id')
                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-800">
                Simpan Organisasi Aktif
            </button>
        </form>
        @else
        <p class="mt-4 text-sm text-ink-muted">Belum ada organisasi yang dapat dijadikan organisasi aktif untuk akun Anda.</p>
        @endif
    </section>
    @endif
</div>
@endsection
