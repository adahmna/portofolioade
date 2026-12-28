<?php

use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

// Pengunjung (dibatasi agar tidak bisa di-spam)
Route::get('chat/pesan', [ChatController::class, 'ambil'])->middleware('throttle:60,1,chat-ambil');
Route::post('chat/pesan', [ChatController::class, 'kirim'])->middleware('throttle:12,1,chat-kirim');

// Admin (wajib login)
Route::middleware('auth')->prefix('admin/chat')->name('admin.chat.')->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('index');
    Route::get('daftar', [ChatController::class, 'daftar'])->name('daftar');
    Route::get('{id}', [ChatController::class, 'lihat'])->whereNumber('id');
    Route::post('{id}', [ChatController::class, 'balas'])->whereNumber('id');
    Route::delete('{id}', [ChatController::class, 'hapus'])->whereNumber('id');
});
