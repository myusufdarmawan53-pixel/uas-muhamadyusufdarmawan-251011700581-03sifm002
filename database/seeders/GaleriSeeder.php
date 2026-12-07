<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    /**
     * Mengisi data awal galeri foto produk dan etalase Darma Store.
     */
    public function run(): void
    {
        Galeri::truncate();

        $daftarGaleri = [
            [
                'judul' => 'Etalase Utama Toko Darma Store',
                'keterangan' => 'Suasana display koleksi pakaian terbaru di showroom Darma Store.',
                'gambar' => 'banner_fashion.jpg',
            ],
            [
                'judul' => 'Koleksi Streetwear & Hoodie',
                'keterangan' => 'Pilihan hoodie fleece dan kaos oversize favorit anak muda.',
                'gambar' => 'hoodie_fleece_streetwear.jpg',
            ],
            [
                'judul' => 'Koleksi Busana Kasual Wanita',
                'keterangan' => 'Blouse floral, cardigan rajut, dan midi dress berbahan nyaman.',
                'gambar' => 'dress_midi_wanita.jpg',
            ],
            [
                'judul' => 'Sesi Pemotretan Lookbook Musim Ini',
                'keterangan' => 'Pemotretan katalog fashion terbaru bersama model Darma Store.',
                'gambar' => 'hero_fashion.jpg',
            ],
        ];

        foreach ($daftarGaleri as $galeri) {
            Galeri::create($galeri);
        }
    }
}
