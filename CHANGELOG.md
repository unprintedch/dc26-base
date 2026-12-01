# Changelog — dc26-base

Semver. A child theme declares the minimum base version it needs (`DC26_BASE_MIN`).
Per-site pinning is done with git tags (see CLAUDE.md, rule 5).

## 2.1.4 — 2026-12-01

### Changed (éditeur uniquement, aucun effet sur le front)
- Tiroir (`dc26/nav-drawer`) : largeur réelle (`--drawer-width`, 420 px par défaut) et côté d'ouverture respectés, plus d'espace intérieur.
- Liens du menu du tiroir non cliquables dans l'éditeur : un clic sélectionne le bloc.

## 2.1.3 — 2026-12-01

### Changed (éditeur uniquement, aucun effet sur le front)
- Le burger (`dc26/nav-trigger`) a un contour pointillé et une pastille « crayon » dans l'éditeur, pour montrer qu'il est modifiable.

## 2.1.2 — 2026-12-01

### Changed (éditeur uniquement, aucun effet sur le front)
- Le burger (`dc26/nav-trigger`) reste visible dans l'éditeur sur écran large.
- Le tiroir (`dc26/nav-drawer`) est replié dans l'éditeur ; il s'ouvre sous le header quand on sélectionne le burger, le tiroir ou un de ses blocs (CSS `:has()`, sans JavaScript).

## 2.1.1 — 2026-12-01

### Changed (éditeur uniquement, aucun effet sur le front)
- Aperçus de blocs dans l'éditeur fidèles au rendu : `dc26/nav` affiche le vrai menu, `dc26/nav-trigger` le vrai bouton burger, `dc26/scroll-image` la vraie image. Plus de gros bandeaux de remplacement.
- `dc26/nav-drawer` : boîte compacte étiquetée dans l'éditeur (plus de hauteur minimale de 200 px).
- Nouvelle classe d'éditeur `.dc26-editor-notice` pour les notes courtes (menu par défaut, image absente).

## 2.1.0 — 2026-11-30

### Added
- `DC26_BASE_VERSION` (constante) et `functions/dc26-compat.php` : notice d'administration quand le `base-version` de l'enfant vise une autre version majeure que la base installée, ou une version plus récente. Aucun effet sur le front ni sur l'aspect d'un site.
- Contrat parent/enfant écrit : `00_PILOTAGE/docs/contrat-parent-enfant.md` (blocs, champs ACF, classes, handles, slugs, hooks).

## 2.0.0 — 2026-11-27

La base v2 est un socle minimal. Décisions : `docs/architecture-base-v2.md` (racine du projet). La v1 reste en maintenance sur la branche `v1` (dernier tag `v1.2.2`). Un site ne passe en v2 que le jour de sa migration : `deploy-base.sh` refuse un tag v2 tant que le `base-version` de l'enfant n'est pas en v2.

### Removed
- BREAKING: blocs `dc26/toggle-panel` (avec ses groupes ACF) et `dc26/block-video-modal`.
- BREAKING: tri manuel `menu_order` du Query Loop (`query-order`) et lien sur le bloc Cover (`coverLinkUrl`, `cover-block-link`).
- BREAKING: code OAV des facettes : `dc26-facet.php`, `facet-sort-toggle.js` et le tri `sort_firm` (désormais dans `dc26-oav`).
- BREAKING: Gravity Forms n'est plus activé automatiquement ni exigé (`Requires Plugins`).
- BREAKING: Swiper (fichiers vendor, chargement conditionnel, handle `swiper-js`, dépendance ajoutée aux scripts de blocs) → module `swiper` de `dc26-library`.
- Tom Select (fichiers vendor) → module `tom-select` de `dc26-library`.
- `dc26-woocommerce.php` (vide), `css/_woocommerce.css` et `css/_currency.css` (jamais chargés).
- BREAKING: `templates/home.html` (identique à `index.html`) et les parts `header-light`, `header-large-title`, `footer-columns`, `footer-newsletter`.

### Moved to dc26-library
- BREAKING: modules `header-sticky`, `scroll-behavior`, `animations`, `accordion-tabs`, `block-styles` (boutons, listes, grille de pages, détails), `wpml`, `patterns` (17 patterns + catégories) et `button-icons`. Chaque enfant copie ceux dont il a besoin avec `add-module.sh`.
- Retirés sans module (propres à un site, récupérables dans `v1.2.2`) : `css/_header.css`, `css/_gravityform.css`, `css/login.css`, `css/dc-tailwind.css`, `css/_facet.css`, `css/facet-reset.css` (→ module `facetwp`). Dépendances npm `swiper` et `gsap` retirées.

### Changed
- BREAKING: header sticky retiré de la base (`css/_header-sticky.css`, `css/_header-floating.css`, `scripts/header-sticky.js`, style de bloc `sticky-header`, script éditeur) → module `header-sticky` de `dc26-library`. Le bloc `dc26/scroll-image` devient autonome (crossfade sur `.is-scrolled` du bloc) ; le module ajoute le cas du header collant.
- BREAKING: `theme.json` : les `styles` des éléments (`button`, `h1` à `h6`, `p`) et `fontSize`, `fontWeight`, `lineHeight` racine sont retirés. Restent la police `body` et le padding latéral racine. Un enfant qui comptait sur l'aspect de la v1 copie ces styles depuis `v1.2.2` dans son `theme.json` (ils sont aussi le point de départ de `dc26-child-starter`).
- BREAKING: `theme.json` : palette réduite aux slugs que la base utilise (`primary`, `primary-hover`, `secondary`, `secondary-hover`, `black`, `white`), avec des valeurs neutres (gris). Retirés : `gray-dark`, `gray-text`, `gray-warm`, `gray-cold`, `gray-medium`, `gray-light`, `success`. Un enfant qui utilisait ces couleurs ou les valeurs de `primary`/`secondary` héritées de la v1 doit les définir dans son propre `theme.json`. Les tailles de texte, les espacements et les polices sont inchangés.
- BREAKING: templates et parts réduits à un squelette structurel : plus de styles en ligne (marges, bordures, tailles de texte), plus de classe `is-style-sticky-header` sur le header, `single.html` sans date, catégories, image mise en avant ni étiquettes, `footer.html` réduit au © et au titre du site. Un enfant qui comptait sur la mise en page de la base doit copier les fichiers de `v1.2.2` dans son thème avant de passer en v2.

## 1.2.2 — 2026-11-19

### Changed
- `templates/home.html` and `templates/archive.html`: back to the generic versions (the Benk blog layout of 1.2.1 now lives in `dc26-benk`). Sites that inherited the Benk layout from 1.2.1 must carry their own copy.
- `dc26/nav-drawer`: no shadow while the drawer is closed; the drawer closes on link click.

## 1.2.0 — 2026-10-25

### Added
- `dc26/scroll-image`: « Hauteur après scroll (px) » field (`max_height_scrolled`) — images resize smoothly when the page scrolls. Empty = unchanged behaviour.

### Changed
- `dc26/scroll-image`: on mobile the height is still capped at 50px, but a smaller scrolled height is now respected.

## 1.1.0 — 2026-10-22
First tagged release. Code state of 2026-10-21 + Success color preset.

### Added
- Custom mobile nav system: `dc26/nav`, `dc26/nav-trigger`, `dc26/nav-drawer` blocks, icon-only and filled-pill nav link variations
- Floating white header as opt-in (`is-header-floating`); default two-state header unchanged
- Starter pattern library, WPML translations of field groups
- Button icon style variations; parallax layers with inertia
- `success` color in theme.json

### Changed
- Template top/bottom spacing removed to sit flush under the header
- FacetWP `index_row` accepts `false` (fixed fatal on member save)

### Removed (BREAKING for children that used them)
- `block-header` block and `functions/dc26-menu-walker.php` (replaced by `dc26/nav`)

## 1.0.1 — 2026-09-15 (tag `ejma-prod`)
State deployed on ejma.ch. The style.css header still reads `1.0` in this tag.

## 1.0.0 — 2026-04-23
Repo reconnected (`af8465f`), baseline.
