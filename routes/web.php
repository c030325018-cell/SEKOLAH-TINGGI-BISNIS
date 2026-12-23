<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StartupController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/profil', [PublicPortalController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicPortalController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/fasilitas', [PublicPortalController::class, 'facilities'])->name('facilities.index');
Route::get('/berita', [PublicPortalController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicPortalController::class, 'newsShow'])->name('news.show');
Route::get('/pengumuman', [PublicPortalController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicPortalController::class, 'announcementShow'])->name('announcements.show');
Route::get('/inkubator', [PublicPortalController::class, 'startupsIndex'])->name('startups.index');
Route::get('/inkubator/{slug}', [PublicPortalController::class, 'startupShow'])->name('startups.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::middleware('role:admin,editor')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::resource('news', NewsController::class)->except(['show']);
        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        Route::resource('startups', StartupController::class)->except(['show']);
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('study-programs', StudyProgramController::class)->except(['show']);
        Route::resource('facilities', FacilityController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
