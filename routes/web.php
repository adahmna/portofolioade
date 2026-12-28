<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\PortofolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortofolioController::class, 'index'])->name('beranda');
Route::get('/tentang', fn () => view('tentang', ['jumlah' => \App\Models\Project::count()]))->name('tentang');
Route::view('/keahlian', 'keahlian')->name('keahlian');
Route::view('/blog', 'blog')->name('blog');
Route::view('/kontak', 'kontak')->name('kontak.halaman');
Route::get('/daftar-proyek', fn () => view('proyek', ['projects' => \App\Models\Project::latest('id')->get()]))->name('proyek');
Route::get('/proyek/{project:slug}', [PortofolioController::class, 'show'])->name('proyek.detail');
Route::post('/kontak', [PortofolioController::class, 'kirim'])->middleware('throttle:5,1')->name('kontak');

Route::view('/admin/login', 'admin.login')->middleware('guest')->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('guest')->prefix('admin/lupa-password')->name('lupa.')->controller(LupaPasswordController::class)->group(function () {
    Route::post('/', 'kirim')->middleware('throttle:3,1')->name('kirim');
    Route::get('/otp', 'formOtp')->name('otp');
    Route::post('/otp', 'cek')->middleware('throttle:10,1')->name('cek');
    Route::get('/baru', 'formBaru')->name('baru');
    Route::post('/baru', 'simpan')->name('simpan');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('proyek', AdminController::class)->except('show')->parameters(['proyek' => 'project']);
    Route::get('/pesan', [AdminController::class, 'pesan'])->name('pesan');
    Route::delete('/pesan/{message}', [AdminController::class, 'hapusPesan'])->name('pesan.hapus');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});

require __DIR__.'/blog.php';

require __DIR__.'/chat.php';
