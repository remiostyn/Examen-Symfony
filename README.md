# Garage du Centre

Site en ligne : http://garage-remi.gamer.gd

Le code ne contient pas de commentaires : les explications de chaque fichier sont dans le dossier [commentaires](commentaires/README.md).

Projet d'examen Symfony 8.2 (PHP 8.4 minimum) : présentation d'un garage, voitures en vente, fiche détaillée avec galerie et ajout d'une voiture.

| Page | Adresse | Méthode |
| --- | --- | --- |
| Accueil | `/` | `HomeController::index` |
| Crédits photos | `/credits-photos` | `HomeController::credits` |
| Vente | `/vente` | `CarController::index` |
| Ajouter une voiture | `/vente/ajouter` | `CarController::create` |
| Fiche d'une voiture | `/vente/{slug}` | `CarController::show` |

## Installation en local

1. Démarrer WAMP. La connexion est dans `.env` : `root` sans mot de passe, port 3306.
2. Dans le dossier du projet :

```
composer install
npm install
npm run dev
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
symfony server:start
```

Le site est sur http://127.0.0.1:8000.

## Déploiement

À vérifier chez l'hébergeur : **PHP 8.4 ou plus**, les extensions `pdo_mysql`, `intl`, `mbstring`, `fileinfo`, et la possibilité de faire pointer le domaine vers le dossier **`public/`**.

### 1. Préparer les fichiers

`npm run build` crée `public/build` (CSS et JS minifiés). Ce dossier n'est pas sur Git : il faut l'envoyer aussi.

### 2. Base de données

Créer une base MySQL chez l'hébergeur. Puis, au choix :

- avec SSH : `php bin/console doctrine:migrations:migrate` (tables vides) ;
- avec phpMyAdmin : exporter la base locale `garage` et l'importer en ligne (tables et voitures de démonstration).

Les fixtures sont réservées au développement, elles ne tournent pas en production.

### 3. Configuration

Créer sur le serveur un fichier `.env.local` (jamais sur Git) :

```
APP_ENV=prod
APP_SECRET=une_longue_chaine_aleatoire
DATABASE_URL="mysql://UTILISATEUR:MOTDEPASSE@HOTE:3306/BASE?serverVersion=VERSION&charset=utf8mb4"
```

- `APP_SECRET` : `php -r "echo bin2hex(random_bytes(16));"`
- `serverVersion` : la version affichée par phpMyAdmin, par exemple `8.0.32` ou `10.11.2-MariaDB`.
- Les caractères spéciaux du mot de passe doivent être encodés (`@` devient `%40`, `#` devient `%23`).

### 4. Envoyer le projet

Avec SSH : envoyer le projet sans `vendor`, `node_modules` et `var`, puis sur le serveur :

```
APP_ENV=prod composer install --no-dev --optimize-autoloader
php bin/console cache:clear
```

Sans SSH (FTP) : faire une copie du projet, y créer le `.env.local` de production, lancer `composer install --no-dev --optimize-autoloader` dans cette copie, puis l'envoyer avec `vendor` mais sans `node_modules` ni `var/cache`.

### 5. Dysfonctionnements fréquents

| Problème | Cause probable | Solution |
| --- | --- | --- |
| Erreur 500 | Lire `var/log/prod.log`, qui contient l'erreur exacte | Corriger selon le message |
| Erreur 500 dès l'ouverture | PHP trop ancien ou `vendor` absent | Passer en PHP 8.4, refaire `composer install` |
| L'accueil marche, les autres pages donnent 404 | `public/.htaccess` non envoyé (fichier caché) ou `mod_rewrite` inactif | Renvoyer le fichier |
| Liste de fichiers ou erreur 403 | Le domaine ne pointe pas sur `public/` | Changer le dossier racine |
| `Access denied` ou `Connection refused` | `DATABASE_URL` incorrecte | Vérifier hôte, utilisateur, mot de passe |
| `Table ... doesn't exist` | Migrations non lancées | Lancer les migrations ou importer la base |
| `1071 La clé est trop longue` | Tables créées en MyISAM | Déjà corrigé : la migration impose `ENGINE = InnoDB` |
| Erreur 500 « htaccess », `Options not allowed here` | L'hébergeur gratuit interdit la directive `Options` (InfinityFree) | Utiliser le `.htaccess` simplifié de `mise-en-ligne/htdocs/public` |
| Envoi FTP très lent ou coupé | Des milliers de petits fichiers dans `vendor` | Envoyer `vendor` en une archive et la décompresser sur le serveur |
| Page sans style, ou erreur `entrypoints.json` | `public/build` manquant | `npm run build` puis renvoyer le dossier |
| Une modification n'apparaît pas | Cache de production | Vider `var/cache/prod` |
| Image non enregistrée | `public/uploads` non accessible en écriture | Droits 755 ou 775 sur le dossier |
| Image refusée car trop lourde | Limites PHP | Vérifier `public/.user.ini` ou le panneau PHP |
| « Le jeton CSRF est invalide » en HTTPS | Le site est derrière un proxy | Ajouter `SYMFONY_TRUSTED_PROXIES=private_ranges` (ou l'IP du proxy) dans `.env.local` |

## Pour l'oral : où trouver chaque notion

### POO

| Notion | Dans le projet | À retenir |
| --- | --- | --- |
| Classe et objet | `new Car()` dans `CarController::create` | `Car` est le plan, `$car` est une instance |
| Encapsulation | Propriétés `private`, getters et setters de `Car` | On n'accède jamais directement aux données |
| Interface fluide | `return $this` dans les setters | Permet d'enchaîner `->setBrand()->setModel()` dans les fixtures |
| Constructeur | `Car::__construct` | Méthode magique : initialise la collection d'images |
| Héritage | `CarType` et `ImageType` étendent `ApplicationType` | `getConfiguration()` est écrite une seule fois |
| Classe abstraite | `abstract class ApplicationType` | Ne s'instancie pas, sert de base |
| `final` | `final class CarController` | On ne peut pas en hériter |
| `protected` | `getConfiguration()` | Accessible dans la classe et ses enfants |
| Constantes | `Car::FUELS`, `self::FUELS` | Appartiennent à la classe, pas à l'objet |
| Interface | `SluggerInterface`, `EntityManagerInterface` | On dépend d'un contrat, pas d'une classe précise |
| Exception | `try / catch (FileException)` dans `create` | Une erreur d'envoi affiche un message au lieu de planter |
| Typage | `?int`, `: Response`, `: static` | `?` veut dire « ou null » |
| Namespace | `App\Entity`, `App\Form` | Correspond au dossier dans `src` (PSR-4) |
| Trait | Aucun créé | Réutiliser du code sans héritage : savoir l'expliquer avec le cours |

### Symfony

- **MVC** : modèle = `Entity` et `Repository`, vue = `templates`, contrôleur = `Controller`.
- **Trajet d'une requête** : `public/index.php`, puis `Kernel`, la route trouve le contrôleur, qui demande les données au repository, passe un tableau à Twig et renvoie une `Response`.
- **Injection de dépendances** : il suffit de typer un argument (`CarRepository $repo`), le conteneur de services fournit l'objet. `FileUploader` est un service créé pour ce projet.
- **Doctrine** : `persist()` prépare l'enregistrement, `flush()` exécute le SQL. Une migration décrit un changement de la structure de la base.
- **Relation** : une voiture a plusieurs images (`OneToMany`), une image a une voiture (`ManyToOne`). C'est `Image` qui porte la clé étrangère `car_id`.
- **`cascade: ['persist']`** : enregistrer la voiture enregistre ses images. **`orphanRemoval`** : une image retirée de sa voiture est supprimée.
- **`PrePersist`** : `initializeSlug()` est appelée automatiquement avant l'insertion.
- **`MapEntity`** : Symfony cherche la voiture avec le slug de l'adresse, sinon 404.
- **Ordre des routes** : `/vente/ajouter` est avant `/vente/{slug}`, sinon « ajouter » serait lu comme un slug.
- **Formulaire** : `handleRequest()` remplit l'objet `$car`, `isValid()` vérifie les contraintes `Assert`.
- **`mapped => false`** : le champ fichier n'existe pas dans l'entité, qui ne garde que le nom du fichier.
- **`CollectionType`** : `data-prototype` contient une ligne vide, copiée par `assets/js/car.js`. `by_reference => false` oblige Symfony à passer par `addImage()`.
- **Sécurité** : Twig échappe les variables (faille XSS), le formulaire a un jeton CSRF, Doctrine utilise des requêtes préparées (injection SQL), le type réel des images est vérifié.
- **Webpack Encore** : regroupe et minifie `assets/` dans `public/build`.

## Choix à connaître

- La page d'ajout est publique, car le sujet ne demande pas de connexion. Sur un vrai site, elle serait protégée avec `#[IsGranted('ROLE_ADMIN')]`.
- Le prix et le kilométrage sont des entiers, pour éviter les erreurs d'arrondi des `float`.
- `uniqid()` dans le slug permet de vendre deux fois le même modèle.
