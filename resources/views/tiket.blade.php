{{-- View tiket.blade.php: Halaman utama setelah login.
     - Jika role Admin: kelola semua pesanan user (Edit/Hapus) & link ke Kelola Kategori Tiket.
     - Jika role User : form beli tiket (dari database) & daftar pesanan milik user sendiri. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket & Kelola Pemesanan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <p>
        Login sebagai: <b>{{ Auth::user()->username ?? Auth::user()->name }}</b> ({{ Auth::user()->role }})
        @if(Auth::user()->isAdmin())
            | <a href="{{ route('kategori.index') }}">Kelola Kategori Tiket</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="form-inline">
            @csrf
            <button type="submit" class="btn-act btn-delete">Logout</button>
        </form>
    </p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if(Auth::user()->isAdmin())
        {{-- ================= JALUR ADMIN ================= --}}
        <h1>{{ $editData ? 'Edit Pemesanan Tiket' : 'Panel Admin - Kelola Tiket & Pemesanan' }}</h1>
        <p>
            {{ $editData ? 'Ubah data pemesanan milik user di bawah ini.' : 'Admin mengelola kategori tiket (harga, kuota, benefit) dan memantau semua pemesanan user.' }}
        </p>

        @if(!$editData)
            <p>
                <a href="{{ route('kategori.index') }}" class="btn-act btn-bayar" style="padding: 8px 16px; text-decoration: none;">
                    + Kelola Kategori Tiket
                </a>
            </p>
        @else
            <form method="POST" action="{{ route('tiket.update', $editData->id) }}">
                @csrf
                @method('PUT')

                <fieldset>
                    <legend><b>Ubah Kategori Tiket</b></legend>
                    @php $selectedId = $editData->kategori_tiket_id ?? null; @endphp
                    @forelse ($kategoris as $k)
                        <p>
                            <input type="radio"
                                id="kategori_{{ $k->id }}"
                                name="kategori_tiket_id"
                                value="{{ $k->id }}"
                                required
                                {{ $selectedId == $k->id ? 'checked' : '' }}
                                {{ $k->kuota <= 0 && $selectedId != $k->id ? 'disabled' : '' }}>
                            <label for="kategori_{{ $k->id }}">
                                <strong>{{ $k->nama_kategori }} - Rp {{ number_format($k->harga, 0, ',', '.') }}</strong>
                                (Sisa Kuota: {{ $k->kuota }})<br>
                                <small>Fasilitas: {{ $k->benefit }}</small>
                            </label>
                        </p>
                    @empty
                        <p>Belum ada kategori tiket tersedia.</p>
                    @endforelse
                </fieldset>

                <label for="jumlah">Jumlah Tiket:</label><br>
                <input type="number" id="jumlah" name="jumlah_tiket" min="1" max="5" value="{{ $editData->jumlah_tiket ?? 1 }}">
                <br><br>

                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('tiket.index') }}" class="btn-kembali">Batal Edit</a>
            </form>
        @endif

        <div class="tabel-container">
            <h3>Daftar Semua Pemesanan User</h3>
            <table>
                <thead>
                    <tr>
                        <th>Pembeli</th>
                        <th>Tiket</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesanans as $row)
                        <tr>
                            <td>{{ $row->user->username ?? $row->user->name ?? 'User Lama' }}</td>
                            <td>{{ $row->kategori_tiket }}</td>
                            <td>{{ $row->jumlah_tiket }}</td>
                            <td>Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                            <td><strong>{{ $row->status_pembayaran }}</strong></td>
                            <td>
                                <div class="aksi-group">
                                    <a href="{{ route('tiket.index', ['edit' => $row->id]) }}" class="btn-act btn-edit">Edit</a>
                                    <form action="{{ route('tiket.destroy', $row->id) }}" method="POST" class="form-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-act btn-delete"
                                            onclick="return confirm('Hapus pesanan ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">Belum ada pemesanan dari user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @else
        {{-- ================= JALUR USER / PELANGGAN ================= --}}
        <h1>Pendaftaran Event Masterclass</h1>
        <p>Silakan pilih kategori tiket yang ingin kamu beli di bawah ini:</p>

        <form method="POST" action="{{ route('tiket.store') }}">
            @csrf

            <fieldset>
                <legend><b>Pilihan Kategori Tiket & Benefit</b></legend>
                @forelse ($kategoris as $k)
                    <p>
                        <input type="radio"
                            id="kategori_{{ $k->id }}"
                            name="kategori_tiket_id"
                            value="{{ $k->id }}"
                            required
                            {{ $k->kuota <= 0 ? 'disabled' : '' }}>
                        <label for="kategori_{{ $k->id }}">
                            <strong>{{ $k->nama_kategori }} - Rp {{ number_format($k->harga, 0, ',', '.') }}</strong>
                            (Sisa Kuota: {{ $k->kuota }})<br>
                            <small>Fasilitas: {{ $k->benefit }}</small>
                        </label>
                    </p>
                @empty
                    <p>Belum ada kategori tiket tersedia.</p>
                @endforelse
            </fieldset>

            <label for="jumlah">Jumlah Tiket:</label><br>
            <input type="number" id="jumlah" name="jumlah_tiket" min="1" max="5" value="1">
            <br><br>

            <button type="submit">Lanjut ke Pembayaran</button>
            <button type="reset">Reset Pilihan</button>
        </form>

        <div class="tabel-container">
            <h3>Daftar Pesanan Saya</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesanans as $row)
                        <tr>
                            <td>{{ $row->kategori_tiket }}</td>
                            <td>{{ $row->jumlah_tiket }}</td>
                            <td>Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                            <td><strong>{{ $row->status_pembayaran }}</strong></td>
                            <td>
                                @if ($row->status_pembayaran == 'Pending')
                                    <a href="{{ route('pembayaran.show', $row->id) }}" class="btn-act btn-bayar">Bayar</a>
                                @else
                                    <a href="{{ route('pembayaran.show', $row->id) }}" class="btn-act btn-edit">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;">Kamu belum memiliki pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</body>
</html>
