# Trionfo · site vitrine pour une pizzeria parisienne (prototype)

> **Maquette non officielle.** Ce dépôt est une proposition de site réalisée de ma propre initiative pour la pizzeria Trionfo (Paris 17e). Ce n'est pas le site du restaurant, il n'a pas été commandé et je ne suis pas affilié à l'établissement. Les contenus, horaires et photos sont provisoires. La démo est volontairement exclue des moteurs de recherche (`noindex` + `robots.txt`).

**Démo en ligne :** https://john-dav9.github.io/trionfo_demo/

![Accueil, version bureau](docs/captures/accueil-desktop.webp)

<p align="center">
  <img src="docs/captures/accueil-mobile.webp" width="230" alt="Accueil sur mobile">
  <img src="docs/captures/menu-mobile.webp" width="230" alt="Page menu filtrable sur mobile">
  <img src="docs/captures/cookies-mobile.webp" width="230" alt="Bandeau de consentement aux cookies sur mobile">
</p>

## Le projet en bref

Trionfo est une pizzeria au feu de bois ouverte en 1989 près de l'Arc de Triomphe. L'objectif était de proposer au restaurant un site vitrine simple, élégant et rapide, pensé d'abord pour le mobile, avec trois besoins clés :

- **voir le menu** en un geste (avec filtres végétarien et sans gluten) ;
- **réserver par téléphone**, le seul canal voulu par le restaurant ;
- **trouver le lieu** (adresse, horaires, carte).

Le site compte deux pages principales (accueil en une page + menu), une version anglaise pour les touristes, une page 404 et les pages légales.

## Fonctionnalités

- Accueil en une page : visuel de la façade, formule du midi, carrousel de 6 photos, histoire du restaurant, groupes, avis Google, infos pratiques et carte.
- Carrousel accessible : glisser au doigt ou à la souris, flèches du clavier, barre de progression, **pas de lecture automatique** (WCAG 2.2.2), animations coupées si l'utilisateur a activé « réduire les animations ».
- Menu en HTML (pas de PDF) avec filtres par catégorie et par régime, prix lisibles, libellés végétarien / sans gluten.
- Barre d'actions fixe sur mobile : **Appeler · Menu · Itinéraire**.
- Bilingue **FR / EN** sans extension WordPress (pages anglaises sous `/en/`, balises `hreflang`).
- Consentement aux cookies conforme RGPD : la carte Google Maps et la mesure d'audience ne se chargent **qu'après accord**, choix modifiable à tout moment.
- Avis Google prévus via l'API Google Places appelée **côté serveur** (clé jamais exposée dans le front, cache de 6 h). Dans la démo statique, la section affiche des valeurs provisoires et aucun avis n'est recopié.

| Carrousel photos | Menu filtrable |
|---|---|
| ![Carrousel de photos du restaurant](docs/captures/carrousel-desktop.webp) | ![Page menu, version bureau](docs/captures/menu-desktop.webp) |

## Stack et choix techniques

| Sujet | Choix | Pourquoi |
|---|---|---|
| CMS | WordPress, **thème classique écrit sur mesure** (PHP), sans page builder ni extension | Le restaurateur peut modifier ses contenus, le site reste léger et maîtrisé |
| Front | HTML sémantique, CSS et JavaScript **sans framework** (~200 lignes de JS) | Rapidité, aucune dépendance à maintenir |
| Typographies | Cormorant Garamond + Jost, **auto-hébergées** en WOFF2 | Pas d'appel à Google Fonts (RGPD et performance) |
| Images | WebP en plusieurs tailles (`srcset`), préchargement de l'image principale, lazy loading ailleurs | Bon LCP sur mobile |
| Données | Infos du restaurant, menu et galerie centralisés dans `inc/data.php` | Une seule source à mettre à jour |
| Démo | Export statique du site WordPress (script Python) publié sur GitHub Pages | Montrer le prototype sans serveur PHP |

## Qualité : ce qui a été mesuré

Mesures faites le 11/12/2026 sur la démo servie en local (Lighthouse 12, profil mobile simulé et profil bureau), puis audit automatique axe-core (règles WCAG 2.0/2.1/2.2 A et AA) sur les 8 pages, en 390 px et 1366 px.

| Page | Performance mobile | Performance bureau | Accessibilité | Bonnes pratiques |
|---|---|---|---|---|
| Accueil | 93 | 100 | 100 | 100 |
| Menu | 95 | 100 | 100 | 100 |

- Le score SEO de Lighthouse est bas **par choix** : la démo est en `noindex` pour ne pas concurrencer le vrai site du restaurant. L'export statique utilise aussi des liens canoniques relatifs, que WordPress remplace par des URL absolues sur un vrai domaine.
- axe-core : une seule alerte mineure, sur toutes les pages : le lien « EN » a un nom accessible (« English version ») qui ne reprend pas le texte visible (critère 2.5.3). Correction prévue.

## Accessibilité

- Contrastes vérifiés au niveau WCAG AA, palette volontairement limitée à trois couleurs (ivoire, bordeaux, doré).
- Navigation complète au clavier, focus visible, menu mobile avec `aria-expanded`, textes alternatifs sur toutes les images.
- Pas de contenu qui bouge tout seul ; respect de `prefers-reduced-motion`.

## SEO (prévu pour le site réel)

- Titre et méta-description uniques par page, balises Open Graph et Twitter Card avec image dédiée.
- Données structurées **JSON-LD `Restaurant`** : adresse, coordonnées GPS, horaires (`OpeningHoursSpecification`), téléphone, menu.
- Pas de note `AggregateRating` dans le JSON-LD : Google n'accepte pas les avis affichés par l'établissement lui-même.
- `hreflang` FR / EN / x-default, favicons toutes tailles, page 404 personnalisée.

## Sécurité

Un audit de sécurité (revue de configuration + tests d'intrusion non destructifs, sur ce prototype uniquement) a été mené avant publication. Mesures en place :

- **Content Security Policy** stricte (`script-src 'self'`, aucun script inline : la configuration JS est passée dans un `<script type="application/json">`), politique de referrer, `X-Content-Type-Options`, `X-Frame-Options`, `Permissions-Policy`.
- WordPress durci dans `inc/security.php` : XML-RPC désactivé, pas d'énumération des comptes (API REST et archives auteur), message de connexion générique, mots de passe d'application désactivés, API REST anonyme limitée aux routes utiles, version de PHP masquée.
- Règles serveur pour la mise en ligne (`source/outils/htaccess-securite.txt`) : HTTPS forcé + HSTS, fichiers sensibles bloqués, aucun PHP exécutable dans les envois.
- Aucune clé secrète dans le front : la clé Google Places est prévue dans `wp-config.php`, restreinte à l'API et à l'IP du serveur.

## Structure du dépôt

```
.
├── index.html, menu/, en/, 404.html…   # export statique servi par GitHub Pages
├── wp-content/themes/trionfo/          # CSS, JS, images et polices utilisés par la démo
├── source/
│   ├── theme-trionfo/                  # code source du thème WordPress (PHP, CSS, JS)
│   │   ├── front-page.php, page-menu.php, header.php, footer.php…
│   │   └── inc/  data.php · i18n.php · seo.php · security.php · reviews.php
│   └── outils/                         # installation locale, export statique, règles .htaccess, textes légaux provisoires
└── docs/captures/                      # captures utilisées dans ce README
```

Les images et polices du thème ne sont pas dupliquées dans `source/theme-trionfo/` : elles se trouvent dans `wp-content/themes/trionfo/assets/`.

## Lancer en local

**La démo statique** (aucune dépendance) :

```bash
git clone https://github.com/John-Dav9/trionfo_demo.git
cd trionfo_demo
python3 -m http.server 8000
# puis ouvrir http://localhost:8000/
```

**Le thème WordPress** :

1. Copier `source/theme-trionfo/` dans `wp-content/themes/trionfo/` d'un WordPress vierge, puis y ajouter les dossiers `assets/img` et `assets/fonts` de `wp-content/themes/trionfo/assets/`.
2. Activer le thème, créer les pages avec les slugs `menu`, `mentions-legales`, `confidentialite`, `cookies`, ainsi que `en` et sa page enfant `menu` (version anglaise), définir une page d'accueil statique et les permaliens « Titre de la publication ». Le script `source/outils/install.php` automatise une partie de ces étapes (pages françaises ; chemins à adapter).
3. Les contenus provisoires se modifient dans `inc/data.php`.

## Mon rôle

J'ai porté ce projet de bout en bout comme chef de projet et développeur, en travaillant avec une équipe d'agents IA (Claude Code) que j'ai organisée comme une petite agence web : UX, design, rédaction, SEO, développement, sécurité, tests QA et panel d'utilisateurs tests.

- **Cadrage :** analyse du restaurant, choix d'un site court centré sur trois actions (menu, appel, itinéraire).
- **Design :** choix de la direction artistique parmi trois propositions, puis retouches successives (structure en deux pages, palette stricte de trois couleurs, réservation uniquement par téléphone, carrousel, pied de page minimal). Photos du lieu fournies par moi ; une photo de pizza est une image générée, en attendant une vraie séance photo.
- **Développement et revue :** thème WordPress sur mesure, export statique, publication sur GitHub Pages, relecture et tests sur mobile.
- **Qualité :** recette QA, audit de sécurité et tests utilisateurs (un habitant du quartier, un touriste, un organisateur de repas de groupe), dont les retours ont ajouté la version anglaise et la barre d'actions mobile.

## Prochaines étapes

- Valider les contenus avec le restaurant (horaires, prix, mentions légales, photos récentes de la salle).
- Corriger le nom accessible du lien « EN ».
- Mise en ligne sur un hébergement WordPress : HTTPS + HSTS, limitation des tentatives de connexion, double authentification, clé Google Places restreinte, mesure d'audience respectueuse du consentement.

---

## English summary

**Trionfo** is an unofficial website prototype for a wood-fired pizzeria in Paris (17th arrondissement), built on my own initiative as a proposal. It is not the restaurant's official site and is excluded from search engines.

- **Live demo:** https://john-dav9.github.io/trionfo_demo/
- **Stack:** custom classic WordPress theme (PHP, no page builder, no plugins), vanilla HTML/CSS/JS, self-hosted fonts, responsive WebP images; exported to static HTML for GitHub Pages.
- **Features:** one-page home with an accessible carousel (no autoplay, keyboard support, reduced-motion aware), filterable HTML menu (vegetarian / gluten-free), FR/EN without plugins, GDPR consent that blocks Google Maps and analytics until accepted, Google reviews via a server-side Places API call.
- **Quality (Lighthouse 12, measured locally on 11 Dec 2026):** performance 93–95 mobile / 100 desktop, accessibility 100, best practices 100. SEO score is low on purpose (`noindex` demo).
- **Security:** strict CSP with no inline scripts, hardened WordPress (no XML-RPC, no user enumeration, restricted anonymous REST API), HTTPS/HSTS rules ready for deployment.
- **My role:** project lead and developer, working with a team of AI agents (Claude Code) organised as a small web agency; I set the scope, chose and refined the design, reviewed the code and ran the tests.
