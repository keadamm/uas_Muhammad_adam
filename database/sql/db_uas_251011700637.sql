-- Alternatif import via phpMyAdmin (TANPA artisan migrate).
-- Database : db_uas_251011700637
-- Login    : admin / admin123

CREATE DATABASE IF NOT EXISTS `db_uas_251011700637` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_uas_251011700637`;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS `tempat_kuliner`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tempat_kuliner` (
  `id_tempat` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gambar` varchar(255) DEFAULT NULL,
  `nama_tempat` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `jenis_makanan` varchar(60) NOT NULL,
  `jam_operasional` varchar(60) NOT NULL,
  `deskripsi` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_tempat`),
  KEY `tempat_kuliner_jenis_makanan_index` (`jenis_makanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`,`username`,`password`,`created_at`,`updated_at`) VALUES ('Muhammad Adam','admin','$2y$10$W1tr02xKU5jldGlvJd4/H.mSFtHwbsGRoMeY4.OElklxWRzQKyIce',NOW(),NOW());

INSERT INTO `tempat_kuliner` (`gambar`,`nama_tempat`,`alamat`,`jenis_makanan`,`jam_operasional`,`deskripsi`,`created_at`,`updated_at`) VALUES
('sekar-kencana.jpg','Warung Sekar Kencana','Jl. Ciputat Raya No. 18, Pamulang, Tangerang Selatan','Masakan Nusantara','10:00 - 22:00 WIB','Nasi liwet, ayam bakar kecap, dan sambal terasi yang diracik dari resep keluarga. Ruang makan bergaya joglo dengan lampu temaram membuat suasana terasa hangat dan tenang.',NOW(),NOW()),
('dapur-laut-bahari.jpg','Dapur Laut Bahari','Jl. Raya Serpong Km. 7 No. 41, Serpong, Tangerang Selatan','Seafood','11:00 - 23:00 WIB','Udang saus padang, kepiting lada hitam, dan ikan bakar segar yang dipilih langsung dari akuarium. Cocok untuk makan malam keluarga dan acara kantor.',NOW(),NOW()),
('sakura-kaiseki-hana.jpg','Sakura Kaiseki Hana','Jl. Boulevard Bintaro Jaya Blok B-5, Pondok Aren, Tangerang Selatan','Masakan Jepang','11:30 - 22:00 WIB','Menu omakase dan sushi premium dengan bahan impor yang disiapkan di depan tamu. Tersedia ruang privat untuk jamuan bisnis.',NOW(),NOW()),
('maison-brasserie-88.jpg','Maison Brasserie 88','Jl. BSD Raya Barat No. 88, Serpong, Tangerang Selatan','Western','12:00 - 23:30 WIB','Steak dry-aged, pasta buatan sendiri, dan daftar minuman yang dikurasi dalam interior brasserie bergaya Paris. Reservasi dianjurkan pada akhir pekan.',NOW(),NOW()),
('seduh-selasih.jpg','Seduh & Selasih','Jl. Puspitek Raya No. 12, Serpong, Tangerang Selatan','Kopi & Dessert','08:00 - 21:00 WIB','Kopi single origin Nusantara, croissant yang dipanggang setiap pagi, dan pilihan dessert musiman. Tempat nyaman untuk bekerja atau berdiskusi.',NOW(),NOW()),
('sate-maranggi-kayu-manis.jpg','Sate Maranggi Kayu Manis','Jl. Pajajaran No. 27, Pamulang, Tangerang Selatan','Sate & Bakar','09:00 - 21:30 WIB','Sate maranggi sapi dengan bumbu rempah meresap, disajikan bersama sambal oncom dan nasi hangat dalam bakul bambu.',NOW(),NOW()),
('taman-hijau.jpg','Taman Hijau Vegetarian','Jl. Pondok Cabe Raya No. 5, Pamulang, Tangerang Selatan','Vegetarian','09:00 - 20:00 WIB','Menu nabati segar: salad bowl, tumis jamur, dan rendang jamur tiram. Dapur terbuka dan bahan dari kebun sayur sekitar.',NOW(),NOW()),
('pasar-malam-rasa-rasa.jpg','Pasar Malam Rasa Rasa','Jl. Cirendeu Raya No. 63, Ciputat Timur, Tangerang Selatan','Street Food','16:00 - 00:00 WIB','Lebih dari dua puluh lapak jajanan malam: martabak, sate taichan, seblak, hingga es kelapa. Ramai setiap akhir pekan dengan musik akustik.',NOW(),NOW()),
('oasis-timur-tengah.jpg','Oasis Timur Tengah','Jl. Ir. H. Juanda No. 103, Ciputat, Tangerang Selatan','Masakan Timur Tengah','10:00 - 23:00 WIB','Kabsah kambing, hummus, dan roti pita hangat dari oven batu. Tersedia area lesehan bernuansa gurun lengkap dengan teh mint.',NOW(),NOW());
