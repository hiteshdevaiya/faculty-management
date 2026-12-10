<?php

use App\Enums\PortalPermission;
use App\Enums\PortalRole;
use App\Http\Controllers\Admin\AcademicAreaController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\FacultyDetailsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Portal\ExperienceController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\QualificationController;
use App\Http\Controllers\Portal\ResearchInterestController;
use App\Http\Controllers\Public\FacultyDirectoryController;
use App\Http\Controllers\Public\FacultyPhotoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/faculty');
Route::get('/faculty', [FacultyDirectoryController::class, 'index'])->name('faculty-directory.index');
Route::get('/faculty/{facultyProfile}/photo/{conversion}', FacultyPhotoController::class)->name('faculty-directory.photo');
Route::get('/faculty/{facultyProfile}', [FacultyDirectoryController::class, 'show'])->where('facultyProfile', '^(?!export$)[a-z0-9-]+$')->name('faculty-directory.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('portal')->name('portal.')->middleware(['auth', 'account.active', 'role:'.PortalRole::Faculty->value])->group(function () {
    Route::get('/', fn () => redirect()->route('portal.profile.show'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/photo', [ProfileController::class, 'showPhoto'])->name('profile.photo.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::post('/profile/qualifications', [QualificationController::class, 'store'])->name('qualifications.store');
    Route::put('/profile/qualifications/{qualification}', [QualificationController::class, 'update'])->name('qualifications.update');
    Route::delete('/profile/qualifications/{qualification}', [QualificationController::class, 'destroy'])->name('qualifications.destroy');
    Route::post('/profile/research-interests', [ResearchInterestController::class, 'store'])->name('research-interests.store');
    Route::put('/profile/research-interests/{researchInterest}', [ResearchInterestController::class, 'update'])->name('research-interests.update');
    Route::delete('/profile/research-interests/{researchInterest}', [ResearchInterestController::class, 'destroy'])->name('research-interests.destroy');
    Route::post('/profile/experiences', [ExperienceController::class, 'store'])->name('experiences.store');
    Route::put('/profile/experiences/{experience}', [ExperienceController::class, 'update'])->name('experiences.update');
    Route::delete('/profile/experiences/{experience}', [ExperienceController::class, 'destroy'])->name('experiences.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'account.active', 'role:'.PortalRole::Admin->value])->group(function () {
    Route::get('/faculty', [AdminFacultyController::class, 'index'])->name('faculty.index');
    Route::get('/faculty/create', [AdminFacultyController::class, 'create'])->name('faculty.create');
    Route::post('/faculty', [AdminFacultyController::class, 'store'])->name('faculty.store');
    Route::get('/faculty-export', [AdminFacultyController::class, 'export'])->middleware('can:'.PortalPermission::ExportFaculty->value)->name('faculty.export');
    Route::get('/faculty/{facultyProfile}/edit', [AdminFacultyController::class, 'edit'])->name('faculty.edit');
    Route::put('/faculty/{facultyProfile}', [AdminFacultyController::class, 'update'])->name('faculty.update');
    Route::patch('/faculty/{facultyProfile}/status', [AdminFacultyController::class, 'status'])->name('faculty.status.update');
    Route::delete('/faculty/{facultyProfile}', [AdminFacultyController::class, 'destroy'])->name('faculty.destroy');
    Route::post('/faculty/{facultyProfile}/restore', [AdminFacultyController::class, 'restore'])->name('faculty.restore');
    Route::get('/faculty/{facultyProfile}/photo', [FacultyDetailsController::class, 'showPhoto'])->name('faculty.photo.show');
    Route::put('/faculty/{facultyProfile}/photo', [FacultyDetailsController::class, 'photo'])->name('faculty.photo.update');
    Route::delete('/faculty/{facultyProfile}/photo', [FacultyDetailsController::class, 'removePhoto'])->name('faculty.photo.destroy');
    Route::post('/faculty/{facultyProfile}/qualifications', [FacultyDetailsController::class, 'storeQualification'])->name('faculty.qualifications.store');
    Route::put('/faculty/{facultyProfile}/qualifications/{qualification}', [FacultyDetailsController::class, 'updateQualification'])->name('faculty.qualifications.update');
    Route::delete('/faculty/{facultyProfile}/qualifications/{qualification}', [FacultyDetailsController::class, 'deleteQualification'])->name('faculty.qualifications.destroy');
    Route::post('/faculty/{facultyProfile}/interests', [FacultyDetailsController::class, 'storeInterest'])->name('faculty.interests.store');
    Route::put('/faculty/{facultyProfile}/interests/{researchInterest}', [FacultyDetailsController::class, 'updateInterest'])->name('faculty.interests.update');
    Route::delete('/faculty/{facultyProfile}/interests/{researchInterest}', [FacultyDetailsController::class, 'deleteInterest'])->name('faculty.interests.destroy');
    Route::post('/faculty/{facultyProfile}/experiences', [FacultyDetailsController::class, 'storeExperience'])->name('faculty.experiences.store');
    Route::put('/faculty/{facultyProfile}/experiences/{experience}', [FacultyDetailsController::class, 'updateExperience'])->name('faculty.experiences.update');
    Route::delete('/faculty/{facultyProfile}/experiences/{experience}', [FacultyDetailsController::class, 'deleteExperience'])->name('faculty.experiences.destroy');
    Route::get('/academic-areas', [AcademicAreaController::class, 'index'])->name('academic-areas.index');
    Route::post('/academic-areas', [AcademicAreaController::class, 'store'])->name('academic-areas.store');
    Route::put('/academic-areas/{academic_area}', [AcademicAreaController::class, 'update'])->name('academic-areas.update');
    Route::delete('/academic-areas/{academic_area}', [AcademicAreaController::class, 'destroy'])->name('academic-areas.destroy');
});
