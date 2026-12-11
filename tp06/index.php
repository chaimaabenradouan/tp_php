<?php
session_start();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

const UPLOAD_DIR = __DIR__ . '/uploads/';
const MAX_SIZE   = 2 * 1024 * 1024; // 2 Mo
const ALLOWED    = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'gif'  => ['image/gif'],
    'webp' => ['image/webp'],
    'pdf'  => ['application/pdf'],
    'txt'  => ['text/plain'],
];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$erreur = '';
$succes = '';

function upload_error_message($code) {
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE: return 'Le fichier dépasse la taille maximale autorisée.';
        case UPLOAD_ERR_PARTIAL:   return "Le fichier n'a été que partiellement envoyé.";
        case UPLOAD_ERR_NO_FILE:   return "Aucun fichier n'a été sélectionné.";
        case UPLOAD_ERR_NO_TMP_DIR:return 'Dossier temporaire manquant sur le serveur.';
        case UPLOAD_ERR_CANT_WRITE:return "Échec d'écriture du fichier sur le disque.";
        case UPLOAD_ERR_EXTENSION: return "Envoi bloqué par une extension PHP.";
        default:                   return "Erreur inconnue lors de l'envoi.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        $erreur = 'Requête invalide (jeton de sécurité).';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $name = basename((string)($_POST['file'] ?? ''));
        $path = UPLOAD_DIR . $name;
        if (preg_match('/^[a-f0-9]{12}_[A-Za-z0-9_\-]+\.[a-z0-9]+$/', $name) && is_file($path)) {
            unlink($path);
            $succes = 'Fichier supprimé.';
        } else {
            $erreur = 'Fichier introuvable.';
        }
    } elseif (($_POST['action'] ?? '') === 'upload') {
        $f = $_FILES['fichier'] ?? null;

        if (!$f || $f['error'] !== UPLOAD_ERR_OK) {
            $erreur = upload_error_message($f['error'] ?? UPLOAD_ERR_NO_FILE);
        } elseif ($f['size'] > MAX_SIZE) {
            $erreur = 'Le fichier dépasse 2 Mo.';
        } else {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);

            if (!isset(ALLOWED[$ext])) {
                $erreur = 'Extension non autorisée (' . implode(', ', array_keys(ALLOWED)) . ').';
            } elseif (!in_array($mime, ALLOWED[$ext], true)) {
                $erreur = 'Le type réel du fichier (' . $mime . ') ne correspond pas à son extension.';
            } else {
                // Nom unique : préfixe aléatoire + nom nettoyé
                $base = pathinfo($f['name'], PATHINFO_FILENAME);
                $base = preg_replace('/[^A-Za-z0-9_\-]+/', '-', $base);
                $base = trim(substr($base, 0, 40), '-') ?: 'fichier';
                $new  = bin2hex(random_bytes(6)) . '_' . $base . '.' . $ext;

                if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $new)) {
                    $succes = 'Fichier envoyé avec succès.';
                } else {
                    $erreur = "Impossible d'enregistrer le fichier.";
                }
            }
        }
    }
}

// Liste des fichiers (plus récents en premier)
$files = [];
foreach (glob(UPLOAD_DIR . '*') as $p) {
    if (is_file($p) && basename($p)[0] !== '.') {
        $files[] = ['name' => basename($p), 'size' => filesize($p), 'time' => filemtime($p)];
    }
}
usort($files, fn($a, $b) => $b['time'] <=> $a['time']);

function human_size($b) {
    return $b >= 1048576 ? round($b / 1048576, 1) . ' Mo' : max(1, round($b / 1024)) . ' Ko';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP06 – Upload de fichiers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <h1>Gestion de fichiers</h1>
    <p class="subtitle">Formats : JPG, PNG, GIF, WEBP, PDF, TXT · 2 Mo maximum.</p>

    <?php if ($erreur): ?>
        <div class="alert alert-error" role="alert"><span>⚠</span><span><?= e($erreur) ?></span></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="alert alert-success" role="status"><span>✓</span><span><?= e($succes) ?></span></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="upload">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div class="field">
            <label for="fichier">Choisir un fichier</label>
            <input type="file" id="fichier" name="fichier" required>
        </div>
        <button type="submit" class="btn-submit">Téléverser</button>
    </form>

    <h2>Fichiers importés (<?= count($files) ?>)</h2>

    <?php if (!$files): ?>
        <p class="empty">Aucun fichier pour le moment.</p>
    <?php else: ?>
        <div class="gallery">
        <?php foreach ($files as $f):
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
            $label = substr($f['name'], 13); // retire le préfixe aléatoire
            $url = 'uploads/' . rawurlencode($f['name']);
        ?>
            <div class="item">
                <div class="thumb">
                    <?php if ($isImg): ?>
                        <img src="<?= e($url) ?>" alt="<?= e($label) ?>">
                    <?php else: ?>
                        <span class="ext"><?= e(strtoupper($ext)) ?></span>
                    <?php endif; ?>
                </div>
                <div class="info">
                    <div class="name" title="<?= e($label) ?>"><?= e($label) ?></div>
                    <div class="meta"><?= e(human_size($f['size'])) ?> · <?= e(date('d/m/Y H:i', $f['time'])) ?></div>
                    <div class="actions">
                        <a href="<?= e($url) ?>" download class="btn-refresh">Télécharger</a>
                        <form method="post" onsubmit="return confirm('Supprimer ce fichier ?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="file" value="<?= e($f['name']) ?>">
                            <button type="submit" class="btn-refresh danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p class="footer-note">TP06 · PHP &amp; MySQL — Upload de fichiers</p>
</main>
</body>
</html>