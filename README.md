# 📋 Gestionnaire de Tâches (Task Manager)

Application web moderne de gestion de tâches développée avec Laravel 10, Vue.js 3, Inertia.js et Livewire 3.

## 🚀 Technologies Utilisées

### Backend
- **Laravel 10** - Framework PHP
- **PHP 8.1+**
- **Laravel Sanctum** - Authentification API
- **Livewire 3** - Composants interactifs
- **MySQL/PostgreSQL** - Base de données

### Frontend
- **Vue.js 3** - Framework JavaScript
- **Inertia.js** - SPA sans API
- **TailwindCSS** - Framework CSS
- **Vite** - Build tool

## Prérequis

- PHP >= 8.1
- Composer
- Node.js >= 18.x et npm
- MySQL/PostgreSQL
- Git

## Installation

### 1. Cloner le projet

```bash
git clone https://github.com/Tanguy-coder/test-fullstack-laravel.git
cd task-manager
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configuration de l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configurer la base de données

Éditer le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Exécuter les migrations

```bash
php artisan migrate
```

### 7. (Optionnel) Générer des données de test

```bash
php artisan db:seed
```

### 8. Compiler les assets

```bash
npm run dev
# ou pour la production
npm run build
```

### 9. Démarrer le serveur

```bash
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`


## Authentification

### Web (Breeze)
- Login/Register via Laravel Breeze
- Sessions web classiques
- Routes protégées avec middleware `auth`

### API (Sanctum)
- Authentification par tokens
- Endpoint de login : `POST /api/login`
- Endpoint de logout : `POST /api/logout`
- Routes protégées avec middleware `auth:sanctum`

## API REST Endpoints

### Authentification

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Réponse :**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com"
        },
        "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
    },
    "message": "Logged in successfully"
}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

### Tâches (Tasks)

Toutes les routes suivantes nécessitent l'authentification Sanctum.

#### Liste des tâches
```http
GET /api/tasks
Authorization: Bearer {token}
```

#### Détails d'une tâche
```http
GET /api/tasks/{id}
Authorization: Bearer {token}
```

#### Créer une tâche
```http
POST /api/tasks
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Nouvelle tâche",
    "description": "Description de la tâche",
    "category_id": 1,
    "user_id": 1,
    "status": "pending",
    "priority": "high",
    "due_date": "2026-02-15",
    "completed_at": null
}
```

#### Modifier une tâche
```http
PUT /api/tasks/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Tâche modifiée",
    "status": "in_progress"
}
```

#### Supprimer une tâche
```http
DELETE /api/tasks/{id}
Authorization: Bearer {token}
```

#### Restaurer une tâche (soft delete)
```http
POST /api/tasks/{id}/restore
Authorization: Bearer {token}
```

#### Filtrer les tâches
```http
GET /api/getTasksByFilter?status=pending&priority=high&per_page=5
Authorization: Bearer {token}
```

**Paramètres de filtrage disponibles :**
- `status` : `pending`, `in_progress`, `completed`
- `priority` : `low`, `medium`, `high`
- `completed` : `true`, `false`
- `search` : Recherche par texte
- `due_date` : `YYYY-MM-DD`
- `per_page` : `1` à `10` (défaut: 10)

### Catégories (Categories)

#### Liste des catégories
```http
GET /api/categories
Authorization: Bearer {token}
```

#### Détails d'une catégorie
```http
GET /api/categories/{id}
Authorization: Bearer {token}
```

#### Créer une catégorie
```http
POST /api/categories
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "Travail",
    "color": "#3B82F6",
    "icon": "briefcase",
    "user_id": 1
}
```

#### Modifier une catégorie
```http
PUT /api/categories/{id}
Authorization: Bearer {token}
```

#### Supprimer une catégorie
```http
DELETE /api/categories/{id}
Authorization: Bearer {token}
```

## Routes Web

### Pages publiques
- `/` - Page d'accueil
- `/login` - Connexion
- `/register` - Inscription

### Pages protégées (authentification requise)
- `/dashboard` - Tableau de bord
- `/tasks` - Liste des tâches (Livewire)
- `/tasks/{id}` - Détails d'une tâche (Inertia)
- `/categories` - Gestion des catégories
- `/profile` - Profil utilisateur

## Tests

### Exécuter tous les tests
```bash
php artisan test
```

### Tests unitaires uniquement
```bash
php artisan test --testsuite=Unit
```

## Frontend (incomplet)

### Composants Livewire
- `TasksList` - Liste des tâches avec pagination
- `QuickTaskForm` - Formulaire rapide de création

### Pages Inertia/Vue
- `Tasks/Index` - Page principale des tâches
- `Tasks/Show` - Détails d'une tâche


## Sécurité

### Autorisations (Policies)
- **TaskPolicy** - Gestion des autorisations pour les tâches (pas totalement fait car je ne connais pas les contraintes metiers)
- **CategoryPolicy** - Gestion des autorisations pour les catégories

### Validation
- Toutes les requêtes sont validées via Form Requests
- Validation côté serveur obligatoire
- Protection CSRF pour les routes web

### Authentification
- Sanctum pour l'API
- Breeze pour le web
- Tokens avec expiration configurable

## Commandes Utiles

### Développement
```bash
# Démarrer le serveur de développement
php artisan serve

# Compiler les assets en mode développement
npm run dev

# Compiler les assets pour la production
npm run build

# Nettoyer le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Base de données
```bash
# Créer une migration
php artisan make:migration create_example_table

# Exécuter les migrations
php artisan migrate

# Rollback
php artisan migrate:rollback

# Créer un seeder
php artisan make:seeder ExampleSeeder

# Exécuter les seeders
php artisan db:seed
```


## Format de Réponse API

### Succès
```json
{
    "success": true,
    "data": { ... },
    "message": "Message de succès"
}
```

### Erreur
```json
{
    "success": false,
    "message": "Message d'erreur"
}
```

### Codes HTTP
- `200` - Succès
- `201` - Créé
- `204` - Supprimé (No Content)
- `400` - Requête invalide
- `401` - Non authentifié
- `403` - Non autorisé
- `404` - Non trouvé
- `422` - Erreur de validation

#
## Documentation

- [Laravel 10 Documentation](https://laravel.com/docs/10.x)
- [Livewire 3 Documentation](https://livewire.laravel.com/docs)
- [Inertia.js Documentation](https://inertiajs.com/)
- [Vue.js 3 Documentation](https://vuejs.org/)
- [TailwindCSS Documentation](https://tailwindcss.com/docs)
- [Laravel Sanctum Documentation](https://laravel.com/docs/10.x/sanctum)


## Choix Techniques

### Architecture en Couches

**Pattern Repository** : Séparation entre la logique métier (Services) et l'accès aux données (Repositories)
- **Avantage** : Facilité de test, possibilité de changer la source de données sans modifier les services
- **Implémentation** : Interfaces (`TaskRepositoryInterface`) + Injection de dépendances

**Services** : Logique métier centralisée
- **Avantage** : Réutilisabilité entre contrôleurs Web et API
- **Structure** : Services délèguent aux Repositories

### Frontend Hybride (Pas complet)

**Livewire 3** pour les composants interactifs (`TasksList`, `QuickTaskForm`)
- **Choix** : Permet des interactions temps réel sans JavaScript complexe
- **Avantage** : Développement rapide, moins de code JavaScript

**Inertia.js + Vue 3** pour les pages (`/tasks`, `/tasks/{id}`)
- **Choix** : SPA moderne sans API séparée
- **Avantage** : Expérience utilisateur fluide, partage de code entre frontend/backend


### Authentification Double

**Laravel Breeze** pour le web (sessions)
- **Choix** : Standard Laravel, simple et sécurisé
- **Usage** : Routes web classiques

**Laravel Sanctum** pour l'API (tokens)
- **Choix** : Solution native Laravel pour l'authentification API
- **Avantage** : Tokens légers, pas besoin de Passport

### Validation et Sécurité

**Form Requests** : Validation centralisée
- **Avantage** : Règles réutilisables, messages d'erreur standardisés
- **Séparation** : `TaskRequest` pour CRUD, `TaskFilterRequest` pour filtres

**Policies** : Autorisations granulaires
- **Implémentation** : `TaskPolicy` et `CategoryPolicy`
- **Avantage** : Logique d'autorisation centralisée et testable

### Base de Données

**Soft Deletes** : Suppression logique
- **Choix** : Permet la restauration, historique des données
- **Usage** : Tâches et catégories peuvent être restaurées

**Relations Eloquent** : `belongsTo` pour User et Category
- **Avantage** : Eager loading possible, requêtes optimisées

### API REST

**Resources** : Transformation des données
- **Choix** : Format JSON standardisé
- **Avantage** : Séparation présentation/logique métier

**Base Controllers** : `BaseApiController` et `BaseWebController`
- **Avantage** : Réponses standardisées, moins de duplication

##  Points Bloquants 

### 1. Intégration Livewire + Inertia

**Problème** : Difficulte a combiner les deux frameworks, donc le frontend n'est pas complet.


