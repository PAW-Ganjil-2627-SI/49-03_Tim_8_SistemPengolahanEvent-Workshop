<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - EventSpace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #172b50;
            --primary-soft: #263b70;
            --accent: #e69a46;
            --text: #26324a;
            --muted: #69758b;
            --border: #e4e8f1;
            --shadow: 0 12px 35px rgba(23, 43, 80, 0.08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: var(--text);
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(180deg, #f5f7fc 0%, #edf3ff 100%);
        }
        a { text-decoration: none; }
        .header {
            padding: 36px 8% 24px;
            color: white;
            background: linear-gradient(135deg, var(--primary), #1c3b6b);
        }
        .header h1 { margin: 0 0 8px; font-size: clamp(2rem, 3vw, 2.8rem); }
        .header p { margin: 0; color: #dfe9ff; }
        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 26px;
            padding: 18px 8%;
            background: white;
            border-bottom: 1px solid rgba(23, 43, 80, .06);
        }
        .menu a { color: var(--primary-soft); font-size: .92rem; font-weight: 600; }
        .menu a:hover, .portfolio:hover { color: var(--accent); }
        .menu-button {
            padding: 0;
            border: 0;
            color: var(--primary-soft);
            background: transparent;
            font: inherit;
            font-size: .92rem;
            font-weight: 600;
            cursor: pointer;
        }
        .menu-button:hover { color: var(--accent); }
        .container { width: min(1100px, 90%); margin: 40px auto 60px; }
        .button {
            display: inline-block;
            padding: 12px 18px;
            border: 0;
            border-radius: 9px;
            color: white;
            background: var(--primary-soft);
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }
        .button:hover { background: #38589d; }
        .button-light { color: var(--primary); background: #eef3ff; }
        .button-danger { color: #b42318; background: #ffe9e8; }
        .panel, .speaker {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
        }
        .panel { padding: 24px; }
        .speaker-list, .feature-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }
        .speaker { overflow: hidden; }
        .speaker img { display: block; width: 100%; height: 220px; object-fit: cover; background: #e8eefb; }
        .speaker-info { padding: 18px; }
        .speaker h3 { margin: 0 0 12px; color: var(--primary); }
        .speaker p { color: var(--muted); font-size: .88rem; line-height: 1.7; overflow-wrap: anywhere; }
        .speaker b { color: #334767; }
        .portfolio { color: #2a5bbf; font-weight: 600; }
        .topbar, .actions { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; }
        .topbar { justify-content: space-between; margin-bottom: 20px; }
        .field { display: grid; gap: 8px; margin-bottom: 16px; }
        label { color: var(--primary-soft); font-weight: 600; }
        input { width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font: inherit; }
        .alert { padding: 14px; border-radius: 8px; background: #e8f7ed; color: #176b35; }
        .error { color: #b42318; font-size: .88rem; }
        .footer { margin-top: 50px; padding: 22px 18px; color: #eef3ff; background: var(--primary); text-align: center; font-size: .84rem; }
        @media (max-width: 600px) {
            .container { width: 92%; }
            .speaker img { height: 260px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>@yield('heading', 'EventSpace')</h1>
        <p>@yield('description', 'Sistem pengelolaan event dan workshop.')</p>
    </header>

    <nav class="menu" aria-label="Navigasi utama">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('peserta.index') }}">Data Peserta</a>
        @if (auth()->user()?->is_admin || auth()->user()?->role === 'admin')
            <a href="{{ route('speakers.index') }}">Daftar Pembicara</a>
            <a href="{{ route('speakers.create') }}">Tambah Pembicara</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-button">Keluar</button>
            </form>
        @elseif (auth()->check())
            <a href="{{ route('admin.login') }}">Login Admin</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-button">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login Peserta</a>
            <a href="{{ route('admin.login') }}">Login Admin</a>
        @endif
    </nav>

    <main class="container">
        @if (session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>EventSpace | Sistem Pengelolaan Event &amp; Workshop</p>
    </footer>
</body>
</html>
