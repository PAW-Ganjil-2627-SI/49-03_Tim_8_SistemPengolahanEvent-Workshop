<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use Illuminate\Http\Request;

class KategoriTiketController extends Controller
{

    public function index(Request $request)
    {
        $kategoris = KategoriTiket::orderBy('id', 'asc')->get();
        $editData = null;

        if ($request->has('edit')) {
            $editData = KategoriTiket::find($request->query('edit'));
        }

        return view('kategori', compact('kategoris', 'editData'));
    }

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

    public function destroy($id)
    {
        KategoriTiket::destroy($id);

        return redirect()->route('kategori.index')->with('success', 'Kategori tiket berhasil dihapus.');
    }
}
