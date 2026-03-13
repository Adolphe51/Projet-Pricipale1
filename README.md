# 🛡️ AutoDefender — Laravel 12 — Système de Défense Réseau & Stages

## 🚀 Installation

### Prérequis
- PHP 8.2+
- Composer 2.x
- MySQL 8.0+

### Étapes

```bash
# 1. Installer les dépendances Laravel 12
composer install

# 2. Générer la clé application
php artisan key:generate

# 3. Créer la base de données MySQL
mysql -u root -p -e "CREATE DATABASE autodefender CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Configurer .env
# Modifier DB_USERNAME et DB_PASSWORD dans .env

# 5. Lancer les migrations
php artisan migrate

# 6. Remplir avec les données de démo
php artisan db:seed

# 7. Lancer le serveur
php artisan serve
```

### Accès
- **URL** : http://localhost:8000
- **Email** : admin@autodefender.local
- **Mot de passe** : AutoDefender@2024

---

## 📦 Laravel 12 — Changements clés

- `composer.json` → `laravel/framework: ^12.0`
- `bootstrap/app.php` → Route `/up` (health check) intégrée
- `config/auth.php` → `AUTH_GUARD` env support
- `User::casts()` → méthode au lieu de propriété `$casts`
- `password_reset_tokens` (au lieu de `password_resets`)
- Tables `jobs`, `job_batches`, `failed_jobs` incluses
- Middleware via `$middleware->alias()` dans bootstrap

---

## 🛡️ Fonctionnalités

| Module | Fonctionnalité |
|--------|---------------|
| 🛡️ Défense | Détection SQL Injection, XSS, Path Traversal, Command Injection, LFI/RFI |
| 🍯 Honeypot | URLs pièges, faux admin panel, tracking attaquants |
| 📡 Live | Terminal virtualisation temps réel, flux attaques AJAX |
| 🔍 Scanner | DNS, SSL/TLS, Headers HTTP, Ports, Technologies |
| 🚫 Blocage | Auto-block IPs critiques, géolocalisation |
| 🎓 Stages | Conventions, étudiants, entreprises, tuteurs, validation |
