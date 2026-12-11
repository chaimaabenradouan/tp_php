<?php
session_start();

if (!empty($_SESSION['user_id'])) {
    header('Location: profil.php');
    exit;
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    require __DIR__ . '/config/database.php';
    $stmt = $pdo->prepare('SELECT id, nom, email, password_hash FROM users WHERE email = :e');
    $stmt->execute([':e' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);          // protège contre la fixation de session
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['nom']     = $user['nom'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['login_at'] = date('d/m/Y H:i');
        header('Location: profil.php');
        exit;
    }
    $erreur = 'Identifiant ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP05 – Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <h1>Connexion</h1>
    <p class="subtitle">Accédez à votre espace membre.</p>

    <?php if (isset($_GET['logout'])): ?>
        <div class="alert alert-success" role="status"><span>✓</span><span>Vous avez été déconnecté.</span></div>
    <?php endif; ?>
    <?php if (isset($_GET['auth'])): ?>
        <div class="alert alert-error" role="alert"><span>⚠</span><span>Veuillez vous connecter pour accéder à cette page.</span></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alert alert-error" role="alert"><span>⚠</span><span><?= e($erreur) ?></span></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
        <div class="field">
            <label for="email">E-mail</label>
            <input type="text" id="email" name="email" value="<?= e($email) ?>" placeholder="demo@tp05.ma" required>
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-submit">Se connecter</button>
    </form>

    <p class="footer-note">TP05 · PHP &amp; MySQL — Authentification par session</p>
</main>
</body>
</html>