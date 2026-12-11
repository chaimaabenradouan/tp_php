<?php
require 'config/database.php';

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$id = (int) ($_GET['id'] ?? 0);
$data = ['nom' => '', 'email' => '', 'filiere' => ''];
$erreur = '';

// Modification : on pré-remplit le formulaire
if ($id) {
    $stmt = $pdo->prepare('SELECT nom, email, filiere FROM etudiants WHERE id = ?');
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    if (!$data) { exit('Étudiant introuvable.'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nom', 'email', 'filiere'] as $champ) {
        $data[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($data['nom'] === '' || $data['filiere'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Remplissez tous les champs avec un e-mail valide.';
    } else {
        $valeurs = [$data['nom'], $data['email'], $data['filiere']];
        if ($id) {
            $sql = 'UPDATE etudiants SET nom = ?, email = ?, filiere = ? WHERE id = ?';
            $valeurs[] = $id;
        } else {
            $sql = 'INSERT INTO etudiants (nom, email, filiere) VALUES (?, ?, ?)';
        }
        $pdo->prepare($sql)->execute($valeurs);
        header('Location: index.php?ok=' . ($id ? 'modif' : 'ajout'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Modifier' : 'Ajouter' ?> un étudiant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="entete">
        <div class="conteneur">
            <strong>Gestion des étudiants</strong>
            <span>TP 01 · CRUD PHP &amp; MySQL</span>
        </div>
    </header>

    <main class="conteneur">
        <h1><?= $id ? 'Modifier' : 'Ajouter' ?> un étudiant</h1>
        <p class="sous-titre">Tous les champs sont obligatoires.</p>

        <?php if ($erreur): ?><div class="message erreur"><?= e($erreur) ?></div><?php endif; ?>

        <form method="post" class="carte formulaire">
            <div class="champ">
                <label for="nom">Nom</label>
                <input id="nom" name="nom" value="<?= e($data['nom']) ?>" required>
            </div>
            <div class="champ">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="<?= e($data['email']) ?>" required>
            </div>
            <div class="champ">
                <label for="filiere">Filière</label>
                <input id="filiere" name="filiere" value="<?= e($data['filiere']) ?>" required>
            </div>
            <div class="boutons">
                <button class="btn">Enregistrer</button>
                <a href="index.php" class="btn btn-clair">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
