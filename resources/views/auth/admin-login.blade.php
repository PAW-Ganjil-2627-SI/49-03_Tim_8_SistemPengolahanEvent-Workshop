@extends('layouts.app')

@section('title', 'Login Admin')
@section('heading', 'Login Admin')
@section('description', 'Masuk dengan akun admin untuk mengelola data pembicara.')

@section('content')
    <section class="panel" style="max-width: 520px; margin: 0 auto;">
        <h2>Masuk sebagai Admin</h2>

        @if ($errors->any())
            <div class="error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                    autocomplete="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password"
                    autocomplete="current-password" required>
            </div>

            <button type="submit" class="button">Masuk</button>
        </form>
    </section>
@endsection
