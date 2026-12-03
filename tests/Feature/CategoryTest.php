<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_kategori_menolak_request_tanpa_token(): void
    {
        $this->getJson('/api/categories')->assertStatus(401);
        $this->postJson('/api/categories', ['name' => 'Fiksi'])->assertStatus(401);
    }

    public function test_crud_kategori_dengan_token(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->postJson('/api/categories', ['name' => 'Fiksi'])
            ->assertStatus(201)
            ->assertJsonPath('data.name', 'Fiksi');

        $id = Category::first()->id;

        $this->getJson('/api/categories')->assertStatus(200)->assertJsonCount(1, 'data');
        $this->getJson("/api/categories/{$id}")->assertStatus(200)->assertJsonPath('data.name', 'Fiksi');

        $this->putJson("/api/categories/{$id}", ['name' => 'Sains'])->assertStatus(200);
        $this->assertDatabaseHas('categories', ['id' => $id, 'name' => 'Sains']);

        $this->deleteJson("/api/categories/{$id}")->assertStatus(200);
        $this->assertDatabaseMissing('categories', ['id' => $id]);
    }

    public function test_kategori_tidak_ditemukan_mengembalikan_404(): void
    {
        Sanctum::actingAs(User::factory()->create(), ['*']);

        $this->getJson('/api/categories/9999')->assertStatus(404);
    }
}