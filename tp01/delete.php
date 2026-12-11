<?php
require 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM etudiants WHERE id = ?');
    $stmt->execute([(int) ($_POST['id'] ?? 0)]);
}
header('Location: index.php?ok=suppr');
exit;
