<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    /**
     * Mengisi data awal artikel/berita seputar fashion dan promo Darma Store.
     */
    public function run(): void
    {
        Artikel::truncate();

        $daftarArtikel = [
            [
                'judul' => 'Tips Memilih Bahan Kaos Cotton Combed yang Nyaman untuk Iklim Tropis',
                'kategori' => 'Tips Fashion',
                'isi' => 'Memilih kaos untuk aktivitas sehari-hari di Indonesia yang beriklim tropis memerlukan perhatian khusus pada jenis kain. Bahan Cotton Combed 24s dan 30s dikenal lembut di kulit, memiliki daya serap keringat yang tinggi, dan tidak membuat gerah saat dipakai beraktivitas di luar ruangan.',
                'gambar' => 'baju_kaos_oversize.jpg',
                'penulis' => 'Muhamad Yusuf Darmawan',
            ],
            [
                'judul' => 'Tren Padu Padan Jaket Denim Vintage untuk Gaya Kasual Mahasiswa',
                'kategori' => 'Gaya & Tren',
                'isi' => 'Jaket denim klasik tidak pernah ketinggalan zaman. Anda dapat memadukannya dengan kaos polos berwarna netral seperti putih atau hitam serta celana chino maupun jeans untuk tampilan kasual yang rapi saat ke kampus atau berkumpul bersama teman.',
                'gambar' => 'jaket_denim_vintage.jpg',
                'penulis' => 'Tim Redaksi Darma Store',
            ],
            [
                'judul' => 'Koleksi Batik Modern Slim Fit Kini Hadir di Darma Store',
                'kategori' => 'Berita Toko',
                'isi' => 'Menyambut kebutuhan busana kerja dan acara resmi, Darma Store resmi merilis lini kemeja batik modern dengan potongan slim fit. Dibuat dari katun primisima berlapis furing trikot agar tetap nyaman dan tidak mudah kusut sepanjang hari.',
                'gambar' => 'baju_batik_modern.jpg',
                'penulis' => 'Muhamad Yusuf Darmawan',
            ],
        ];

        foreach ($daftarArtikel as $artikel) {
            Artikel::create($artikel);
        }
    }
}
