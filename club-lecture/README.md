# 📚 Club de Lecture — Application Web PHP

Gestionnaire de club de lecture : membres, lectures, documents, avis, progression et sessions.

---

## 🛠 Prérequis

- **MAMP** (ou XAMPP / WAMP) avec Apache + MySQL
- PHP 8.x
- Navigateur moderne (Chrome, Firefox, Safari)

---

## 🚀 Installation

### 1. Placer le projet

Copier le dossier `club-lecture/` dans le répertoire web de MAMP :
```
/Applications/MAMP/htdocs/club-lecture/
```

### 2. Créer la base de données

1. Ouvrir **phpMyAdmin** → `http://localhost:8888/phpMyAdmin`
2. Importer le fichier : `database/schema.sql`

Ou en ligne de commande :
```bash
mysql -u root -p < database/schema.sql
```

### 3. Configurer la connexion

Éditer `config/config.php` :
```php
define('DB_HOST',  'localhost');
define('DB_NAME',  'club_lecture');
define('DB_USER',  'root');
define('DB_PASS',  'root');        // mot de passe MAMP par défaut
define('BASE_URL', 'http://localhost:8888/club-lecture/public/');
```

> ⚠️ Le port MAMP par défaut est **8888**. Adaptez si besoin.

### 4. Créer les dossiers d'upload

```bash
mkdir -p public/uploads/covers
mkdir -p public/uploads/documents
chmod -R 755 public/uploads
```

### 5. Activer mod_rewrite

Dans MAMP → Apache → `httpd.conf`, vérifier que `mod_rewrite` est activé et que `AllowOverride All` est configuré pour le répertoire htdocs.

### 6. Accéder à l'application

```
http://localhost:8888/club-lecture/public/
```

---

## 👤 Compte administrateur par défaut

| Email | Mot de passe |
|---|---|
| admin@clublecture.fr | admin123 |

> ⚠️ **Changer ce mot de passe en production !**

---

## 🏗 Architecture

```
club-lecture/
├── config/
│   ├── config.php          # Configuration globale
│   └── Database.php        # Connexion PDO (Singleton)
├── app/
│   ├── Controllers/
│   │   ├── Auth.php                # Helper auth & CSRF
│   │   ├── AuthController.php      # Connexion / inscription
│   │   ├── DashboardController.php
│   │   ├── BookController.php
│   │   ├── DocumentController.php
│   │   ├── ReviewController.php
│   │   ├── ProgressController.php
│   │   ├── SessionController.php
│   │   └── UserController.php
│   ├── Models/
│   │   ├── Model.php         # Base (requêtes PDO)
│   │   ├── UserModel.php
│   │   ├── BookModel.php
│   │   ├── DocumentModel.php
│   │   ├── ReviewModel.php
│   │   ├── ProgressModel.php
│   │   └── SessionModel.php
│   └── Views/
│       ├── layouts/          # header.php / footer.php
│       ├── auth/             # login / register
│       ├── dashboard/
│       ├── books/            # index / show / form
│       ├── sessions/         # index / show / form
│       ├── users/            # admin index
│       └── errors/           # 403 / 404
├── public/
│   ├── index.php             # Front Controller + Router
│   ├── .htaccess             # Réécriture d'URL
│   ├── css/app.css
│   ├── js/app.js
│   └── uploads/
│       ├── covers/           # Couvertures de livres
│       └── documents/        # PDF (accès sécurisé)
└── database/
    └── schema.sql
```

---

## 🔐 Sécurité

- Mots de passe hachés avec `password_hash()` (bcrypt, cost 12)
- Toutes les requêtes utilisent des **requêtes préparées PDO**
- Protection **CSRF** sur tous les formulaires POST
- Vérification de rôle à chaque action sensible
- Validation du type MIME côté serveur pour les uploads
- Téléchargement de documents via `download.php` (vérifie les droits)
- Sessions PHP sécurisées (`httponly`, `strict_mode`)

---

## 📋 Rôles

| Rôle | Droits |
|---|---|
| **admin** | Tout : membres, rôles, lectures, suppression |
| **modérateur** | Sessions, avis, documents, lectures |
| **membre** | Lecture, progression, avis, inscription sessions |

---

## 🎨 Stack technique

- **Backend** : PHP 8.x (POO, MVC)
- **Base de données** : MySQL / PDO
- **Frontend** : HTML5, CSS3 (custom), JS vanilla
- **Polices** : Playfair Display + DM Sans (Google Fonts)
- **Déploiement** : MAMP (local)
