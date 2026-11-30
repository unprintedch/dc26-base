# CLAUDE.md — dc26-base

Theme de base. Toute nouvelle fonctionnalité réutilisable doit être développée ici en premier.

## Commands

```bash
npm install       # First time
npm run dev       # Watch CSS + JS
npm run build     # Production build
```

`build/` est gitignored — toujours lancer `npm run build` après le clone.

## Contrat parent / enfant

Ce que la base garantit aux enfants (blocs, champs ACF, classes, handles, slugs, hooks, version) : `../../00_PILOTAGE/docs/contrat-parent-enfant.md`. Tout ce qui y figure est public : le changer est un changement majeur. Toute addition au contrat s'y inscrit dans le même commit.

## Functions

| Fichier | Rôle |
|---------|------|
| `dc26-compat.php` | `DC26_BASE_VERSION` et notice admin si l'enfant vise une autre version de la base (lit `base-version`) |
| `dc26-enqueue.php` | Enqueue CSS/JS (handles `dc26-front-styles`, `dc26-front-scripts`) |
| `dc26-fonts.php` | Fonts Monotype/externes via filtres `dc26_monotype_font_url` et `dc26_custom_font_families` |
| `dc26-block-register.php` | Auto-register blocs + styles de blocs |

## Blocks

| Bloc | Description |
|------|-------------|
| `dc26/nav` | Menu (horizontal ou vertical, sous-menus au clic ou au survol) |
| `dc26/nav-drawer` | Tiroir mobile (InnerBlocks) |
| `dc26/nav-trigger` | Bouton burger |
| `dc26/scroll-image` | Image (ex. logo) qui change au scroll |

## Scripts

| Fichier | Rôle |
|---------|------|
| `dc26-front.js` | Entry point (importe offcanvas) |
| `dc26-offcanvas.js` | Menu mobile burger + overlay + Escape |

Header sticky, animations, scroll-behavior, accordion-tabs : modules de `dc26-library`.

## Block Styles enregistrés

- `dc26-nav-button-primary`, `dc26-nav-button-secondary`, `dc26-nav-icon-account` — liens de navigation
- Les autres (boutons, listes, page-list) : module `block-styles` de `dc26-library`

## Règles de compatibilité (base partagée par tous les sites)

`dc26-base` est le thème parent de **tous** les sites dc26-*. Ce qui change ici change partout au prochain déploiement. La base apporte de nouvelles possibilités **sans modifier ce que les sites utilisent déjà**.

1. **Additif par défaut.** Nouveau rendu / nouveau comportement = nouvelle variation **opt-in** (style de bloc, classe `is-…` ajoutée explicitement, nouveau template-part comme `header-light.html`, nouveau pattern, nouveau bloc). Un site qui ne l'active pas ne voit aucune différence.
2. **Ne jamais changer un défaut existant** : rendu d'un template-part / template, valeurs de `theme.json`, CSS d'un bloc existant, markup d'un `render.php`, noms de classes ou de presets. Corriger un vrai bug reste permis, mais sans changer l'apparence voulue.
3. **Breaking change inévitable** → l'annoncer (commit `BREAKING:` + note dans `STATUS.md`), le faire derrière une nouvelle version majeure, et migrer les sites un par un.
4. **Les enfants se personnalisent par les points d'extension prévus** : presets `theme.json`, surcharge de template-parts, classes documentées. Ils ne dépendent pas des détails internes de la base.
5. **Déploiement figé par site.** Un site ne reçoit pas la base depuis le dossier de travail mais depuis un tag git (`05_OPS/deploy-base.sh <site> <tag>`). Changer de version de base pour un site est un acte volontaire, vérifié d'abord (staging, captures).
6. **Avant tout changement de la base** : se demander « un site existant va-t-il changer d'aspect sans l'avoir demandé ? ». Si oui → en faire une variation opt-in.

Exemple : le header flottant blanc (module `header-sticky` de `dc26-library`) n'est actif que si le template-part porte `is-header-floating`.
