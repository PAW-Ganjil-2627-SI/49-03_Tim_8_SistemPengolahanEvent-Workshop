<?php
require_once __DIR__ . '/db.php';

$speakerCount = (int) getPdo()->query('SELECT COUNT(*) FROM speakers')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSpace - Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #172b50; --primary-soft: #263b70; --accent: #e69a46; --text: #26324a; --muted: #69758b; --border: #e4e8f1; }
        * { box-sizing: border-box; }
        body { background: linear-gradient(180deg, #f5f7fc 0%, #edf3ff 100%); font-family: 'Poppins', Arial, sans-serif; margin: 0; color: var(--text); }
        .header { background: linear-gradient(135deg, var(--primary) 0%, #1c3b6b 100%); color: white; padding: 30px 8%; }
        .header h1 { font-size: 32px; margin: 0 0 10px; }
        .header p { color: #d6deef; line-height: 1.8; margin: 0; }
        .menu { background: white; padding: 18px 8%; box-shadow: 0 2px 8px #00000008; display: flex; gap: 25px; flex-wrap: wrap; }
        .menu a { color: var(--primary-soft); text-decoration: none; font-size: 14px; font-weight: 600; }
        .menu a:hover { color: var(--accent); }
        .hero { background: #e8eefb; margin: 30px auto; padding: 35px; width: min(1000px, 84%); border-radius: 15px; }
        .hero h2 { color: var(--primary); font-size: 27px; }
        .hero p { line-height: 1.8; color: #56627a; }
        .button { background: var(--primary-soft); color: white; padding: 12px 20px; display: inline-block; text-decoration: none; border-radius: 6px; margin-top: 10px; font-size: 14px; }
        .button:hover { background: #405b9c; }
        .container { width: min(1100px, 84%); margin: 35px auto; }
        .container h2 { color: var(--primary); }
        .description { color: var(--muted); font-size: 14px; line-height: 1.8; }
        .cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin-top: 25px; }
        .card { background: white; padding: 22px; border-radius: 10px; border: 1px solid var(--border); }
        .card h3 { color: var(--primary-soft); }
        .card p { color: var(--muted); font-size: 14px; line-height: 1.8; }
        .footer { background: var(--primary); color: white; text-align: center; padding: 20px; margin-top: 50px; font-size: 13px; }
        @media (max-width: 700px) { .cards { grid-template-columns: 1fr; } .hero, .container { width: 88%; } .header h1 { font-size: 25px; } }
    </style>
</head>
<body>
    <header class="header">
        <h1>EventSpace.</h1>
        <p>Satu tempat untuk mengelola event, workshop, pembicara, tiket, dan peserta.</p>
    </header>
    <nav class="menu" aria-label="Navigasi utama">
        <a href="index.php">Home</a>
        <a href="page 2.php">Pembicara</a>
        <a href="controller/speaker-list.php">Kelola Narasumber</a>
    </nav>
    <main>
        <section class="hero">
            <h2>Kelola Event Jadi Lebih Mudah</h2>
            <p>Mulai dari seminar kampus sampai workshop teknologi, semua informasi acara bisa dikelola dengan lebih teratur. Temukan informasi pembicara dan kenali bidang keahliannya.</p>
            <a href="page 2.php" class="button">Lihat Pembicara</a>
        </section>
        <section class="container">
            <h2>Fitur yang Tersedia</h2>
            <p class="description">Beberapa bagian yang ada dalam sistem pengelolaan event.</p>
            <div class="cards">
                <article class="card">
                    <h3>01. Pembicara</h3>
                    <p><?= $speakerCount ?> narasumber tersimpan di database.</p>
                    <a href="page 2.php" class="button">Lihat Pembicara</a>
                </article>
                <article class="card">
                    <h3>02. Tiket</h3>
                    <p>Mengelola kategori tiket seperti Early Bird, Reguler, dan VIP beserta harganya.</p>
                </article>
                <article class="card">
                    <h3>03. Peserta</h3>
                    <p>Menyimpan informasi peserta yang mengikuti seminar atau workshop.</p>
                </article>
            </div>
        </section>
    </main>
    <footer class="footer"><p>EventSpace | Sistem Pengelolaan Event &amp; Workshop</p></footer>
</body>
</html>
