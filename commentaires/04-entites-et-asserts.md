# Les entités : `Car` et `Image`

Une entité est une classe PHP liée à une table. Doctrine (l'**ORM**) transforme les objets en lignes SQL et inversement.

## `src/Entity/Car.php`
- `#[ORM\Entity(repositoryClass: CarRepository::class)]` : la classe est une table, et `CarRepository` sert à la lire.
- `#[ORM\HasLifecycleCallbacks]` : active les méthodes appelées automatiquement (`#[ORM\PrePersist]`).
- `FUELS` et `TRANSMISSIONS` : les seules valeurs acceptées. Elles servent à la validation (`Assert\Choice`) et aux listes du formulaire.
- `coverImage` contient seulement le **nom** du fichier rangé dans `public/uploads`.
- `displacement` est la cylindrée en cm³ (0 pour une électrique), `power` la puissance en chevaux, `year` l'année de mise en circulation.
- `price` et `km` sont des entiers : les `float` donnent des erreurs d'arrondi.
- `options` est `nullable: true` : le champ n'est pas obligatoire.
- `initializeSlug()` (`#[ORM\PrePersist]`) : appelée juste avant l'insertion. Elle crée le slug (`volkswagen-golf-1-5-tsi-6b1d...`). `uniqid()` le rend unique, car le garage peut vendre deux fois le même modèle.
- `getFullName()` : marque + modèle, utilisée dans les titres et le message de confirmation.
- `getCurrentYear()` : utilisée par l'`Assert\Expression` de l'année.
- Les setters acceptent `null` (`?string`) : quand un champ est vide, Symfony le remplit avec `null`, et c'est l'`Assert\NotBlank` qui affiche l'erreur au lieu d'un plantage.

## La relation
- `Car::$images` : `OneToMany` (une voiture a plusieurs images).
- `Image::$car` : `ManyToOne` (une image appartient à une voiture). C'est elle qui porte la clé étrangère `car_id`.
- `cascade: ['persist']` : quand on enregistre la voiture, ses nouvelles images sont enregistrées aussi.
- `orphanRemoval: true` : une image retirée de sa voiture est supprimée de la base.
- `addImage()` ajoute l'image **et** fait `$image->setCar($this)` : les deux côtés de la relation restent cohérents.
- `ArrayCollection` est une classe de Doctrine qui fonctionne comme un tableau amélioré.

## Les `Assert` (validation)
Ils sont vérifiés par `$form->isValid()`. Si une règle n'est pas respectée, le message s'affiche sous le champ et rien n'est enregistré.

| Assert | Champ | Règle |
| --- | --- | --- |
| `NotBlank` | presque tous | Le champ ne peut pas être vide |
| `Length(max: 100)` | marque, modèle | 100 caractères maximum |
| `Length(min: 20)` | description | Au moins 20 caractères |
| `Range` | km, prix, propriétaires, cylindrée, puissance | Valeur entre un minimum et un maximum |
| `Choice` | carburant, transmission | Seulement une valeur de `FUELS` / `TRANSMISSIONS` |
| `GreaterThanOrEqual(1886)` | année | Pas avant la première voiture |
| `Expression` | année | Pas dans le futur |

Dans les formulaires (`CarType`, `ImageType`) :
| Contrainte | Règle |
| --- | --- |
| `NotNull` | Une image est obligatoire |
| `Image(maxSize: "5M", mimeTypes: ...)` | Vraie image jpg, png ou webp de 5 Mo maximum. Le type est lu dans le fichier, pas dans son nom |
| `Valid` | Valide aussi chaque image de la galerie |

## `src/Entity/Image.php`
- `fileName` : nom du fichier dans `public/uploads`.
- `caption` : titre affiché sous la photo.
- `JoinColumn(nullable: false)` : une image doit toujours appartenir à une voiture.

## Les repositories
`CarRepository` hérite de `ServiceEntityRepository`, qui fournit `findAll()`, `find($id)`, `findBy([...])`, `findOneBy([...])`.
Exemple : `findBy([], ['id' => 'DESC'], 3)` = les 3 dernières voitures.
