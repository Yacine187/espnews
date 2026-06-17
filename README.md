# ESPnews – v1.0

Application de news de l'ESP (École Supérieure Polytechnique, UCAD).

## Structure du projet

```
espnews/
├── index.php              ← Page d'accueil (liste + filtre catégories)
├── article.php            ← Page détail d'un article
├── includes/
│   ├── db.php             ← Config & connexion MySQL
│   └── functions.php      ← Fonctions utilitaires
├── css/
│   └── style.css          ← Feuille de style principale
└── README.md
```

## Installation

### 1. Base de données
Exécutez le script SQL fourni dans phpMyAdmin ou MySQL CLI :
```sql
CREATE DATABASE IF NOT EXISTS mglsi_news;
-- (coller le script complet ici)
```

### 2. Paramètres de connexion
Modifiez `includes/db.php` si nécessaire :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'mglsi_user');
define('DB_PASS', 'passer');
define('DB_NAME', 'mglsi_news');
```

### 3. Lancement
Placez le dossier dans votre répertoire web (ex: `htdocs/` ou `www/`) et accédez à :
```
http://localhost/espnews/
```

## Fonctionnalités

- Affichage de tous les articles à la une
- Filtrage par catégorie (Sport, Santé, Education, Politique) via la barre de navigation
- Premier article mis en avant (featured)
- Page détail avec articles similaires (même catégorie)
- Design responsive mobile

## Technologies

- PHP 7.4+ avec MySQLi
- MySQL (compatible WAMP/XAMPP/LAMP)
- HTML5 / CSS3 vanilla
- Google Fonts : Playfair Display + Inter
