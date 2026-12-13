<?php

namespace Database\Seeders;

use App\Models\TempatKuliner;
use Illuminate\Database\Seeder;

class TempatKulinerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'gambar' => 'sekar-kencana.jpg',
                'nama_tempat' => 'Warung Sekar Kencana',
                'alamat' => 'Jl. Ciputat Raya No. 18, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Masakan Nusantara',
                'jam_operasional' => '10:00 - 22:00 WIB',
                'deskripsi' => 'Nasi liwet, ayam bakar kecap, dan sambal terasi yang diracik dari resep keluarga. Ruang makan bergaya joglo dengan lampu temaram membuat suasana terasa hangat dan tenang.',
            ],
            [
                'gambar' => 'dapur-laut-bahari.jpg',
                'nama_tempat' => 'Dapur Laut Bahari',
                'alamat' => 'Jl. Raya Serpong Km. 7 No. 41, Serpong, Tangerang Selatan',
                'jenis_makanan' => 'Seafood',
                'jam_operasional' => '11:00 - 23:00 WIB',
                'deskripsi' => 'Udang saus padang, kepiting lada hitam, dan ikan bakar segar yang dipilih langsung dari akuarium. Cocok untuk makan malam keluarga dan acara kantor.',
            ],
            [
                'gambar' => 'sakura-kaiseki-hana.jpg',
                'nama_tempat' => 'Sakura Kaiseki Hana',
                'alamat' => 'Jl. Boulevard Bintaro Jaya Blok B-5, Pondok Aren, Tangerang Selatan',
                'jenis_makanan' => 'Masakan Jepang',
                'jam_operasional' => '11:30 - 22:00 WIB',
                'deskripsi' => 'Menu omakase dan sushi premium dengan bahan impor yang disiapkan di depan tamu. Tersedia ruang privat untuk jamuan bisnis.',
            ],
            [
                'gambar' => 'maison-brasserie-88.jpg',
                'nama_tempat' => 'Maison Brasserie 88',
                'alamat' => 'Jl. BSD Raya Barat No. 88, Serpong, Tangerang Selatan',
                'jenis_makanan' => 'Western',
                'jam_operasional' => '12:00 - 23:30 WIB',
                'deskripsi' => 'Steak dry-aged, pasta buatan sendiri, dan daftar minuman yang dikurasi dalam interior brasserie bergaya Paris. Reservasi dianjurkan pada akhir pekan.',
            ],
            [
                'gambar' => 'seduh-selasih.jpg',
                'nama_tempat' => 'Seduh & Selasih',
                'alamat' => 'Jl. Puspitek Raya No. 12, Serpong, Tangerang Selatan',
                'jenis_makanan' => 'Kopi & Dessert',
                'jam_operasional' => '08:00 - 21:00 WIB',
                'deskripsi' => 'Kopi single origin Nusantara, croissant yang dipanggang setiap pagi, dan pilihan dessert musiman. Tempat nyaman untuk bekerja atau berdiskusi.',
            ],
            [
                'gambar' => 'sate-maranggi-kayu-manis.jpg',
                'nama_tempat' => 'Sate Maranggi Kayu Manis',
                'alamat' => 'Jl. Pajajaran No. 27, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Sate & Bakar',
                'jam_operasional' => '09:00 - 21:30 WIB',
                'deskripsi' => 'Sate maranggi sapi dengan bumbu rempah meresap, disajikan bersama sambal oncom dan nasi hangat dalam bakul bambu.',
            ],
            [
                'gambar' => 'taman-hijau.jpg',
                'nama_tempat' => 'Taman Hijau Vegetarian',
                'alamat' => 'Jl. Pondok Cabe Raya No. 5, Pamulang, Tangerang Selatan',
                'jenis_makanan' => 'Vegetarian',
                'jam_operasional' => '09:00 - 20:00 WIB',
                'deskripsi' => 'Menu nabati segar: salad bowl, tumis jamur, dan rendang jamur tiram. Dapur terbuka dan bahan dari kebun sayur sekitar.',
            ],
            [
                'gambar' => 'pasar-malam-rasa-rasa.jpg',
                'nama_tempat' => 'Pasar Malam Rasa Rasa',
                'alamat' => 'Jl. Cirendeu Raya No. 63, Ciputat Timur, Tangerang Selatan',
                'jenis_makanan' => 'Street Food',
                'jam_operasional' => '16:00 - 00:00 WIB',
                'deskripsi' => 'Lebih dari dua puluh lapak jajanan malam: martabak, sate taichan, seblak, hingga es kelapa. Ramai setiap akhir pekan dengan musik akustik.',
            ],
            [
                'gambar' => 'oasis-timur-tengah.jpg',
                'nama_tempat' => 'Oasis Timur Tengah',
                'alamat' => 'Jl. Ir. H. Juanda No. 103, Ciputat, Tangerang Selatan',
                'jenis_makanan' => 'Masakan Timur Tengah',
                'jam_operasional' => '10:00 - 23:00 WIB',
                'deskripsi' => 'Kabsah kambing, hummus, dan roti pita hangat dari oven batu. Tersedia area lesehan bernuansa gurun lengkap dengan teh mint.',
            ],
        ];

        foreach ($data as $item) {
            TempatKuliner::updateOrCreate(['nama_tempat' => $item['nama_tempat']], $item);
        }
    }
}
