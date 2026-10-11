<?php
require_once __DIR__ . '/../db.php';

$pdo = getPdo();
$speaker = null;

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM speakers WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $speaker = $stmt->fetch();
}

$errors = [
    'required' => 'Lengkapi semua data, termasuk URL foto.',
    'invalid_url' => 'Masukkan URL foto yang valid dan diawali http:// atau https://.',
];
$errorMessage = $errors[$_GET['error'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $speaker ? 'Edit Narasumber' : 'Tambah Narasumber' ?></title>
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
        .container { width: min(800px, 90%); margin: 40px auto 60px; }
        .panel {
            background: var(--card); border: 1px solid var(--border); border-radius: 18px; box-shadow: var(--shadow); padding: 24px;
        }
        .panel h2 { margin-top: 0; color: var(--primary); font-size: 1.5rem; }
        form { display: grid; gap: 16px; }
        .field { display: grid; gap: 8px; }
        label { font-weight: 600; font-size: 0.9rem; color: var(--primary-soft); }
        input {
            width: 100%; padding: 12px 14px; border: 1px solid var(--border); border-radius: 10px; font: inherit; background: #fff; color: var(--text);
        }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        button, .secondary-btn {
            border: none; border-radius: 10px; padding: 12px 18px; font: inherit; font-weight: 600; cursor: pointer; display: inline-block; text-decoration: none;
        }
        .primary-btn { background: var(--primary-soft); color: white; }
        .primary-btn:hover { background: #38589d; }
        .secondary-btn { background: #eef3ff; color: var(--primary); }
        .secondary-btn:hover { background: #dde9ff; }
        .footer { background: var(--primary); color: #eef3ff; text-align: center; padding: 22px 18px; font-size: 0.84rem; }
        .error-message { color: #b42318; background: #fff0ee; padding: 12px; border-radius: 8px; }
    </style>
</head>
<body>
    <header class="header">
        <h1><?= $speaker ? 'Edit Narasumber' : 'Tambah Narasumber' ?></h1>
        <p>Masukkan data pembicara baru untuk acara.</p>
    </header>

    <nav class="menu" aria-label="Navigasi utama">
        <a href="../index.php">Home</a>
        <a href="../page 2.php">Daftar Pembicara</a>
        <a href="speaker-list.php">Daftar Narasumber</a>
        <a href="speaker-add.php">Tambah Narasumber</a>
    </nav>

    <main class="container">
        <section class="panel">
            <h2 id="formTitle">Form Narasumber</h2>
            <form action="speaker-save.php" method="post">
                <?php if ($speaker): ?>
                    <input type="hidden" name="id" value="<?= (int) $speaker['id'] ?>">
                <?php endif; ?>
                <?php if ($errorMessage): ?>
                    <p class="error-message" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
                <?php endif; ?>

                <div class="field">
                    <label for="nama">Nama</label>
                    <input id="nama" name="nama" type="text" value="<?= htmlspecialchars($speaker['nama'] ?? '') ?>" placeholder="Masukkan nama narasumber" required>
                </div>

                <div class="field">
                    <label for="keahlian">Keahlian</label>
                    <input id="keahlian" name="keahlian" type="text" value="<?= htmlspecialchars($speaker['keahlian'] ?? '') ?>" placeholder="Contoh: Data Science" required>
                </div>

                <div class="field">
                    <label for="institusi">Institusi</label>
                    <input id="institusi" name="institusi" type="text" value="<?= htmlspecialchars($speaker['institusi'] ?? '') ?>" placeholder="Contoh: Universitas Indonesia" required>
                </div>

                <div class="field">
                    <label for="riwayat">Riwayat Institusi</label>
                    <input id="riwayat" name="riwayat" type="text" value="<?= htmlspecialchars($speaker['riwayat'] ?? '') ?>" placeholder="Contoh: Universitas Indonesia" required>
                </div>

                <div class="field">
                    <label for="portofolio">Link Portofolio</label>
                    <input id="portofolio" name="portofolio" type="url" value="<?= htmlspecialchars($speaker['portofolio'] ?? '') ?>" placeholder="https://example.com" required>
                </div>

                <div class="field">
                    <label for="foto">URL Foto</label>
                    <input id="foto" name="foto" type="url" value="<?= htmlspecialchars($speaker['foto'] ?? '') ?>" placeholder="https://example.com/foto.jpg" required>
                    <?php if ($speaker): ?>
                        <img src="<?= !empty($speaker['foto_data']) ? 'speaker-photo.php?id=' . (int) $speaker['id'] : (preg_match('~^https?://~i', $speaker['foto']) ? htmlspecialchars($speaker['foto']) : '../' . ltrim(htmlspecialchars($speaker['foto']), '/')) ?>" alt="Foto <?= htmlspecialchars($speaker['nama']) ?>" style="max-width: 180px; max-height: 180px; object-fit: cover; border-radius: 8px;">
                    <?php endif; ?>
                </div>

                <div class="actions">
                    <button type="submit" class="primary-btn"><?= $speaker ? 'Update' : 'Simpan' ?></button>
                    <a href="speaker-list.php" class="secondary-btn">Kembali</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="footer">
        <p>EventSpace | Sistem Pengelolaan Event & Workshop</p>
    </footer>
</body>
</html>
