# Garage du Centre

Site en ligne : http://garage-remi.gamer.gd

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
