<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php?auth=1');
    exit;
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$initiale = mb_strtoupper(mb_substr($_SESSION['nom'], 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP05 – Mon profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <div class="profile-head">
        <div class="avatar"><?= e($initiale) ?></div>
        <div>
            <h1>Bonjour, <?= e($_SESSION['nom']) ?></h1>
            <p class="subtitle">Bienvenue dans votre espace membre.</p>
        </div>
    </div>

    <table class="recap">
        <tr><th>Nom</th><td><?= e($_SESSION['nom']) ?></td></tr>
        <tr><th>E-mail</th><td><?= e($_SESSION['email']) ?></td></tr>
        <tr><th>Connecté depuis</th><td><?= e($_SESSION['login_at']) ?></td></tr>
        <tr><th>Identifiant</th><td>#<?= (int)$_SESSION['user_id'] ?></td></tr>
    </table>

    <form method="post" action="logout.php">
        <button type="submit" class="btn-submit">Se déconnecter</button>
    </form>

    <p class="footer-note">TP05 · PHP &amp; MySQL — Espace membre</p>
</main>
</body>
</html>