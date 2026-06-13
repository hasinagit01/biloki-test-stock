# Biloki Stock — Panneau d'administration

Application de gestion de stock construite avec **Laravel 13**, **Inertia v2**, **Vue 3** et **SQLite**.

---

## Stack technique

| Couche | Technologie |
|---|---|
| Backend | Laravel 13 (PHP 8.5) |
| Frontend | Vue 3 + Inertia v2 |
| Build | Vite 8 |
| UI | Tailwind CSS v3.4 + shadcn-vue (reka-nova) |
| Base de données | SQLite (zéro configuration) |
| Notifications | vue-sonner |
| Auth | Laravel Breeze |

---

## Prérequis

- PHP 8.5 avec les extensions : `sqlite3`, `mbstring`, `pdo_sqlite`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`
- Composer 2.10+
- Node.js 20.19+ (recommandé via nvm)

---

## Installation

```bash
# 1. Cloner le dépôt et entrer dans le dossier
cd biloki-admin

# 2. Installer les dépendances PHP
composer install

# 3. Copier le fichier d'environnement
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate

# 5. Créer la base de données SQLite
touch database/database.sqlite

# 6. Lancer les migrations et les seeders
php artisan migrate:fresh --seed

# 7. Installer les dépendances JS et compiler les assets
npm install
npm run build

# 8. Démarrer le serveur de développement
php artisan serve
```

L'application est accessible sur **http://127.0.0.1:8000**

---

## Compte de démonstration

| Champ | Valeur |
|---|---|
| Email | `admin@biloki.fr` |
| Mot de passe | `password` |

---

## Données de démonstration

Les seeders créent automatiquement :
- **1 utilisateur** administrateur
- **15 produits** dans 7 catégories (certains en rupture ou stock faible)
- **8 clients** avec coordonnées variées
- **20 mouvements de stock** (entrées et sorties)

---

## Fonctionnalités

| Module | Description |
|---|---|
| **Dashboard** | KPIs temps réel : total produits, ruptures, stock faible, valeur totale, clients, mouvements |
| **Produits** | CRUD complet avec recherche, pagination, badge de statut (OK / Faible / Rupture) |
| **Stock** | Enregistrement de mouvements (entrée/sortie) avec validation du stock disponible |
| **Clients** | CRUD complet avec recherche (nom + email) et pagination |
| **Profil** | Modification du nom/email et du mot de passe |

---

## Structure des branches

| Branche | Contenu |
|---|---|
| `main` | Code final livré |
| `feature/setup` | Initialisation Laravel + Inertia + shadcn-vue |
| `feature/auth` | Authentification Breeze, thème sombre, redirection `/` → login |
| `feature/models` | Migrations et modèles (Product, StockMovement, Client) |
| `feature/layout` | AdminLayout, sidebar, flash messages (Sonner) |
| `feature/products` | CRUD produits avec Form Requests |
| `feature/stock` | Mouvements de stock avec transaction DB atomique |
| `feature/clients` | CRUD clients |
| `feature/dashboard` | Dashboard avec KPIs dynamiques |
| `polish/ux` | États vides, transitions de page, sidebar responsive |
| `docs/delivery` | README, seeders, nettoyage du code mort |

---

## Commandes utiles

```bash
# Réinitialiser la base et re-seeder
php artisan migrate:fresh --seed

# Démarrer le serveur PHP
php artisan serve

# Compiler les assets (production)
npm run build

# Mode développement avec HMR
npm run dev
```
