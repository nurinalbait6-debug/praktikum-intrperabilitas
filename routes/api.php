<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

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
    | BREAD untuk Buku (dengan token abilities)
    |--------------------------------------------------------------------
    */

    Route::middleware('abilities:buku:read')->group(function () {
        Route::get('/bukus', [BukuController::class, 'index']);
        Route::get('/bukus/{kode_buku}', [BukuController::class, 'show']);
    });

    Route::middleware('abilities:buku:write')->group(function () {
        Route::post('/bukus', [BukuController::class, 'store']);
        Route::put('/bukus/{kode_buku}', [BukuController::class, 'update']);
        Route::delete('/bukus/{kode_buku}', [BukuController::class, 'destroy']);
    });
});