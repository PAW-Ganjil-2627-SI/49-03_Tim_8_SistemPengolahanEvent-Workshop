<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Event - Master Event</title>
  <link rel="stylesheet" href="{{ asset('css/Warna Event.css') }}">
</head>
<body>
  <header><h1>Edit Event</h1></header>
  <nav style="display:flex; flex-wrap:wrap; gap:16px; align-items:center; justify-content:center;">
    <a href="{{ route('home') }}">Master Event</a>
    <a href="{{ route('events.tampil') }}">Data Event</a>
    <a href="{{ route('speakers.home') }}">Pembicara</a>
    <a href="{{ route('peserta.index') }}">Data Peserta</a>
  </nav>

  <section id="form-tugas">
    <h2>Perbarui Data Event</h2>

    @if ($errors->any())
      <p style="color: red; font-weight: bold;">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('events.update', $event->id) }}" method="POST">
      @csrf
      @method('PUT')

      <label for="judulInput">Judul Event</label>
      <input type="text" id="judulInput" name="judul_event" value="{{ old('judul_event', $event->judul) }}" required>

      <label for="deskripsiInput">Deskripsi Event</label>
      <input type="text" id="deskripsiInput" name="deskripsi_event" value="{{ old('deskripsi_event', $event->deskripsi) }}">

      <label for="kategoriInput">Kategori</label>
      <select id="kategoriInput" name="kategori">
        <option value="Teknologi" {{ old('kategori', $event->kategori) === 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
        <option value="Bisnis" {{ old('kategori', $event->kategori) === 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
      </select>

      <label for="silabusInput">Silabus</label>
      <input type="text" id="silabusInput" name="silabus" value="{{ old('silabus', $event->silabus) }}">

      <label for="durasiInput">Durasi Sesi</label>
      <input type="text" id="durasiInput" name="durasi_sesi" value="{{ old('durasi_sesi', $event->durasi) }}">

      <button type="submit">Simpan Perubahan</button>
    </form>
  </section>

  <a href="{{ route('events.tampil') }}">
    <button type="button">Kembali ke Data Event</button>
  </a>
</body>
</html>
