<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seluruh seeder database (User Admin + Data Toko).
     */
    public function run(): void
    {
        // Membuat akun Admin default dengan password ter-hash menggunakan Hash::make
        User::updateOrCreate(
            ['email' => 'yusuf@example.com'],
            [
                'name' => 'Muhamad Yusuf Darmawan',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'address' => 'Pamulang, Tangerang Selatan',
                'role' => 'admin',
            ]
        );

        // Memanggil seeder untuk data produk baju, artikel, profil perusahaan, dan galeri
        $this->call([
            EcommerceSeeder::class,
            ArtikelSeeder::class,
            ProfilPerusahaanSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}
