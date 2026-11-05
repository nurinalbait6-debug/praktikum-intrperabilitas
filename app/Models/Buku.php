<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = ['kode_buku','judul', 'penulis', 'tahun_terbit', 'stok', 'category_id'];

    public function category()
{
    return $this->belongsTo(Category::class);
}
}
