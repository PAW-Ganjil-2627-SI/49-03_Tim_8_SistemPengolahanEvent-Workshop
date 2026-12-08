<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpeakerController extends Controller
{
    public function home(): View
    {
        $jumlahPembicara = Speaker::count();

        return view('home', compact('jumlahPembicara'));
    }

    public function index(): View
    {
        $speakers = Speaker::orderBy('id', 'desc')->get();

        return view('speakers.index', compact('speakers'));
    }

    public function create(): View
    {
        $speaker = new Speaker;

        return view('speakers.form', compact('speaker'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSpeaker($request);

        Speaker::create($data);

        return redirect()->route('speakers.index')
            ->with('success', 'Pembicara berhasil ditambahkan.');
    }

    public function edit(Speaker $speaker): View
    {
        return view('speakers.form', compact('speaker'));
    }

    public function update(Request $request, Speaker $speaker): RedirectResponse
    {
        $data = $this->validateSpeaker($request);

        $speaker->update($data);

        return redirect()->route('speakers.index')
            ->with('success', 'Data pembicara berhasil diperbarui.');
    }

    public function destroy(Speaker $speaker): RedirectResponse
    {
        $speaker->delete();

        return redirect()->route('speakers.index')
            ->with('success', 'Pembicara berhasil dihapus.');
    }

    private function validateSpeaker(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'keahlian' => 'required|string|max:255',
            'institusi' => 'required|string|max:255',
            'riwayat' => 'required|string|max:255',
            'portofolio' => 'required|url:http,https|max:500',
            'foto' => 'required|string|max:500',
        ]);

        $fotoAdalahGambarLokal = str_starts_with($data['foto'], 'images/')
            && ! str_contains($data['foto'], '..')
            && ! str_contains($data['foto'], '\\');
        $fotoAdalahUrlAman = filter_var($data['foto'], FILTER_VALIDATE_URL)
            && in_array(parse_url($data['foto'], PHP_URL_SCHEME), ['http', 'https'], true);

        if (! $fotoAdalahGambarLokal && ! $fotoAdalahUrlAman) {
            $request->validate([
                'foto' => 'required|url:http,https|max:500',
            ]);
        }

        return $data;
    }
}
