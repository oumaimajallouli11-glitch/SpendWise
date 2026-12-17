# SpendWise

Application web de gestion des dépenses personnelles et professionnelles, réalisée dans le cadre d'un projet académique en trinôme (année universitaire 2026–2027).

SpendWise permet de centraliser les transactions financières, de suivre les budgets mensuels et de consulter les indicateurs financiers dans un espace personnel.

## Fonctionnalités

- Inscription, connexion et déconnexion.
- Gestion des catégories de revenus et de dépenses.
- Ajout, modification et suppression des transactions.
- Distinction entre les domaines personnel et professionnel.
- Filtrage des transactions par type, domaine et période.
- Définition et suivi du budget mensuel, avec alerte de dépassement.
- Tableau de bord et statistiques financières.
- Interface adaptée aux ordinateurs et aux mobiles.

## Technologies

| Partie | Technologies |
| --- | --- |
| Conception | Merise : MCD, MLD, MCT, MCTA, MOT, CVO et MPD |
| Backend | PHP 8.5, Laravel 13, Eloquent, architecture MVC |
| Interface | Blade, HTML, CSS, JavaScript, Bootstrap |
| Base de données | MySQL/MariaDB, phpMyAdmin |
| Développement | Composer, npm, Vite, XAMPP, Git |

## Installation locale

Les instructions ci-dessous concernent la version Laravel du projet (branche `laravel`). Ouvrir un terminal PowerShell dans le dossier qui contient le fichier `artisan`, après avoir récupéré ou extrait le code de la version remise.

### 1. Prérequis

- PHP compatible avec Laravel 13 (PHP 8.5 utilisé pendant le développement).
- Composer 2.
- Node.js et npm.
- XAMPP ou un serveur MySQL/MariaDB local.
- Les extensions PHP requises par Composer, notamment `pdo_mysql`.

Vérifier l'environnement :

```powershell
php -v
composer --version
node -v
npm -v
php -m
```

### 2. Installer les dépendances

```powershell
composer install
npm ci
npm run build
```

### 3. Configurer l'application

Pour une nouvelle installation uniquement, créer le fichier `.env` à partir du modèle et générer la clé :

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Démarrer MySQL dans XAMPP. Démarrer Apache si phpMyAdmin est utilisé. Dans phpMyAdmin (`http://localhost/phpmyadmin`), créer une base vide nommée `spendwise` avec l'interclassement `utf8mb4_unicode_ci`.

Modifier les paramètres correspondants dans `.env` :

```dotenv
APP_NAME=SpendWise
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8080
SESSION_DRIVER=file

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spendwise
DB_USERNAME=root
DB_PASSWORD=
```

Adapter les paramètres de connexion à l'environnement local. Le compte root sans mot de passe est un exemple réservé à un environnement de démonstration XAMPP. Vérifier qu'aucune valeur DB_URL ne remplace les paramètres ci-dessus.

```powershell
php artisan config:clear
```

### 4. Préparer la base de données

Sur une base vide :

```powershell
php artisan migrate
php artisan migrate:status
```

Pour ajouter les données de démonstration, si le seeder est disponible, exécuter une seule fois :

```powershell
php artisan db:seed
```

Une autre méthode consiste à importer l'export SQL complet de la version Laravel remis avec le projet, dans une base vide. Ne pas combiner les deux méthodes sans avoir vérifié l'état des migrations et des données. Ne jamais exécuter `migrate:fresh` sur une base dont les données doivent être conservées.

### 5. Lancer SpendWise

```powershell
php artisan serve --host=127.0.0.1 --port=8080
```

Ouvrir [http://127.0.0.1:8080/connexion](http://127.0.0.1:8080/connexion).

Créer un compte de test à partir de la page d'inscription pour découvrir l'application. Pour arrêter le serveur, utiliser Ctrl+C.

## Structure du projet Laravel

```text
app/
  Http/           # Contrôleurs et traitement des requêtes
  Models/         # Modèles Eloquent
  Providers/      # Fournisseurs de services
config/           # Configuration
database/         # Migrations, factories et seeders
public/           # Point d'entrée et ressources publiques
resources/        # Vues Blade et ressources front-end
routes/           # Définition des routes
storage/          # Journaux, cache et données locales
tests/            # Tests
.env.example      # Modèle de configuration locale
artisan           # Interface en ligne de commande Laravel
composer.json     # Dépendances PHP
package.json      # Dépendances front-end
```

## Modèle de données

Les quatre tables métier sont :

- `utilisateurs` : comptes utilisateur.
- `categories` : catégories de revenus et de dépenses.
- `transactions` : opérations financières liées à un utilisateur et à une catégorie.
- `budgets` : budgets définis par utilisateur, mois et année.

Les tables techniques Laravel complètent cette structure. Chaque utilisateur dispose de ses propres données et le budget est unique par utilisateur et période.

## Vérification fonctionnelle

- [ ] Créer un compte, se connecter et se déconnecter.
- [ ] Créer une catégorie et une transaction de test.
- [ ] Vérifier les modifications, les suppressions et les filtres.
- [ ] Définir un budget et vérifier le calcul du budget restant et son dépassement.
- [ ] Consulter les indicateurs du tableau de bord et les statistiques.
- [ ] Vérifier l'affichage mobile.

## Documentation et soutenance

Le dossier de remise académique contient l'analyse des besoins, les modèles Merise, la base de données, le code source, les captures d'écran, le rapport, la présentation de soutenance et le guide d'installation.

## Sécurité et dépannage

- Ne pas ajouter le fichier `.env`, les mots de passe, les clés ni les journaux contenant des données personnelles au dépôt Git.
- En cas d'erreur de connexion, vérifier MySQL, le port et la configuration `.env`.
- En cas d'erreur Vite, relancer `npm ci` puis `npm run build`.
- En cas d'erreur d'extension PHP, utiliser `php --ini` et `php -m`.
- En cas d'erreur interne, consulter les journaux dans `storage/logs/`.
- Le mode debug et les identifiants locaux doivent être adaptés avant tout déploiement public.

## Ressources

- [Documentation Laravel 13](https://laravel.com/docs/13.x/installation)
- [Migrations](https://laravel.com/docs/13.x/migrations)
- [Seeders](https://laravel.com/docs/13.x/seeding)
