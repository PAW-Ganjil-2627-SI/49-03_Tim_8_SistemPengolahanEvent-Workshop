<?php
require_once __DIR__ . '/../db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit;
}

$stmt = getPdo()->prepare('SELECT foto_data, foto_mime FROM speakers WHERE id = :id');
$stmt->execute(['id' => $id]);
$photo = $stmt->fetch();

if (!$photo || empty($photo['foto_data']) || $photo['foto_mime'] !== 'image/jpeg') {
    http_response_code(404);
    exit;
}

header('Content-Type: image/jpeg');
header('X-Content-Type-Options: nosniff');
echo $photo['foto_data'];
