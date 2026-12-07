<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    /**
     * Mengisi data profil perusahaan / toko Darma Store.
     */
    public function run(): void
    {
        ProfilPerusahaan::truncate();

        ProfilPerusahaan::create([
            'nama_toko' => 'Darma Store',
            'slogan' => 'Toko Pakaian & Fashion Modern Berkualitas',
            'pemilik' => 'Muhamad Yusuf Darmawan',
            'nim' => '251011700581',
            'kategori_usaha' => 'E-Commerce Busana & Fashion',
            'alamat' => 'Pamulang, Tangerang Selatan',
            'email' => 'darma.store@example.com',
            'telepon' => '+62 812-3456-7890',
            'jam_operasional' => 'Senin - Sabtu (08.00 - 21.00 WIB)',
            'tentang' => 'Darma Store adalah platform e-commerce busana modern yang berkomitmen menghadirkan aneka pilihan pakaian berkualitas tinggi, mulai dari kaos kasual, kemeja rapi, outerwear hangat, hingga dress dan pakaian formal modern dengan harga yang terjangkau.',
            'logo' => 'logo_darmastore.jpeg',
        ]);
    }
}
