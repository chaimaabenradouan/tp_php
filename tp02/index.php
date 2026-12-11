<?php
session_start();

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $saisi   = trim($_POST['captcha'] ?? '');
    $attendu = $_SESSION['captcha'] ?? '';

    if ($attendu === '' || !hash_equals($attendu, $saisi)) {
        $erreur = "Code de vérification incorrect. Un nouveau code a été généré.";
    } elseif ($nom === '' || $message === '') {
        $erreur = "Tous les champs sont obligatoires.";
    } else {
        $succes = "Merci " . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . ", votre message a bien été envoyé.";
        $_POST = []; // vide le formulaire après succès
    }
    unset($_SESSION['captcha']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP02 – Formulaire sécurisé par CAPTCHA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <h1>Nous contacter</h1>
        <p class="subtitle">Remplissez le formulaire ci-dessous. Une vérification anti-robot est requise.</p>

        <?php if ($erreur): ?>
            <div class="alert alert-error" role="alert">
                <span>⚠</span><span><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alert alert-success" role="status">
                <span>✓</span><span><?= $succes ?></span>
            </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <div class="field">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" placeholder="Ex. Chaimaa Benradouan"
                       value="<?= htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" placeholder="Votre message…"><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="field">
                <label for="captcha">Vérification anti-robot</label>
                <div class="captcha-box">
                    <img id="captcha-img" src="captcha.php?t=<?= time() ?>" alt="Code CAPTCHA" width="170" height="50">
                    <button type="button" class="btn-refresh" onclick="refreshCaptcha()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="23 4 23 10 17 10"></polyline>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                        </svg>
                        Nouveau code
                    </button>
                </div>
                <input type="text" id="captcha" name="captcha" placeholder="Recopiez le code (casse respectée)" required>
            </div>

            <button type="submit" class="btn-submit">Envoyer le message</button>
        </form>

        <p class="footer-note">TP02 · PHP &amp; MySQL — Protection par CAPTCHA</p>
    </main>

    <script>
    function refreshCaptcha() {
        document.getElementById('captcha-img').src = 'captcha.php?t=' + Date.now();
        document.getElementById('captcha').value = '';
        document.getElementById('captcha').focus();
    }
    </script>
</body>
</html>