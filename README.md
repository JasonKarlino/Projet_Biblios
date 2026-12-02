# Projet_Biblios

**Biblios** est une application web de gestion de catalogue de bibliothèque, développée avec Symfony dans le cadre d'un projet OpenClassrooms.

Elle permet de gérer les livres, leurs auteurs, leurs éditeurs et les utilisateurs autorisés à administrer le catalogue. Le projet met aussi en oeuvre l'authentification, les rôles et permissions, la pagination, les formulaires Symfony, Doctrine et les composants UX.

## Fonctionnalités

- Consultation publique du catalogue de livres et de leurs fiches détaillées
- Gestion des livres : création, modification, disponibilité, quantité, prix et métadonnées
- Gestion des auteurs : biographie minimale, date de naissance, date de décès et nationalité
- Gestion des éditeurs
- Gestion des utilisateurs et de leurs rôles
- Inscription des utilisateurs réalisée par un administrateur
- Authentification par e-mail et mot de passe
- Contrôle d'accès basé sur une hiérarchie de rôles
- Validation des données côté entités Symfony
- Pagination du catalogue et des listes d'administration
- Mode maintenance activable depuis le code
- Suivi de la dernière connexion d'un utilisateur
- Support préparé pour les commentaires, Mercure et Messenger

## Technologies

| Domaine | Technologies |
| --- | --- |
| Framework | Symfony 7.3 |
| Langage | PHP 8.2 ou supérieur |
| Base de données | PostgreSQL 16 |
| ORM | Doctrine ORM 3 et migrations Doctrine |
| Templates | Twig |
| Interface | Bootstrap, AssetMapper, Stimulus, Turbo |
| Sécurité | Symfony Security Bundle |
| Pagination | Pagerfanta |
| Fixtures | DoctrineFixturesBundle et Foundry |
| Tests | PHPUnit 12 |
| Temps réel | Mercure |

## Prérequis

- PHP 8.2 ou supérieur
- Composer 2
- PostgreSQL 16, ou Docker avec Docker Compose
- Symfony CLI recommandée pour lancer le serveur local
- Les extensions PHP usuelles de Symfony et Doctrine

## Installation

### 1. Cloner le dépôt

```bash
git clone git@github.com:JasonKarlino/Projet_Biblios.git
cd Projet_Biblios
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer l'environnement

Copiez l'environnement local si nécessaire :

```bash
cp .env .env.local
```

Dans `.env.local`, définissez au minimum une clé d'application :

```dotenv
APP_ENV=dev
APP_SECRET=votre-chaine-secrete
```

Pour utiliser Docker, vous pouvez personnaliser les variables PostgreSQL :

```dotenv
POSTGRES_DB=biblios_manager_db
POSTGRES_USER=biblios_manager_user
POSTGRES_PASSWORD=votre-mot-de-passe
DATABASE_URL="postgresql://${POSTGRES_USER}:${POSTGRES_PASSWORD}@127.0.0.1:5434/${POSTGRES_DB}?serverVersion=16&charset=utf8"
```

Ne commitez jamais les mots de passe, clés JWT ou secrets de production.

### 4. Démarrer les services Docker

```bash
docker compose up -d
```

Cette commande lance PostgreSQL, Mercure et Mailpit. PostgreSQL est exposé sur le port `5434`.

### 5. Préparer la base de données

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate
```

Si vous souhaitez un jeu de données de démonstration :

```bash
php bin/console doctrine:fixtures:load
```

Les fixtures actuelles créent 10 auteurs, 5 éditeurs et 14 livres.

### 6. Lancer l'application

Avec Symfony CLI :

```bash
symfony server:start
```

Puis ouvrez `http://127.0.0.1:8000`.

Sans Symfony CLI :

```bash
php -S 127.0.0.1:8000 -t public
```

## Comptes et autorisations

La gestion des utilisateurs est accessible depuis `/admin/utilisateur`.

La hiérarchie des rôles est définie dans `config/packages/security.yaml` :

| Rôle | Droits hérités |
| --- | --- |
| `ROLE_USER` | Consultation et fonctionnalités de base |
| `ROLE_MODERATEUR` | Hérite de `ROLE_USER` |
| `ROLE_AJOUT_DE_LIVRE` | Hérite de `ROLE_USER` |
| `ROLE_EDITION_DE_LIVRE` | Peut ajouter puis éditer les livres |
| `ROLE_ADMIN` | Accès aux sections d'administration, avec les droits d'édition et de modération |

La création d'un utilisateur passe actuellement par la route protégée `/admin/utilisateur/new`, réservée aux administrateurs.

## Routes principales

| Route | URL | Description |
| --- | --- | --- |
| `app_welcome` | `/` | Page d'accueil |
| `app_login` | `/login` | Connexion |
| `app_logout` | `/logout` | Déconnexion |
| `app_admin_livre_index` | `/catalogue/livres` | Liste paginée du catalogue |
| `app_admin_livre_show` | `/catalogue/livre/{id}` | Fiche d'un livre |
| `app_admin_livre_new` | `/admin/livre/new` | Ajout d'un livre |
| `app_admin_livre_edit` | `/admin/livre/{id}/edit` | Modification d'un livre |
| `app_admin_auteur_index` | `/admin/auteur` | Gestion des auteurs |
| `app_admin_editeur_index` | `/admin/editeur` | Gestion des éditeurs |
| `app_admin_utilisateur_index` | `/admin/utilisateur` | Gestion des utilisateurs |

## Modèle de données

Les principales entités sont :

- `Livre` : titre, image, ISBN, date d'édition, nombre de pages, synopsis, état, prix, quantité, poids, catégorie, langue, statut et créateur
- `Auteur` : nom, prénom, date de naissance, date de décès et nationalité
- `Editeur` : nom ou raison sociale
- `Utilisateur` : e-mail, nom, prénom, rôles, mot de passe chiffré et date de dernière connexion
- `Commentaire` : auteur, e-mail, contenu, dates et statut de publication

Relations principales :

- Un livre appartient à un éditeur.
- Un livre peut avoir plusieurs auteurs et plusieurs commentaires.
- Un auteur peut être associé à plusieurs livres.
- Un utilisateur peut être enregistré comme créateur de plusieurs livres.

## Mode maintenance

Le mode maintenance est contrôlé par la constante `IS_MAINTENANCE` dans `src/EventListener/MaintenanceListener.php`.

```php
public const IS_MAINTENANCE = false;
```

Passez sa valeur à `true` pour afficher `templates/maintenance.html.twig`, puis à `false` pour rétablir l'application.

## Tests

La suite PHPUnit peut être lancée avec :

```bash
php bin/phpunit
```

Avant une validation, il est aussi conseillé d'exécuter :

```bash
php bin/console doctrine:schema:validate
php bin/console lint:twig templates
php bin/console lint:container
```

## Commandes utiles

```bash
# Voir toutes les routes
php bin/console debug:router

# Voir les services autorisés à être injectés
php bin/console debug:container

# Vider le cache
php bin/console cache:clear

# Générer une migration après modification des entités
php bin/console make:migration
php bin/console doctrine:migrations:migrate

# Voir l'état des migrations
php bin/console doctrine:migrations:status

# Recréer les données de démonstration
php bin/console doctrine:fixtures:load
```

## Structure du projet

```text
src/
├── Controller/       Routes HTTP publiques et d'administration
├── DataFixtures/     Jeu de données de démonstration
├── Entity/           Modèle Doctrine
├── Enum/             Catégories, statuts, langues et nationalités
├── EventListener/    Maintenance, langue et dernière connexion
├── Factory/          Factories Foundry pour les fixtures
├── Form/             Formulaires Symfony
├── Repository/       Requêtes Doctrine
├── Security/         Voters de sécurité
└── Story/            Scénarios Foundry
templates/            Templates Twig
assets/               JavaScript, styles et contrôleurs Stimulus
tests/                Tests PHPUnit
migrations/           Historique des migrations Doctrine
config/               Configuration Symfony
public/               Point d'entrée web et fichiers publics
```

## Dépannage

### PostgreSQL n'est pas joignable

Vérifiez les conteneurs et leurs ports :

```bash
docker compose ps
docker compose logs database
```

Assurez-vous que `DATABASE_URL` utilise le port hôte `5434` depuis l'application exécutée hors Docker.

### Un changement d'entité n'est pas visible

Générez puis appliquez une migration :

```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

### Les styles ou contrôleurs JavaScript semblent obsolètes

```bash
php bin/console cache:clear
php bin/console assets:install
php bin/console importmap:install
```

## Licence

Le dépôt utilise une licence `proprietary` dans `composer.json`. Toute réutilisation ou redistribution doit faire l'objet d'une autorisation du propriétaire du projet.
