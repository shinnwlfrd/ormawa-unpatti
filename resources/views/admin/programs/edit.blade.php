@extends('layouts.app')
@section('page-title', 'Edit Program Kerja')

@section('content')
<form method="POST" action="{{ route('admin.programs.update', $program->id) }}" x-data="workProgramForm()">
    @csrf @method('PUT')

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5 mb-6">
        <h3 class="font-semibold text-gray-900 text-lg">Informasi Umum</h3>
        <div class="grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $program->title) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                <input type="number" name="year" value="{{ old('year', $program->year) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="program_type" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                    <option value="general" {{ $program->program_type == 'general' ? 'selected' : '' }}>Umum</option>
                    <option value="division" {{ $program->program_type == 'division' ? 'selected' : '' }}>Divisi</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                <select name="division_ids[]" multiple class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500" style="min-height:80px">
                    @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ in_array($div->id, $program->divisions->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Section A -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900 text-lg">A. Program Prioritas</h3>
            <button type="button" @click="addPriority()" class="text-sm text-blue-600 font-medium">+ Tambah</button>
        </div>
        <template x-for="(item, idx) in priorities" :key="idx">
            <div class="border border-gray-200 rounded-xl p-4 mb-3">
                <div class="flex justify-between mb-3">
                    <span class="text-sm text-gray-500" x-text="'#'+(idx+1)"></span>
                    <button type="button" @click="priorities.splice(idx,1)" class="text-red-400 hover:text-red-600">✕</button>
                </div>
                <div class="grid md:grid-cols-3 gap-3">
                    <input type="text" :name="'priorities['+idx+'][program_name]'" x-model="item.program_name" placeholder="Nama Program" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="text" :name="'priorities['+idx+'][target_description]'" x-model="item.target_description" placeholder="Sasaran" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="text" :name="'priorities['+idx+'][implementation_time]'" x-model="item.implementation_time" placeholder="Waktu" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <input type="hidden" :name="'priorities['+idx+'][order]'" :value="idx+1">
            </div>
        </template>
        <div x-show="priorities.length===0" class="text-center py-6 text-sm text-gray-400">Belum ada.</div>
    </div>

    <!-- Section B -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900 text-lg">B. Matriks Kegiatan</h3>
            <button type="button" @click="addActivity()" class="text-sm text-blue-600 font-medium">+ Tambah</button>
        </div>
        <template x-for="(item, idx) in activities" :key="idx">
            <div class="border border-gray-200 rounded-xl p-4 mb-3">
                <div class="flex justify-between mb-3">
                    <span class="text-sm text-gray-500" x-text="'#'+(idx+1)"></span>
                    <button type="button" @click="activities.splice(idx,1)" class="text-red-400 hover:text-red-600">✕</button>
                </div>
                <div class="grid md:grid-cols-2 gap-3 mb-3">
                    <input type="text" :name="'activities['+idx+'][program_name]'" x-model="item.program_name" placeholder="Nama Program" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="text" :name="'activities['+idx+'][activity_name]'" x-model="item.activity_name" placeholder="Kegiatan" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div class="grid md:grid-cols-2 gap-3 mb-3">
                    <input type="text" :name="'activities['+idx+'][achievement_indicator]'" x-model="item.achievement_indicator" placeholder="Indikator" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="text" :name="'activities['+idx+'][achievement_target]'" x-model="item.achievement_target" placeholder="Target" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div class="grid md:grid-cols-2 gap-3">
                    <input type="text" :name="'activities['+idx+'][implementation_time]'" x-model="item.implementation_time" placeholder="Waktu" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="number" :name="'activities['+idx+'][budget]'" x-model="item.budget" placeholder="Anggaran (Rp)" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <input type="hidden" :name="'activities['+idx+'][order]'" :value="idx+1">
            </div>
        </template>
        <div x-show="activities.length===0" class="text-center py-6 text-sm text-gray-400">Belum ada.</div>
    </div>

    <!-- Section C -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900 text-lg">C. Rincian Anggaran</h3>
            <button type="button" @click="addBudget()" class="text-sm text-blue-600 font-medium">+ Tambah</button>
        </div>
        <template x-for="(item, idx) in budgets" :key="idx">
            <div class="border border-gray-200 rounded-xl p-4 mb-3">
                <div class="flex justify-between mb-3">
                    <span class="text-sm text-gray-500" x-text="'#'+(idx+1)"></span>
                    <button type="button" @click="budgets.splice(idx,1)" class="text-red-400 hover:text-red-600">✕</button>
                </div>
                <div class="grid md:grid-cols-4 gap-3">
                    <input type="text" :name="'budgets['+idx+'][activity_description]'" x-model="item.activity_description" placeholder="Uraian" class="md:col-span-2 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="number" :name="'budgets['+idx+'][volume]'" x-model="item.volume" placeholder="Volume" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                    <input type="text" :name="'budgets['+idx+'][unit]'" x-model="item.unit" placeholder="Satuan" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <div class="mt-3">
                    <input type="number" :name="'budgets['+idx+'][total_cost]'" x-model="item.total_cost" placeholder="Jumlah (Rp)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
                <input type="hidden" :name="'budgets['+idx+'][order]'" :value="idx+1">
            </div>
        </template>
        <div x-show="budgets.length===0" class="text-center py-6 text-sm text-gray-400">Belum ada.</div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700">Perbarui</button>
        <a href="{{ route('admin.programs.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    function workProgramForm() {
        return {
            priorities: @json($program - > priorities - > map(fn($p) => ['program_name' => $p - > program_name, 'target_description' => $p - > target_description, 'implementation_time' => $p - > implementation_time]) - > values()),
            activities: @json($program - > activities - > map(fn($a) => ['program_name' => $a - > program_name, 'activity_name' => $a - > activity_name, 'achievement_indicator' => $a - > achievement_indicator, 'achievement_target' => $a - > achievement_target, 'implementation_time' => $a - > implementation_time, 'budget' => $a - > budget]) - > values()),
            budgets: @json($program - > budgetDetails - > map(fn($b) => ['activity_description' => $b - > activity_description, 'volume' => $b - > volume, 'unit' => $b - > unit, 'total_cost' => $b - > total_cost]) - > values()),
            addPriority() {
                this.priorities.push({
                    program_name: '',
                    target_description: '',
                    implementation_time: ''
                });
            },
            addActivity() {
                this.activities.push({
                    program_name: '',
                    activity_name: '',
                    achievement_indicator: '',
                    achievement_target: '',
                    implementation_time: '',
                    budget: ''
                });
            },
            addBudget() {
                this.budgets.push({
                    activity_description: '',
                    volume: '',
                    unit: '',
                    total_cost: ''
                });
            }
        }
    }
</script>
@endpush
@endsection