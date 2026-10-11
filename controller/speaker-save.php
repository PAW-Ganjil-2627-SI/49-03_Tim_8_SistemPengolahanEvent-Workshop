<?php
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: speaker-list.php');
    exit;
}

$pdo = getPdo();

$nama = trim($_POST['nama'] ?? '');
$keahlian = trim($_POST['keahlian'] ?? '');
$institusi = trim($_POST['institusi'] ?? '');
$riwayat = trim($_POST['riwayat'] ?? '');
$portofolio = trim($_POST['portofolio'] ?? '');
$foto = trim($_POST['foto'] ?? '');
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$redirectToForm = 'speaker-add.php' . ($id ? '?id=' . $id : '');

if ($nama === '' || $keahlian === '' || $institusi === '' || $riwayat === '' || $portofolio === '' || $foto === '') {
    header('Location: ' . $redirectToForm . (str_contains($redirectToForm, '?') ? '&' : '?') . 'error=required');
    exit;
}

if (!filter_var($foto, FILTER_VALIDATE_URL) || !in_array(strtolower((string) parse_url($foto, PHP_URL_SCHEME)), ['http', 'https'], true)) {
    header('Location: ' . $redirectToForm . (str_contains($redirectToForm, '?') ? '&' : '?') . 'error=invalid_url');
    exit;
}

if ($id > 0) {
    $stmt = $pdo->prepare('UPDATE speakers SET nama = :nama, keahlian = :keahlian, institusi = :institusi, riwayat = :riwayat, portofolio = :portofolio, foto = :foto, foto_data = NULL, foto_mime = NULL WHERE id = :id');
    $stmt->execute([
        'nama' => $nama,
        'keahlian' => $keahlian,
        'institusi' => $institusi,
        'riwayat' => $riwayat,
        'portofolio' => $portofolio,
        'foto' => $foto,
        'id' => $id,
    ]);
} else {
    $stmt = $pdo->prepare('INSERT INTO speakers (nama, keahlian, institusi, riwayat, portofolio, foto, foto_data, foto_mime) VALUES (:nama, :keahlian, :institusi, :riwayat, :portofolio, :foto, NULL, NULL)');
    $stmt->execute([
        'nama' => $nama,
        'keahlian' => $keahlian,
        'institusi' => $institusi,
        'riwayat' => $riwayat,
        'portofolio' => $portofolio,
        'foto' => $foto,
    ]);
}

header('Location: speaker-list.php');
exit;
