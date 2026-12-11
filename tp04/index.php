<?php
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$old = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => '', 'sujet' => '', 'message' => ''];
$recap = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Assainissement
    foreach ($old as $k => $_) {
        $old[$k] = trim((string)($_POST[$k] ?? ''));
    }
    $password  = (string)($_POST['password'] ?? '');
    $password2 = (string)($_POST['password2'] ?? '');

    // Nom / prénom : lettres, espaces, apostrophes, tirets (2 à 40)
    $reNom = '/^[\p{L}][\p{L} \'\-]{1,39}$/u';
    if ($old['nom'] === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    } elseif (!preg_match($reNom, $old['nom'])) {
        $errors['nom'] = 'Nom invalide (2 à 40 lettres, espaces, - ou apostrophe).';
    }

    if ($old['prenom'] === '') {
        $errors['prenom'] = 'Le prénom est obligatoire.';
    } elseif (!preg_match($reNom, $old['prenom'])) {
        $errors['prenom'] = 'Prénom invalide (2 à 40 lettres, espaces, - ou apostrophe).';
    }

    // E-mail
    if ($old['email'] === '') {
        $errors['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format d'e-mail invalide.";
    }

    // Téléphone (optionnel)
    if ($old['telephone'] !== '' && !preg_match('/^(?:\+212|0)[5-7]\d{8}$/', str_replace([' ', '.'], '', $old['telephone']))) {
        $errors['telephone'] = 'Téléphone invalide (ex. 0612345678 ou +212612345678).';
    }

    // Sujet : liste blanche
    $sujets = ['information', 'support', 'partenariat', 'autre'];
    if (!in_array($old['sujet'], $sujets, true)) {
        $errors['sujet'] = 'Veuillez choisir un sujet.';
    }

    // Mot de passe robuste
    if ($password === '') {
        $errors['password'] = 'Le mot de passe est obligatoire.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\w\s]).{8,}$/', $password)) {
        $errors['password'] = '8 caractères minimum avec majuscule, minuscule, chiffre et symbole.';
    }
    if ($password2 !== $password) {
        $errors['password2'] = 'Les mots de passe ne correspondent pas.';
    }

    // Message
    $len = mb_strlen($old['message']);
    if ($len < 10 || $len > 1000) {
        $errors['message'] = 'Le message doit contenir entre 10 et 1000 caractères.';
    }

    // CGU
    if (empty($_POST['cgu'])) {
        $errors['cgu'] = "Vous devez accepter les conditions d'utilisation.";
    }

    if (!$errors) {
        $recap = $old;
        $hash = password_hash($password, PASSWORD_DEFAULT); // prêt pour un stockage en base
    }
}

function field_error($errors, $name) {
    return isset($errors[$name]) ? '<span class="error-msg">' . e($errors[$name]) . '</span>' : '';
}
function cls($errors, $name) {
    return isset($errors[$name]) ? 'invalid' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP04 – Formulaire sécurisé</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
<?php if ($recap): ?>

    <h1>Inscription validée</h1>
    <p class="subtitle">Voici le récapitulatif de vos informations.</p>
    <div class="alert alert-success" role="status"><span>✓</span><span>Votre formulaire a été validé avec succès.</span></div>

    <table class="recap">
        <tr><th>Nom</th><td><?= e($recap['nom']) ?></td></tr>
        <tr><th>Prénom</th><td><?= e($recap['prenom']) ?></td></tr>
        <tr><th>E-mail</th><td><?= e($recap['email']) ?></td></tr>
        <tr><th>Téléphone</th><td><?= $recap['telephone'] !== '' ? e($recap['telephone']) : '—' ?></td></tr>
        <tr><th>Sujet</th><td><?= e($recap['sujet']) ?></td></tr>
        <tr><th>Message</th><td><?= nl2br(e($recap['message'])) ?></td></tr>
        <tr><th>Mot de passe</th><td>•••••••• (haché et sécurisé)</td></tr>
    </table>
    <a href="index.php" class="btn-submit btn-link">Nouvelle saisie</a>

<?php else: ?>

    <h1>Créer un compte</h1>
    <p class="subtitle">Tous les champs marqués * sont obligatoires.</p>

    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert"><span>⚠</span><span>Le formulaire contient <?= count($errors) ?> erreur(s). Corrigez les champs signalés.</span></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="row">
            <div class="field">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= e($old['nom']) ?>" class="<?= cls($errors, 'nom') ?>">
                <?= field_error($errors, 'nom') ?>
            </div>
            <div class="field">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?= e($old['prenom']) ?>" class="<?= cls($errors, 'prenom') ?>">
                <?= field_error($errors, 'prenom') ?>
            </div>
        </div>

        <div class="field">
            <label for="email">E-mail *</label>
            <input type="text" id="email" name="email" value="<?= e($old['email']) ?>" class="<?= cls($errors, 'email') ?>">
            <?= field_error($errors, 'email') ?>
        </div>

        <div class="field">
            <label for="telephone">Téléphone</label>
            <input type="text" id="telephone" name="telephone" placeholder="0612345678" value="<?= e($old['telephone']) ?>" class="<?= cls($errors, 'telephone') ?>">
            <?= field_error($errors, 'telephone') ?>
        </div>

        <div class="field">
            <label for="sujet">Sujet *</label>
            <select id="sujet" name="sujet" class="<?= cls($errors, 'sujet') ?>">
                <option value="">— Choisir —</option>
                <?php foreach (['information' => 'Information', 'support' => 'Support', 'partenariat' => 'Partenariat', 'autre' => 'Autre'] as $v => $l): ?>
                    <option value="<?= e($v) ?>" <?= $old['sujet'] === $v ? 'selected' : '' ?>><?= e($l) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'sujet') ?>
        </div>

        <div class="row">
            <div class="field">
                <label for="password">Mot de passe *</label>
                <input type="password" id="password" name="password" class="<?= cls($errors, 'password') ?>">
                <?= field_error($errors, 'password') ?>
            </div>
            <div class="field">
                <label for="password2">Confirmation *</label>
                <input type="password" id="password2" name="password2" class="<?= cls($errors, 'password2') ?>">
                <?= field_error($errors, 'password2') ?>
            </div>
        </div>

        <div class="field">
            <label for="message">Message *</label>
            <textarea id="message" name="message" class="<?= cls($errors, 'message') ?>"><?= e($old['message']) ?></textarea>
            <?= field_error($errors, 'message') ?>
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="cgu" value="1" <?= !empty($_POST['cgu']) ? 'checked' : '' ?>>
                J'accepte les conditions d'utilisation *
            </label>
            <?= field_error($errors, 'cgu') ?>
        </div>

        <button type="submit" class="btn-submit">Valider</button>
    </form>

<?php endif; ?>
    <p class="footer-note">TP04 · PHP &amp; MySQL — Validation de formulaire</p>
</main>
</body>
</html>