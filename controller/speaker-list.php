<?php
require_once __DIR__ . '/../db.php';

$pdo = getPdo();
$speakers = $pdo->query('SELECT * FROM speakers ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Narasumber</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #172b50;
            --primary-soft: #263b70;
            --accent: #e69a46;
            --bg: #f5f7fc;
            --card: #ffffff;
            --text: #26324a;
            --muted: #69758b;
            --border: #e4e8f1;
            --shadow: 0 12px 35px rgba(23, 43, 80, 0.08);
            --danger: #d9534f;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(180deg, #f5f7fc 0%, #edf3ff 100%);
            color: var(--text);
        }
        a { text-decoration: none; }
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, #1c3b6b 100%);
            color: white;
            padding: 36px 8% 24px;
        }
        .header h1 { margin: 0 0 8px; font-size: clamp(2rem, 3vw, 2.8rem); }
        .header p { margin: 0; color: #dfe9ff; }
        .menu {
            background: rgba(255,255,255,0.96);
            border-bottom: 1px solid rgba(23,43,80,0.06);
            padding: 18px 8%;
            display: flex;
            gap: 26px;
            flex-wrap: wrap;
            box-shadow: 0 8px 20px rgba(23,43,80,0.03);
        }
        .menu a { color: var(--primary-soft); font-size: 0.92rem; font-weight: 600; }
        .menu a:hover { color: var(--accent); }
        .container { width: min(1200px, 90%); margin: 40px auto 60px; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 20px;
        }
        .topbar h2 { margin: 0; color: var(--primary); font-size: clamp(1.6rem, 2vw, 2.2rem); }
        .primary-btn, .secondary-btn, .delete-btn {
            border: none; border-radius: 10px; padding: 12px 18px; font: inherit; font-weight: 600; cursor: pointer;
            display: inline-block; text-decoration: none; transition: 0.2s ease;
        }
        .primary-btn { background: var(--primary-soft); color: white; }
        .primary-btn:hover { background: #38589d; }
        .secondary-btn { background: #eef3ff; color: var(--primary); }
        .secondary-btn:hover { background: #dde9ff; }
        .delete-btn { background: #ffe9e8; color: var(--danger); }
        .delete-btn:hover { background: #ffd8d6; }
        .speaker-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 18px; }
        .speaker-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; box-shadow: var(--shadow);
        }
        .speaker-card img { width: 100%; height: 200px; object-fit: cover; display: block; background: linear-gradient(135deg,#dfe8ff,#edf3ff); }
        .speaker-card .info { padding: 18px; }
        .speaker-card h3 { margin: 0 0 12px; color: var(--primary); font-size: 1.1rem; }
        .speaker-card p { margin: 0 0 10px; font-size: 0.82rem; color: var(--muted); line-height: 1.7; }
        .speaker-card b { color: #334767; display: inline-block; margin-bottom: 4px; }
        .speaker-card .small-actions { display: flex; gap: 8px; margin-top: 12px; }
        .speaker-card .small-actions a, .speaker-card .small-actions form { flex: 1; }
        .speaker-card .small-actions a, .speaker-card .small-actions button {
            width: 100%; padding: 9px 10px; font-size: 0.8rem; border-radius: 8px; border: none; cursor: pointer;
            text-align: center; display: inline-block; font-family: inherit;
        }
        .speaker-card .small-actions a { background: #eef3ff; color: var(--primary); }
        .speaker-card .small-actions button { background: #ffe9e8; color: var(--danger); }
        .footer { background: var(--primary); color: #eef3ff; text-align: center; padding: 22px 18px; font-size: 0.84rem; }
    </style>
</head>
<body>
    <header class="header">
        <h1>Daftar Narasumber</h1>
        <p>Kelola data pembicara untuk event dan workshop.</p>
    </header>

    <nav class="menu" aria-label="Navigasi utama">
        <a href="../index.php">Home</a>
        <a href="../page 2.php">Daftar Pembicara</a>
        <a href="speaker-list.php">Daftar Narasumber</a>
        <a href="speaker-add.php">Tambah Narasumber</a>
    </nav>

    <main class="container">
        <div class="topbar">
            <h2>Semua Narasumber</h2>
            <a href="speaker-add.php" class="primary-btn">+ Tambah Narasumber</a>
        </div>

        <div class="speaker-list">
            <?php if (empty($speakers)): ?>
                <p style="color: var(--muted);">Belum ada data narasumber.</p>
            <?php else: ?>
                <?php foreach ($speakers as $speaker): ?>
                    <article class="speaker-card">
                        <img src="<?= !empty($speaker['foto_data']) ? 'speaker-photo.php?id=' . (int) $speaker['id'] : (preg_match('~^https?://~i', $speaker['foto']) ? htmlspecialchars($speaker['foto']) : '../' . ltrim(htmlspecialchars($speaker['foto']), '/')) ?>" alt="Foto <?= htmlspecialchars($speaker['nama']) ?>">
                        <div class="info">
                            <h3><?= htmlspecialchars($speaker['nama']) ?></h3>
                            <p><b>Keahlian</b><br><?= htmlspecialchars($speaker['keahlian']) ?></p>
                            <p><b>Institusi</b><br><?= htmlspecialchars($speaker['institusi']) ?></p>
                            <p><b>Riwayat Institusi</b><br><?= htmlspecialchars($speaker['riwayat']) ?></p>
                            <p><b>Portofolio</b><br><a href="<?= htmlspecialchars($speaker['portofolio']) ?>" target="_blank">Lihat Portofolio ↗</a></p>
                            <div class="small-actions">
                                <a href="speaker-add.php?id=<?= (int) $speaker['id'] ?>">Edit</a>
                                <form action="speaker-delete.php" method="post" onsubmit="return confirm('Hapus data narasumber ini?');">
                                    <input type="hidden" name="id" value="<?= (int) $speaker['id'] ?>">
                                    <button type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>EventSpace | Sistem Pengelolaan Event & Workshop</p>
    </footer>
</body>
</html>
