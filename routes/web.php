<?php

use App\Http\Controllers\Academic\ProgramController;
use App\Http\Controllers\Academic\RoomController;
use App\Http\Controllers\Academic\StudyClassController;
use App\Http\Controllers\Academic\SubjectController;
use App\Http\Controllers\Admin\UserAccessController;
use App\Http\Controllers\Attendance\AttendanceRecordController;
use App\Http\Controllers\Attendance\SelfAttendanceController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\MasterData\BranchController;
use App\Http\Controllers\MasterData\ParentProfileController;
use App\Http\Controllers\MasterData\StudentController;
use App\Http\Controllers\MasterData\TenantProfileController;
use App\Http\Controllers\MasterData\TutorController;
use App\Http\Controllers\MasterData\UserManagementController;
use App\Http\Controllers\Platform\TenantController as PlatformTenantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Scheduling\ClassScheduleController;
use App\Http\Controllers\Scheduling\LearningSessionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
});

Route::middleware(['auth', 'tenant.active'])->group(function (): void {
    Route::view('/dashboard', 'dashboard.index')->name('dashboard');
    Route::resource('/platform/tenants', PlatformTenantController::class)
        ->except('show')
        ->middleware('permission:tenants.manage')
        ->names('platform.tenants');
    Route::get('/admin/user-access', [UserAccessController::class, 'index'])
        ->middleware('permission:users.manage')
        ->name('admin.user-access.index');
    Route::get('/master-data/tenant', [TenantProfileController::class, 'edit'])
        ->middleware('permission:tenants.manage')
        ->name('master-data.tenant.edit');
    Route::put('/master-data/tenant', [TenantProfileController::class, 'update'])
        ->middleware('permission:tenants.manage')
        ->name('master-data.tenant.update');
    Route::resource('/master-data/users', UserManagementController::class)
        ->except('show')
        ->middleware('permission:users.manage')
        ->names('master-data.users');
    Route::resource('/master-data/branches', BranchController::class)
        ->except('show')
        ->middleware('permission:branches.manage')
        ->names('master-data.branches');
    Route::resource('/master-data/students', StudentController::class)
        ->except('show')
        ->middleware('permission:students.manage')
        ->names('master-data.students');
    Route::resource('/master-data/parents', ParentProfileController::class)
        ->except('show')
        ->middleware('permission:parents.manage')
        ->names('master-data.parents');
    Route::resource('/master-data/tutors', TutorController::class)
        ->except('show')
        ->middleware('permission:tutors.manage')
        ->names('master-data.tutors');
    Route::resource('/academic/programs', ProgramController::class)
        ->except('show')
        ->middleware('permission:programs.manage')
        ->names('academic.programs');
    Route::resource('/academic/subjects', SubjectController::class)
        ->except('show')
        ->middleware('permission:programs.manage')
        ->names('academic.subjects');
    Route::resource('/academic/rooms', RoomController::class)
        ->except('show')
        ->middleware('permission:classes.manage')
        ->names('academic.rooms');
    Route::resource('/academic/classes', StudyClassController::class)
        ->except('show')
        ->middleware('permission:classes.manage')
        ->parameters(['classes' => 'class'])
        ->names('academic.classes');
    Route::resource('/scheduling/schedules', ClassScheduleController::class)
        ->except('show')
        ->middleware('permission:schedules.manage')
        ->names('scheduling.schedules');
    Route::resource('/scheduling/sessions', LearningSessionController::class)
        ->except(['show', 'index'])
        ->middleware('permission:schedules.manage')
        ->names('scheduling.sessions');
    Route::get('/scheduling/sessions', [LearningSessionController::class, 'index'])
        ->middleware('permission:schedules.view')
        ->name('scheduling.sessions.index');
    Route::patch('/scheduling/sessions/{session}/status', [LearningSessionController::class, 'updateStatus'])
        ->middleware('permission:schedules.view')
        ->name('scheduling.sessions.status');
    Route::resource('/attendance/records', AttendanceRecordController::class)
        ->except('show')
        ->middleware('permission:attendance.manage')
        ->names('attendance.records');
    Route::get('/attendance/self', [SelfAttendanceController::class, 'index'])
        ->middleware('permission:attendance.self')
        ->name('attendance.self.index');
    Route::post('/attendance/self/{session}', [SelfAttendanceController::class, 'store'])
        ->middleware('permission:attendance.self')
        ->name('attendance.self.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
