<?php

namespace App\Http\Controllers;

use App\Models\KategoriTiket;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{

    public function index(Request $request)
    {
        $user = Auth::user();
        $kategoris = KategoriTiket::orderBy('id', 'asc')->get();
        $editData = null;

        if ($user->isAdmin()) {

            $pemesanans = Pemesanan::with(['kategoriTiket', 'user'])
                ->orderBy('id', 'desc')
                ->get();

            if ($request->has('edit')) {
                $editData = Pemesanan::find($request->query('edit'));
            }
        } else {

            $pemesanans = Pemesanan::with('kategoriTiket')
                ->where('user_id', $user->id)
                ->orderBy('id', 'desc')
                ->get();
        }

        return view('tiket', compact('pemesanans', 'kategoris', 'editData'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('tiket.index')->with('error', 'Admin tidak dapat membeli tiket.');
        }

        $request->validate([
            'kategori_tiket_id' => 'required|exists:kategori_tikets,id',
            'jumlah_tiket' => 'required|integer|min:1',
        ]);

        $kategori = KategoriTiket::findOrFail($request->kategori_tiket_id);
        $jumlah = (int) $request->jumlah_tiket;

        if ($kategori->kuota < $jumlah) {
            return back()->with('error', 'Kuota tiket ' . $kategori->nama_kategori . ' tidak mencukupi (sisa: ' . $kategori->kuota . ').');
        }

        $totalHarga = $kategori->harga * $jumlah;

        $pemesanan = Pemesanan::create([
            'user_id' => Auth::id(),
            'kategori_tiket_id' => $kategori->id,
            'kategori_tiket' => $kategori->nama_kategori,
            'jumlah_tiket' => $jumlah,
            'total_harga' => $totalHarga,
            'status_pembayaran' => 'Pending',
        ]);

        $kategori->decrement('kuota', $jumlah);

        return redirect()->route('pembayaran.show', $pemesanan->id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_tiket_id' => 'required|exists:kategori_tikets,id',
            'jumlah_tiket' => 'required|integer|min:1',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);
        $kategoriBaru = KategoriTiket::findOrFail($request->kategori_tiket_id);
        $jumlahBaru = (int) $request->jumlah_tiket;

        if ($pemesanan->kategori_tiket_id) {
            KategoriTiket::where('id', $pemesanan->kategori_tiket_id)
                ->increment('kuota', $pemesanan->jumlah_tiket);
        }

        $kategoriBaru->refresh();
        if ($kategoriBaru->kuota < $jumlahBaru) {

            if ($pemesanan->kategori_tiket_id) {
                KategoriTiket::where('id', $pemesanan->kategori_tiket_id)
                    ->decrement('kuota', $pemesanan->jumlah_tiket);
            }
            return back()->with('error', 'Kuota tiket ' . $kategoriBaru->nama_kategori . ' tidak mencukupi (sisa: ' . $kategoriBaru->kuota . ').');
        }

        $totalHarga = $kategoriBaru->harga * $jumlahBaru;

        $pemesanan->update([
            'kategori_tiket_id' => $kategoriBaru->id,
            'kategori_tiket' => $kategoriBaru->nama_kategori,
            'jumlah_tiket' => $jumlahBaru,
            'total_harga' => $totalHarga,
        ]);

        $kategoriBaru->decrement('kuota', $jumlahBaru);

        return redirect()->route('tiket.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pemesanan = Pemesanan::find($id);
        if ($pemesanan) {
            if ($pemesanan->kategori_tiket_id) {
                KategoriTiket::where('id', $pemesanan->kategori_tiket_id)
                    ->increment('kuota', $pemesanan->jumlah_tiket);
            }
            $pemesanan->delete();
        }

        return redirect()->route('tiket.index')->with('success', 'Pemesanan berhasil dihapus.');
    }

    public function pembayaran($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        if ($pemesanan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        return view('pembayaran', compact('pemesanan'));
    }

    public function prosesPembayaran(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        if ($pemesanan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        if ($pemesanan->status_pembayaran === 'Berhasil') {
            return redirect()->route('pembayaran.show', $id)->with('show_result', true);
        }

        $request->validate([
            'kategori_pembayaran' => 'required|in:VA,QRIS',
        ]);

        $metode = $request->kategori_pembayaran;
        $nomorVa = ($metode === 'VA') ? '8808' . rand(1000000000, 9999999999) : '-';

        $pemesanan->update([
            'metode_pembayaran' => $metode,
            'nomor_va' => $nomorVa,
            'status_pembayaran' => 'Pending',
        ]);

        return redirect()->route('pembayaran.show', $id)->with('show_result', true);
    }

    public function konfirmasiPembayaran($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        if ($pemesanan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
        }

        if (!$pemesanan->metode_pembayaran) {
            return back()->with('error', 'Silakan pilih dan generate metode pembayaran terlebih dahulu.');
        }

        $pemesanan->update([
            'status_pembayaran' => 'Berhasil',
        ]);

        return redirect()->route('pembayaran.show', $id)
            ->with('show_result', true)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}
