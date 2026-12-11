<?php
session_start();

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'logout') {
        unset($_SESSION['pseudo']);
        header('Location: index.php');
        exit;
    }
    if (($_POST['action'] ?? '') === 'pseudo') {
        $pseudo = trim($_POST['pseudo'] ?? '');
        if (!preg_match('/^[\p{L}0-9_\- ]{2,20}$/u', $pseudo)) {
            $erreur = "Pseudo invalide : 2 à 20 caractères (lettres, chiffres, espace, - ou _).";
        } else {
            $_SESSION['pseudo'] = $pseudo;
            header('Location: index.php');
            exit;
        }
    }
}

$pseudo = $_SESSION['pseudo'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP03 – Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
<?php if ($pseudo === ''): ?>

    <h1>Rejoindre le salon</h1>
    <p class="subtitle">Choisissez un pseudonyme avant de pouvoir envoyer des messages.</p>

    <?php if ($erreur): ?>
        <div class="alert alert-error" role="alert"><span>⚠</span><span><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></span></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
        <input type="hidden" name="action" value="pseudo">
        <div class="field">
            <label for="pseudo">Pseudonyme</label>
            <input type="text" id="pseudo" name="pseudo" maxlength="20" required autofocus
                   placeholder="Ex. Chaimaa"
                   value="<?= htmlspecialchars($_POST['pseudo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button type="submit" class="btn-submit">Entrer dans le salon</button>
    </form>

<?php else: ?>

    <div class="chat-head">
        <div>
            <h1>Salon général</h1>
            <p class="subtitle">Connecté en tant que <strong><?= htmlspecialchars($pseudo, ENT_QUOTES, 'UTF-8') ?></strong></p>
        </div>
        <div class="chat-actions">
            <button type="button" class="btn-refresh" id="btn-refresh">↻ Actualiser</button>
            <form method="post">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn-refresh">Quitter</button>
            </form>
        </div>
    </div>

    <div id="messages" class="messages" aria-live="polite"></div>
    <div id="error" class="alert alert-error" role="alert" hidden></div>

    <form id="chat-form" class="chat-form" autocomplete="off">
        <input type="text" id="contenu" maxlength="500" required placeholder="Écrivez votre message…">
        <button type="submit" class="btn-submit btn-send">Envoyer</button>
    </form>

    <script>
    const ME = <?= json_encode($pseudo, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const box = document.getElementById('messages');
    const errBox = document.getElementById('error');
    let lastSignature = '';

    function showError(msg) {
        errBox.textContent = msg;
        errBox.hidden = !msg;
    }

    function render(list) {
        const signature = list.length ? list[list.length - 1].id + ':' + list.length : '';
        if (signature === lastSignature) return;
        lastSignature = signature;

        const nearBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 80;
        box.textContent = '';

        if (!list.length) {
            const p = document.createElement('p');
            p.className = 'empty';
            p.textContent = 'Aucun message pour le moment. Lancez la conversation !';
            box.appendChild(p);
            return;
        }

        list.forEach(m => {
            const row = document.createElement('div');
            row.className = 'msg' + (m.pseudo === ME ? ' me' : '');

            const meta = document.createElement('div');
            meta.className = 'meta';
            // created_at = "YYYY-MM-DD HH:MM:SS"
            meta.textContent = m.pseudo + ' · ' + m.created_at.substring(8, 10) + '/' +
                               m.created_at.substring(5, 7) + ' ' + m.created_at.substring(11, 16);

            const body = document.createElement('div');
            body.className = 'bubble';
            body.textContent = m.contenu;   // textContent = protection XSS

            row.append(meta, body);
            box.appendChild(row);
        });

        if (nearBottom || list.length) box.scrollTop = box.scrollHeight;
    }

    async function load() {
        try {
            const res = await fetch('messages.php', { cache: 'no-store' });
            if (!res.ok) throw new Error();
            render(await res.json());
            showError('');
        } catch (e) {
            showError('Impossible de charger les messages.');
        }
    }

    document.getElementById('chat-form').addEventListener('submit', async e => {
        e.preventDefault();
        const input = document.getElementById('contenu');
        const contenu = input.value.trim();
        if (!contenu) return;

        const res = await fetch('send.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ contenu })
        });
        const data = await res.json();
        if (data.ok) {
            input.value = '';
            showError('');
            lastSignature = '';
            load();
        } else {
            showError(data.error || 'Erreur lors de l’envoi.');
        }
    });

    document.getElementById('btn-refresh').addEventListener('click', () => { lastSignature = ''; load(); });

    load();
    setInterval(load, 3000);   // actualisation automatique toutes les 3 s
    </script>

<?php endif; ?>

    <p class="footer-note">TP03 · PHP &amp; MySQL — Chat</p>
</main>
</body>
</html>