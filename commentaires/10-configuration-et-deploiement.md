# Configuration et mise en ligne

## `.env` et `.env.local`
- `.env` contient les valeurs par défaut, dont `DATABASE_URL` (WAMP : `root` sans mot de passe).
- `.env.local` remplace ces valeurs sur une machine précise et ne va jamais sur GitHub : il contient le vrai mot de passe en ligne.
- `APP_ENV=prod` : mode production (pas de barre de debug, erreurs cachées, cache).

## `config/services.yaml`
- `uploads_directory` : le dossier des images envoyées.
- `autowire: true` : Symfony injecte les dépendances selon le type des paramètres.

## `config/packages/doctrine.yaml`
`default_table_options: engine: InnoDB` : WAMP crée les tables en MyISAM par défaut. MyISAM limite les clés à 1000 octets (le slug unique en utf8mb4 fait 1020 octets) et ignore les clés étrangères. La migration précise aussi `ENGINE = InnoDB`.

## `config/packages/twig.yaml`
`form_themes: ['bootstrap_5_layout.html.twig']` : tous les formulaires utilisent Bootstrap.

## `.htaccess`
- `public/.htaccess` : toute adresse qui n'est pas un vrai fichier (CSS, image...) est envoyée à `index.php`, donc à Symfony.
- `.htaccess` à la racine (en ligne) : InfinityFree impose `htdocs` comme racine, alors que Symfony attend `public/`. Toutes les adresses sont réécrites vers `public/`, et les autres dossiers (`src`, `vendor`, `.env.local`) sont inaccessibles.
- Les lignes `Options` du fichier d'origine de Symfony ont été retirées : InfinityFree les interdit (erreur 500 `Options not allowed here`).

## `php.ini` et `public/.user.ini`
Montent la taille maximale des envois (5 Mo par image, 40 Mo par formulaire).

## Problèmes rencontrés pendant la mise en ligne
1. **Clé trop longue (1071)** : tables MyISAM, réglé avec InnoDB.
2. **Erreur 500 `.htaccess`** : directive `Options` interdite, `.htaccess` simplifié.
3. **FTP trop lent** (6 500 fichiers dans `vendor`) : envoi d'une seule archive, décompressée sur le serveur par un script temporaire.
4. **Cache** : après une modification en ligne, il faut supprimer `var/cache/prod`.
