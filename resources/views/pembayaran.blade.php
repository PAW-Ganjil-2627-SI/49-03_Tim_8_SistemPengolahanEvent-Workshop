{{-- View pembayaran.blade.php (khusus User): Pilih metode bayar (VA/QRIS), generate kode, lalu konfirmasi pembayaran agar status jadi Berhasil. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pembayaran</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Konfirmasi & Pembayaran</h1>
    <p>Silakan selesaikan pembayaran untuk tiket event kamu.</p>

    @if (session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($pemesanan)
        <div class="ringkasan-box">
            <h3>Rincian Pemesanan</h3>
            <p><strong>Kategori Tiket:</strong> {{ $pemesanan->kategori_tiket }}</p>
            <p><strong>Jumlah Tiket:</strong> {{ $pemesanan->jumlah_tiket }} tiket</p>
            <p><strong>Status Pembayaran:</strong> {{ $pemesanan->status_pembayaran }}</p>
            <p style="font-size: 18px; color: #4a90e2; margin-top: 10px;">
                <strong>Total Pembayaran:</strong> Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
            </p>
        </div>
    @endif

    @if ($pemesanan->status_pembayaran !== 'Berhasil')
        <form method="POST" action="{{ route('pembayaran.update', $pemesanan->id) }}">
            @csrf
            <fieldset>
                <legend><b>Pilihan Metode Pembayaran</b></legend>
                <p>
                    <input type="radio" id="VA" name="kategori_pembayaran" value="VA" required {{ $pemesanan->metode_pembayaran == 'VA' ? 'checked' : '' }}>
                    <label for="VA"><strong>Virtual Account Bank</strong></label>
                </p>
                <p>
                    <input type="radio" id="QRIS" name="kategori_pembayaran" value="QRIS" {{ $pemesanan->metode_pembayaran == 'QRIS' ? 'checked' : '' }}>
                    <label for="QRIS"><strong>QRIS</strong></label>
                </p>
            </fieldset>

            <button type="submit">{{ $pemesanan->metode_pembayaran ? 'Ganti / Generate Ulang' : 'Generate Pembayaran' }}</button>
            <a href="{{ route('tiket.index') }}" class="btn-kembali">Kembali ke Tiket</a>
        </form>
    @endif

    @if ($pemesanan->metode_pembayaran)
        <div class="hasil-pembayaran">
            @if ($pemesanan->metode_pembayaran == 'VA')
                <h3>Instruksi Pembayaran Virtual Account</h3>
                <p>Transfer sebesar <strong>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong> ke nomor VA berikut:</p>
                <div class="box-info">
                    <strong>{{ $pemesanan->nomor_va }}</strong>
                </div>
            @elseif ($pemesanan->metode_pembayaran == 'QRIS')
                <h3>Scan QRIS di bawah ini</h3>
                <p>Total Bayar: <strong>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong></p>
                <div class="qr-container">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=ContohQRIS" alt="QR Code Pembayaran">
                </div>
            @endif

            @if ($pemesanan->status_pembayaran !== 'Berhasil')
                <form method="POST" action="{{ route('pembayaran.konfirmasi', $pemesanan->id) }}" class="form-inline" style="width: 100%; margin-top: 10px;">
                    @csrf
                    <button type="submit" style="background-color: #2ecc71;">Konfirmasi Pembayaran</button>
                </form>
                <small style="display:block; margin-top: 8px; text-align:center;">*Klik tombol di atas setelah kamu melakukan transfer / scan QRIS.</small>
            @else
                <p style="color: green; text-align:center; margin-top: 10px;"><strong>Pembayaran sudah lunas dan terkonfirmasi!</strong></p>
                <a href="{{ route('tiket.index') }}" class="btn-kembali">Kembali ke Daftar Tiket</a>
            @endif
        </div>
    @endif
</body>
</html>
