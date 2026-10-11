<?php
require_once __DIR__ . '/db.php';

$speakers = getPdo()->query('SELECT * FROM speakers ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSpace - Pembicara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #172b50; --primary-soft: #263b70; --accent: #e69a46; --card: #fff; --text: #26324a; --muted: #69758b; --border: #e4e8f1; --shadow: 0 12px 35px rgba(23, 43, 80, 0.08); }
        * { box-sizing: border-box; }
        body { margin: 0; background: linear-gradient(180deg, #f5f7fc 0%, #edf3ff 100%); font-family: 'Poppins', Arial, sans-serif; color: var(--text); }
        a { text-decoration: none; }
        .header { background: linear-gradient(135deg, var(--primary) 0%, #1c3b6b 100%); color: white; padding: 42px 8% 30px; }
        .header h1 { margin: 0 0 8px; font-size: clamp(2rem, 3vw, 2.8rem); }
        .header p { margin: 0; color: #dfe9ff; }
        .menu { background: rgba(255,255,255,.96); border-bottom: 1px solid rgba(23,43,80,.06); padding: 18px 8%; display: flex; gap: 26px; flex-wrap: wrap; }
        .menu a { color: var(--primary-soft); font-size: .92rem; font-weight: 600; }
        .menu a:hover { color: var(--accent); }
        .container { width: min(1100px, 86%); margin: 40px auto 0; padding-bottom: 30px; }
        .container h2 { margin: 0 0 10px; color: var(--primary); font-size: clamp(1.7rem, 2vw, 2.2rem); }
        .intro { margin: 0 0 28px; color: var(--muted); font-size: .96rem; line-height: 1.8; max-width: 740px; }
        .speaker-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 24px; margin-bottom: 28px; }
        .speaker { background: var(--card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; box-shadow: var(--shadow); }
        .speaker img { width: 100%; height: 240px; object-fit: cover; display: block; background: #e8eefb; }
        .speaker-info { padding: 22px 20px 18px; }
        .speaker h3 { margin: 0 0 16px; color: var(--primary); font-size: 1.2rem; }
        .speaker p { margin: 0 0 14px; color: var(--muted); font-size: .83rem; line-height: 1.7; overflow-wrap: anywhere; }
        .speaker b { color: #334767; font-size: .8rem; }
        .portfolio { color: #2a5bbf; font-weight: 600; }
        .portfolio:hover { color: var(--accent); }
        .button { display: inline-block; margin-top: 8px; padding: 12px 20px; border-radius: 8px; background: var(--primary-soft); color: white; font-size: .9rem; font-weight: 600; }
        .button:hover { background: #38589d; }
        .empty { color: var(--muted); background: white; border: 1px solid var(--border); border-radius: 10px; padding: 20px; }
        .footer { background: var(--primary); color: #eef3ff; text-align: center; padding: 22px 18px; margin-top: 50px; font-size: .84rem; }
        @media (max-width: 600px) { .speaker img { height: 280px; } }
    </style>
</head>
<body>
    <header class="header">
        <h1>Our Speakers</h1>
        <p>Kenali para pembicara yang mengisi kegiatan event dan workshop.</p>
    </header>
    <nav class="menu" aria-label="Navigasi utama">
        <a href="index.php">Home</a>
        <a href="page 2.php">Daftar Pembicara</a>
        <a href="controller/speaker-list.php">Daftar Narasumber</a>
        <a href="controller/speaker-add.php">Tambah Narasumber</a>
    </nav>
    <main class="container">
        <h2>Daftar Pembicara</h2>
        <p class="intro">Berikut informasi pembicara dari database, termasuk bidang keahlian, institusi, dan portofolio.</p>
        <?php if (empty($speakers)): ?>
            <p class="empty">Belum ada data pembicara. <a href="controller/speaker-add.php">Tambah narasumber</a>.</p>
        <?php else: ?>
            <section class="speaker-list" aria-label="Daftar pembicara">
                <?php foreach ($speakers as $speaker): ?>
                    <article class="speaker">
                        <img src="<?= !empty($speaker['foto_data']) ? 'controller/speaker-photo.php?id=' . (int) $speaker['id'] : htmlspecialchars($speaker['foto'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto <?= htmlspecialchars($speaker['nama'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="speaker-info">
                            <h3><?= htmlspecialchars($speaker['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><b>Keahlian</b><br><?= htmlspecialchars($speaker['keahlian'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><b>Institusi</b><br><?= htmlspecialchars($speaker['institusi'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><b>Riwayat Institusi</b><br><?= htmlspecialchars($speaker['riwayat'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p><b>Portofolio</b><br><a href="<?= htmlspecialchars($speaker['portofolio'], ENT_QUOTES, 'UTF-8') ?>" class="portfolio" target="_blank" rel="noopener noreferrer">Lihat Portofolio</a></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
        <a href="index.php" class="button">Kembali ke Home</a>
    </main>
    <footer class="footer"><p>EventSpace | Sistem Pengelolaan Event &amp; Workshop</p></footer>
</body>
</html>
