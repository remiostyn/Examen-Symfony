# Templates Twig et JavaScript

## Twig
- `base.html.twig` : la structure commune. Les autres pages font `{% extends 'base.html.twig' %}` et remplissent les `{% block %}`.
- `{% include 'partials/header.html.twig' %}` : on insère un morceau de page.
- `{{ variable }}` affiche une valeur **échappée** : un texte comme `<script>` s'affiche sans s'exécuter (protection XSS).
- `path('cars_show', {'slug': car.slug})` construit l'adresse à partir du nom de la route.
- `asset('uploads/' ~ car.coverImage)` construit le chemin d'un fichier de `public`. `~` colle deux textes.
- `car.fullName` appelle `getFullName()`.
- Filtres : `number_format(0, ',', ' ')` (18 500), `nl2br` (retours à la ligne), `date('Y')`.
- `app.flashes` : les messages ajoutés par `addFlash()`.
- `{% for ... %}{% else %}` : le `else` s'affiche quand la liste est vide.
- `loop.first`, `loop.index`, `loop.length` : la position dans la boucle (carrousel de la galerie).
- `templates/bundles/TwigBundle/Exception/error404.html.twig` : page 404 personnalisée (visible en production).

## `car/_car.html.twig`
La carte d'une voiture, réutilisée sur l'accueil et sur la page Vente.

## `car/_collection.html.twig`
Le **thème de formulaire** du champ `images`. Les blocs `_car_images_row`, `_car_images_entry_row` et `_car_images_entry_widget` remplacent l'affichage par défaut.
- `{{ form_widget(form) }}` affiche la liste et l'attribut `data-prototype` (le modèle d'une ligne vide).
- `widgets-counter` contient le premier numéro de ligne libre : le plus grand numéro affiché + 1.

## `car/new.html.twig`
`{% form_theme myForm 'bootstrap_5_layout.html.twig' 'car/_collection.html.twig' %}` : style Bootstrap, plus notre thème pour la galerie.
`novalidate` laisse la validation à Symfony.

## `assets/js/car.js`
1. `index` part du numéro libre (`widgets-counter`).
2. Clic sur « Ajouter une image » : on copie `data-prototype`, on remplace `__name__` par `index`, on l'insère, puis `index++`.
3. Un seul écouteur sur la liste gère tous les boutons « Supprimer », même ceux ajoutés plus tard (**délégation d'événement**) : `event.target.closest(...)` retrouve le bouton cliqué.

## Webpack Encore
`assets/app.js` importe Bootstrap (CSS et JS), les icônes et `styles/app.css`.
`webpack.config.js` déclare deux entrées : `app` (toutes les pages) et `car` (formulaire).
`encore_entry_link_tags('app')` et `encore_entry_script_tags('car')` insèrent les bons fichiers compilés.
