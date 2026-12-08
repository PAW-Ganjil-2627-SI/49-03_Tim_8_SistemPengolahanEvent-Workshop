<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KategoriTiket;
use Illuminate\Http\Request;

/**
 * Controller API KategoriTiketApiController:
 * Menyediakan endpoint RESTful API (format JSON) untuk data kategori tiket.
 */
class KategoriTiketApiController extends Controller
{
    // GET /api/kategori-tiket -> ambil semua kategori tiket
    public function index()
    {
        $data = KategoriTiket::orderBy('id', 'asc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    // GET /api/kategori-tiket/{id} -> ambil 1 kategori tiket berdasarkan ID
    public function show($id)
    {
        $kategori = KategoriTiket::find($id);
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tiket tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kategori,
        ]);
    }

    // POST /api/kategori-tiket -> tambah kategori tiket baru via API
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:0',
            'benefit' => 'required|string',
        ]);

        $kategori = KategoriTiket::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori tiket berhasil ditambahkan.',
            'data' => $kategori,
        ], 201);
    }

    // PUT /api/kategori-tiket/{id} -> ubah kategori tiket via API
    public function update(Request $request, $id)
    {
        $kategori = KategoriTiket::find($id);
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tiket tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:0',
            'benefit' => 'required|string',
        ]);

        $kategori->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori tiket berhasil diperbarui.',
            'data' => $kategori,
        ]);
    }

    // DELETE /api/kategori-tiket/{id} -> hapus kategori tiket via API
    public function destroy($id)
    {
        $kategori = KategoriTiket::find($id);
        if (!$kategori) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tiket tidak ditemukan.',
            ], 404);
        }

        $kategori->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori tiket berhasil dihapus.',
        ]);
    }
}
