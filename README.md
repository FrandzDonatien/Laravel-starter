# 🚀 Laravel Starter Kit — Full

Starter kit Laravel **complet** : API versionnée, Blade, CI/CD multi-env, DB dynamique.

## 🎯 Objectif

Ce starter permet de démarrer rapidement un projet Laravel professionnel avec :
- une API prête pour mobile (Flutter)
- une architecture scalable
- un pipeline CI/CD prêt à l'emploi

Idéal pour :
- SaaS
- applications mobiles
- dashboards administratifs

---

## Stack

| Composant        | Outil                         |
|------------------|-------------------------------|
| Backend          | Laravel 11 / PHP 8.3+         |
| Auth API         | Laravel Sanctum               |
| Auth Web         | Session (Laravel native)      |
| Base de données  | MySQL 8 (SQLite en tests)     |
| Cache & Queue    | Redis                         |
| Frontend         | Blade + Tailwind + Alpine.js  |
| Conteneurs       | Docker + Nginx                |
| CI/CD            | GitHub Actions (3 workflows)  |
| Qualité code     | Laravel Pint + PHPStan        |

---

## Démarrage rapide

```bash
git clone <ton-repo> mon-projet && cd mon-projet
make install && make up
```

---

## Base de données dynamique

Changer `DB_CONNECTION` dans `.env` suffit :

| Environnement | DB_CONNECTION | Exemple        |
|---------------|---------------|----------------|
| Local         | mysql         | MySQL 8 Docker |
| Tests CI      | sqlite        | :memory:       |
| Production    | mysql / pgsql | Serveur dédié  |

---

## CI/CD — 3 workflows

| Workflow           | Déclenché sur          | Actions                            |
|--------------------|------------------------|------------------------------------|
| `ci.yml`           | Push main/develop, PR  | Tests + Pint + PHPStan + Deploy    |
| `code-quality.yml` | PR only                | Pint + composer audit              |

### Deploy automatique

- **`develop`** → staging (SSH deploy)
- **`main`** → production (maintenance + SSH deploy + artisan up)

### Secrets GitHub à configurer

```
STAGING_HOST / STAGING_USER / STAGING_SSH_KEY / STAGING_PATH
PROD_HOST    / PROD_USER    / PROD_SSH_KEY    / PROD_PATH
```

---

## API Endpoints

| Méthode | Endpoint                | Auth    | Description         |
|---------|-------------------------|---------|---------------------|
| POST    | /api/v1/auth/register   | —       | Inscription         |
| POST    | /api/v1/auth/login      | —       | Connexion           |
| POST    | /api/v1/auth/logout     | ✓       | Déconnexion         |
| GET     | /api/v1/auth/me         | ✓       | Profil              |
| POST    | /api/v1/auth/refresh    | ✓       | Refresh token       |
| GET     | /api/v1/users           | ✓       | Liste utilisateurs  |
| GET     | /api/v1/users/{uuid}    | ✓       | Détail utilisateur  |
| PUT     | /api/v1/users/{uuid}    | ✓       | Modifier            |
| DELETE  | /api/v1/users/{uuid}    | admin   | Supprimer           |

---

## Routes Web

| URL           | Middleware | Vue                         |
|---------------|------------|-----------------------------|
| /login        | guest      | pages.auth.login            |
| /register     | guest      | pages.auth.register         |
| /dashboard    | auth       | pages.dashboard.index       |

---

## Blade — Components

```blade
{{-- Badge --}}
<x-ui.badge color="green">Actif</x-ui.badge>

{{-- Bouton --}}
<x-ui.button variant="primary">Enregistrer</x-ui.button>
<x-ui.button variant="danger" href="/delete">Supprimer</x-ui.button>

{{-- Input --}}
<x-ui.input name="email" label="Email" type="email" :error="$errors->first('email')" />
```

---

## Layouts Blade

- `layouts.app` → avec navbar, flash messages, Alpine.js
- `layouts.guest` → centré, logo, card — pour login/register/erreurs

---

## Tests

```bash
make test          # Tous les tests
make test-api      # API uniquement
make test-web      # Web uniquement
make coverage      # Avec couverture (min 80%)
```

---

## Identifiants dev

| Email          | Password | Rôle  |
|----------------|----------|-------|
| admin@app.com  | password | Admin |
| user@app.com   | password | User  |


## Creation de module
```bash
php artisan make:module NomModule
```
