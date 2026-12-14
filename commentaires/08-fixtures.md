# Les fixtures : `src/DataFixtures/AppFixtures.php`

Les fixtures remplissent la base avec des données de démonstration : `php bin/console doctrine:fixtures:load`.
La commande **vide les tables** avant de les remplir.

## Fonctionnement
- `AppFixtures extends Fixture` et écrit la méthode `load(ObjectManager $manager)`.
- `$cars` est un tableau de 6 voitures. Chaque ligne contient, dans l'ordre : marque, modèle, cylindrée, puissance, carburant, transmission, année, km, prix et le début du nom des photos (`public/uploads/demo`).
- `foreach ($cars as [$brand, $model, ...])` découpe chaque ligne en variables (**déstructuration**).
- **Faker** (`Factory::create('fr_BE')`) invente les textes : nombre de propriétaires, description (`paragraphs(3)`) et 4 options tirées au hasard dans `$options`.
- Pour chaque voiture, 2 images de galerie sont ajoutées avec `addImage()` : vue arrière et intérieur.
- `persist($car)` : les images suivent grâce à `cascade: ['persist']`.
- `flush()` à la fin : tout est écrit en base en une seule fois.

Les fixtures sont réservées au développement (`--dev` dans `composer.json`) : elles ne sont pas installées sur le serveur en ligne. La base en ligne a été remplie en important un export SQL.
