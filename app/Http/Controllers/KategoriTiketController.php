<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use Illuminate\Http\Request;

/**
 * Controller KategoriTiketController (khusus Admin):
 * Mengatur CRUD data kategori tiket (tipe tiket, harga, kuota, dan benefit).
 */
class KategoriTiketController extends Controller
{
    // Menampilkan halaman kelola kategori + daftar semua kategori (serta form edit jika ada ?edit=id)
    public function index(Request $request)
    {
        $kategoris = KategoriTiket::orderBy('id', 'asc')->get();
        $editData = null;

        if ($request->has('edit')) {
            $editData = KategoriTiket::find($request->query('edit'));
        }

        return view('kategori', compact('kategoris', 'editData'));
    }

    // Menyimpan kategori tiket baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:0',
            'benefit' => 'required|string',
        ]);

        KategoriTiket::create($validated);

        return redirect()->route('kategori.index')->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    // Memperbarui data kategori tiket (nama, harga, kuota, benefit) berdasarkan ID
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:0',
            'benefit' => 'required|string',
        ]);

        $kategori = KategoriTiket::findOrFail($id);
        $kategori->update($validated);

        return redirect()->route('kategori.index')->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    // Menghapus kategori tiket berdasarkan ID
    public function destroy($id)
    {
        KategoriTiket::destroy($id);

        return redirect()->route('kategori.index')->with('success', 'Kategori tiket berhasil dihapus.');
    }
}
