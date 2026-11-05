<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    private function res($status, $message, $data, $code)
    {
        return response()->json([
            'status' => $status, 'message' => $message, 'data' => $data,
        ], $code);
    }

    public function index()
    {
        try {
            return $this->res(true, 'Data buku berhasil diambil', Buku::with('category')->get(), 200);
        } catch (\Throwable $e) {
            return $this->res(false, 'Kesalahan server', null, 500);
        }
    }

    public function show($kode_buku)
    {
        try {
            $buku = Buku::with('category')->where('kode_buku', $kode_buku)->first();
            if (!$buku) return $this->res(false, 'Data buku tidak ditemukan', null, 404);
            return $this->res(true, 'Data buku ditemukan', $buku, 200);
        } catch (\Throwable $e) {
            return $this->res(false, 'Kesalahan server', null, 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $v = Validator::make($request->all(), [
                'kode_buku'    => 'required|unique:bukus,kode_buku',
                'judul'        => 'required',
                'penulis'      => 'required',
                'tahun_terbit' => 'nullable|integer',
                'stok'         => 'nullable|integer',
                'category_id'  => 'nullable|exists:categories,id',
            ]);
            if ($v->fails()) return $this->res(false, $v->errors()->first(), null, 400);

            $buku = Buku::create($request->only([
                'kode_buku', 'judul', 'penulis', 'tahun_terbit', 'stok', 'category_id',
            ]));
            return $this->res(true, 'Data buku berhasil ditambahkan', $buku, 201);
        } catch (\Throwable $e) {
            return $this->res(false, 'Kesalahan server', null, 500);
        }
    }

    public function update(Request $request, $kode_buku)
    {
        try {
            $buku = Buku::where('kode_buku', $kode_buku)->first();
            if (!$buku) return $this->res(false, 'Data buku tidak ditemukan', null, 404);

            $v = Validator::make($request->all(), [
                'judul'        => 'required',
                'penulis'      => 'required',
                'tahun_terbit' => 'nullable|integer',
                'stok'         => 'nullable|integer',
                'category_id'  => 'nullable|exists:categories,id',
            ]);
            if ($v->fails()) return $this->res(false, $v->errors()->first(), null, 400);

            $buku->update($request->only(['judul', 'penulis', 'tahun_terbit', 'stok', 'category_id']));
            return $this->res(true, 'Data buku berhasil diubah', $buku, 200);
        } catch (\Throwable $e) {
            return $this->res(false, 'Kesalahan server', null, 500);
        }
    }

    public function destroy($kode_buku)
    {
        try {
            $buku = Buku::where('kode_buku', $kode_buku)->first();
            if (!$buku) return $this->res(false, 'Data buku tidak ditemukan', null, 404);
            $buku->delete();
            return $this->res(true, 'Data buku berhasil dihapus', null, 200);
        } catch (\Throwable $e) {
            return $this->res(false, 'Kesalahan server', null, 500);
        }
    }
}