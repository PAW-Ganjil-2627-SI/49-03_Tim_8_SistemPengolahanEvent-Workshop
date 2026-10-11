<?php

function getPdo(): PDO
{
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = getenv('DB_PORT') ?: '3306';
    $dbname = getenv('DB_NAME') ?: 'Workshop';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';
    $charset = 'utf8mb4';

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $host,
        $port,
        $dbname,
        $charset
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
    } catch (PDOException $e) {
        throw new RuntimeException('Koneksi database MySQL gagal: ' . $e->getMessage());
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS speakers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(255) NOT NULL,
            keahlian VARCHAR(255) NOT NULL,
            institusi VARCHAR(255) NOT NULL,
            riwayat VARCHAR(255) NOT NULL,
            portofolio VARCHAR(500) NOT NULL,
            foto VARCHAR(500) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $columns = $pdo->query('SHOW COLUMNS FROM speakers')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('foto_data', $columns, true)) {
        $pdo->exec('ALTER TABLE speakers ADD foto_data LONGBLOB NULL');
    }
    if (!in_array('foto_mime', $columns, true)) {
        $pdo->exec('ALTER TABLE speakers ADD foto_mime VARCHAR(50) NULL');
    }

    $count = (int) $pdo->query('SELECT COUNT(*) FROM speakers')->fetchColumn();
    if ($count === 0) {
        $pdo->exec("
            INSERT INTO speakers (nama, keahlian, institusi, riwayat, portofolio, foto) VALUES
            ('Yehuda Wicaksono', 'Teknologi Informasi', 'Telkom University', 'Telkom University', 'https://example.com', 'src/YEH.jpeg'),
            ('Fathir Gonz', 'Digital Marketing', 'Universitas Indonesia', 'Universitas Indonesia', 'https://example.com', 'src/patir.jpeg'),
            ('Elfetzino', 'Data Science', 'Institut Teknologi Bandung', 'Institut Teknologi Bandung', 'https://example.com', 'src/yadi.jpeg')
        ");
    }

    return $pdo;
}
