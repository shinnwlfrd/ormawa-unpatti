@extends('layouts.app')
@section('page-title', isset($member) ? 'Edit Anggota' : 'Tambah Anggota')

@section('content')
<div class="max-w-2xl" x-data="studentSearch()">
    <form method="POST" action="{{ isset($member) ? route('admin.members.update', $member->id) : route('admin.members.store') }}">
        @csrf
        @if(isset($member)) @method('PUT') @endif

        <div class="bg-surface rounded-lg border border-line shadow-sm p-6 space-y-5">

            {{-- Student Search / NIM --}}
            <div class="relative">
                <label class="block text-sm font-medium text-ink-soft mb-1">Cari Mahasiswa <span class="text-danger">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-ink-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                        x-model="searchQuery"
                        @input.debounce.300ms="search()"
                        @focus="showDropdown = results.length > 0"
                        @click.away="showDropdown = false"
                        :placeholder="selectedStudent ? selectedStudent.nim + ' — ' + selectedStudent.name : 'Ketik NIM atau nama mahasiswa (min. 3 karakter)'"
                        :class="selectedStudent ? 'bg-brand-50 border-brand-300' : 'border-line'"
                        class="w-full pl-10 pr-10 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-brand-600 focus:border-brand-600"
                        autocomplete="off">
                    {{-- Clear button --}}
                    <button type="button" x-show="selectedStudent" @click="clearSelection()"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-ink-muted hover:text-danger">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    {{-- Loading spinner --}}
                    <div x-show="loading" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <svg class="animate-spin h-5 w-5 text-brand-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </div>
                </div>

                {{-- Search Results Dropdown --}}
                <div x-show="showDropdown && results.length > 0" x-transition
                    class="absolute z-20 w-full mt-1 bg-surface border border-line rounded-lg shadow-lg max-h-60 overflow-y-auto">
                    <template x-for="(student, index) in results" :key="index">
                        <button type="button" @click="selectStudent(student)"
                            class="w-full px-4 py-3 text-left hover:bg-brand-50 flex items-center gap-3 border-b border-line last:border-0 transition-colors">
                            <div class="w-9 h-9 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-brand-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-ink truncate" x-text="student.name"></p>
                                <p class="text-xs text-ink-muted" x-text="'NIM: ' + student.nim"></p>
                                <p x-show="student.prodi" class="text-xs text-brand-600 truncate" x-text="student.prodi"></p>
                            </div>
                        </button>
                    </template>
                </div>

                {{-- No Results --}}
                <div x-show="showDropdown && results.length === 0 && searchQuery.length >= 3 && !loading" x-transition
                    class="absolute z-20 w-full mt-1 bg-surface border border-line rounded-lg shadow-lg p-4 text-center">
                    <p class="text-sm text-ink-muted">Mahasiswa tidak ditemukan</p>
                </div>

                {{-- Hidden inputs --}}
                <input type="hidden" name="nim" :value="selectedStudent ? selectedStudent.nim : ''">
                <input type="hidden" name="student_name" :value="selectedStudent ? selectedStudent.name : ''">

                {{-- Selected Student Badge --}}
                <div x-show="selectedStudent" x-transition class="mt-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-success-bg border border-success-line rounded-lg">
                        <svg class="w-4 h-4 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm text-success">
                            Terpilih: <strong x-text="selectedStudent?.name"></strong> (<span x-text="selectedStudent?.nim"></span>)
                        </span>
                    </div>
                </div>
            </div>

            {{-- Period --}}
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Periode <span class="text-danger">*</span></label>
                <select name="period_id" required class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    @foreach($periods as $period)
                    <option value="{{ $period->id }}" {{ old('period_id', $member->period_id ?? ($currentPeriod?->id ?? '')) == $period->id ? 'selected' : '' }}>
                        {{ $period->name ?? ($period->start_date->format('Y') . '/' . $period->end_date->format('Y')) }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Jabatan <span class="text-danger">*</span></label>
                <select name="role" required class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    <option value="">Pilih Jabatan</option>
                    @foreach(\App\Models\Member::ROLE_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ old('role', $member->role ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Division --}}
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Divisi</label>
                <select name="division_id" class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
                    <option value="">Tidak Ada Divisi</option>
                    @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ old('division_id', $member->division_id ?? '') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Join Date --}}
            <div>
                <label class="block text-sm font-medium text-ink-soft mb-1">Tanggal Bergabung</label>
                <input type="date" name="join_date" value="{{ old('join_date', isset($member) ? $member->join_date?->format('Y-m-d') : date('Y-m-d')) }}"
                    class="w-full px-4 py-2.5 border border-line rounded-lg text-sm focus:ring-2 focus:ring-brand-600">
            </div>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="mt-4 p-4 bg-danger-bg border border-danger-line rounded-lg">
            <ul class="list-disc list-inside text-sm text-danger space-y-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="flex gap-3 mt-6">
            <button type="submit" :disabled="!selectedStudent && !('{{ isset($member) ? 'edit' : '' }}')"
                :class="selectedStudent || '{{ isset($member) ? 'edit' : '' }}' ? 'bg-brand-700 hover:bg-brand-800' : 'bg-line cursor-not-allowed'"
                class="px-6 py-2.5 text-white text-sm font-medium rounded-lg transition-colors">
                {{ isset($member) ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.members.index') }}" class="px-6 py-2.5 bg-sunken text-ink-soft text-sm font-medium rounded-lg hover:bg-line">Batal</a>
        </div>
    </form>
</div>

<script>
    function studentSearch() {
        return {
            searchQuery: '',
            results: [],
            selectedStudent: null,
            showDropdown: false,
            loading: false,

            async search() {
                if (this.selectedStudent) {
                    this.clearSelection();
                }

                if (this.searchQuery.length < 3) {
                    this.results = [];
                    this.showDropdown = false;
                    return;
                }

                this.loading = true;
                try {
                    const response = await fetch(`{{ route('admin.members.search') }}?q=${encodeURIComponent(this.searchQuery)}`);
                    this.results = await response.json();
                    this.showDropdown = true;
                } catch (error) {
                    console.error('Search error:', error);
                    this.results = [];
                } finally {
                    this.loading = false;
                }
            },

            selectStudent(student) {
                this.selectedStudent = student;
                this.searchQuery = '';
                this.showDropdown = false;
                this.results = [];
            },

            clearSelection() {
                this.selectedStudent = null;
                this.searchQuery = '';
                this.results = [];
                this.showDropdown = false;
            }
        };
    }
</script>
@endsection