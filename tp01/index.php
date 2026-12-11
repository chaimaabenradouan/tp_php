<?php
require 'config/database.php';

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$q = trim($_GET['q'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE nom LIKE ? OR filiere LIKE ? ORDER BY nom');
$stmt->execute(["%$q%", "%$q%"]);
$etudiants = $stmt->fetchAll();

$messages = ['ajout' => 'Étudiant ajouté.', 'modif' => 'Étudiant modifié.', 'suppr' => 'Étudiant supprimé.'];
$message = $messages[$_GET['ok'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Étudiants</title>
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
        <h1>Étudiants</h1>
        <p class="sous-titre"><?= count($etudiants) ?> étudiant<?= count($etudiants) > 1 ? 's' : '' ?><?= $q !== '' ? ' pour « ' . e($q) . ' »' : '' ?></p>

        <?php if ($message): ?><div class="message ok"><?= e($message) ?></div><?php endif; ?>

        <div class="carte">
            <div class="barre">
                <form method="get" class="recherche">
                    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher par nom ou filière">
                    <button class="btn btn-clair">Rechercher</button>
                </form>
                <a href="form.php" class="btn">Ajouter un étudiant</a>
            </div>

            <div class="tableau">
                <table>
                    <thead>
                        <tr><th>Étudiant</th><th>E-mail</th><th>Filière</th><th class="droite">Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($etudiants as $et): ?>
                        <tr>
                            <td>
                                <div class="identite">
                                    <span class="pastille"><?= e(mb_strtoupper(mb_substr($et['nom'], 0, 1))) ?></span>
                                    <?= e($et['nom']) ?>
                                </div>
                            </td>
                            <td><?= e($et['email']) ?></td>
                            <td><span class="filiere"><?= e($et['filiere']) ?></span></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-clair btn-petit" href="form.php?id=<?= (int) $et['id'] ?>">Modifier</a>
                                    <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cet étudiant ?')">
                                        <input type="hidden" name="id" value="<?= (int) $et['id'] ?>">
                                        <button class="btn btn-danger btn-petit">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$etudiants): ?>
                        <tr><td colspan="4" class="vide">Aucun étudiant trouvé. Cliquez sur « Ajouter un étudiant » pour commencer.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>