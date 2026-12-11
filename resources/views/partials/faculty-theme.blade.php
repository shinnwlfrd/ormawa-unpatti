{{-- Aksen warna fakultas dari organisasi aktif pada sesi admin organisasi. --}}
@php
    $activeOrganization = session('admin_organization_id')
        ? \App\Models\Organization::find(session('admin_organization_id'))
        : null;
    $facultyColorVariables = \App\Support\FacultyColor::cssVariablesForName($activeOrganization?->faculty);
@endphp

@if ($facultyColorVariables !== '')
    <style>
        :root { {!! $facultyColorVariables !!} }
    </style>
@endif
