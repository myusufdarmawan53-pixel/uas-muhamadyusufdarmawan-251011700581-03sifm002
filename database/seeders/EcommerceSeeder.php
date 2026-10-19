<?php

namespace Database\Seeders;

use App\Models\Ecommerce;
use Illuminate\Database\Seeder;

class EcommerceSeeder extends Seeder
{
    /**
     * Mengisi data awal (dummy) produk baju ke tabel 'ecommerce'.
     */
    public function run(): void
    {
        // Kosongkan tabel terlebih dahulu agar data tidak bertumpuk jika seeder dijalankan ulang
        Ecommerce::truncate();

        // Daftar data dummy produk baju lengkap dengan nama, deskripsi, harga, gambar, dan kategori
        $products = [
            [
                'name' => 'Kaos Oversize Streetwear Cotton Combed 24s',
                'description' => 'Kaos polos model oversize dengan material 100% cotton combed 24s premium. Kain sejuk, menyerap keringat dengan baik, dan tidak mudah melar setelah dicuci berkali-kali. Sangat nyaman untuk aktivitas kasual sehari-hari.',
                'price' => 125000,
                'image' => 'baju_kaos_oversize.jpg',
                'category' => 'Kaos & T-Shirt',
            ],
            [
                'name' => 'Kemeja Flanel Kasual Lengan Panjang Kotak-Kotak',
                'description' => 'Kemeja flanel pria berbahan katun lembut dengan motif kotak-kotak klasik modern. Memberikan kehangatan dan kenyamanan optimal, ideal dipadukan dengan celana jeans atau dijadikan outer santai.',
                'price' => 189000,
                'image' => 'kemeja_flanel_pria.jpg',
                'category' => 'Kemeja',
            ],
            [
                'name' => 'Blouse Floral Chiffon Korean Style',
                'description' => 'Blouse wanita dengan motif bunga anggun dan potongan ala Korea. Menggunakan bahan chiffon premium yang ringan, jatuh lembut di badan, dan dilengkapi kerah pita yang feminin serta elegan.',
                'price' => 145000,
                'image' => 'blouse_wanita_floral.jpg',
                'category' => 'Blouse & Tunik',
            ],
            [
                'name' => 'Jaket Denim Vintage Classic Blue Trucker',
                'description' => 'Jaket denim bergaya vintage dengan aksen wash otentik. Terbuat dari material heavy denim 14oz yang kuat, jahitan rantai kokoh, serta saku dada fungsional. Sangat stylish untuk pria maupun wanita.',
                'price' => 275000,
                'image' => 'jaket_denim_vintage.jpg',
                'category' => 'Outerwear',
            ],
            [
                'name' => 'Hoodie Fleece Heavyweight Streetwear Hitam',
                'description' => 'Hoodie oversized berbahan cotton fleece tebal dengan bagian dalam bertekstur lembut dan hangat. Dilengkapi tali hoodie adjustable, rib karet di pergelangan tangan, dan saku kanguru di bagian depan.',
                'price' => 220000,
                'image' => 'hoodie_fleece_streetwear.jpg',
                'category' => 'Outerwear',
            ],
            [
                'name' => 'Midi Dress Casual Linen A-Line',
                'description' => 'Dress midi santai berbahan serat linen organik bernapas tinggi. Desain siluet A-line yang anggun dan nyaman untuk jalan-jalan sore, liburan ke pantai, maupun acara kasual semi formal.',
                'price' => 210000,
                'image' => 'dress_midi_wanita.jpg',
                'category' => 'Dress',
            ],
            [
                'name' => 'Setelan Kaos & Celana Pendek Anak Dino Fun',
                'description' => 'Setelan pakaian anak laki-laki dan perempuan dengan sablon karakter dinosaurus ceria yang aman dan tidak beracun. Bahan katun combed 30s super halus yang ramah untuk kulit sensitif anak-anak.',
                'price' => 95000,
                'image' => 'tshirt_anak_motif.jpg',
                'category' => 'Pakaian Anak',
            ],
            [
                'name' => 'Cardigan Rajut Oversize Cable Knit Premium',
                'description' => 'Cardigan rajut wanita bermotif cable knit khas musim dingin. Dibuat dengan benang akrilik wol premium yang hangat namun tidak membuat gatal. Kancing eksklusif menambah kesan rustic estetik.',
                'price' => 175000,
                'image' => 'cardigan_rajut_wanita.jpg',
                'category' => 'Rajut & Knitwear',
            ],
            [
                'name' => 'Kemeja Batik Pria Slim Fit Motif Modern',
                'description' => 'Kemeja batik formal pria dengan cutting slim fit kontemporer. Menggunakan kain katun primisima berlapis furing lembut trikot, dengan motif batik kontemporer yang elegan untuk menghadiri resepsi atau kantor.',
                'price' => 245000,
                'image' => 'baju_batik_modern.jpg',
                'category' => 'Batik & Formal',
            ],
        ];

        // Menyimpan setiap data produk ke dalam database
        foreach ($products as $item) {
            Ecommerce::create($item);
        }
    }
}
