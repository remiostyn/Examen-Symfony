# Les formulaires

## `ApplicationType`
Classe **abstraite** parente des deux formulaires.
`getConfiguration($label, $placeholder, $options)` renvoie le tableau de base d'un champ (libellé et texte d'exemple).
`array_merge_recursive` ajoute les options supplémentaires, par exemple `required => false`.
Elle est `protected` : seules les classes enfants peuvent l'utiliser.

## `CarType`
- `buildForm()` ajoute les champs. Le nom du champ (`'brand'`) correspond à la propriété de `Car`.
- `IntegerType` pour les nombres, `TextareaType` pour les longs textes.
- `ChoiceType` : liste déroulante. `array_combine(Car::FUELS, Car::FUELS)` donne le même texte pour le libellé affiché et la valeur enregistrée.
- `coverFile` : `FileType` avec `mapped => false`. Ce champ n'existe pas dans `Car` (l'entité garde le nom du fichier, pas le fichier lui-même) : le contrôleur le récupère avec `$form->get('coverFile')`.
- `images` : `CollectionType` de `ImageType`.
  - `allow_add` : on peut ajouter des lignes. Symfony écrit alors le modèle d'une ligne dans l'attribut `data-prototype`.
  - `allow_delete` : on peut en retirer.
  - `by_reference => false` : Symfony appelle `addImage()`, qui relie chaque image à la voiture.
  - `entry_options => constraints => Valid` : chaque image est validée, et l'erreur s'affiche sur la bonne ligne même après une suppression.
- `configureOptions()` : `data_class => Car::class`, le formulaire remplit un objet `Car`.

## `ImageType`
Deux champs : le fichier (`mapped => false`) et le titre (`caption`). `data_class => Image::class`.

## Sécurité
- Le formulaire contient un jeton **CSRF** : un autre site ne peut pas l'envoyer à la place de l'utilisateur.
- `novalidate` dans le template désactive la validation du navigateur : c'est Symfony qui valide, et les messages sont en français.
