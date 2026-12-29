# EducAct Design

Le style commun aux sites Drupal de l'association : EducAct et le site public.

| Élément | Contenu |
|---|---|
| Module `educact_design` | Couleurs et mesures (`css/tokens.css`), catalogue de palettes (`css/palettes.css`), polices servies par le site (`fonts/`), menu d'administration |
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
- Le logo vient du site. La couleur d'Olivero (`base_primary_color`) n'a plus d'effet : la palette la remplace.
- Le nom affiché à côté du logo, dans le menu d'administration ouvert, est « EducAct » par défaut. Un autre site donne le sien dans une feuille de style de son thème :

  ```css
  :root {
    --site-name: "Mon site";
  }
  ```

## Changer les couleurs d'un site

« Apparence > Couleurs du site » (`/admin/appearance/colors`, permission « Administrer les thèmes ») propose douze palettes. Le choix est dans `educact_design.settings`, propre à chaque site, et vaut pour tous ses thèmes. Le rouge des erreurs, l'ocre des avertissements, la couleur du succès et le fond blanc ne changent jamais.

- `drush deploy` remet la palette de `config/sync` : pour garder le choix fait en ligne, le site exclut `educact_design.settings` de l'import (module Config Ignore).
- Ajouter une palette : un cas dans `Palette`, un bloc dans `css/palettes.css`, son nom dans `translations/`. Les tests vérifient qu'elle est complète et ses contrastes.

## Règles

- Un style utile à un seul site va dans le thème de ce site.
- Une couleur ne s'écrit que dans `css/tokens.css` et `css/palettes.css`.
- Une version publiée est une étiquette Git `X.Y.Z` posée sur `main`, avec la CI au vert.

## Licences

Code : GPL-2.0-or-later. Polices : SIL Open Font License, un fichier par police dans `fonts/`.
