<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Project::whereIn('slug', ['sewa-mobil', 'homearrival'])->delete();

        $data = [
            ['rapi.in', 'rapi-in', 'Laravel, MySQL', 'Website jasa kebersihan on-demand dan e-commerce perabot. Saya buat sendiri sebagai proyek iseng untuk latihan.'],
            ['Toko Online', 'toko-online', 'Laravel, Midtrans', 'Toko online yang saya bangun sendiri dari nol untuk tugas Web Programming III: keranjang, wishlist, cek ongkir, pembayaran Midtrans, login Google, dan live chat.'],
            ['KosKu', 'kosku', 'Laravel', 'Aplikasi manajemen kos: kamar, penghuni, tagihan, pengaduan, dan laporan keuangan. Tugas akhir kelas, peran saya sebagai anggota tim: desain dan ikut membangun web.'],
            ['Siapsuruh', 'siapsuruh', 'Next.js, Supabase', 'Marketplace micro-job dengan bantuan AI, negosiasi, chat, dan escrow. Proyek IT Bootcamp, peran saya sebagai anggota tim: desainer dan ikut membangun web.'],
        ];
        foreach ($data as [$judul, $slug, $teknologi, $deskripsi]) {
            Project::updateOrCreate(['slug' => $slug], compact('judul', 'teknologi', 'deskripsi'));
        }
    }
}
