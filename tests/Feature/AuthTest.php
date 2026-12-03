<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function payloadRegister(array $override = []): array
    {
        return array_merge([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ], $override);
    }

    private function buatUser(): User
    {
        return User::factory()->create([
            'email' => 'demo@example.com',
            'password' => 'Password123!',
        ]);
    }

    // ---------- Register ----------

    public function test_register_berhasil(): void
    {
        $this->postJson('/api/register', $this->payloadRegister())
            ->assertStatus(201)
            ->assertJsonPath('user.email', 'demo@example.com')
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseHas('users', ['email' => 'demo@example.com']);
    }

    public function test_register_gagal_jika_email_tidak_valid(): void
    {
        $this->postJson('/api/register', $this->payloadRegister(['email' => 'bukan-email']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_register_gagal_jika_konfirmasi_password_tidak_sama(): void
    {
        $this->postJson('/api/register', $this->payloadRegister(['password_confirmation' => 'beda']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_register_gagal_jika_password_kurang_dari_8_karakter(): void
    {
        $this->postJson('/api/register', $this->payloadRegister([
            'password' => 'abc123',
            'password_confirmation' => 'abc123',
        ]))->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    public function test_register_gagal_jika_email_sudah_terdaftar(): void
    {
        $this->buatUser();

        $this->postJson('/api/register', $this->payloadRegister())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    // ---------- Login ----------

    public function test_login_berhasil_mengembalikan_token_dengan_abilities_penuh(): void
    {
        $this->buatUser();

        $this->postJson('/api/login', ['email' => 'demo@example.com', 'password' => 'Password123!'])
            ->assertStatus(200)
            ->assertJsonStructure(['token', 'abilities'])
            ->assertJsonPath('abilities', ['buku:read', 'buku:write']);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_login_type_read_hanya_mendapat_ability_baca(): void
    {
        $user = $this->buatUser();

        $this->postJson('/api/login', [
            'email' => 'demo@example.com',
            'password' => 'Password123!',
            'type' => 'read',
        ])->assertStatus(200)->assertJsonPath('abilities', ['buku:read']);

        $this->assertSame(['buku:read'], $user->tokens()->first()->abilities);
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $this->buatUser();

        $this->postJson('/api/login', ['email' => 'demo@example.com', 'password' => 'salahbanget'])
            ->assertStatus(422)
            ->assertJsonMissingPath('token');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_gagal_jika_email_tidak_terdaftar(): void
    {
        $this->postJson('/api/login', ['email' => 'tidakada@example.com', 'password' => 'Password123!'])
            ->assertStatus(422);
    }

    public function test_login_gagal_jika_type_tidak_dikenal(): void
    {
        $this->buatUser();

        $this->postJson('/api/login', [
            'email' => 'demo@example.com',
            'password' => 'Password123!',
            'type' => 'admin',
        ])->assertStatus(422)->assertJsonValidationErrors(['type']);
    }

    public function test_login_dua_kali_menghasilkan_dua_token_berbeda(): void
    {
        $this->buatUser();
        $kredensial = ['email' => 'demo@example.com', 'password' => 'Password123!'];

        $a = $this->postJson('/api/login', $kredensial)->json('token');
        $b = $this->postJson('/api/login', $kredensial)->json('token');

        $this->assertNotSame($a, $b);
        $this->assertDatabaseCount('personal_access_tokens', 2);
    }

    // ---------- Protected endpoint ----------

    public function test_me_tanpa_token_ditolak(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }

    public function test_me_dengan_token_valid_mengembalikan_data_user(): void
    {
        $this->buatUser();
        $token = $this->postJson('/api/login', ['email' => 'demo@example.com', 'password' => 'Password123!'])
            ->json('token');

        $this->withToken($token)->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('email', 'demo@example.com');
    }

    // ---------- Logout ----------

    public function test_logout_mencabut_token_yang_dipakai(): void
    {
        $this->buatUser();
        $token = $this->postJson('/api/login', ['email' => 'demo@example.com', 'password' => 'Password123!'])
            ->json('token');

        $this->withToken($token)->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Logged out');

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Reset cache guard, lalu pastikan token yang sama sekarang ditolak.
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertStatus(401);
    }

    public function test_logout_satu_token_tidak_mematikan_token_lain(): void
    {
        $user = $this->buatUser();
        $tokenA = $user->createToken('a')->plainTextToken;
        $user->createToken('b');

        $this->withToken($tokenA)->postJson('/api/logout')->assertStatus(200);

        $this->assertSame(1, $user->tokens()->count());
    }

    public function test_logout_all_menghapus_semua_token_milik_user_saja(): void
    {
        $userA = $this->buatUser();
        $userB = User::factory()->create();

        $tokenA = $userA->createToken('hp')->plainTextToken;
        $userA->createToken('laptop');
        $userB->createToken('punya-b');

        $this->withToken($tokenA)->postJson('/api/logout-all')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Semua token dihapus');

        $this->assertSame(0, $userA->tokens()->count());
        $this->assertSame(1, $userB->tokens()->count());
    }

    public function test_logout_all_tanpa_token_ditolak(): void
    {
        $this->postJson('/api/logout-all')->assertStatus(401);
    }
}