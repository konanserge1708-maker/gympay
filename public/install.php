<?php

declare(strict_types=1);

// Script ponctuel : crée admin@gympay.local / admin123 si la table admins est vide — supprimer en prod.

$cfg = require dirname(__DIR__) . '/app/config/database.php';

$d = new PDO(
    sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $cfg['host'],
        $cfg['dbname'],
        $cfg['charset'] ?? 'utf8mb4'
    ),
    (string) $cfg['user'],
    (string) $cfg['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $d->prepare('SELECT COUNT(*) FROM admins');
$stmt->execute();
if ((int) $stmt->fetchColumn() === 0) {
    $stmt = $d->prepare(
        'INSERT INTO admins (email, password_hash, display_name) VALUES (?, ?, ?)'
    );
    $stmt->execute(['admin@gympay.local', $hash, 'Administrateur']);
    echo 'Admin créé : admin@gympay.local / admin123';
} else {
    echo 'Admins déjà présents — aucune création.';
}
