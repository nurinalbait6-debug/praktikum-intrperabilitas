<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_user_menggunakan_trait_has_api_tokens(): void
    {
        $this->assertContains(HasApiTokens::class, class_uses_recursive(User::class));
    }

    public function test_password_otomatis_di_hash(): void
    {
        $user = new User(['name' => 'Tes', 'email' => 'tes@example.com', 'password' => 'rahasia123']);

        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_password_disembunyikan_dari_output_json(): void
    {
        $user = new User(['name' => 'Tes', 'email' => 'tes@example.com', 'password' => 'rahasia123']);

        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_atribut_yang_boleh_diisi_massal(): void
    {
        $this->assertEqualsCanonicalizing(['name', 'email', 'password'], (new User)->getFillable());
    }
}