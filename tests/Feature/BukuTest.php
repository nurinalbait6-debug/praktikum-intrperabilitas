<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BukuTest extends TestCase
{
    use RefreshDatabase;

    private Category $kategori;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kategori = Category::create(['name' => 'Fiksi']);
    }

    private function loginDengan(array $abilities): void
    {
        Sanctum::actingAs(User::factory()->create(), $abilities);
    }

    private function loginPenuh(): void
    {
        $this->loginDengan(['buku:read', 'buku:write']);
    }

    private function dataBuku(array $override = []): array
    {
        return array_merge([
            'kode_buku' => 'BK-001',
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
            'stok' => 5,
            'category_id' => $this->kategori->id,
        ], $override);
    }

    private function buatBuku(array $override = []): Buku
    {
        return Buku::create($this->dataBuku($override));
    }

    // ---------- Autentikasi & otorisasi ----------

    public function test_semua_endpoint_buku_menolak_request_tanpa_token(): void
    {
        $this->getJson('/api/bukus')->assertStatus(401);
        $this->getJson('/api/bukus/BK-001')->assertStatus(401);
        $this->postJson('/api/bukus', $this->dataBuku())->assertStatus(401);
        $this->putJson('/api/bukus/BK-001', $this->dataBuku())->assertStatus(401);
        $this->deleteJson('/api/bukus/BK-001')->assertStatus(401);
    }

    public function test_token_read_only_boleh_membaca(): void
    {
        $this->buatBuku();
        $this->loginDengan(['buku:read']);

        $this->getJson('/api/bukus')->assertStatus(200);
        $this->getJson('/api/bukus/BK-001')->assertStatus(200);
    }

    public function test_token_read_only_ditolak_saat_menulis(): void
    {
        $this->buatBuku();
        $this->loginDengan(['buku:read']);

        $this->postJson('/api/bukus', $this->dataBuku(['kode_buku' => 'BK-002']))->assertStatus(403);
        $this->putJson('/api/bukus/BK-001', $this->dataBuku())->assertStatus(403);
        $this->deleteJson('/api/bukus/BK-001')->assertStatus(403);

        $this->assertDatabaseCount('bukus', 1);
        $this->assertDatabaseMissing('bukus', ['kode_buku' => 'BK-002']);
    }

    public function test_token_tanpa_ability_buku_ditolak_saat_membaca(): void
    {
        $this->loginDengan(['ability:lain']);

        $this->getJson('/api/bukus')->assertStatus(403);
    }

    // ---------- CRUD ----------

    public function test_index_menampilkan_daftar_buku_beserta_kategori(): void
    {
        $this->buatBuku();
        $this->loginPenuh();

        $this->getJson('/api/bukus')
            ->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.judul', 'Laskar Pelangi')
            ->assertJsonPath('data.0.category.name', 'Fiksi');
    }

    public function test_show_menampilkan_buku_berdasarkan_kode(): void
    {
        $this->buatBuku();
        $this->loginPenuh();

        $this->getJson('/api/bukus/BK-001')
            ->assertStatus(200)
            ->assertJsonPath('data.kode_buku', 'BK-001');
    }

    public function test_show_kode_tidak_ada_mengembalikan_404(): void
    {
        $this->loginPenuh();

        $this->getJson('/api/bukus/TIDAK-ADA')
            ->assertStatus(404)
            ->assertJsonPath('status', false);
    }

    public function test_store_berhasil_menambah_buku(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku())
            ->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.judul', 'Laskar Pelangi');

        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK-001', 'stok' => 5]);
    }

    public function test_update_berhasil_mengubah_buku(): void
    {
        $this->buatBuku();
        $this->loginPenuh();

        $this->putJson('/api/bukus/BK-001', $this->dataBuku(['judul' => 'Judul Baru', 'stok' => 9]))
            ->assertStatus(200)
            ->assertJsonPath('data.judul', 'Judul Baru');

        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK-001', 'judul' => 'Judul Baru', 'stok' => 9]);
    }

    public function test_update_kode_tidak_ada_mengembalikan_404(): void
    {
        $this->loginPenuh();

        $this->putJson('/api/bukus/TIDAK-ADA', $this->dataBuku())->assertStatus(404);
    }

    public function test_destroy_berhasil_menghapus_buku(): void
    {
        $this->buatBuku();
        $this->loginPenuh();

        $this->deleteJson('/api/bukus/BK-001')->assertStatus(200);

        $this->assertDatabaseMissing('bukus', ['kode_buku' => 'BK-001']);
    }

    public function test_destroy_kode_tidak_ada_mengembalikan_404(): void
    {
        $this->loginPenuh();

        $this->deleteJson('/api/bukus/TIDAK-ADA')->assertStatus(404);
    }

    // ---------- Validation ----------

    public function test_store_gagal_jika_judul_kosong(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku(['judul' => '']))
            ->assertStatus(400)
            ->assertJsonPath('status', false);

        $this->assertDatabaseCount('bukus', 0);
    }

    public function test_store_gagal_jika_kode_buku_kosong(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku(['kode_buku' => '']))->assertStatus(400);
    }

    public function test_store_gagal_jika_penulis_kosong(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku(['penulis' => '']))->assertStatus(400);
    }

    public function test_store_gagal_jika_kode_buku_sudah_dipakai(): void
    {
        $this->buatBuku();
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku())->assertStatus(400);

        $this->assertDatabaseCount('bukus', 1);
    }

    public function test_store_gagal_jika_tahun_terbit_bukan_angka(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku(['tahun_terbit' => 'dua ribu']))->assertStatus(400);
    }

    public function test_store_gagal_jika_stok_bukan_angka(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku(['stok' => 'banyak']))->assertStatus(400);
    }

    public function test_store_gagal_jika_kategori_tidak_ada(): void
    {
        $this->loginPenuh();

        $this->postJson('/api/bukus', $this->dataBuku(['category_id' => 9999]))->assertStatus(400);
    }

    public function test_update_gagal_jika_judul_kosong(): void
    {
        $this->buatBuku();
        $this->loginPenuh();

        $this->putJson('/api/bukus/BK-001', $this->dataBuku(['judul' => '']))->assertStatus(400);

        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK-001', 'judul' => 'Laskar Pelangi']);
    }
}