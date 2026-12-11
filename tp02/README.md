# TP02 : CAPTCHA (PHP & MySQL)

Formulaire de contact protégé par un CAPTCHA pour bloquer les soumissions automatisées.

## Fonctionnalités
- Génération aléatoire d'un code alphanumérique de 6 caractères
- Image PNG générée avec la bibliothèque GD (bruit et couleurs aléatoires)
- Bouton « Nouveau code » pour régénérer le défi
- Vérification stricte (sensible à la casse) avant le traitement du formulaire
- Message d'erreur et nouveau code en cas d'échec

## Technologies
PHP 8, GD, `$_SESSION`, HTML/CSS (design responsive)

## Structure
tp02/
├── captcha.php       # Génération de l'image CAPTCHA
├── index.php         # Formulaire et vérification du code
├── style.css         # Mise en forme du formulaire
└── captures/
    ├── tp02-formulaire.png
    └── tp02-erreur.png

## Installation
1. Placer le projet dans `C:\xampp\htdocs\`
2. Activer `extension=gd` dans `php.ini` puis redémarrer Apache
3. Ouvrir http://localhost/tp-php-mysql/tp02/

## Sécurité
- Code stocké côté serveur (`$_SESSION`), jamais dans le HTML
- Comparaison avec `hash_equals()`
- Code à usage unique, supprimé après chaque tentative
- Sorties échappées avec `htmlspecialchars()` (protection XSS)


## Captures d'écran

| Formulaire | Erreur |
|:---:|:---:|
| ![Formulaire](captures/tp02-formulaire.png) | ![Erreur](captures/tp02-erreur.png) |
## Auteur
Chaimaa Benradouan