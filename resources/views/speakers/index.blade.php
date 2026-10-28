@extends('layouts.app')

@section('title', 'Daftar Pembicara')
@section('heading', 'Daftar Pembicara')
@section('description', 'Kenali para pembicara yang mengisi kegiatan event dan workshop.')

@section('content')
    <div class="topbar">
        <h2>Semua Narasumber</h2>
        <a href="{{ route('speakers.create') }}" class="button">+ Tambah Pembicara</a>
    </div>

    @if ($speakers->isEmpty())
        <section class="panel">
            <p>Belum ada data pembicara.</p>
            <a href="{{ route('speakers.create') }}" class="button">Tambah Pembicara</a>
        </section>
    @else
        <section class="speaker-list" aria-label="Daftar pembicara">
            @foreach ($speakers as $speaker)
                @php
                    $fotoUrl = str_starts_with($speaker->foto, 'http')
                        ? $speaker->foto
                        : asset($speaker->foto);
                @endphp

                <article class="speaker">
                    <img src="{{ $fotoUrl }}" alt="Foto {{ $speaker->nama }}">
                    <div class="speaker-info">
                        <h3>{{ $speaker->nama }}</h3>
                        <p><b>Keahlian</b><br>{{ $speaker->keahlian }}</p>
                        <p><b>Institusi</b><br>{{ $speaker->institusi }}</p>
                        <p><b>Riwayat Institusi</b><br>{{ $speaker->riwayat }}</p>
                        <p><b>Portofolio</b><br>
                            <a class="portfolio" href="{{ $speaker->portofolio }}" target="_blank" rel="noopener noreferrer">
                                Lihat Portofolio
                            </a>
                        </p>

                        <div class="actions">
                            <a href="{{ route('speakers.edit', $speaker) }}" class="button button-light">Edit</a>
                            <form action="{{ route('speakers.destroy', $speaker) }}" method="POST"
                                onsubmit="return confirm('Hapus data pembicara ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endsection
