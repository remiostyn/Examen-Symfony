# Fiche de révision pour l'oral

Dans l'ordre des notes prises au cours. Pour chaque sujet : la définition, un exemple du cours, puis où le montrer dans le projet.
Les phrases entre guillemets sont des réponses à savoir dire.

---

## 1. C'est quoi une classe ? Qu'y a-t-il dedans ?

> « Une classe est un plan qui décrit un type d'objet. Elle contient des propriétés, qui sont les données, et des méthodes, qui sont les actions. À partir d'une classe, on crée des objets avec `new`. »

Dans une classe on trouve :
| Élément | Exemple dans `src/Entity/Car.php` |
| --- | --- |
| Des **propriétés** (attributs), avec une visibilité et un type | `private ?string $brand = null;` |
| Des **méthodes** | `getBrand()`, `setBrand()`, `getFullName()` |
| Un **constructeur** (`__construct`) | crée la collection vide d'images |
| Des **constantes** | `public const FUELS = [...]` |
| Des **attributs PHP** (`#[...]`) lus par Symfony et Doctrine | `#[ORM\Column]`, `#[Assert\NotBlank]` |

- **Objet / instance** : `$car = new Car();` dans `CarController::create`. Les fixtures créent 6 objets `Car` avec la même classe.
- **`$this`** : l'objet en cours, dans `return $this->brand;`.
- **Visibilité** : `public` (partout), `protected` (la classe et ses enfants), `private` (la classe seule).
- **Encapsulation** : les propriétés sont `private`. On passe par les getters et setters, la classe garde le contrôle de ses données.

## Et une variable ?

> « Une variable est un nom qui contient une valeur. En PHP elle commence par `$`. Elle peut contenir un texte, un nombre, un tableau ou un objet. »

- `$car` contient un objet, `$cars` un tableau, `$i` un nombre.
- Une **propriété** est une variable qui appartient à un objet : `$this->price`.

---

## 2. Le typage

> « Typer, c'est imposer le type d'un paramètre, d'une propriété ou de ce que renvoie une fonction. Si le type ne correspond pas, PHP lance une erreur. »

| Où | Syntaxe | Dans le projet |
| --- | --- | --- |
| Paramètre | `function upload(UploadedFile $file)` | `FileUploader::upload` |
| Propriété | `private ?int $km = null;` | `Car` |
| Retour | `function getFullName(): string` | `Car` |

Types principaux : `string`, `int`, `float`, `bool`, `array`, un objet (`Car`, `Response`), `null`.

- **`?int`** : un entier **ou** `null` (raccourci de `null|int`). Les propriétés de `Car` sont `?` car elles valent `null` tant que le formulaire n'est pas rempli.
- **Union** : `int|float`, avec le pipe `|` : l'un ou l'autre type est accepté.
- **`void`** : la fonction ne renvoie rien. `initializeSlug(): void`, `buildForm(...): void`.
- **`static`** : renvoie l'objet lui-même. Les setters font `return $this;`, ce qui permet d'enchaîner `->setBrand()->setModel()`.

## Que veut dire `: Response` ?

```php
public function index(CarRepository $repo): Response
```

> « C'est le type de retour : la méthode est obligée de renvoyer un objet de la classe `Response` de Symfony. Une `Response` représente la réponse HTTP envoyée au navigateur : le contenu HTML, le code (200, 404, 422...) et les en-têtes. `render()` et `redirectToRoute()` construisent cet objet pour nous. »

- `render('car/index.html.twig', [...])` : une `Response` avec le HTML de Twig, code 200.
- `redirectToRoute('cars_show', [...])` : une `RedirectResponse` (classe enfant de `Response`), code 302.
- Dans `CarController index(CarRepository $repo)` : `CarRepository` est le type du paramètre. Symfony voit ce type et donne automatiquement le bon objet (injection de dépendances).

---

## 3. !!! Le design pattern MVC, transposé dans Symfony

> « MVC veut dire Modèle - Vue - Contrôleur. C'est une façon d'organiser le code en séparant les données, l'affichage et la logique dans des fichiers différents. Le contrôleur est le chef d'orchestre : il reçoit la demande, demande les données au modèle, puis les donne à la vue. »

| Rôle | Dans le cours | Dans Symfony | Dans le projet |
| --- | --- | --- | --- |
| **Modèle** : les données, les requêtes SQL | `model.php`, `getPosts()` | Entités + Repositories + Doctrine | `src/Entity/Car.php`, `Image.php`, `src/Repository/CarRepository.php` |
| **Vue** : l'affichage, presque aucun calcul | `listPostsView.php` | Templates **Twig** | `templates/car/index.html.twig`, `show.html.twig` |
| **Contrôleur** : les décisions | `controller.php`, `listPosts()` | Classes dans `src/Controller` | `CarController::index()`, `show()`, `create()` |
| **Routeur / contrôleur frontal** | `index.php` qui teste `$_GET['action']` | `public/index.php` + attributs `#[Route]` | `#[Route('/vente', name: 'cars_index')]` |
| Fichiers publics | `public/` | `public/` | `public/build`, `public/uploads` |

### Exemple complet : la page `/vente`
1. Le navigateur demande `/vente`.
2. `public/index.php` reçoit **toutes** les requêtes (grâce au `.htaccess`) : c'est le contrôleur frontal.
3. Le **routeur** de Symfony trouve `#[Route('/vente')]` et appelle `CarController::index()`.
4. Le **contrôleur** demande les données au modèle : `$repo->findBy([], ['id' => 'DESC'])`. Il ne sait pas comment elles sont récupérées.
5. Le **modèle** (Doctrine) traduit en SQL `SELECT * FROM car ORDER BY id DESC` et renvoie des objets `Car`.
6. Le contrôleur passe ces objets à la **vue** : `render('car/index.html.twig', ['cars' => $cars])`.
7. La vue boucle sur les voitures avec `{% for car in cars %}` et produit le HTML.
8. Le contrôleur renvoie la `Response` au navigateur.

Ordre pour ajouter une fonctionnalité (comme dans le cours) : le modèle (`make:entity` puis migration), le contrôleur, la vue, la route.

Avantages : code rangé, chaque fichier a un rôle, on peut changer l'affichage sans toucher aux données.

---

## 4. Les traits

> « Un trait est un morceau de code (méthodes, propriétés) que l'on peut réutiliser dans plusieurs classes avec `use`. C'est utile car une classe ne peut hériter que d'une seule classe mère, alors qu'elle peut utiliser plusieurs traits. »

```php
trait HTMLFormater
{
    public function format($text)
    {
        return '<p>'.nl2br($text).'</p>';
    }
}

class Mailer
{
    use HTMLFormater;
}
```

- Plusieurs traits : `use HTMLFormater, TextFormater;`
- Conflit de noms : `HTMLFormater::format insteadof TextFormater;`
- Priorités : **la classe** l'emporte sur le trait, **le trait** l'emporte sur la classe mère.
- `as` change la visibilité ou copie une méthode sous un autre nom : `saySomething as protected sayWhoYouAre;`
- Un trait ne peut pas être instancié.

Dans le projet : on n'a pas créé de trait. Si on le demande, répondre par exemple : « un trait pourrait contenir le code du slug, pour le réutiliser dans plusieurs entités ».

---

## 5. Les exceptions

> « Une exception est une erreur que l'on peut lancer avec `throw` et attraper avec `try` / `catch`, pour afficher un message au lieu d'une erreur fatale. Une exception non attrapée provoque une erreur fatale. »

```php
try {
    // instructions qui peuvent échouer
} catch (Exception $e) {
    echo $e->getMessage();
}
```

- `throw new Exception('message')` lance une exception (un **objet** de la classe `Exception`).
- `getMessage()` donne le message, `getCode()` le code.

Dans le projet, `CarController::create()` :
```php
try {
    $car->setCoverImage($uploader->upload(...));
    ...
} catch (FileException $e) {
    $form->addError(new FormError("Une image n'a pas pu être enregistrée, veuillez réessayer"));
}
```
`move()` (dans `FileUploader`) lance une `FileException` si le fichier ne peut pas être déplacé. On l'attrape pour afficher un message dans le formulaire.

Symfony utilise aussi les exceptions : si le slug n'existe pas, `MapEntity` lance une exception 404, transformée en page « Page introuvable ».

---

## 6. Les interfaces (plus de chances que les traits)

> « Une interface est une classe entièrement abstraite : elle liste des méthodes publiques sans leur code. Une classe qui l'implémente avec `implements` est obligée d'écrire toutes ces méthodes. Elle décrit un comportement, ce qu'un objet sait faire. »

```php
interface Movable
{
    public function move($dest);
}

class Personnage implements Movable
{
    public function move($dest) { ... }
}
```

| | Héritage `extends` | Interface `implements` |
| --- | --- | --- |
| Nombre | Une seule classe mère | Plusieurs interfaces |
| Contenu | Du code | Seulement des signatures (+ constantes) |
| Sens | « est un » (un magicien **est un** personnage) | « sait faire » (une voiture et un personnage **savent** se déplacer) |

- Méthodes toujours `public`. Une interface ne s'instancie pas.
- Une interface peut hériter d'une autre : `interface iB extends iA`.
- **Interfaces prédéfinies** de PHP (vues au cours) : `Iterator` (pour `foreach`), `ArrayAccess` (pour `$obj['cle']`), `Countable` (pour `count()`).

### Dans le projet
- **La collection d'images** : `$car->getImages()` renvoie un objet `ArrayCollection`, qui implémente l'interface `Collection` de Doctrine. `Collection` hérite de `Countable`, `IteratorAggregate` et `ArrayAccess`. C'est pour ça qu'on peut écrire `foreach ($car->getImages() as $image)` et `car.images|length` dans Twig.
- **`EntityManagerInterface $manager`** dans `CarController::create` : on demande un objet qui respecte le contrat (`persist()`, `flush()`), sans dépendre d'une classe précise. Symfony fournit l'`EntityManager` de Doctrine.
- **`SluggerInterface`** dans `FileUploader`.
- **`FormBuilderInterface $builder`** dans `buildForm()`.
- Nos formulaires héritent de `AbstractType`, qui implémente `FormTypeInterface` : c'est le contrat qui garantit que Symfony peut appeler `buildForm()`.

---

## 7. Classe abstraite et mot-clé `final`

> « Une classe abstraite ne peut pas être instanciée : elle sert de plan pour des classes enfants. Si elle a une méthode abstraite, les enfants sont obligés de l'écrire. Une classe `final` ne peut plus avoir d'enfant, et une méthode `final` ne peut pas être redéfinie. »

```php
abstract class Humain
{
    abstract public function setAdresse($ad, $postal, $ville);
}

class Homme extends Humain
{
    public function setAdresse($ad, $postal, $ville) { ... }
}
```

| | Classe abstraite | Interface |
| --- | --- | --- |
| Code | Peut contenir du code et des propriétés | Seulement des signatures |
| Lien | `extends`, un seul parent | `implements`, plusieurs |

Dans le projet :
- `abstract class ApplicationType` : on ne peut pas faire `new ApplicationType()`. Elle donne `getConfiguration()` (en `protected`) à `CarType` et `ImageType`.
- Symfony : `AbstractController`, `AbstractType` et `Fixture` sont abstraites.
- `final class CarController` et `final class HomeController` : on ne peut pas en hériter (générés ainsi par `make:controller`).

---

## 8. Les méthodes magiques

> « Ce sont des méthodes appelées automatiquement quand un événement se produit. Elles commencent toutes par deux underscores `__`. »

| Méthode | Appelée quand... |
| --- | --- |
| `__construct()` | on crée l'objet avec `new` |
| `__set($nom, $valeur)` | on donne une valeur à une propriété inaccessible ou inexistante |
| `__get($nom)` | on lit une propriété inaccessible ou inexistante |
| `__call($nom, $arguments)` | on appelle une méthode inaccessible ou inexistante |
| `__callStatic($nom, $arguments)` | pareil en contexte statique (`MaClasse::methode()`), doit être `static` |
| `__toString()` | on utilise l'objet comme un texte (`echo $objet`) |

Dans le projet :
- `Car::__construct()` crée la collection vide : `$this->images = new ArrayCollection();`
- `FileUploader::__construct()` reçoit le dossier d'envoi et le slugger (promotion de propriétés).
- La `Response` de Symfony a une méthode `__toString()`.

---

## 9. Les commandes Symfony

Voir le détail dans [03-commandes.md](03-commandes.md). L'essentiel :

```
symfony new garage --webapp
symfony server:start
php bin/console make:controller
php bin/console make:entity
php bin/console make:form
php bin/console doctrine:database:create
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
composer require orm-fixtures --dev
composer require fakerphp/faker
npm install
npm run dev / npm run watch / npm run build
```

> « Pour installer le projet : `composer install` et `npm install`, puis `doctrine:database:create`, `doctrine:migrations:migrate` et `doctrine:fixtures:load`. »

---

## Autres questions possibles
- **Asserts** : voir [04-entites-et-asserts.md](04-entites-et-asserts.md). « Les `Assert` sont des règles de validation sur les propriétés de l'entité. Elles sont vérifiées par `$form->isValid()` et affichent un message sous le champ. »
- **Fixtures** : voir [08-fixtures.md](08-fixtures.md). « Les fixtures remplissent la base avec des fausses données pour tester le site. On utilise Faker pour générer les textes. »
- **Différence `persist()` / `flush()`** : `persist()` prépare l'enregistrement, `flush()` exécute vraiment les requêtes SQL.
- **Migration** : un fichier qui contient le SQL pour mettre la base au niveau des entités.
- **Mise en ligne** : voir [10-configuration-et-deploiement.md](10-configuration-et-deploiement.md) et les 3 problèmes rencontrés.
