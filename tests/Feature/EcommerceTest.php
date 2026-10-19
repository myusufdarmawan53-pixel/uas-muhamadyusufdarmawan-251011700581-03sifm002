<?php

namespace Tests\Feature;

use App\Models\Ecommerce;
use Database\Seeders\EcommerceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EcommerceSeeder::class);
    }

    public function test_catalog_page_loads_and_displays_products(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Sistem Penjualan BAJU');
        $response->assertSee('Kaos Oversize');
    }

    public function test_product_detail_page_loads(): void
    {
        $product = Ecommerce::first();
        $this->assertNotNull($product);

        $response = $this->get('/ecommerce/'.$product->id);

        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee($product->category);
        $response->assertSee('Deskripsi Produk');
    }

    public function test_non_existent_product_returns_404(): void
    {
        $response = $this->get('/ecommerce/9999');

        $response->assertStatus(404);
    }

    public function test_profile_page_loads(): void
    {
        $response = $this->get('/profile');

        $response->assertStatus(200);
        $response->assertSee('Darma Store');
        $response->assertSee('Muhamad Yusuf Darmawan');
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('Tentang Darma Store');
    }

    public function test_summary_page_loads(): void
    {
        $response = $this->get('/ringkasan');

        $response->assertStatus(200);
        $response->assertSee('Ringkasan Data Produk');
        $response->assertSee('Tabel Produk Pakaian');
    }
}
