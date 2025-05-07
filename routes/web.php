<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnimeManagerController;
use App\Http\Controllers\AnimeManagerFormController;
use App\Http\Controllers\AnimeDetailController;
use App\Http\Controllers\AnimeListController;
use App\Http\Controllers\AnimeListingController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AnimeSchedulingController;
use App\Http\Controllers\AnimeAgendaController;

// Rute root (/) langsung menampilkan dashboard
Route::get('/', [GuestDashboardController::class, 'index'])->name('home');

// Rute untuk dashboard anime
Route::get('/dashboard', [GuestDashboardController::class, 'index'])->name('guest.dashboard');

// Rute untuk daftar anime
Route::get('/anime/list', [AnimeListingController::class, 'index'])->name('anime.list');

// Rute untuk jadwal rilis anime
Route::get('/anime/agenda', [AnimeAgendaController::class, 'index'])->name('anime.agenda');

// Rute untuk detail anime (Menggunakan AnimeDetailController)
Route::get('/anime/{id}', [AnimeDetailController::class, 'show'])->name('anime.detail');

// Rute untuk autentikasi
Route::get('/register', function() {
    return view('layouts.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register']);

// Rute untuk syarat dan ketentuan
Route::get('/terms-conditions', function() {
    return view('guest-layouts.terms-conditions');
})->name('terms.conditions');

// Rute untuk login
Route::get('/login', function() {
    return view('layouts.login');
})->name('login');

// Rute untuk proses login menggunakan AuthController
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Rute sementara untuk lupa password
Route::get('/forgot-password', function() {
    return redirect('/');
})->name('password.request');

// Placeholder routes untuk navbar
Route::get('/anime/download', function() { return redirect('/'); })->name('anime.download');
Route::get('/anime/ongoing', function() { return redirect('/'); })->name('anime.ongoing');
Route::get('/anime/completed', function() { return redirect('/'); })->name('anime.completed');
Route::get('/anime/genre/{genre}', function() { return redirect('/'); })->name('anime.genre');
Route::get('/anime/genres', function() { return redirect('/'); })->name('anime.genres');
Route::get('/anime/search', function() { return redirect('/'); })->name('anime.search');


// Dashboard admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Anime Manager routes
Route::get('/admin/anime-manager', [AnimeManagerController::class, 'index'])->name('admin.anime.manager');
Route::get('/admin/anime/{id}', [AnimeManagerController::class, 'show'])->name('admin.anime.show');
Route::get('/admin/anime/{id}/edit', [AnimeManagerController::class, 'edit'])->name('admin.anime.edit');
Route::put('/admin/anime/{id}', [AnimeManagerController::class, 'update'])->name('admin.anime.update');
Route::delete('/admin/anime/{id}', [AnimeManagerController::class, 'destroy'])->name('admin.anime.destroy');

// Route untuk penjadwalan anime
Route::get('/admin/anime-scheduling', [AnimeSchedulingController::class, 'index'])->name('admin.anime.scheduling');
Route::get('/admin/anime-scheduling/get-anime-list', [AnimeSchedulingController::class, 'getAnimeList'])->name('admin.anime.scheduling.list');
Route::get('/admin/anime-scheduling/get-schedule', [AnimeSchedulingController::class, 'getSchedule'])->name('admin.anime.scheduling.get');
Route::post('/admin/anime-scheduling/save-schedule', [AnimeSchedulingController::class, 'saveSchedule'])->name('admin.anime.scheduling.save');
Route::post('/admin/anime-scheduling/add-anime', [AnimeSchedulingController::class, 'addAnimeToSchedule'])->name('admin.anime.scheduling.add');
Route::post('/admin/anime-scheduling/remove-anime', [AnimeSchedulingController::class, 'removeAnimeFromSchedule'])->name('admin.anime.scheduling.remove');

// Form tambah anime
Route::get('/admin/anime-form', [AnimeManagerFormController::class, 'create'])->name('admin.anime.form');
Route::post('/admin/anime-store', [AnimeManagerFormController::class, 'store'])->name('admin.anime.store');

// Route untuk manajemen kategori
Route::get('/admin/categories', [AnimeManagerFormController::class, 'getCategories'])->name('admin.categories');
Route::post('/admin/categories', [AnimeManagerFormController::class, 'storeCategory'])->name('admin.categories.store');
Route::delete('/admin/categories/{id}', [AnimeManagerFormController::class, 'destroyCategory'])->name('admin.categories.destroy');

// Rute untuk logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
