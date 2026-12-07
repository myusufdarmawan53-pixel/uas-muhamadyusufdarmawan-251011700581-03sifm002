<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\Ecommerce;
use App\Models\Galeri;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EcommerceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_load_properly(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Darma Store')->assertSee('Kaos Oversize');
        $this->get('/ringkasan')->assertStatus(200)->assertSee('Ringkasan Data Produk');
        $this->get('/artikel')->assertStatus(200)->assertSee('Artikel');
        $this->get('/galeri')->assertStatus(200)->assertSee('Galeri Darma Store');
        $this->get('/profile')->assertStatus(200)->assertSee('Darma Store');
        $this->get('/about')->assertStatus(200)->assertSee('Tentang Darma Store');

        $product = Ecommerce::first();
        $this->get('/ecommerce/'.$product->id)->assertStatus(200)->assertSee($product->name);

        $artikel = Artikel::first();
        $this->get('/artikel/'.$artikel->id)->assertStatus(200)->assertSee($artikel->judul);
    }

    public function test_non_existent_product_returns_404(): void
    {
        $this->get('/ecommerce/9999')->assertStatus(404);
    }

    public function test_admin_routes_protected_by_auth_middleware(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/artikel')->assertRedirect('/login');
        $this->get('/admin/galeri')->assertRedirect('/login');
        $this->get('/admin/profil-perusahaan')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_manual_login_and_logout_with_session(): void
    {
        $response = $this->post('/actionlogin', [
            'email' => 'yusuf@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->assertNotEmpty(session('api_token'));

        $this->get('/admin')->assertStatus(200)->assertSee('Admin Darma Store');

        $logoutResponse = $this->get('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_product_crud_validation_upload_and_pdf(): void
    {
        $user = User::where('email', 'yusuf@example.com')->first();
        $this->actingAs($user);

        // Cek validasi form
        $this->post('/admin/products', [])->assertSessionHasErrors(['name', 'category', 'price', 'description', 'image']);

        // Tambah data dengan upload gambar
        $fakeImage = UploadedFile::fake()->image('test_baju.jpg');
        $createRes = $this->post('/admin/products', [
            'name' => 'Jaket Bomber Test',
            'category' => 'Outerwear',
            'price' => 250000,
            'description' => 'Jaket bomber bahan tebal.',
            'image' => $fakeImage,
        ]);
        $createRes->assertRedirect('/admin/products');

        $product = Ecommerce::where('name', 'Jaket Bomber Test')->first();
        $this->assertNotNull($product);
        $this->assertTrue(file_exists(public_path('assets/images/'.$product->image)));

        // Ubah data
        $this->put('/admin/products/'.$product->id, [
            'name' => 'Jaket Bomber Updated',
            'category' => 'Outerwear',
            'price' => 260000,
            'description' => 'Jaket bomber updated.',
        ])->assertRedirect('/admin/products');
        $this->assertDatabaseHas('ecommerce', ['id' => $product->id, 'name' => 'Jaket Bomber Updated']);

        // Export PDF Produk
        $pdfRes = $this->get('/admin/products/pdf');
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdfRes->headers->get('content-type'));

        // Hapus data
        $this->delete('/admin/products/'.$product->id)->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('ecommerce', ['id' => $product->id]);
    }

    public function test_admin_artikel_galeri_and_profil_perusahaan_crud(): void
    {
        $user = User::where('email', 'yusuf@example.com')->first();
        $this->actingAs($user);

        // CRUD Artikel (tabel: artikel)
        $this->post('/admin/artikel', [
            'judul' => 'Artikel Test',
            'kategori' => 'Tips',
            'isi' => 'Konten artikel test.',
        ])->assertRedirect('/admin/artikel');
        $artikel = Artikel::where('judul', 'Artikel Test')->first();
        $this->assertNotNull($artikel);

        $this->put('/admin/artikel/'.$artikel->id, [
            'judul' => 'Artikel Updated',
            'kategori' => 'Berita',
            'isi' => 'Konten updated.',
        ])->assertRedirect('/admin/artikel');
        $this->assertDatabaseHas('artikel', ['id' => $artikel->id, 'judul' => 'Artikel Updated']);

        // Export PDF Artikel
        $pdfArtikel = $this->get('/admin/artikel/pdf');
        $pdfArtikel->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdfArtikel->headers->get('content-type'));

        $this->delete('/admin/artikel/'.$artikel->id)->assertRedirect('/admin/artikel');
        $this->assertDatabaseMissing('artikel', ['id' => $artikel->id]);

        // CRUD Galeri (tabel: galeri)
        $fakeGallery = UploadedFile::fake()->image('galeri_test.jpg');
        $this->post('/admin/galeri', [
            'judul' => 'Galeri Test',
            'keterangan' => 'Keterangan test',
            'gambar' => $fakeGallery,
        ])->assertRedirect('/admin/galeri');
        $galeri = Galeri::where('judul', 'Galeri Test')->first();
        $this->assertNotNull($galeri);
        $this->delete('/admin/galeri/'.$galeri->id)->assertRedirect('/admin/galeri');
        $this->assertDatabaseMissing('galeri', ['id' => $galeri->id]);

        // Update Profil Perusahaan (tabel: profil_perusahaan)
        $this->put('/admin/profil-perusahaan', [
            'nama_toko' => 'Darma Store',
            'slogan' => 'Toko Pakaian Modern',
            'pemilik' => 'Muhamad Yusuf Darmawan',
            'nim' => '251011700581',
            'kategori_usaha' => 'Fashion',
            'alamat' => 'Pamulang',
            'email' => 'darma.store@example.com',
            'telepon' => '081234567890',
            'jam_operasional' => '08.00 - 21.00',
            'tentang' => 'Tentang Darma Store terbaru.',
        ])->assertRedirect('/admin/profil-perusahaan');
        $this->assertDatabaseHas('profil_perusahaan', ['tentang' => 'Tentang Darma Store terbaru.']);
    }

    public function test_api_auth_and_crud_for_postman(): void
    {
        $loginRes = $this->postJson('/api/login', [
            'email' => 'yusuf@example.com',
            'password' => 'password',
        ]);
        $loginRes->assertStatus(200)->assertJsonStructure(['access_token', 'user']);

        $user = User::where('email', 'yusuf@example.com')->first();
        Sanctum::actingAs($user);

        $this->getJson('/api/list-users')->assertStatus(200)->assertJson(['success' => true]);
        $createUser = $this->postJson('/api/users', [
            'name' => 'Postman User',
            'email' => 'postman@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);
        $createUser->assertStatus(201)->assertJson(['success' => true]);
        $newId = $createUser->json('data.id');
        $this->deleteJson('/api/users/'.$newId)->assertStatus(200);

        $this->getJson('/api/products')->assertStatus(200)->assertJson(['success' => true]);
    }
}
