
# SpendWise

## Présentation du projet

SpendWise est une application web de gestion et de suivi des dépenses personnelles et professionnelles.

Elle permet aux utilisateurs de gérer leurs revenus, leurs dépenses, leurs catégories de transactions et leurs budgets mensuels, tout en consultant des statistiques financières.

Ce projet académique est réalisé par un trinôme dans le cadre d'un contrôle commun à trois modules :

- Conception des systèmes d'information : Merise 1 et Merise 2.
- Développement numérique : HTML, CSS et JavaScript.
- Développement PHP : framework Laravel.

## Fonctionnalités

- Inscription et authentification des utilisateurs.
- Tableau de bord financier.
- Gestion des catégories.
- Ajout, modification et suppression des transactions.
- Gestion des revenus et des dépenses.
- Distinction entre transactions personnelles et professionnelles.
- Filtrage des transactions par type, domaine et période.
- Gestion des budgets mensuels.
- Suivi du dépassement du budget.
- Consultation des statistiques et graphiques.
- Interface responsive adaptée aux ordinateurs et aux mobiles.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des interfaces |
| CSS3 | Mise en forme et design |
| JavaScript | Interactivité |
| Bootstrap | Composants et interface responsive |
| Chart.js | Graphiques statistiques |
| PHP | Développement côté serveur |
| Laravel 13 | Framework backend |
| Blade | Moteur de templates |
| Eloquent ORM | Manipulation des données |
| MySQL / MariaDB | Base de données |
| XAMPP | Environnement de développement local |
| Merise | Analyse et conception |
| Git et GitHub | Gestion des versions |

## Architecture du projet

L'application repose sur l'architecture MVC (Modèle, Vue, Contrôleur).

- Modèle : gestion des données et des relations.
- Vue : affichage des interfaces utilisateur avec Blade.
- Contrôleur : traitement des requêtes et logique métier.

## Structure du projet

```text
SpendWise/
├── app/
│   ├── Http/Controllers/
│   └── Models/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   └── js/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## Base de données

La base de données spendwise contient quatre tables métier principales :

- utilisateurs
- categories
- transactions
- budgets

Elle contient également les tables techniques nécessaires au fonctionnement de Laravel.

## Prérequis

- PHP compatible avec Laravel 13 (projet développé avec PHP 8.5.13).
- Composer.
- MySQL ou MariaDB.
- XAMPP ou environnement équivalent.
- Git.
- Extensions PHP pdo_mysql et intl activées.
- Node.js et npm pour compiler les ressources frontend si nécessaire.

## Guide d'installation

### 1. Cloner le projet

```bash
git clone -b laravel https://github.com/oumaimajallouli11-glitch/SpendWise.git
cd SpendWise
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances frontend

```bash
npm ci
npm run build
```

### 4. Créer le fichier de configuration

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

### 5. Créer la base de données

Démarrer MySQL dans XAMPP, puis créer une base de données vide nommée spendwise dans phpMyAdmin.

### 6. Configurer le fichier .env

```env
APP_NAME=SpendWise
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8080
APP_LOCALE=fr

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spendwise
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Adapter les paramètres MySQL selon l'environnement local.

### 7. Générer la clé de l'application

```bash
php artisan key:generate
```

### 8. Créer les tables et les données de démonstration

Sur une base de données vide :

```bash
php artisan migrate --seed
```

### 9. Lancer l'application

```bash
php artisan serve --host=127.0.0.1 --port=8080
```

Accéder à l'application :

http://127.0.0.1:8080

## Compte de démonstration

- Email : demo@spendwise.ma
- Mot de passe : SpendWise123

Ce compte contient uniquement des données fictives destinées à la démonstration académique. Il ne doit pas être utilisé en production.

## Sécurité

L'application utilise les mécanismes suivants :

- Hachage des mots de passe.
- Authentification et gestion des sessions.
- Protection CSRF des formulaires.
- Validation des données côté serveur.
- Protection des routes nécessitant une authentification.
- Séparation des données par utilisateur.
- Contraintes d'intégrité de la base de données.

## Gestion des versions

Le dépôt GitHub contient deux branches :

- main : version initiale développée en PHP natif.
- laravel : version développée avec le framework Laravel.

## Objectifs pédagogiques

- Appliquer la méthode Merise.
- Concevoir une base de données relationnelle.
- Développer une interface ergonomique et responsive.
- Comprendre l'architecture MVC.
- Utiliser les modèles, contrôleurs, vues et migrations Laravel.
- Manipuler les données avec Eloquent ORM.
- Utiliser Git et GitHub pour la gestion du code source.

## Contexte académique

Projet réalisé en trinôme.

Année universitaire : 2026-2027.

## Conclusion

SpendWise rassemble les connaissances acquises en conception, développement numérique et programmation PHP dans une application de gestion financière personnelle et professionnelle.
