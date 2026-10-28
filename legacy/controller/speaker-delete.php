<?php
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: speaker-list.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $pdo = getPdo();
    $pdo->prepare('DELETE FROM speakers WHERE id = :id')->execute(['id' => $id]);
}

header('Location: speaker-list.php');
exit;
