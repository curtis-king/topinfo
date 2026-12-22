# DESIGN.md — TOP INFO

> Référence unique pour l'interface du site public TOP INFO (et, à terme, du back-office).
> À lire **avant** de créer ou modifier une page, un composant ou une animation.
> Écrit pour l'équipe **et** pour les agents IA (Claude, etc.) : chaque règle donne une valeur concrète.
> Si une règle ne convient plus, on modifie ce fichier d'abord, le code ensuite.

---

## 1. Intention

**TOP INFO, partenaire informatique de confiance à Brazzaville et Pointe-Noire.**

Le site doit donner l'impression d'une entreprise **sérieuse, technique et proche** :

| On veut | On évite |
|---|---|
| Sobre, précis, aéré | Chargé, « template gratuit » |
| Technique sans être froid | Jargon visuel (néons, glitch, matrices) |
| Vivant par petites touches | Animations qui se voient avant le contenu |
| Local et joignable (téléphone, WhatsApp) | Formulaire comme seul moyen de contact |

**Inspiration :** la rigueur et les micro-interactions d'ads-cg.com (sections sombres/claires alternées, étiquettes monospace, apparitions décalées, accent métallique rare), et le contact WhatsApp pré-rempli de nexoracongo.com.
**On n'imite pas :** on garde les couleurs, le logo et le contenu de TOP INFO.

### Cinq principes
1. **Le contenu d'abord.** Une animation qui retarde la lecture est supprimée.
2. **Bleu et blanc.** L'identité TOP INFO (site en ligne, logo) : pas de troisième couleur d'accent ; le bleu clair sert d'accent sur les fonds sombres.
3. **Chaque section finit par une action.** Le visiteur sait toujours quoi faire ensuite.
4. **Cohérence > originalité.** Un composant existe une fois et se réutilise.
5. **Accessible par défaut.** Contrastes, clavier, réglage « réduire les animations ».

---

## 2. Couleurs

### 2.1 Palette (on ne change pas l'identité)

| Token CSS | Valeur | Rôle |
|---|---|---|
| `--ti-night` | `#050F3A` | Fond des sections sombres (dérivé, plus profond que `blue-deep`) |
| `--ti-blue-deep` | `#0A1F6E` | Titres sur fond clair, pied de page, fond sombre alternatif |
| `--ti-blue-mid` | `#1A3FA8` | Dégradés, états actifs |
| `--ti-blue` | `#2563EB` | Couleur d'action principale sur fond clair (liens, boutons) |
| `--ti-blue-light` | `#60A5FA` | Texte d'accent sur fond sombre, décors |
| `--ti-accent-dark` | `#93C5FD` | **Accent sur fond sombre** : étiquettes, liens actifs, survols, focus |
| `--ti-amber` | `#F59E0B` | **Réservé aux décorations du Nouvel an** (§7.5), jamais dans l'interface |
| `--ti-ink` | `#0F172A` | Texte principal |
| `--ti-text` | `#334155` | Texte courant |
| `--ti-muted` | `#64748B` | Texte secondaire (minimum autorisé sur blanc) |
| `--ti-paper` | `#F8FAFF` | Fond clair par défaut |
| `--ti-tint` | `#EFF6FF` | Fond de pastilles, zones mises en avant |
| `--ti-line` | `#E0EAFF` | Bordures sur fond clair |
| `--ti-line-dark` | `rgba(255,255,255,.08)` | Bordures sur fond sombre |
| `--ti-white` | `#FFFFFF` | Cartes |
| `--ti-whatsapp` | `#25D366` | Uniquement pour le bouton WhatsApp |
| `--ti-sfec` | `#1E7A3C` | **Réservé à l'offre SFEC** (vert « conformité ») : bandeau SFEC et page `/sfec` uniquement |
| `--ti-sfec-light` | `#E8F5EC` | Fond de pastilles SFEC |

### 2.2 Règles d'usage
- **Bleu et blanc uniquement** (décision du 20/12/2026 : l'ambre « faisait tache »). Pas de jaune ni d'orange dans l'interface.
- Sur fond **clair** : action = bleu `--ti-blue`. Sur fond **sombre** : action = bouton **blanc** avec texte `--ti-blue-deep` ; accents en `--ti-accent-dark`.
- Texte sur fond sombre : blanc à 100 % (titres), 72 % (texte), 55 % (secondaire). Jamais en dessous de 55 %.
- Le vert `--ti-sfec` est une **couleur de produit**, pas un deuxième accent : il n'apparaît que dans ce qui concerne la facturation électronique SFEC.
- **Interdit :** `#94A3B8` ou plus clair pour du texte sur blanc (contraste insuffisant) ; pastilles multicolores (vert, rose, jaune…) ; dégradés violets ou arc-en-ciel.
- Les ombres sont **teintées bleu**, jamais noires (voir §4.3).

---

## 3. Typographie

### 3.1 Familles (trois polices, trois rôles)

| Rôle | Police | Graisses | Usage |
|---|---|---|---|
| Titres | **Space Grotesk** | 500, 600, 700 | h1–h4, chiffres clés, boutons |
| Texte | **Inter** | 400, 500, 600 | Paragraphes, navigation, formulaires |
| Étiquettes | **JetBrains Mono** | 500 | Sur-titres, numéros `01`, dates, badges, téléphone de la barre du haut |

Chargement Google Fonts avec `display=swap` et `preconnect`. Pas d'autre police.

### 3.2 Échelle

| Niveau | Taille | Interligne | Graisse | Approche (letter-spacing) |
|---|---|---|---|---|
| Hero h1 | `clamp(2.5rem, 6vw, 4.75rem)` | 1.02 | 700 | `-0.03em` |
| Section h2 | `clamp(1.875rem, 3.6vw, 2.75rem)` | 1.1 | 700 | `-0.02em` |
| Carte h3 | `1.125rem` | 1.3 | 600 | `-0.01em` |
| Chapô (lead) | `1.125rem` | 1.65 | 400 | 0 |
| Texte | `1rem` | 1.7 | 400 | 0 |
| Petit | `0.875rem` | 1.6 | 400 | 0 |
| Étiquette mono | `0.72rem` | 1 | 500 | `0.16em`, MAJUSCULES |

- Largeur de lecture : **max 65 caractères** (`max-width: 38rem`) pour les paragraphes.
- Les titres de section tiennent en **deux temps** : une étiquette mono + un titre qui dit un bénéfice
  (ex. `01 — SERVICES` / « Six métiers, un seul interlocuteur pour votre informatique. »).
- Pas de texte tout en majuscules hors étiquettes mono.

---

## 4. Espace, formes, profondeur

### 4.1 Espacements (base 4 px)
`4 · 8 · 12 · 16 · 24 · 32 · 48 · 64 · 96 · 128`

- Section : `padding-block: clamp(4.5rem, 9vw, 7.5rem)`.
- Conteneur : `max-width: 1200px`, `padding-inline: clamp(1.25rem, 4vw, 2rem)`.
- Écart entre titre de section et contenu : `48px` (`64px` sur grand écran).
- Grilles de cartes : `gap: 24px` (16 px sur mobile).

### 4.2 Rayons
| Token | Valeur | Usage |
|---|---|---|
| `--ti-r-sm` | `8px` | Champs, badges |
| `--ti-r-md` | `12px` | Petites cartes, pastilles d'icône |
| `--ti-r-lg` | `20px` | Cartes, images |
| `--ti-r-full` | `999px` | Boutons (pilule), puces, avatars |

### 4.3 Ombres (teintées bleu)
| Token | Valeur |
|---|---|
| `--ti-shadow-sm` | `0 1px 2px rgba(10,31,110,.06), 0 2px 8px rgba(10,31,110,.04)` |
| `--ti-shadow-md` | `0 8px 24px -6px rgba(10,31,110,.12)` |
| `--ti-shadow-lg` | `0 24px 60px -12px rgba(10,31,110,.22)` |
| `--ti-shadow-light` | `0 10px 30px -10px rgba(147,197,253,.55)` (bouton blanc sur fond sombre) |

### 4.4 Points de rupture
`sm 640px · md 768px · lg 1024px · xl 1280px`. On conçoit **mobile d'abord**.

---

## 5. Rythme des sections

La page alterne clair et sombre pour éviter la monotonie actuelle (tout bleu pâle).

| # | Section | Fond | Notes |
|---|---|---|---|
| 0 | Barre utilitaire (téléphones, horaires, réseaux) | `--ti-night` | 36 px, masquée sous 768 px |
| 1 | Navigation | transparente → verre | voir §6.1 |
| 1b | **Bandeau SFEC** | carte blanche → bleu clair | offre phare, sur la page d'accueil comme sur le site en ligne ; voir §6.14 |
| 2 | Hero | `--ti-night` + photo assombrie | promesse, 2 boutons, 3 chiffres clés |
| 3 | Bandeau partenaires (ruban) | `--ti-white` | « Ils nous font confiance » |
| 4 | À propos | `--ti-paper` | photo réelle + texte + chiffres |
| 5 | Services | `--ti-night` | cartes sombres, icônes bleu clair au survol |
| 6 | Projets / réalisations | `--ti-white` | cartes image |
| 7 | Méthode (4 étapes) | `--ti-paper` | nouveau, rassure |
| 8 | Produits | `--ti-white` | catalogue |
| 9 | Galerie | `--ti-paper` | grille + visionneuse |
| 10 | Actualités | `--ti-white` | 3 dernières |
| 11 | Contact (coordonnées + formulaire + WhatsApp) | `--ti-blue-deep` | nouveau |
| 12 | Pied de page | `--ti-night` | 4 colonnes |

Règle : **jamais deux sections sombres consécutives**, jamais plus de trois claires d'affilée.

---

## 6. Composants

### 6.1 Navigation
- Hauteur 76 px (64 px sous 768 px). Logo à gauche (hauteur 40 px), liens à droite. **Pas de bouton d'action dans la barre** (comme sur le site en ligne) : le contact passe par la barre utilitaire (téléphones, WhatsApp) et le bouton WhatsApp flottant.
- **États :**
  1. En haut de page, au-dessus du hero : fond transparent, liens blancs à 72 %, logo version claire si disponible.
  2. Après 24 px de défilement : fond `rgba(255,255,255,.82)` + `backdrop-filter: blur(14px) saturate(160%)`, bordure basse `--ti-line`, liens `--ti-text`. Transition 300 ms.
  3. **On descend** (> 400 px) : la barre se cache (`translateY(-100%)`, 500 ms). **On remonte** : elle réapparaît.
- **Lien actif** suivant la section visible (IntersectionObserver) : texte `--ti-blue` + petit point bleu de 4 px sous le lien.
- **Aucun lien vers l'admin pour les visiteurs** (décision du responsable) : ni « Connexion » ni « Espace admin » sur le site public, ni dans la barre, ni dans le menu mobile, ni dans le pied de page. L'équipe s'y rend en tapant `/login` après l'adresse du site. Le lien « Tableau de bord » n'apparaît qu'une fois connecté. La page de connexion porte `noindex` et `/login` n'est **pas** cité dans `robots.txt` (ce fichier est public et le révélerait).
- **Mobile :** le burger devient ✕ (animation 300 ms) ; le menu glisse depuis le haut en plein écran, fond `--ti-night`, liens grands (1.5rem) numérotés en mono `01`–`08`, apparition décalée de 40 ms par lien ; il se ferme au clic sur un lien, sur ✕ ou avec Échap ; le défilement de la page est bloqué tant qu'il est ouvert.

### 6.2 Boutons
Tous en pilule, police Space Grotesk 600, `0.9375rem`, hauteur 48 px (44 px minimum), padding horizontal 24 px.

| Variante | Repos | Survol | Usage |
|---|---|---|---|
| **Primaire clair** | fond `--ti-blue`, texte blanc | fond `--ti-blue-mid`, monte de 1 px, flèche glisse de 4 px | Action principale sur fond clair |
| **Primaire sombre** | fond blanc, texte `--ti-blue-deep`, `--ti-shadow-light` | fond `--ti-tint`, monte de 1 px | Action principale sur fond sombre |
| **Secondaire** | bordure 1 px courant 25 %, transparent | bordure 100 %, fond 5 % | Action secondaire |
| **Lien fléché** | texte + `→` | la flèche glisse de 4 px, soulignement apparaît | « Voir le projet », « Tous les services » |
| **WhatsApp** | fond `--ti-whatsapp`, icône + texte blanc | assombrit 8 % | Contact direct |

- **Actif (clic)** : `scale(.98)` 100 ms.
- **Focus clavier** : anneau 2 px `--ti-blue` (clair) ou `--ti-accent-dark` (sombre), décalé de 3 px. Jamais `outline: none` sans remplacement.
- **Chargement** : texte conservé, petite roue à gauche, bouton désactivé.
- **Libellé unique de l'action principale : « Nous contacter ».** Pas de synonymes ailleurs (« Demander un devis », « Devis gratuit », « Parler à un expert »).

### 6.3 Cartes
- Fond blanc, bordure 1 px `--ti-line`, rayon `--ti-r-lg`, padding 28 px, `--ti-shadow-sm`.
- **Survol (souris uniquement) :** bordure `--ti-blue` à 35 %, `--ti-shadow-md`, monte de **3 px** (pas plus), 300 ms. L'image interne zoome à `1.04` sur 700 ms. Le titre passe en `--ti-blue`.
- **Carte sombre** (section Services) : fond `rgba(9,22,72,.78)` (assez opaque pour que la constellation reste discrète derrière le texte), bordure `--ti-line-dark` ; icône sur tuile blanche 56 px ; au survol bordure plus claire, halo radial bleu clair qui suit la souris (« spotlight »), tuile qui monte de 2 px, numéro qui passe en `--ti-accent-dark`.
- **Constellation** (fond de la section Services, `resources/js/constellation.js`, validée le 20/12/2026) : points bleu clair qui dérivent et se relient sous 130 px ; le curseur attire les points dans un rayon de 190 px et s'y relie. Moins de points et pas de réaction sur tactile ; figée si « réduire les animations » ; arrêtée hors écran. Se retire en enlevant `data-constellation`.
- Numéro mono `01` en haut à gauche des cartes de services et d'étapes.
- **Sans image** : pas de grand rectangle vide. Utiliser un motif de fond (grille fine bleue à 6 %) + icône du service, ou masquer la zone image.

### 6.4 Icônes
- **Lucide** (SVG en ligne), trait `1.75`, taille 20 px (24 px dans les pastilles).
- Pastille : 48 × 48, rayon `--ti-r-md`, fond `--ti-tint`, icône `--ti-blue` (clair) ; fond 5 % blanc, icône `--ti-accent-dark` (sombre).
- **Aucun emoji dans l'interface** (📞 🕐 📍 🌐… sont remplacés).

### 6.5 Étiquette de section
`<span class="eyebrow">` : JetBrains Mono, `0.72rem`, `0.16em`, majuscules, couleur `--ti-blue` (clair) ou `--ti-accent-dark` (sombre), précédée d'un petit losange de 6 px (carré tourné de 45°) de la même couleur.

### 6.6 Chiffres clés
Space Grotesk 700, `clamp(2rem, 4vw, 3rem)`, libellé mono en dessous. **Compteur animé** de 0 à la valeur en 1,2 s (`--ease-out`) quand il entre à l'écran, une seule fois. Pas de « 100 % satisfaction » : uniquement des chiffres vérifiables.

### 6.7 Ruban partenaires
- Logos en **niveaux de gris à 60 % d'opacité**, couleur et opacité 100 % au survol (300 ms).
- La liste est **dupliquée** pour une boucle sans saut ; `animation: marquee 40s linear infinite` ; pause au survol et au focus.
- Bords estompés : `mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent)`.
- Partenaire sans logo : nom en Space Grotesk 600 `--ti-muted`, même gabarit.

### 6.8 Hero
- **Statique** (on abandonne le diaporama de 3 fois la même photo).
- Photo de fond assombrie : `linear-gradient(180deg, rgba(5,15,58,.55), rgba(5,15,58,.92))`.
- Contenu aligné à gauche sur ordinateur, centré sur mobile : étiquette mono → h1 → 2 boutons (« Nous contacter » blanc + « Nos services » secondaire) → 3 chiffres clés séparés par des filets.
- Le h1 peut faire tourner **un mot** (« réseaux », « logiciels », « sites web ») toutes les 2,8 s, fondu + glissement de 8 px. Désactivé si « réduire les animations ».
- Décor : grille fine (`--ti-blue-light` à 7 %) et un halo bleu très flou qui pulse en 8 s.
- Indicateur « Défiler » en bas (mono, petite flèche qui rebondit), masqué sur mobile.

### 6.9 Formulaire de contact
- Champs hauteur 48 px, rayon `--ti-r-sm`, bordure `--ti-line`, fond blanc ; focus : bordure `--ti-blue` + halo `0 0 0 4px rgba(37,99,235,.12)`.
- Libellé **au-dessus** du champ (jamais seulement un placeholder). Champs obligatoires marqués « * ».
- Champs : Nom*, Entreprise, Téléphone / WhatsApp*, E-mail, Service concerné (liste), Message*.
- Erreurs sous le champ, en rouge `#DC2626`, avec icône ; le message explique quoi corriger.
- Succès : le formulaire est remplacé par un message de confirmation (icône check animée 400 ms) + rappel du délai de réponse.
- Champ piège invisible contre le spam.

### 6.10 WhatsApp
- **Bouton flottant** en bas à droite, 56 px, rond, `--ti-whatsapp`, apparaît après 600 px de défilement (fondu + montée 300 ms), au-dessus du bouton « retour en haut ».
- Chaque carte de service a un lien « En parler sur WhatsApp » avec **message pré-rempli** : `https://wa.me/<NUMERO>?text=Bonjour TOP INFO, je souhaite des informations sur : <Service>`.
- Numéro : **à fournir** (voir §12).

### 6.11 Galerie, visionneuse et actualités
- **Galerie** : vignettes 4:3 (carrées sur mobile), 4 / 3 / 2 colonnes ; dernière ligne incomplète **centrée**. Survol : zoom 1.05 sur 700 ms, titre qui glisse, icône « agrandir ». Sur tactile, le titre est toujours visible (2 lignes max).
- **Actualités** : image 16:9, date en mono précédée d'un trait, titre qui passe en `--ti-blue` au survol. Pas de lien « Lire la suite » tant qu'il n'existe pas de page article.
- **Visionneuse** : fond `rgba(5,15,58,.88)` + flou 6 px ; boîte qui entre en `scale(.96) → 1` + fondu ; fondu de 180 ms entre deux photos ; compteur mono « 03 / 07 » ; boutons sur fond bleu nuit translucide (lisibles sur photo claire).
- Navigation : flèches ← →, clavier (← → Échap), **balayage** gauche/droite sur mobile.
- Le focus est piégé dans la visionneuse et revient sur la vignette à la fermeture.
- Données passées par attributs `data-*`, jamais par chaînes dans `onclick`.

### 6.12 Retour en haut
Bouton rond 48 px (44 sur mobile), fond `--ti-blue-deep`, en bas à droite, apparaît après **600 px** (fondu + montée), anneau de progression de lecture autour (trait `--ti-accent-dark`). Clic : remontée douce (instantanée si « réduire les animations »), le focus revient sur le logo.

### 6.13 Pied de page
Fond `--ti-night` + lueur bleue en haut à gauche. **Textes repris du site en ligne.** Colonnes : logo sur pastille blanche + phrase · Navigation · Services (5) · Contact (téléphones cliquables en mono, horaires, WhatsApp, chacun avec une icône en tuile). Titres de colonne en mono `--ti-accent-dark`. Survol : lien qui glisse avec un petit trait, tuile d'icône qui passe en `--ti-blue`. Ligne du bas : © année · « Brazzaville · Pointe-Noire ».

### 6.14 Bandeau SFEC (page d'accueil)
Reprend le bandeau du site en ligne (topinfocongo.com) : **même place** (juste sous la navigation, avant le hero), **même contenu**, finitions alignées sur ce document.

- **Structure (ordinateur, 3 colonnes) :**
  1. Gauche : logo, pilule « Nos solutions SFEC », liste des 3 produits (Factura, T-Connector, Terminaux TPE) avec pastille d'icône, reliés par un filet vertical ponctué.
  2. Centre : titre « Facturation électronique » (`--ti-blue-deep`) / « certifiée SFEC » (`--ti-sfec`), sous-titre, filet vert de 136 px, étiquette mono « Vos bénéfices », 3 bénéfices avec icône, puis 2 boutons.
  3. Droite : visuel du commerçant avec terminal, détaché sur un arc vert.
- **Fond :** carte blanche (rayon `--ti-r-lg`, `--ti-shadow-md`) qui glisse vers `#BFDBFE` à droite, filet dégradé bleu nuit → vert en bas (4 px).
- **Boutons :** « Contactez-nous pour un audit gratuit » (fond `--ti-sfec`, pastille téléphone blanche, lien `tel:`) et « Formulaire d'audit » (fond `--ti-blue-deep`, vers `/sfec#audit`). Exception assumée au libellé unique « Nous contacter » : c'est l'action propre à l'offre SFEC.
- **Mobile (< 768 px) :** une colonne : titre → produits en 3 puces horizontales défilables → bénéfices empilés → boutons pleine largeur → visuel réduit (max 220 px) ou masqué sous 400 px.
- **Animations :** à l'arrivée, colonnes en cascade (gauche 0 ms, centre 120 ms, visuel 240 ms, entrée depuis la droite) ; l'arc vert se dessine (`stroke-dashoffset`, 900 ms, `--ease-out`) ; les 3 bénéfices apparaissent l'un après l'autre (80 ms). Au survol : produit → fond `--ti-sfec-light` + pastille qui passe au vert ; bénéfice → icône qui monte de 2 px ; visuel → léger flottement de 6 px seulement au survol du bandeau (pas en boucle permanente).
- **Accessibilité :** titre en `h2` (le `h1` reste dans le hero) ; `alt` descriptif du visuel ; le filet ponctué est décoratif (`aria-hidden`).

---

### 6.16 Page SFEC — améliorations (essai du 20/12/2026)
Fichiers dédiés : `resources/css/sfec.css`, `resources/js/sfec.js` (chargés seulement par `/sfec`). Sauvegarde de la version précédente gardée hors du projet.
1. **Hero** : animation « facture certifiée » (lignes qui se remplissent → total → QR code → tampon vert « Certifiée SFEC » → étiquettes « Transmise à la DGID », « Certifiée en temps réel »), une fois à l'arrivée, puis léger flottement. Remplace l'ancien compte à rebours expiré ; la phrase « obligatoire depuis le 1er décembre 2026 » reste en légende.
2. **Arc vert** du fond qui se dessine (SVG) au chargement.
3. **Logos des 5 clients SFEC** dans une carte blanche qui chevauche le bas du hero.
4. **« C'est quoi le SFEC ? »** : les étapes s'allument l'une après l'autre, un point lumineux parcourt les flèches (boucle, seulement à l'écran).
5. **Badges « En vigueur »** (point vert qui pulse) calculés d'après la date ; « À venir · dans N jours » avant l'échéance.
6. **Guide « Quelle solution pour moi ? »** : ERP → T-Connector ; sinon point de vente → Terminaux TPE, sinon → Factura. La carte recommandée est mise en avant, les autres s'estompent.
7. **Étapes** : la ligne se remplit au défilement, les numéros s'allument (gris → bleu / vert).
8. **Références** : dernière ligne centrée, pastille du filtre qui glisse, cartes en fondu.
9. **Vidéo unique** mise en avant (grande vidéo + titre + bouton « Demander un audit gratuit »).
10. **Formulaire** : messages d'erreur sous chaque champ, petite secousse, confirmation « WhatsApp s'est ouvert », icônes au lieu des emojis.
11. **Barre fixe mobile** « Appeler / Audit gratuit » : après le hero, cachée sur le formulaire et le pied de page ; le bouton « retour en haut » remonte au-dessus.
12. **Survols** harmonisés avec l'accueil sur toutes les cartes (montée 3 px, bordure, icône).
« Réduire les animations » : tout s'affiche directement dans son état final.

### 6.8 bis Orbite des services dans le hero (essai)
Colonne droite du hero (7/12 texte, 5/12 orbite) : logo TOP INFO sur disque blanc au centre (version recadrée `images/opt/logo-topinfo-mark.webp`, flottement lent de 6 px), anneau fin bleu autour qui **pulse** (4 s), halo bleu flou. Deux anneaux : extérieur en pointillés, intérieur plein ; **trois pastilles de services sur chacun**, en alternance (anneau intérieur : icône sur pastille bleue pleine ; extérieur : icône bleu clair sur fond translucide). Les anneaux font **un tour en 80 s**, chaque pastille tourne en sens inverse pour rester droite ; un point lumineux bleu fait le tour en sens contraire (38 s). **Elle continue de tourner au survol**, comme sur ads-cg. Mobile (≤ 640 px) : orbite sous le texte, 300 px, icônes seules. « Réduire les animations » : tout est fixe. Décoratif (`aria-hidden`) : les services restent détaillés dans « Nos Services ». La photo du hero est plus assombrie à droite (`.hero--orbit`) pour que l'orbite ressorte. Inspiration : hero d'ads-cg, transposé en bleu.

### 6.13 bis Grand mot du pied de page (essai)
Tout en bas du pied de page, « TOPINFO » en très grand (Space Grotesk 700, sur toute la largeur du contenu), **en contour seulement**, le bas des lettres coupé par le bord de la page. Inspiration : pied de page d'ads-cg, transposé en bleu. Trait de base `rgba(147,197,253,.16)` ; une deuxième couche en dégradé bleu (`#2563EB` → `#93C5FD`) n'apparaît que dans une **lueur qui suit la souris** (au repos, sur « INFO »). Le trait **se dessine une fois** à l'arrivée à l'écran (2,6 s). Purement décoratif (`aria-hidden`). Réglage « réduire les animations » : contour fixe, sans tracé ni lueur mobile. Code : `partials/site-footer.blade.php` (bloc `data-wordmark`), `site.css`, `initWordmark()` dans `site.js`.

### 6.17 Pages de connexion (`layouts/guest`)
Textes repris de la page de connexion en ligne (TOP INFO, « Espace d'administration du site… », 10+ / 50+ / SFEC). Panneau gauche bleu nuit avec grille, lueur et **constellation** (même effet que les Services) ; logo sur pastille blanche, étiquette mono, titre Space Grotesk, chiffres séparés par des filets. Colonne droite : lien « Retour au site », carte blanche qui apparaît en douceur, bouton plein `--ti-blue` (flèche qui glisse au survol, roue de chargement à l'envoi), bouton « afficher le mot de passe ». **Inscription fermée** (pas de lien « Créer un compte », `/register` → 404). Messages d'erreur en français (`lang/fr`, `APP_LOCALE=fr`). Fichiers : `resources/css/auth.css`, `resources/js/auth.js`.

### 6.18 Pages d'erreur (`resources/views/errors/`)
404, 403, 419 (session expirée), 429, 500 et 503, en français, sur le même modèle : fond bleu nuit avec grille et lueur, logo sur pastille blanche, **code en grand contour** qui se dessine (même famille visuelle que le grand « TOPINFO » du pied de page), étiquette mono « ◆ Erreur 404 », titre, phrase d'explication, bouton « Retour à l'accueil » et bouton secondaire « Nous contacter sur WhatsApp » (419 : « Revenir à la page précédente »), téléphones des deux agences. **Autonomes** : styles intégrés, sans Vite ni base de données, pour s'afficher même quand le site a un problème. `noindex` pour Google.

## 7. Mouvement

### 7.1 Tokens

| Token | Valeur | Usage |
|---|---|---|
| `--dur-instant` | `100ms` | Clic (`scale`) |
| `--dur-fast` | `180ms` | Couleur, opacité au survol |
| `--dur-base` | `300ms` | Survol de carte, nav, menus |
| `--dur-slow` | `500ms` | Masquage de la nav, grands panneaux |
| `--dur-reveal` | `900ms` | Apparitions au défilement |
| `--ease-standard` | `cubic-bezier(.4, 0, .2, 1)` | Transitions courantes |
| `--ease-out` | `cubic-bezier(.16, 1, .3, 1)` | Apparitions, entrées (démarre vite, se pose doucement) |
| `--ease-in` | `cubic-bezier(.4, 0, 1, 1)` | Sorties |

### 7.2 Apparition au défilement (« reveal »)
Attribut `data-reveal` sur l'élément ; un seul script (IntersectionObserver, seuil 15 %, marge basse `-5%`) ajoute `.is-visible` **une seule fois**.

| Valeur | Effet de départ |
|---|---|
| `data-reveal` (défaut, « rise ») | `opacity:0; translateY(24px)` |
| `data-reveal="fade"` | `opacity:0` |
| `data-reveal="scale"` | `opacity:0; scale(.96)` |
| `data-reveal="left"` / `"right"` | `opacity:0; translateX(∓24px)` |

- Durée `--dur-reveal`, courbe `--ease-out`.
- **Décalage en cascade** : dans un parent `data-reveal-stagger`, chaque enfant reçoit `--reveal-delay: calc(index * 80ms)`, **plafonné à 480 ms** (au-delà de 6 éléments, même délai).
- Le hero n'attend pas le défilement : il s'anime au chargement (étiquette 0 ms → titre 80 ms → chapô 160 ms → boutons 240 ms → chiffres 320 ms).
- Si JavaScript est désactivé, tout est visible (la classe `js` sur `<html>` active l'état caché).

### 7.3 Animations permanentes autorisées (et seulement elles)
| Animation | Durée | Où |
|---|---|---|
| Ruban partenaires | 40 s linéaire | §6.7 |
| Halo du hero (pulse) | 8 s | §6.8 |
| Mot tournant du hero | 2,8 s par mot | §6.8 |
| Flèche « Défiler » (rebond) | 2 s | §6.8 |

Rien d'autre ne bouge sans action du visiteur.

### 7.5 Décorations saisonnières (exception encadrée à §7.3)
Gérées par `resources/js/festive.js`, d'après la **date du visiteur** (« Bonne année » apparaît à minuit chez lui).

| Période | Thème | Effets |
|---|---|---|
| 1er → 31 décembre | Noël | message « Joyeuses fêtes » dans la barre utilitaire, guirlande lumineuse sous la navigation (rouge, vert, ambre, bleu), neige légère dans le hero **et le pied de page**, congères blanches sur le bord haut du pied de page |
| 1er → 10 janvier | Nouvel an | message « Bonne année {année} », guirlande dorée, étincelles dorées dans le hero **et le pied de page**, **confettis une seule fois par visite** (3,6 s) |

- **Passage automatique** d'une saison à l'autre, sans bouton ni action du visiteur.
- « Réduire les animations » : message et guirlande fixe seulement (ni neige, ni étincelles, ni confettis, ni scintillement).
- La neige / les étincelles ne tournent que si le hero est à l'écran et l'onglet visible.
- Aperçu à tout moment : `?fete=noel`, `?fete=nouvel-an`, `?fete=aucune`.
- Pendant les fêtes, le message remplace les horaires dans la barre utilitaire ; sur mobile, la barre réapparaît avec le message seul.

- **Bonnet de Noël sur le logo** (période de Noël uniquement) : bonnet rouge en SVG posé sur la pointe du losange du logo de la navigation, sur l'accueil et `/sfec`. Il tombe sur le logo à l'arrivée puis se balance doucement (3,2 s) ; fixe si « réduire les animations ». Affiché par CSS via `html[data-festive="noel"]` (posé par `festive.js`) : il disparaît tout seul le 1er janvier. **Chapeau de fête du Nouvel an** (1er → 10 janvier) : cône bleu rayé d'or, pompon doré, posé sur la même pointe, avec la même chute à l'arrivée et un balancement (2,6 s) ; affiché via `html[data-festive="nouvel-an"]`. À partir du 11 janvier, le logo n'a plus de décoration. Le logo de la navigation utilise la version recadrée `images/opt/logo-topinfo-mark.webp` (62 px, 52 px après défilement, 50 px sur mobile).

### 7.4 Règles
- On anime **uniquement `transform` et `opacity`** (et `color`/`background-color`/`border-color` pour les survols). Jamais `width`, `height`, `top`, `margin`.
- Aucune animation de plus de 900 ms déclenchée par le visiteur.
- **`prefers-reduced-motion: reduce`** : apparitions instantanées (contenu visible directement), ruban arrêté, mot tournant figé sur le premier, compteurs affichant directement la valeur finale, `scroll-behavior: auto`. Les changements de couleur au survol restent.
- Pas de bibliothèque d'animation (AOS, GSAP, WOW…) : CSS + quelques lignes de JS suffisent.

---

## 8. Gestes et interactions

- **Survol** : effets réservés aux appareils qui ont une souris : `@media (hover: hover) and (pointer: fine)`. Sur tactile, aucun effet ne reste « collé ».
- **Zones tactiles** : 44 × 44 px minimum (liens du menu, points, boutons d'icône, téléphones).
- **Appui (tactile)** : retour visuel immédiat, `scale(.98)` ou fond à 6 % pendant l'appui.
- **Balayage** : visionneuse de la galerie (gauche/droite) ; pas de carrousel caché derrière un geste sans indication visible.
- **Clavier** : tout est atteignable avec Tab dans l'ordre visuel ; lien « Aller au contenu » en premier ; Échap ferme menu et visionneuse.
- **Liens d'ancre** : défilement doux avec compensation de la hauteur de la nav (`scroll-margin-top: 96px` sur les sections).
- **Téléphones et e-mails** : toujours cliquables (`tel:`, `mailto:`), même dans le pied de page.
- **Retour d'état** : toute action produit une réponse visible en moins de 100 ms (survol, clic, envoi).

---

## 9. Parcours

### 9.1 Visiteur (site public)
```
Hero (promesse + « Nous contacter »)
  → Preuve immédiate (logos partenaires, chiffres)
  → Qui nous sommes
  → Services  ──► WhatsApp pré-rempli par service
  → Réalisations
  → Méthode en 4 étapes (Écoute · Proposition · Réalisation · Suivi)
  → Produits / Galerie / Actualités
  → Contact (coordonnées + formulaire + WhatsApp)
```
- Trois portes d'entrée vers le contact, toujours visibles : **barre utilitaire** (téléphones, WhatsApp), **bouton WhatsApp flottant**, **section Contact**.
- Chaque section se termine par un lien fléché ou un bouton (« Tous les services », « Voir les réalisations », « Nous contacter »).
- Juste avant le pied de page : bandeau final « Un projet informatique ? Parlons-en. » + 2 boutons (appeler, WhatsApp).

### 9.2 Back-office (étape ultérieure)
- Après création / modification / suppression : message de confirmation en haut à droite (toast), 4 s, fermable.
- Suppression : fenêtre de confirmation qui nomme l'élément supprimé.
- Mêmes tokens (couleurs, rayons, boutons) que le site public.

---

## 10. Accessibilité (liste de contrôle)
- [ ] Contraste texte ≥ 4.5:1 (≥ 3:1 pour les titres ≥ 24 px).
- [ ] Focus visible sur tous les éléments interactifs.
- [ ] Images informatives avec `alt` descriptif ; images décoratives `alt=""`.
- [ ] Un seul `h1` par page ; titres dans l'ordre.
- [ ] Boutons d'icône avec `aria-label` (burger, flèches, fermer, WhatsApp).
- [ ] Menu mobile : `aria-expanded`, `aria-controls`.
- [ ] Contenu animé en boucle : pause au survol / focus ; arrêté si « réduire les animations ».
- [ ] Le site reste utilisable à 200 % de zoom et à 320 px de large.

---

## 11. Ton et contenu
- **Vouvoiement**, phrases courtes, verbes d'action (« Sécurisez », « Connectez », « Déployez »).
- Titres qui expriment un **bénéfice client**, pas seulement le nom de la rubrique.
- Chiffres **vérifiables** uniquement.
- Coordonnées **identiques partout** (barre du haut, cartes, pied de page) : une seule source dans le code.
- Pas d'emoji, pas de points d'exclamation en série, pas de majuscules pour crier.

---

## 12. À compléter (en attente)
- [ ] **Code source à jour** : le zip local est plus ancien que le site en ligne (il manque le bandeau SFEC, la page `/sfec`, l'image `personnage-sfec-500.png`, les nouveaux services).
- [ ] Numéros de téléphone officiels (Brazzaville, Pointe-Noire).
- [ ] Horaires officiels (semaine, samedi, dimanche).
- [ ] Numéro WhatsApp.
- [ ] Adresse e-mail de contact.
- [ ] Photos réelles (bureau, équipe, interventions) pour le hero et « À propos ».
- [ ] Logo en version claire (pour la nav transparente et les fonds sombres).
- [ ] Liens des réseaux sociaux.

---

## 13. À faire / à éviter

| ✅ À faire | ❌ À éviter |
|---|---|
| Bleu et blanc, bleu clair en accent sur fond sombre | Jaune / orange dans l'interface, pastilles multicolores, dégradés arc-en-ciel |
| Étiquettes mono + titres qui disent un bénéfice | Le même titre centré + trait bleu répété partout |
| Alterner sections claires et sombres | Toute la page en bleu pâle |
| Apparitions décalées, douces, une fois | Tout qui apparaît en même temps, ou qui rejoue à chaque passage |
| Icônes Lucide cohérentes | Emojis dans l'interface |
| « Nous contacter » partout | Quatre libellés pour la même action |
| WhatsApp pré-rempli par service | Formulaire comme seule porte d'entrée |
| Effets de survol limités à la souris | Effets « collés » sur mobile |
| Respect de « réduire les animations » | Animations imposées |
| CSS dans un fichier dédié chargé par Vite | 200 lignes de `<style>` dans la vue |

---

## 14. Mise en œuvre
- **Images** : les photos et visuels du thème sont servis en WebP depuis `public/images/opt/` (fond du hero : 1600 px sur ordinateur, 900 px sur mobile, via `--hero-img` / `--hero-img-sm`). Toute nouvelle image du thème : WebP, largeur adaptée à son affichage, moins de 150 Ko.
- **Partage et référencement** : `partials/seo.blade.php` (Open Graph, Twitter, lien canonique, données structurées). Images de partage 1200×630 dans `public/images/opt/og-*.jpg`, fond bleu nuit, logo sur pastille blanche, étiquette + titre + phrase reprise de la page. Une nouvelle page publique l'inclut avec son propre titre, sa description et son image.
- Styles du site public : `resources/css/site.css` (tokens en variables CSS `--ti-*`, `--dur-*`, `--ease-*`), chargé via `@vite`.
- **Éléments partagés** entre l’accueil et `/sfec` : `resources/views/partials/site-header.blade.php` (barre utilitaire, navigation, menu mobile), `partials/site-footer.blade.php` (pied de page + retour en haut ; `$footerVariant = 'sfec'` pour la colonne SFEC et l’avertissement), `partials/icons.php` (icônes). Une modification de la navigation ou du pied de page se fait **une seule fois**, là.
- Comportements : `resources/js/site.js` (nav, reveal, compteurs, menu mobile, visionneuse, WhatsApp, retour en haut). JavaScript natif, sans dépendance.
- Coordonnées de l'entreprise : **à regrouper** dans une seule source (`config/topinfo.php`, pas encore créé). Aujourd'hui, téléphones, adresses et horaires sont écrits dans `partials/site-header`, `partials/site-footer`, `partials/seo`, `welcome` (cartes de contact) et `sfec`. À faire après réception des coordonnées officielles.
- Vérifier chaque changement sur **1440 px** et **390 px**, avec et sans « réduire les animations ».
