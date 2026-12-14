# Le service `FileUploader`

## Rôle
Déplacer une image envoyée dans `public/uploads` et renvoyer son nouveau nom. Il est utilisé pour la couverture et pour chaque image de la galerie, donc le code n'est écrit qu'une fois.

## Le constructeur
- `#[Autowire('%uploads_directory%')] private string $uploadsDirectory` : Symfony donne la valeur du paramètre `uploads_directory` défini dans `config/services.yaml` (`public/uploads`).
- `private SluggerInterface $slugger` : Symfony donne un objet qui respecte cette interface.
- La **promotion de propriétés** crée et remplit les propriétés directement depuis les paramètres.

## `upload(UploadedFile $file): string`
1. `pathinfo(..., PATHINFO_FILENAME)` : le nom d'origine sans l'extension.
2. `slug()->lower()->truncate(100)` : sans accent ni espace, en minuscules, 100 caractères maximum (la colonne fait 255).
3. `uniqid()` : rend le nom unique, deux photos `photo.jpg` ne s'écrasent pas.
4. `guessExtension()` : l'extension est déduite du contenu réel du fichier.
5. `move()` : déplace le fichier. En cas de problème, il lance une `FileException`, attrapée dans le contrôleur.

## L'injection de dépendances
On n'écrit jamais `new FileUploader(...)`. Dans `CarController::create(..., FileUploader $uploader)`, il suffit de typer le paramètre : le **conteneur de services** crée l'objet avec ce dont il a besoin. C'est l'**autowiring** (activé dans `services.yaml`).
