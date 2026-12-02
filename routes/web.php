<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResidentController;
use App\Http\Controllers\Admin\FamilyController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil-desa', [PublicController::class, 'profile'])->name('public.profile');
Route::get('/layanan', [PublicController::class, 'services'])->name('public.services');
Route::get('/berita', [PublicController::class, 'news'])->name('public.news');
Route::get('/berita/{news:slug}', [PublicController::class, 'newsShow'])->name('public.news.show');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('public.gallery');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('admin.login');
        Route::post('/login', [AuthController::class, 'store'])->name('admin.login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('admin.logout');
        Route::resource('residents', ResidentController::class)->names('admin.residents');
        Route::resource('families', FamilyController::class)->names('admin.families');
        Route::resource('services', ServiceController::class)->names('admin.services');
        Route::resource('news', NewsController::class)->names('admin.news');
        Route::resource('galleries', GalleryController::class)->names('admin.galleries');
        Route::resource('officials', OfficialController::class)->names('admin.officials');
        Route::resource('users', UserController::class)->names('admin.users');
        Route::get('/settings', [SettingController::class, 'edit'])->name('admin.settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    });
});
