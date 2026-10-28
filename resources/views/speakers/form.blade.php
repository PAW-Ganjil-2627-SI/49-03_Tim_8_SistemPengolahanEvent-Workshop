@extends('layouts.app')

@section('title', $speaker->exists ? 'Edit Pembicara' : 'Tambah Pembicara')
@section('heading', $speaker->exists ? 'Edit Pembicara' : 'Tambah Pembicara')
@section('description', 'Isi informasi pembicara dengan lengkap.')

@section('content')
    <section class="panel">
        <h2>Form Pembicara</h2>

        @if ($errors->any())
            <div class="error" role="alert">
                <p>Periksa lagi data yang kamu masukkan:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $speaker->exists ? route('speakers.update', $speaker) : route('speakers.store') }}"
            method="POST">
            @csrf
            @if ($speaker->exists)
                @method('PUT')
            @endif

            <div class="field">
                <label for="nama">Nama</label>
                <input id="nama" name="nama" value="{{ old('nama', $speaker->nama) }}" required>
            </div>

            <div class="field">
                <label for="keahlian">Keahlian</label>
                <input id="keahlian" name="keahlian" value="{{ old('keahlian', $speaker->keahlian) }}" required>
            </div>

            <div class="field">
                <label for="institusi">Institusi</label>
                <input id="institusi" name="institusi" value="{{ old('institusi', $speaker->institusi) }}" required>
            </div>

            <div class="field">
                <label for="riwayat">Riwayat Institusi</label>
                <input id="riwayat" name="riwayat" value="{{ old('riwayat', $speaker->riwayat) }}" required>
            </div>

            <div class="field">
                <label for="portofolio">Link Portofolio</label>
                <input id="portofolio" name="portofolio" type="url"
                    value="{{ old('portofolio', $speaker->portofolio) }}" placeholder="https://example.com" required>
            </div>

            <div class="field">
                <label for="foto">URL Foto atau path gambar di folder public</label>
                <input id="foto" name="foto" value="{{ old('foto', $speaker->foto) }}"
                    placeholder="https://example.com/foto.jpg atau images/foto.jpg" required>
            </div>

            <div class="actions">
                <button type="submit" class="button">{{ $speaker->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a href="{{ route('speakers.index') }}" class="button button-light">Kembali</a>
            </div>
        </form>
    </section>
@endsection
