<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $peserta = Peserta::all();

        return view('peserta.index', compact('peserta'));
    }

    public function create()
    {
        return view('peserta.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'ttl' => 'required|string|max:255',
            'asal' => 'required|string|max:255',
            'nomor' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'gender' => 'required|string|max:30',
        ]);

        Peserta::create($data);

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        return view('peserta.show', compact('peserta'));
    }

    public function edit(string $id)
    {
        $peserta = Peserta::findOrFail($id);

        return view('peserta.edit', compact('peserta'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'ttl' => 'required|string|max:255',
            'asal' => 'required|string|max:255',
            'nomor' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'gender' => 'required|string|max:30',
        ]);

        $peserta = Peserta::findOrFail($id);
        $peserta->update($data);

        return redirect()->route('peserta.show', $id)
            ->with('success', 'Data peserta berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus.');
    }
}
