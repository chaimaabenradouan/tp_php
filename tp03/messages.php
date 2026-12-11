<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require __DIR__ . '/config/database.php';

$limit = 30; // N derniers messages
$stmt = $pdo->prepare(
    'SELECT * FROM (
        SELECT id, pseudo, contenu, created_at
        FROM messages ORDER BY id DESC LIMIT :n
     ) t ORDER BY id ASC'
);
$stmt->bindValue(':n', $limit, PDO::PARAM_INT);
$stmt->execute();

echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);