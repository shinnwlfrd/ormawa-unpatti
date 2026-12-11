<?php

use App\Http\Controllers\OrgAdmin\DashboardController as OrgAdminDashboardController;
use App\Http\Controllers\OrgAdmin\DivisionController;
use App\Http\Controllers\OrgAdmin\MemberController;
use App\Http\Controllers\OrgAdmin\SettingsController;
use App\Http\Controllers\OrgAdmin\WorkProgramController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SSO\AuthController;
use App\Http\Controllers\Student\OrganizationController as StudentOrganizationController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\DivisionController as SuperAdminDivisionController;
use App\Http\Controllers\SuperAdmin\OrganizationController;
use App\Http\Controllers\SuperAdmin\StudentController;
use App\Http\Controllers\SuperAdmin\WorkProgramController as SuperAdminWorkProgramController;
use Illuminate\Support\Facades\Route;

// Public landing page
Route::get('/', function () {
    return redirect()->away(config('portal.url'));
})->name('home');

// SSO Routes (harus cocok dengan SSO_REDIRECT_URI = http://127.0.0.1:8000/sso/callback)
Route::prefix('sso')->name('sso.')->group(function () {
    Route::get('/redirect', [AuthController::class, 'redirect'])->name('login');
    Route::get('/callback', [AuthController::class, 'callback'])->name('callback');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Halaman profil SSO: identitas akun, navigasi ke area yang boleh diakses,
// dan pemilihan organisasi aktif untuk area admin organisasi.
// Tidak ada halaman pemilih role/organisasi sebelum masuk.
Route::middleware(['role:super_admin,org_admin,student'])->group(function () {
    Route::get('/profile', ProfileController::class)->name('profile.index');
    Route::post('/profile/organization', [ProfileController::class, 'selectOrganization'])->name('profile.organization.store');
});

// Super Admin Routes
Route::middleware(['role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('organizations', OrganizationController::class);
    Route::get('/organizations/{id}/view', [OrganizationController::class, 'view'])->name('organizations.view');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');

    Route::get('/divisions', [SuperAdminDivisionController::class, 'index'])->name('divisions.index');
    Route::get('/programs', [SuperAdminWorkProgramController::class, 'index'])->name('programs.index');
});

// Organization Admin Routes
Route::middleware(['role:org_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [OrgAdminDashboardController::class, 'dashboard'])->name('dashboard');

    Route::resource('members', MemberController::class);
    Route::post('/members/{id}/remove', [MemberController::class, 'remove'])->name('members.remove');
    Route::get('/members-search', [MemberController::class, 'searchStudents'])->name('members.search');
    Route::get('/members-bulk', [MemberController::class, 'bulkCreate'])->name('members.bulk-create');
    Route::post('/members-bulk', [MemberController::class, 'bulkStore'])->name('members.bulk-store');

    Route::resource('divisions', DivisionController::class);
    Route::post('/divisions/reorder', [DivisionController::class, 'reorder'])->name('divisions.reorder');

    Route::get('/programs', [WorkProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/create', [WorkProgramController::class, 'create'])->name('programs.create');
    Route::post('/programs', [WorkProgramController::class, 'store'])->name('programs.store');
    Route::get('/programs/{id}/edit', [WorkProgramController::class, 'edit'])->name('programs.edit');
    Route::put('/programs/{id}', [WorkProgramController::class, 'update'])->name('programs.update');
    Route::delete('/programs/{id}', [WorkProgramController::class, 'destroy'])->name('programs.destroy');
    Route::get('/programs/{id}/pdf', [WorkProgramController::class, 'generatePDF'])->name('programs.pdf');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});

// Student Routes
Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/organizations', [StudentOrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/organizations/{slug}', [StudentOrganizationController::class, 'show'])->name('organizations.show');
    Route::get('/organizations/{slug}/program/{programId}/pdf', [StudentOrganizationController::class, 'downloadPdf'])->name('organizations.pdf');
});
