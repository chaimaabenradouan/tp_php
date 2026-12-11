<?php
// Copier ce fichier en database.php et adapter les valeurs.
$pdo = new PDO(
    'mysql:host=localhost;dbname=tp05_session;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);