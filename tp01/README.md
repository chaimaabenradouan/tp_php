# TP 01 : CRUD

**Module :** Développement Web Dynamique
**Étudiante :** Chaimaa Benradouan

## Objectif

Créer une application web en PHP connectée à une base de données MySQL pour gérer des étudiants. L'application permet les 4 opérations de base : Créer, Lire, Modifier et Supprimer (CRUD).

## Ce qui a été réalisé

- **Ajouter** un étudiant avec un formulaire et un message de confirmation.
- **Afficher** la liste des étudiants dans un tableau, avec une barre de recherche par nom ou filière.
- **Modifier** un étudiant grâce à un formulaire déjà rempli avec ses informations.
- **Supprimer** un étudiant avec une demande de confirmation avant.

## Outils utilisés

- PHP avec PDO pour la connexion à la base de données
- MySQL (base `tp_php`, table `etudiants`)
- Requêtes préparées (contre les injections SQL)
- `htmlspecialchars()` pour afficher les données (contre les failles XSS)
- XAMPP (Apache et MySQL)

## Fichiers

| Fichier | Rôle |
|---------|------|
| `index.php` | Liste et recherche des étudiants |
| `form.php` | Ajout et modification d'un étudiant |
| `delete.php` | Suppression d'un étudiant |
| `config/database.php` | Connexion à la base de données |
| `db.sql` | Création de la base et de la table |
| `style.css` | Design de l'application |

## Installation

1. Placer le dossier dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL dans XAMPP.
3. Dans phpMyAdmin, exécuter le contenu de `db.sql`.
4. Copier `config/database.example.php` vers `config/database.php`.
5. Ouvrir `http://localhost/tp-php-mysql/`.

## Captures d'écran

| Liste des étudiants | Ajout d'un étudiant |
|:---:|:---:|
| ![Liste](captures/liste.png) | ![Formulaire](captures/formulaire.png) |