@extends('layouts.app')
@section('page-title', 'Tambah Anggota Massal')

@section('content')
<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.members.bulk-store') }}" id="bulkForm">
        @csrf

        <div class="bg-surface rounded-lg border border-line shadow-sm p-6 space-y-6">
            {{-- Header Info --}}
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-ink">Tambah Banyak Anggota</h2>
                    <p class="text-sm text-ink-muted mt-1">Cari mahasiswa dari SIAKAD berdasarkan NIM atau Nama, lalu tambahkan sekaligus.</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-brand-100 text-brand-800" id="countBadge">
                    0 dipilih
                </span>
            </div>

            {{-- Periode --}}
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Periode <span class="text-danger">*</span></label>
                <select name="period_id" required class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    @foreach($periods as $period)
                    <option value="{{ $period->id }}" {{ $period->is_active ? 'selected' : '' }}>{{ $period->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Search Box --}}
            <div class="relative">
                <label class="block text-sm font-medium text-ink-soft mb-1">Cari Mahasiswa</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="searchInput" autocomplete="off"
                        class="w-full pl-10 pr-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600"
                        placeholder="Ketik NIM atau Nama (min. 3 karakter)...">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center" id="searchSpinner" style="display:none;">
                        <svg class="animate-spin h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </div>

                {{-- Dropdown hasil pencarian --}}
                <div id="searchResults" class="absolute z-50 w-full mt-1 bg-surface border border-line rounded-lg shadow-lg max-h-64 overflow-y-auto" style="display:none;">
                </div>
            </div>

            {{-- Daftar mahasiswa yang sudah dipilih --}}
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-2">Anggota Terpilih</label>
                <div id="selectedMembers" class="space-y-3">
                    <div id="emptyState" class="text-center py-8 text-ink-muted border-2 border-dashed border-line rounded-lg">
                        <svg class="mx-auto h-10 w-10 text-ink-soft mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-sm">Belum ada mahasiswa yang dipilih</p>
                        <p class="text-xs mt-1">Gunakan pencarian di atas untuk menambahkan</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" id="submitBtn" disabled
                class="px-6 py-2.5 bg-brand-700 text-white text-sm font-medium rounded-lg hover:bg-brand-800 disabled:bg-line disabled:cursor-not-allowed transition-colors">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Semua
                </span>
            </button>
            <a href="{{ route('admin.members.index') }}" class="px-6 py-2.5 bg-sunken text-ink-soft text-sm font-medium rounded-lg hover:bg-line">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const selectedMembers = document.getElementById('selectedMembers');
    const emptyState = document.getElementById('emptyState');
    const countBadge = document.getElementById('countBadge');
    const submitBtn = document.getElementById('submitBtn');
    const searchSpinner = document.getElementById('searchSpinner');
    const searchUrl = "{{ route('admin.members.search') }}";

    let debounceTimer;
    let selectedNims = new Set();
    let memberIndex = 0;

    // Roles dan divisions dari PHP
    const roles = @json($roles);
    const divisions = @json($divisions);

    // Debounced search
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();

        if (query.length < 3) {
            searchResults.style.display = 'none';
            searchSpinner.style.display = 'none';
            return;
        }

        searchSpinner.style.display = 'flex';
        debounceTimer = setTimeout(() => fetchStudents(query), 350);
    });

    // Close dropdown on click outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });

    async function fetchStudents(query) {
        try {
            const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`);
            const data = await response.json();
            displayResults(data);
        } catch (error) {
            console.error('Search error:', error);
            searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-danger">Gagal memuat data</div>';
            searchResults.style.display = 'block';
        } finally {
            searchSpinner.style.display = 'none';
        }
    }

    function displayResults(students) {
        if (students.length === 0) {
            searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-ink-muted">Tidak ditemukan mahasiswa yang cocok</div>';
            searchResults.style.display = 'block';
            return;
        }

        searchResults.innerHTML = students.map(s => {
            const isSelected = selectedNims.has(s.nim);
            return `
                <div class="px-4 py-3 hover:bg-brand-50 cursor-pointer flex items-center justify-between border-b border-line last:border-0 transition-colors ${isSelected ? 'bg-brand-50' : ''}"
                     data-nim="${s.nim}" data-name="${s.name}" onclick="window.selectStudent(this)">
                    <div>
                        <p class="text-sm font-medium text-ink">${s.name}</p>
                        <p class="text-xs text-ink-muted">NIM: ${s.nim}</p>
                    </div>
                    ${isSelected
                        ? '<span class="text-xs text-brand-700 font-medium flex items-center gap-1"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg> Terpilih</span>'
                        : '<span class="text-xs text-ink-muted">Klik untuk menambahkan</span>'
                    }
                </div>`;
        }).join('');
        searchResults.style.display = 'block';
    }

    // Global function called from onclick
    window.selectStudent = function(el) {
        const nim = el.dataset.nim;
        const name = el.dataset.name;

        if (selectedNims.has(nim)) {
            // Already selected, skip
            return;
        }

        addMember(nim, name);
        searchInput.value = '';
        searchResults.style.display = 'none';
        searchInput.focus();
    };

    function addMember(nim, name) {
        selectedNims.add(nim);
        emptyState.style.display = 'none';

        const idx = memberIndex++;
        const card = document.createElement('div');
        card.className = 'bg-canvas border border-line rounded-lg p-4 member-card';
        card.id = `member-${nim}`;
        card.innerHTML = `
            <input type="hidden" name="members[${idx}][nim]" value="${nim}">
            <input type="hidden" name="members[${idx}][name]" value="${name}">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-9 h-9 rounded-full bg-brand-100 flex items-center justify-center">
                            <span class="text-sm font-bold text-brand-700">${name.charAt(0).toUpperCase()}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-ink">${name}</h4>
                            <p class="text-xs text-ink-muted">NIM: ${nim}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Jabatan</label>
                            <select name="members[${idx}][role]" required class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                                ${Object.entries(roles).map(([key, label]) =>
                                    `<option value="${key}" ${key === 'anggota' ? 'selected' : ''}>${label}</option>`
                                ).join('')}
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-ink-muted mb-1">Divisi</label>
                            <select name="members[${idx}][division_id]" class="w-full px-3 py-2 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                                <option value="">Tidak Ada Divisi</option>
                                ${divisions.map(d =>
                                    `<option value="${d.id}">${d.name}</option>`
                                ).join('')}
                            </select>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="window.removeMember('${nim}')"
                    class="p-1.5 text-ink-muted hover:text-danger hover:bg-danger-bg rounded-lg transition-colors" title="Hapus">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;

        selectedMembers.appendChild(card);
        updateCount();
    }

    window.removeMember = function(nim) {
        selectedNims.delete(nim);
        const card = document.getElementById(`member-${nim}`);
        if (card) {
            card.style.opacity = '0';
            card.style.transform = 'translateX(20px)';
            card.style.transition = 'all 0.2s ease';
            setTimeout(() => {
                card.remove();
                updateCount();
            }, 200);
        }
    };

    function updateCount() {
        const count = selectedNims.size;
        countBadge.textContent = `${count} dipilih`;
        submitBtn.disabled = count === 0;

        if (count === 0) {
            emptyState.style.display = 'block';
        }
    }
});
</script>
@endpush
@endsection
