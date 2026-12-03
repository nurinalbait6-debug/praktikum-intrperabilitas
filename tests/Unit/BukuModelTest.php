<?php

namespace Tests\Unit;

use App\Models\Buku;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class BukuModelTest extends TestCase
{
    public function test_atribut_buku_yang_boleh_diisi_massal(): void
    {
        $this->assertEqualsCanonicalizing(
            ['kode_buku', 'judul', 'penulis', 'tahun_terbit', 'stok', 'category_id'],
            (new Buku)->getFillable()
        );
    }

    public function test_buku_berelasi_belongs_to_category(): void
    {
        $relasi = (new Buku)->category();

        $this->assertInstanceOf(BelongsTo::class, $relasi);
        $this->assertInstanceOf(Category::class, $relasi->getRelated());
    }

    public function test_atribut_category_yang_boleh_diisi_massal(): void
    {
        $this->assertSame(['name'], (new Category)->getFillable());
    }
}