# EducAct Design

Le style commun aux sites Drupal de l'association : EducAct et le site public.

| Élément | Contenu |
|---|---|
| Module `educact_design` | Couleurs et mesures (`css/tokens.css`), polices servies par le site (`fonts/`), menu d'administration |
| Thème `petrole` | Thème de base des sites, posé sur Olivero : pages, en-tête, boutons, formulaires, tableaux, messages, impression |

Compatible avec Drupal 11.4 et plus, et avec Drupal 12. Français et arabe (de droite à gauche).

## Installer dans un site

Dans le `composer.json` du site :

```json
"repositories": {
    "educact-design": {
        "type": "vcs",
        "url": "https://github.com/bamohssen/educact-design"
    }
}
```

Puis `composer require bamohssen/educact-design`. Le paquet s'installe dans `web/modules/custom/educact_design`. Ce chemin est obligatoire : les traductions du thème y sont lues.

## Créer le thème d'un site

- `base theme: petrole`, et `educact_design:educact_design` dans `dependencies`.
- Répéter les régions de `petrole.info.yml` : un sous-thème n'en hérite pas.
- La bibliothèque du sous-thème dépend de `petrole/global`, sinon ses styles se chargent avant ceux de `petrole`.
- Le logo et les réglages (`base_primary_color`) viennent du site.
- Le nom affiché à côté du logo, dans le menu d'administration ouvert, est « EducAct » par défaut. Un autre site donne le sien dans une feuille de style de son thème :

  ```css
  :root {
    --site-name: "UTAIM";
  }
  ```

## Règles

- Un style utile à un seul site va dans le thème de ce site.
- Une couleur ne s'écrit que dans `css/tokens.css`.
- Une version publiée est une étiquette Git `X.Y.Z` posée sur `main`, avec la CI au vert.

## Licences

Code : GPL-2.0-or-later. Polices : SIL Open Font License, un fichier par police dans `fonts/`.
