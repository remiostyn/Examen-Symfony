# Les bases de la POO dans le projet

## Variable
Une variable est un nom qui contient une valeur. En PHP elle commence par `$`.
- `$car = new Car();` dans `CarController::create` : la variable `$car` contient un objet.
- `$form`, `$request`, `$image` sont aussi des variables.

Une variable peut être **typée** : `?int $id` veut dire « un entier ou `null` ». Le type est vérifié par PHP.

## Classe
Une classe est un **plan** (un moule). Elle décrit :
- des **propriétés** (les données) : `$brand`, `$model`, `$price`...
- des **méthodes** (les actions) : `getBrand()`, `setBrand()`, `getFullName()`...

`class Car` dans `src/Entity/Car.php` décrit ce qu'est une voiture.

## Objet (ou instance)
Un objet est une voiture précise, construite à partir du plan : `new Car()`.
On peut créer autant d'objets que l'on veut avec la même classe : les fixtures créent 6 objets `Car`.

## `$this`
Dans une méthode, `$this` désigne l'objet sur lequel on travaille : `return $this->brand;`.

## Encapsulation
Les propriétés sont `private` : on ne peut pas les modifier directement depuis l'extérieur.
On passe par les **getters** (lire) et **setters** (modifier). Avantage : la classe garde le contrôle de ses données.

Visibilités :
- `public` : accessible partout ;
- `protected` : dans la classe et ses classes enfants (`getConfiguration()` dans `ApplicationType`) ;
- `private` : seulement dans la classe.

## Interface fluide
Les setters font `return $this;`, ce qui permet d'enchaîner : `$car->setBrand('BMW')->setModel('320d')`.
Le type de retour `static` veut dire « un objet de cette classe ».

## Constructeur
`__construct()` est appelé automatiquement par `new`. C'est une **méthode magique** (elle commence par `__`).
Dans `Car`, il crée la collection vide d'images : `$this->images = new ArrayCollection();`.
Dans `FileUploader`, le constructeur utilise la **promotion de propriétés** : les paramètres deviennent directement des propriétés.

## Constantes de classe
`Car::FUELS` et `Car::TRANSMISSIONS` appartiennent à la classe, pas à un objet. À l'intérieur de la classe on écrit `self::FUELS`.

## Héritage
`CarType extends ApplicationType` : `CarType` reçoit tout ce qu'a `ApplicationType`, dont `getConfiguration()`.
`ApplicationType extends AbstractType` (classe de Symfony). `CarController extends AbstractController`, ce qui donne `render()`, `createForm()`, `addFlash()`...

## Classe abstraite
`abstract class ApplicationType` : on ne peut pas faire `new ApplicationType()`. Elle sert uniquement de base à d'autres classes.

## `final`
`final class CarController` : aucune classe ne peut hériter de ce contrôleur.

## Namespace et `use`
`namespace App\Entity;` range la classe, comme un dossier. Il correspond au dossier `src/Entity` (norme PSR-4, gérée par Composer).
`use App\Entity\Car;` permet d'écrire `Car` au lieu du nom complet.

## Exceptions
Une exception est une erreur que l'on peut **attraper**.
Dans `CarController::create`, `try { ... } catch (FileException $e)` : si une image n'a pas pu être déplacée, on affiche un message dans le formulaire au lieu d'une page d'erreur.

## Attributs PHP
`#[Route(...)]`, `#[ORM\Column]`, `#[Assert\NotBlank]` sont des **attributs** : des informations ajoutées au code, lues par Symfony et Doctrine.

## Trait
Il n'y en a pas dans ce projet. Un trait regroupe des méthodes réutilisables dans plusieurs classes avec `use NomDuTrait;`, sans passer par l'héritage (qui n'autorise qu'un seul parent).

## Design pattern MVC
- **Modèle** : `src/Entity`, `src/Repository` (les données) ;
- **Vue** : `templates` (l'affichage) ;
- **Contrôleur** : `src/Controller` (reçoit la demande, récupère les données, choisit la vue).
