# Les commandes

`php bin/console` liste toutes les commandes. `symfony console` fait la même chose avec le Symfony CLI.

## Projet
| Commande | Rôle |
| --- | --- |
| `symfony new garage --webapp` | Créer un projet Symfony complet |
| `composer install` | Installer les dépendances PHP listées dans `composer.json` (dossier `vendor`) |
| `composer require cocur/slugify` | Ajouter une bibliothèque |
| `composer require orm-fixtures --dev` | Ajouter les fixtures, seulement pour le développement |
| `symfony server:start` | Lancer le serveur local (http://127.0.0.1:8000) |
| `php bin/console cache:clear` | Vider le cache |
| `php bin/console debug:router` | Lister les routes |

## Maker (génère du code)
| Commande | Rôle |
| --- | --- |
| `php bin/console make:controller CarController` | Créer un contrôleur et son template |
| `php bin/console make:entity Car` | Créer ou compléter une entité (propriétés, relations) |
| `php bin/console make:form CarType` | Créer un formulaire lié à une entité |
| `php bin/console make:fixtures` | Créer une classe de fixtures |

## Doctrine (base de données)
| Commande | Rôle |
| --- | --- |
| `php bin/console doctrine:database:create` | Créer la base indiquée dans `DATABASE_URL` (`.env`) |
| `php bin/console make:migration` | Comparer les entités et la base, et écrire le SQL dans `src/Migrations` |
| `php bin/console doctrine:migrations:migrate` | Exécuter les migrations pas encore jouées |
| `php bin/console doctrine:fixtures:load` | Vider les tables et les remplir avec les fixtures |
| `php bin/console doctrine:schema:validate` | Vérifier que les entités et la base correspondent |
| `php bin/console doctrine:database:drop --force` | Supprimer la base |

Ordre pour installer le projet : `database:create`, puis `migrations:migrate`, puis `fixtures:load`.

## npm et Webpack Encore
| Commande | Rôle |
| --- | --- |
| `npm install` | Installer les dépendances JS listées dans `package.json` (dossier `node_modules`) |
| `npm install bootstrap` | Ajouter Bootstrap |
| `npm run dev` | Compiler `assets/` vers `public/build` |
| `npm run watch` | Recompiler à chaque modification |
| `npm run build` | Compiler pour la production (fichiers minifiés et versionnés) |
