<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuController extends Controller
{
    public function index()
    {
        $data = Buku::with('kategori')->orderBy('kd_buku', 'asc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Daftar data buku',
            'data'    => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kd_buku'      => 'required|string|max:15|unique:buku,kd_buku',
            'judul_buku'   => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'kd_kategori'  => 'required|string|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data'    => $buku->load('kategori'),
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul_buku'   => 'sometimes|required|string|max:150',
            'tahun_terbit' => 'sometimes|required|integer|min:1900|max:' . date('Y'),
            'kd_kategori'  => 'sometimes|required|string|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $buku->update($validator->validated());

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil diperbarui',
            'data'    => $buku->fresh('kategori'),
        ], 200);
    }

    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status'  => false,
                'message' => 'Data buku tidak ditemukan',
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data buku berhasil dihapus',
        ], 200);
    }
}