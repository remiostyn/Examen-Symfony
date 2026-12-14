# Les contrôleurs

## Le trajet d'une requête
1. Le navigateur demande `/vente`.
2. `public/index.php` (le **front controller**) démarre le `Kernel`.
3. Le routeur trouve la route `#[Route('/vente')]`.
4. Symfony appelle `CarController::index()` en lui donnant les objets demandés en paramètres (`CarRepository $repo`).
5. Le contrôleur récupère les données et appelle `render()` avec un template et un tableau de variables.
6. Twig produit le HTML, renvoyé dans un objet `Response`.

## `HomeController`
- `index()` (`/`) : envoie les 3 dernières voitures à la page d'accueil.
- `credits()` (`/credits-photos`) : affiche les auteurs des photos (les licences Creative Commons l'exigent).

## `CarController`
### `index()` : `/vente`
Toutes les voitures, la plus récente en premier.

### `create()` : `/vente/ajouter`
1. `new Car()` : une voiture vide.
2. `createForm(CarType::class, $car)` : le formulaire lié à cet objet.
3. `handleRequest($request)` : si le formulaire a été envoyé, Symfony remplit `$car` avec les données.
4. `isSubmitted() && isValid()` : envoyé et sans erreur (`Assert`).
5. L'image de couverture est déplacée par `FileUploader`, son nom est mis dans `coverImage`.
6. Pour chaque ligne de la galerie : `$imageForm->getData()` donne l'objet `Image`, `$imageForm->get('file')->getData()` donne le fichier.
7. `persist($car)` prépare l'enregistrement, `flush()` exécute le SQL. Les images suivent grâce à `cascade: ['persist']`.
8. `addFlash()` prépare le message vert, `redirectToRoute()` envoie vers la fiche.
9. En cas d'erreur sur un fichier (`FileException`), on ajoute une erreur au formulaire.

La route `/vente/ajouter` est écrite **avant** `/vente/{slug}`, sinon le mot « ajouter » serait pris pour un slug.

Quand le formulaire contient des erreurs, Symfony renvoie la page avec le code HTTP 422.

### `show()` : `/vente/{slug}`
`#[MapEntity(mapping: ['slug' => 'slug'])] Car $car` : Symfony cherche la voiture dont le slug correspond à l'adresse. S'il n'en trouve pas, il renvoie automatiquement une page 404.
