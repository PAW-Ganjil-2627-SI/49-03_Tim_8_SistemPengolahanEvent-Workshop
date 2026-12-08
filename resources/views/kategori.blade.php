{{-- View kategori.blade.php (khusus Admin): Form tambah/edit dan tabel daftar tipe tiket, harga, kuota, serta benefit. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori Tiket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <p>
        Login sebagai: <b>{{ Auth::user()->username ?? Auth::user()->name }}</b> ({{ Auth::user()->role }})
        | <a href="{{ route('tiket.index') }}">Kembali ke Pemesanan Tiket</a>
        <form method="POST" action="{{ route('logout') }}" class="form-inline">
            @csrf
            <button type="submit" class="btn-act btn-delete">Logout</button>
        </form>
    </p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <h1>{{ $editData ? 'Edit Kategori Tiket' : 'Kelola Kategori Tiket' }}</h1>
    <p>{{ $editData ? 'Ubah data tipe tiket, harga, kuota, dan benefit.' : 'Tambah atau kelola tipe tiket, harga, kuota, dan fasilitas benefit.' }}</p>

    <form method="POST" action="{{ $editData ? route('kategori.update', $editData->id) : route('kategori.store') }}">
        @csrf
        @if($editData)
            @method('PUT')
        @endif

        <label for="nama_kategori">Tipe / Nama Kategori:</label><br>
        <input type="text" id="nama_kategori" name="nama_kategori" required
            placeholder="Contoh: Early Bird / VIP / Regular"
            value="{{ old('nama_kategori', $editData->nama_kategori ?? '') }}">
        <br><br>

        <label for="harga">Harga Tiket (Rp):</label><br>
        <input type="number" id="harga" name="harga" min="0" required
            value="{{ old('harga', $editData->harga ?? 0) }}">
        <br><br>

        <label for="kuota">Kuota Tiket:</label><br>
        <input type="number" id="kuota" name="kuota" min="0" required
            value="{{ old('kuota', $editData->kuota ?? 0) }}">
        <br><br>

        <label for="benefit">Fasilitas Benefit:</label><br>
        <input type="text" id="benefit" name="benefit" required
            placeholder="Contoh: Akses Seminar, E-Sertifikat"
            value="{{ old('benefit', $editData->benefit ?? '') }}">
        <br><br>

        <button type="submit">{{ $editData ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
        @if($editData)
            <a href="{{ route('kategori.index') }}" class="btn-kembali">Batal Edit</a>
        @endif
    </form>

    <div class="tabel-container">
        <h3>Daftar Kategori Tiket</h3>
        <table>
            <thead>
                <tr>
                    <th>Tipe Tiket</th>
                    <th>Harga</th>
                    <th>Kuota</th>
                    <th>Fasilitas Benefit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $row)
                    <tr>
                        <td><strong>{{ $row->nama_kategori }}</strong></td>
                        <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                        <td>{{ $row->kuota }}</td>
                        <td>{{ $row->benefit }}</td>
                        <td>
                            <div class="aksi-group">
                                <a href="{{ route('kategori.index', ['edit' => $row->id]) }}" class="btn-act btn-edit">Edit</a>
                                <form action="{{ route('kategori.destroy', $row->id) }}" method="POST" class="form-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-act btn-delete"
                                        onclick="return confirm('Hapus kategori tiket ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">Belum ada kategori tiket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
