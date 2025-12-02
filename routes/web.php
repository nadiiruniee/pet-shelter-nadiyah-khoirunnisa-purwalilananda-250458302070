<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('landingpage');
});


/// Halaman login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');

// Proses login
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard untuk role admin
Route::get('/admin/dashboard', function () {
    return view('admin-role.event');
})->middleware('auth')->name('admin.dashboard');

// Dashboard untuk role user
Route::get('/dashboard', function () {
    return view('user-role.dashboard');
})->middleware('auth')->name('user-role.dashboard');

// Dashboard untuk role user
Route::get('/dashboard', function () {
    return view('user-role.dashboard');
})->middleware('auth')->name('home');


// navbar route
Route::get('/donasi', function () {
    return view('user-role.donasi.donasiawal');
})->name('donasi');

Route::get('/dashboard', function () {
    return view('user-role.dashboard');
})->name('home');

Route::get('/event', function () {
    return view('user-role.event.event');
})->name('event');

Route::get('/blog', function () {
    return view('user-role.blog.blog');
})->name('blog');


// donasi typenya 
Route::get('/donasi/type', function () {
    return view('user-role.donasi.donasitype');
})->name('donasitype');

// donasi form
Route::get('/donasi/form-bsi', function () {
    return view('user-role.donasi.form.bankbsi');
})->name('formbankbsi');


use App\Http\Controllers\DonasiController;
use Pest\Support\View;

// Tampil form donasi BSI
Route::get('/donasi-formnya', [DonasiController::class, 'create'])
    ->name('donasi.form');

// Proses simpan form
Route::post('/donasi-formnya', [DonasiController::class, 'store'])
    ->name('donasi.store');

// Halaman setelah berhasil (confirm)
Route::get('/donasi-confirm', [DonasiController::class, 'confirm'])
    ->name('donasi.confirm');

Route::get('/donasi/form-donasi', function () {
    return view('user-role.donasi.form.dana-gopay');
})->name('formdana-gopay');

// buat event
use App\Http\Controllers\PostController;

// ...

// Halaman event = landing page untuk postingan
Route::get('/event', [PostController::class, 'index'])->name('event');

// Route khusus admin buat CRUD posting
use App\Http\Middleware\AdminOnly;

Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/admin/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/admin/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/admin/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/admin/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/admin/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

// buat adminnya
Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/admin/events', [PostController::class, 'admin-role.event'])->name('admin.events');
});
