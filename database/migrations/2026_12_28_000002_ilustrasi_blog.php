<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $gambar = [
            'Membuat Halaman Admin Nyaman di HP' => 'il-responsif.svg',
            'Validasi Form di Laravel Jangan Dilewatkan' => 'il-validasi.svg',
            'Simpan Progres dengan Git Sebelum Mengubah Kode' => 'il-git.svg',
            'Cara Mencadangkan Database MySQL' => 'il-backup.svg',
            'Tips Optimasi Laravel untuk Performa Maksimal' => 'il-optimasi.svg',
            'Mengenal MySQL: Dasar hingga Implementasi' => 'il-mysql.svg',
            'Tips Produktivitas untuk Developer' => 'il-produktif.svg',
            'Apa itu Cloud Computing?' => 'il-cloud.svg',
        ];

        foreach ($gambar as $judul => $file) {
            // gambar yang kamu upload sendiri (jpg/png) tidak ditimpa
            DB::table('blog_artikel')->where('judul', $judul)
                ->where(fn ($q) => $q->whereNull('gambar')->orWhere('gambar', 'like', '%.svg'))
                ->update(['gambar' => $file]);
        }
    }
};