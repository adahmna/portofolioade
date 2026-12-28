SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `blog_artikel`;
CREATE TABLE `blog_artikel` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `ringkas` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_artikel_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('1','Tips Optimasi Laravel untuk Performa Maksimal','tips-optimasi-laravel-untuk-performa-maksimal','Web Development','2025-12-27','Cara membuat aplikasi Laravel lebih cepat dan ringan.','Gunakan eager loading (with) untuk menghindari query berulang, pakai paginate untuk data banyak, dan jalankan php artisan optimize saat aplikasi sudah di server.','il-optimasi.svg','2026-12-28 10:19:18','2026-12-28 10:19:18');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('2','Mengenal MySQL: Dasar hingga Implementasi','mengenal-mysql-dasar-hingga-implementasi','Database','2025-12-20','Dasar MySQL dan perintah yang sering dipakai.','MySQL menyimpan data dalam tabel. Empat perintah dasarnya adalah SELECT, INSERT, UPDATE, dan DELETE. Beri index pada kolom yang sering dicari.','il-mysql.svg','2026-12-28 10:19:18','2026-12-28 10:19:18');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('3','Tips Produktivitas untuk Developer','tips-produktivitas-untuk-developer','Tips & Trick','2025-12-15','Kebiasaan sederhana agar lebih fokus saat coding.','Pecah tugas menjadi bagian kecil, simpan perubahan dengan Git secara rutin, dan istirahat sebentar saat buntu.','il-produktif.svg','2026-12-28 10:19:18','2026-12-28 10:19:18');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('4','Apa itu Cloud Computing?','apa-itu-cloud-computing','Teknologi','2025-12-10','Pengertian dan manfaat cloud computing.','Cloud computing adalah layanan komputasi lewat internet, seperti server dan penyimpanan. Kita menyewa sesuai kebutuhan tanpa membeli perangkat sendiri.','il-cloud.svg','2026-12-28 10:19:18','2026-12-28 10:19:18');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('5','Membuat Halaman Admin Nyaman di HP','membuat-halaman-admin-nyaman-di-hp','Web Development','2026-12-28','Pelajaran dari merapikan tampilan admin agar responsif.','Halaman admin sering nyaman di laptop tetapi berantakan di HP.\n\nMulailah dari tabel. Bungkus tabel dengan wadah yang bisa digeser ke samping, supaya teksnya tidak terlipat.\n\nBerikutnya menu. Sidebar sebaiknya tersembunyi di layar kecil dan bisa ditutup dengan tap di luar menu.\n\nTerakhir, hindari menumpuk CSS perbaikan berulang kali. Kumpulkan aturan untuk HP di satu file agar mudah dicari.','il-responsif.svg','2026-12-28 10:26:47','2026-12-28 10:26:47');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('6','Validasi Form di Laravel Jangan Dilewatkan','validasi-form-di-laravel-jangan-dilewatkan','Web Development','2026-12-22','Cara sederhana menjaga data yang masuk tetap bersih.','Data dari form tidak boleh langsung dipercaya.\n\nGunakan validate di controller untuk memeriksa isian wajib, panjang teks, dan format email.\n\nUntuk upload file, batasi jenis dan ukurannya, lalu beri nama file baru yang acak.\n\nSertakan juga token CSRF di setiap form.','il-validasi.svg','2026-12-28 10:26:47','2026-12-28 10:26:47');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('7','Simpan Progres dengan Git Sebelum Mengubah Kode','simpan-progres-dengan-git-sebelum-mengubah-kode','Tips & Trick','2026-12-15','Kebiasaan kecil yang menyelamatkan saat kode rusak.','Sebelum mengubah tampilan atau fitur, buat commit dulu.\n\nJalankan git add . lalu git commit dengan pesan yang jelas.\n\nJika hasilnya berantakan, kamu bisa melihat perubahannya dengan git diff dan mengembalikan file tertentu dengan git restore.\n\nCara ini lebih rapi daripada membuat banyak salinan file cadangan.','il-git.svg','2026-12-28 10:26:47','2026-12-28 10:26:47');
INSERT INTO `blog_artikel` (`id`,`judul`,`slug`,`kategori`,`tanggal`,`ringkas`,`isi`,`gambar`,`created_at`,`updated_at`) VALUES ('8','Cara Mencadangkan Database MySQL','cara-mencadangkan-database-mysql','Database','2026-12-08','Jangan menunggu data hilang untuk membuat cadangan.','Cadangan database sebaiknya dibuat rutin, terutama sebelum migrasi.\n\nKamu bisa memakai menu Export di phpMyAdmin atau perintah mysqldump di terminal.\n\nSimpan hasilnya di tempat lain, bukan hanya di laptop yang sama.\n\nSesekali coba pulihkan cadangan ke database uji untuk memastikan filenya benar.','il-backup.svg','2026-12-28 10:26:47','2026-12-28 10:26:47');

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('1','0001_01_01_000000_create_users_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('2','0001_01_01_000001_create_cache_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('3','0001_01_01_000002_create_jobs_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('4','2026_12_28_000000_create_blog_artikel_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('5','2026_12_28_000000_create_projects_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('6','2026_12_28_000001_create_messages_table','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('7','2026_12_28_000001_tambah_artikel_baru','1');
INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES ('8','2026_12_28_000002_ilustrasi_blog','1');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teknologi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `projects` (`id`,`judul`,`slug`,`teknologi`,`deskripsi`,`created_at`,`updated_at`) VALUES ('3','rapi.in','rapi-in','Laravel, MySQL','Website jasa kebersihan on-demand dan e-commerce perabot. Saya buat sendiri sebagai proyek iseng untuk latihan.','2026-12-28 05:57:55','2026-12-28 08:48:56');
INSERT INTO `projects` (`id`,`judul`,`slug`,`teknologi`,`deskripsi`,`created_at`,`updated_at`) VALUES ('4','Toko Online','toko-online','Laravel, Midtrans','Toko online yang saya bangun sendiri dari nol untuk tugas Web Programming III: keranjang, wishlist, cek ongkir, pembayaran Midtrans, login Google, dan live chat.','2026-12-28 05:57:55','2026-12-28 08:42:05');
INSERT INTO `projects` (`id`,`judul`,`slug`,`teknologi`,`deskripsi`,`created_at`,`updated_at`) VALUES ('5','KosKu','kosku','Laravel','Aplikasi manajemen kos: kamar, penghuni, tagihan, pengaduan, dan laporan keuangan. Tugas akhir kelas, peran saya sebagai anggota tim: desain dan ikut membangun web.','2026-12-28 08:42:06','2026-12-28 08:42:06');
INSERT INTO `projects` (`id`,`judul`,`slug`,`teknologi`,`deskripsi`,`created_at`,`updated_at`) VALUES ('6','Siapsuruh','siapsuruh','Next.js, Supabase','Marketplace micro-job dengan bantuan AI, negosiasi, chat, dan escrow. Proyek IT Bootcamp, peran saya sebagai anggota tim: desainer dan ikut membangun web.','2026-12-28 08:42:06','2026-12-28 08:42:06');

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`remember_token`,`created_at`,`updated_at`) VALUES ('1','Admin','dedety457@gmail.com',NULL,'$2y$12$U1mAat7pUnNkSeftFQ.wPOBPXaXlkFMsRjcCv0kubgql3voz/65fq',NULL,'2026-12-28 06:05:25','2026-12-28 09:14:21');

SET FOREIGN_KEY_CHECKS=1;
