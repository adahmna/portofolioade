<?php

use App\Http\Controllers\BlogArtikelController as Blog;
use Illuminate\Support\Facades\Route;

Route::get('/blog', [Blog::class, 'publik'])->name('blog');
Route::get('/blog/{slug}', [Blog::class, 'detail'])->name('blog.detail');

// pakai pengaman yang sama dengan halaman admin lain
$acuan = collect(Route::getRoutes()->getRoutes())->first(fn ($r) => $r->getName() === 'admin.pesan');
$pengaman = array_values(array_unique(array_merge($acuan ? $acuan->middleware() : ['web'], ['auth'])));

Route::middleware($pengaman)->prefix('admin/blog')->name('admin.blog.')->group(function () {
    Route::get('/', [Blog::class, 'index'])->name('index');
    Route::get('/tambah', [Blog::class, 'create'])->name('create');
    Route::post('/', [Blog::class, 'store'])->name('store');
    Route::get('/{id}/edit', [Blog::class, 'edit'])->name('edit');
    Route::put('/{id}', [Blog::class, 'update'])->name('update');
    Route::delete('/{id}', [Blog::class, 'destroy'])->name('destroy');
});