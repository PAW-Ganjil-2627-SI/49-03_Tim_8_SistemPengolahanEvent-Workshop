@extends('layouts.app')

@section('title', 'Beranda')
@section('heading', 'EventSpace.')
@section('description', 'Satu tempat untuk mengelola event, workshop, pembicara, tiket, dan peserta.')

@section('content')
    <section class="panel" style="margin-bottom: 28px;">
        <h2>Kelola Event Jadi Lebih Mudah</h2>
        <p>Mulai dari seminar kampus sampai workshop teknologi, semua informasi acara bisa dikelola dengan lebih teratur.</p>
        <a href="{{ route('speakers.index') }}" class="button">Lihat Pembicara</a>
    </section>

    <h2>Fitur yang Tersedia</h2>
    <div class="feature-list">
        <article class="panel">
            <h3>01. Pembicara</h3>
            <p>{{ $jumlahPembicara }} narasumber tersimpan di database.</p>
            <a href="{{ route('speakers.index') }}" class="button">Lihat Pembicara</a>
        </article>
        <article class="panel">
            <h3>02. Tiket</h3>
            <p>Di sini nanti bisa ditambahkan fitur untuk mengelola tiket event.</p>
        </article>
        <article class="panel">
            <h3>03. Peserta</h3>
            <p>Kelola data biodata peserta event dan workshop.</p>
            <a href="{{ route('peserta.index') }}" class="button">Lihat Peserta</a>
        </article>
    </div>
@endsection
