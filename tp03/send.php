<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['ok' => false, 'error' => 'Méthode non autorisée.']));
}

$pseudo = $_SESSION['pseudo'] ?? '';
if ($pseudo === '') {
    http_response_code(401);
    exit(json_encode(['ok' => false, 'error' => 'Choisissez un pseudo.']));
}

$contenu = trim($_POST['contenu'] ?? '');
$len = mb_strlen($contenu);
if ($len < 1 || $len > 500) {
    http_response_code(422);
    exit(json_encode(['ok' => false, 'error' => 'Le message doit contenir entre 1 et 500 caractères.']));
}

require __DIR__ . '/config/database.php';
$stmt = $pdo->prepare('INSERT INTO messages (pseudo, contenu) VALUES (:p, :c)');
$stmt->execute([':p' => $pseudo, ':c' => $contenu]);

echo json_encode(['ok' => true]);