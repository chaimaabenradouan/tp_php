<?php
require __DIR__ . '/config/database.php';

$stmt = $pdo->prepare(
    'INSERT IGNORE INTO users (nom, email, password_hash) VALUES (:n, :e, :p)'
);
$stmt->execute([
    ':n' => 'Chaimaa Benradouan',
    ':e' => 'demo@tp05.ma',
    ':p' => password_hash('Demo@2026', PASSWORD_DEFAULT),
]);

echo 'Utilisateur de démonstration prêt : demo@tp05.ma / Demo@2026';
