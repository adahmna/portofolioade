<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_artikel', function (Blueprint $t) {
            $t->id();
            $t->string('judul');
            $t->string('slug')->unique();
            $t->string('kategori');
            $t->date('tanggal');
            $t->string('ringkas', 300);
            $t->text('isi');
            $t->string('gambar')->nullable();
            $t->timestamps();
        });

        $awal = [
            ['Web Development', '2025-12-27', 'Tips Optimasi Laravel untuk Performa Maksimal', 'Cara membuat aplikasi Laravel lebih cepat dan ringan.', 'Gunakan eager loading (with) untuk menghindari query berulang, pakai paginate untuk data banyak, dan jalankan php artisan optimize saat aplikasi sudah di server.'],
            ['Database', '2025-12-20', 'Mengenal MySQL: Dasar hingga Implementasi', 'Dasar MySQL dan perintah yang sering dipakai.', 'MySQL menyimpan data dalam tabel. Empat perintah dasarnya adalah SELECT, INSERT, UPDATE, dan DELETE. Beri index pada kolom yang sering dicari.'],
            ['Tips & Trick', '2025-12-15', 'Tips Produktivitas untuk Developer', 'Kebiasaan sederhana agar lebih fokus saat coding.', 'Pecah tugas menjadi bagian kecil, simpan perubahan dengan Git secara rutin, dan istirahat sebentar saat buntu.'],
            ['Teknologi', '2025-12-10', 'Apa itu Cloud Computing?', 'Pengertian dan manfaat cloud computing.', 'Cloud computing adalah layanan komputasi lewat internet, seperti server dan penyimpanan. Kita menyewa sesuai kebutuhan tanpa membeli perangkat sendiri.'],
        ];

        foreach ($awal as [$kategori, $tanggal, $judul, $ringkas, $isi]) {
            DB::table('blog_artikel')->insert([
                'judul' => $judul, 'slug' => Str::slug($judul), 'kategori' => $kategori,
                'tanggal' => $tanggal, 'ringkas' => $ringkas, 'isi' => $isi,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_artikel');
    }
};