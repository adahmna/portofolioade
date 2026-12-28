<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogArtikel extends Model
{
    protected $table = 'blog_artikel';
    protected $fillable = ['judul', 'slug', 'kategori', 'tanggal', 'ringkas', 'isi', 'gambar'];
    protected $casts = ['tanggal' => 'date'];

    public const KATEGORI = ['Web Development', 'Database', 'Tips & Trick', 'Teknologi', 'Lainnya'];
}