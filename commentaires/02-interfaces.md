# Les interfaces

## Définition
Une interface est un **contrat** : une liste de méthodes publiques, sans leur code.
Une classe qui l'implémente (`implements`) est **obligée** d'écrire toutes ces méthodes.

```php
interface Movable
{
    public function move(string $destination): void;
}

class Voiture implements Movable
{
    public function move(string $destination): void
    {
        // ...
    }
}
```

## Différences avec l'héritage
| Héritage (`extends`) | Interface (`implements`) |
| --- | --- |
| Un seul parent | Plusieurs interfaces possibles |
| Le parent donne du code | L'interface ne donne que des signatures |
| Relation « est un » (un magicien est un personnage) | Relation « sait faire » (une voiture et un personnage savent se déplacer) |

Une interface ne peut pas être instanciée (`new` impossible). Ses méthodes sont toujours `public`.

## Où sont-elles dans le projet ?
On ne crée pas d'interface nous-mêmes, mais on en **utilise** plusieurs de Symfony :

| Interface | Où | Pourquoi |
| --- | --- | --- |
| `EntityManagerInterface` | `CarController::create` | Pour `persist()` et `flush()` |
| `SluggerInterface` | `FileUploader` | Pour nettoyer le nom du fichier |
| `FormBuilderInterface` | `CarType::buildForm`, `ImageType::buildForm` | Pour ajouter les champs |
| `ObjectManager` (interface) | `AppFixtures::load` | Pour enregistrer les fixtures |

## Pourquoi typer avec une interface ?
Dans `public function create(..., EntityManagerInterface $manager)`, on demande « n'importe quel objet qui respecte le contrat », pas une classe précise.
Le conteneur de services de Symfony choisit la classe réelle (ici `EntityManager` de Doctrine).
Si demain la classe change, notre code ne change pas : c'est le **découplage**.

## Interfaces implémentées sans le voir
- `$car->getImages()` renvoie une `ArrayCollection`, qui implémente l'interface `Collection` de Doctrine. `Collection` hérite des interfaces prédéfinies de PHP `Countable`, `IteratorAggregate` et `ArrayAccess` : c'est ce qui permet `foreach` et `|length` sur la galerie.
- `AbstractType` (parent de nos formulaires) implémente `FormTypeInterface` : c'est pour ça que Symfony sait appeler `buildForm()` et `configureOptions()`.
- `AppFixtures extends Fixture`, qui implémente `FixtureInterface` : c'est le contrat qui oblige à écrire `load()`.
