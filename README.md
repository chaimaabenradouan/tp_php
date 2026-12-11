# TP PHP & MySQL

Travaux pratiques de développement web dynamique : PHP, MySQL, sessions et sécurité.
Chaque TP est développé dans sa **propre branche** et son propre dossier.

## Sommaire

| TP | Sujet | Branche | Dossier |
|----|-------|---------|---------|
| 01 | CRUD | [tp01-crud](https://github.com/chaimaabenradouan/tp_php/tree/tp01-crud) | `tp01/` |
| 02 | CAPTCHA | [tp02-captcha](https://github.com/chaimaabenradouan/tp_php/tree/tp02-captcha) | `tp02/` |
| 03 | Chat | [tp03-chat](https://github.com/chaimaabenradouan/tp_php/tree/tp03-chat) | `tp03/` |
| 04 | Formulaire | [tp04-formulaire](https://github.com/chaimaabenradouan/tp_php/tree/tp04-formulaire) | `tp04/` |
| 05 | Session | [tp05-session](https://github.com/chaimaabenradouan/tp_php/tree/tp05-session) | `tp05/` |
| 06 | Upload | [tp06-upload](https://github.com/chaimaabenradouan/tp_php/tree/tp06-upload) | `tp06/` |

## Captures d'écran

### TP01 · CRUD
| Ajout d'un étudiant | Liste des étudiants |
|:---:|:---:|
| <img src="captures/tp01-formulaire.png" width="420"> | <img src="captures/tp01-liste.png" width="420"> |

### TP02 · CAPTCHA
| Formulaire | Code incorrect |
|:---:|:---:|
| <img src="captures/tp02-formulaire.png" width="420"> | <img src="captures/tp02-erreur.png" width="420"> |

### TP03 · Chat
| Choix du pseudo | Conversation |
|:---:|:---:|
| <img src="captures/tp03-pseudo.png" width="420"> | <img src="captures/tp03-chat.png" width="420"> |

### TP04 · Formulaire
| Formulaire d'inscription | Récapitulatif validé |
|:---:|:---:|
| <img src="captures/tp04-formulaire.png" width="420"> | <img src="captures/tp04-recap.png" width="420"> |

### TP05 · Session
| Connexion | Espace membre |
|:---:|:---:|
| <img src="captures/tp05-login.png" width="420"> | <img src="captures/tp05-profil.png" width="420"> |

### TP06 · Upload
| Galerie de fichiers |
|:---:|
| <img src="captures/tp06-galerie.png" width="420"> |

## Technologies
PHP 8, MySQL (PDO), HTML/CSS, JavaScript, XAMPP.

## Sécurité
Requêtes préparées (injections SQL), `htmlspecialchars()` (XSS),
`password_hash()` / `password_verify()`, sessions sécurisées, contrôle des uploads,
CAPTCHA avec `hash_equals()`.

## Installation
1. Placer le projet dans `C:\xampp\htdocs\tp-php-mysql`
2. Se placer sur la branche voulue : `git switch tp03-chat`
3. Importer le fichier `db.sql` du TP dans phpMyAdmin
4. Copier `config/database.example.php` en `config/database.php`
5. Ouvrir `http://localhost/tp-php-mysql/tpXX/`

## Auteur
Chaimaa Benradouan