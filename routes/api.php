<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Buku;
use App\Models\Category;

/*
|--------------------------------------------------------------------
| BREAD untuk Category
|--------------------------------------------------------------------
*/

Route::get('/categories', function () {
    $categories = Category::all();
    return response()->json([
        'message' => 'Daftar semua kategori',
        'data'    => $categories,
    ]);
});

Route::get('/categories/{id}', function ($id) {
    $category = Category::findOrFail($id);
    return response()->json([
        'message' => 'Detail kategori',
        'data'    => $category,
    ]);
});

Route::post('/categories', function () {
    $category = Category::create([
        'name' => request()->input('name'),
    ]);
    return response()->json([
        'message' => 'Kategori berhasil ditambahkan',
        'data'    => $category,
    ], 201);
});

Route::put('/categories/{id}', function ($id) {
    $category = Category::findOrFail($id);
    $category->update([
        'name' => request()->input('name'),
    ]);
    return response()->json([
        'message' => 'Kategori berhasil diupdate',
        'data'    => $category,
    ]);
});

Route::patch('/categories/{id}', function ($id) {
    $category = Category::findOrFail($id);
    $category->update([
        'name' => request()->input('name'),
    ]);
    return response()->json([
        'message' => 'Kategori berhasil diupdate',
        'data'    => $category,
    ]);
});

Route::delete('/categories/{id}', function ($id) {
    $category = Category::findOrFail($id);
    $category->delete();
    return response()->json([
        'message' => 'Kategori berhasil dihapus',
    ]);
});

/*
|--------------------------------------------------------------------
| BREAD untuk Buku
|--------------------------------------------------------------------
*/

Route::get('/bukus', function () {
    $bukus = Buku::with('category')->get();
    return response()->json([
        'message' => 'Daftar semua buku',
        'data'    => $bukus,
    ]);
});

Route::get('/bukus/{id}', function ($id) {
    $buku = Buku::with('category')->findOrFail($id);
    return response()->json([
        'message' => 'Detail buku',
        'data'    => $buku,
    ]);
});

Route::post('/bukus', function () {
    $buku = Buku::create([
        'judul'        => request()->input('judul'),
        'penulis'      => request()->input('penulis'),
        'tahun_terbit' => request()->input('tahun_terbit'),
        'stok'         => request()->input('stok'),
        'category_id'  => request()->input('category_id'),
    ]);
    return response()->json([
        'message' => 'Buku berhasil ditambahkan',
        'data'    => $buku,
    ], 201);
});

Route::put('/bukus/{id}', function ($id) {
    $buku = Buku::findOrFail($id);
    $buku->update([
        'judul'        => request()->input('judul'),
        'penulis'      => request()->input('penulis'),
        'tahun_terbit' => request()->input('tahun_terbit'),
        'stok'         => request()->input('stok'),
        'category_id'  => request()->input('category_id'),
    ]);
    return response()->json([
        'message' => 'Buku berhasil diupdate',
        'data'    => $buku,
    ]);
});

Route::patch('/bukus/{id}', function ($id) {
    $buku = Buku::findOrFail($id);
    $buku->update([
        'judul'        => request()->input('judul'),
        'penulis'      => request()->input('penulis'),
        'tahun_terbit' => request()->input('tahun_terbit'),
        'stok'         => request()->input('stok'),
        'category_id'  => request()->input('category_id'),
    ]);
    return response()->json([
        'message' => 'Buku berhasil diupdate',
        'data'    => $buku,
    ]);
});

Route::delete('/bukus/{id}', function ($id) {
    $buku = Buku::findOrFail($id);
    $buku->delete();
    return response()->json([
        'message' => 'Buku berhasil dihapus',
    ]);
});