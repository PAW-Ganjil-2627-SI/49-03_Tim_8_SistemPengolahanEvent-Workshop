<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{

    public function index()
    {
        return view('events.index');
    }

    public function acara()
    {
        return view('events.acara');
    }

    public function bisnis()
    {
        return view('events.bisnis');
    }

    public function tampil()
    {
        $events = Event::orderBy('id', 'desc')->get();
        return view('events.tampil', compact('events'));
    }

    public function store(Request $request)
    {
        $judul = $request->input('judul', $request->input('judul_event'));
        $deskripsi = $request->input('deskripsi', $request->input('deskripsi_event'));
        $kategori = $request->input('kategori', 'Teknologi');
        $silabus = $request->input('silabus');
        $durasi = $request->input('durasi', $request->input('durasi_sesi'));

        $request->merge([
            'judul_final' => $judul,
        ]);

        $request->validate([
            'judul_final' => 'required|string|max:255',
        ], [
            'judul_final.required' => 'Judul event wajib diisi.',
        ]);

        Event::create([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'kategori' => $kategori,
            'silabus' => $silabus,
            'durasi' => $durasi,
        ]);

        return redirect()->route('events.tampil')->with('status', 'sukses');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $judul = $request->input('judul', $request->input('judul_event'));
        $deskripsi = $request->input('deskripsi', $request->input('deskripsi_event'));
        $kategori = $request->input('kategori', 'Teknologi');
        $silabus = $request->input('silabus');
        $durasi = $request->input('durasi', $request->input('durasi_sesi'));

        $request->merge(['judul_final' => $judul]);
        $request->validate([
            'judul_final' => 'required|string|max:255',
        ], [
            'judul_final.required' => 'Judul event wajib diisi.',
        ]);

        $event->update([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'kategori' => $kategori,
            'silabus' => $silabus,
            'durasi' => $durasi,
        ]);

        return redirect()->route('events.tampil')->with('status', 'update');
    }

    public function destroy($id)
    {
        $event = Event::find($id);
        if ($event) {
            $event->delete();
            return redirect()->route('events.tampil')->with('status', 'hapus');
        }

        return redirect()->route('events.tampil')->with('error', 'Data tidak ditemukan.');
    }
}
