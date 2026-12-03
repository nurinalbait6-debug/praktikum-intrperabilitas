<?php

namespace Tests\Unit;

use App\Http\Controllers\Api\BukuController;
use Illuminate\Http\JsonResponse;
use ReflectionMethod;
use Tests\TestCase;

class BukuControllerTest extends TestCase
{
    private function panggilRes(bool $status, string $pesan, mixed $data, int $kode): JsonResponse
    {
        $method = new ReflectionMethod(BukuController::class, 'res');

        return $method->invoke(new BukuController, $status, $pesan, $data, $kode);
    }

    public function test_format_respons_sukses(): void
    {
        $respons = $this->panggilRes(true, 'Berhasil', ['id' => 1], 201);

        $this->assertSame(201, $respons->getStatusCode());
        $this->assertSame(
            ['status' => true, 'message' => 'Berhasil', 'data' => ['id' => 1]],
            $respons->getData(true)
        );
    }

    public function test_format_respons_gagal(): void
    {
        $respons = $this->panggilRes(false, 'Data buku tidak ditemukan', null, 404);

        $this->assertSame(404, $respons->getStatusCode());
        $this->assertSame(
            ['status' => false, 'message' => 'Data buku tidak ditemukan', 'data' => null],
            $respons->getData(true)
        );
    }
}