<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $data = [
            ['Web Development', '2026-12-28', 'Membuat Halaman Admin Nyaman di HP', 'Pelajaran dari merapikan tampilan admin agar responsif.', "Halaman admin sering nyaman di laptop tetapi berantakan di HP.\n\nMulailah dari tabel. Bungkus tabel dengan wadah yang bisa digeser ke samping, supaya teksnya tidak terlipat.\n\nBerikutnya menu. Sidebar sebaiknya tersembunyi di layar kecil dan bisa ditutup dengan tap di luar menu.\n\nTerakhir, hindari menumpuk CSS perbaikan berulang kali. Kumpulkan aturan untuk HP di satu file agar mudah dicari.", 'responsif.svg'],
            ['Web Development', '2026-12-22', 'Validasi Form di Laravel Jangan Dilewatkan', 'Cara sederhana menjaga data yang masuk tetap bersih.', "Data dari form tidak boleh langsung dipercaya.\n\nGunakan validate di controller untuk memeriksa isian wajib, panjang teks, dan format email.\n\nUntuk upload file, batasi jenis dan ukurannya, lalu beri nama file baru yang acak.\n\nSertakan juga token CSRF di setiap form.", 'validasi.svg'],
            ['Tips & Trick', '2026-12-15', 'Simpan Progres dengan Git Sebelum Mengubah Kode', 'Kebiasaan kecil yang menyelamatkan saat kode rusak.', "Sebelum mengubah tampilan atau fitur, buat commit dulu.\n\nJalankan git add . lalu git commit dengan pesan yang jelas.\n\nJika hasilnya berantakan, kamu bisa melihat perubahannya dengan git diff dan mengembalikan file tertentu dengan git restore.\n\nCara ini lebih rapi daripada membuat banyak salinan file cadangan.", 'git.svg'],
            ['Database', '2026-12-08', 'Cara Mencadangkan Database MySQL', 'Jangan menunggu data hilang untuk membuat cadangan.', "Cadangan database sebaiknya dibuat rutin, terutama sebelum migrasi.\n\nKamu bisa memakai menu Export di phpMyAdmin atau perintah mysqldump di terminal.\n\nSimpan hasilnya di tempat lain, bukan hanya di laptop yang sama.\n\nSesekali coba pulihkan cadangan ke database uji untuk memastikan filenya benar.", 'backup.svg'],
        ];

        foreach ($data as [$kategori, $tanggal, $judul, $ringkas, $isi, $gambar]) {
            DB::table('blog_artikel')->updateOrInsert(['slug' => Str::slug($judul)], [
                'judul' => $judul, 'kategori' => $kategori, 'tanggal' => $tanggal,
                'ringkas' => $ringkas, 'isi' => $isi, 'gambar' => $gambar,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
};