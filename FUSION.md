# FUSION.md — Intégrer la refonte graphique dans le code à jour du site

> ## ✅ État au 22/12/2026 : fusion faite
> La refonte a été fusionnée dans le **vrai code du site** (dépôt GitHub `topinfo-siteweb`, récupéré depuis le serveur) sur la branche **`refonte-design`**, avec Git (fusion à trois voies depuis le commit `6d73b59`, base de l'ancienne copie).
> - Le site public prend la refonte ; tout ce que le vrai code avait en plus est **gardé** : back-office réservé aux admins, inscription fermée, modules Vidéos, Clients SFEC et Statistiques, compteur de visites (`partials/stats-tracker`).
> - **Page SFEC** : la liste des clients (bandeau de logos, références, filtres, compteurs) et les vidéos viennent de nouveau **du back-office** ; les 13 améliorations sont conservées.
> - Accueil : projets et produits ne sont plus affichés, leur gestion reste dans le back-office.
> - `public/build` est désormais **versionné** et `deploy.sh` le copie dans `public_html/build` (le serveur ne compile pas).
> - Testé en local avec la base du site en ligne (`php artisan test` : 45/47, les 2 échecs viennent de l'extension GD absente du PHP local).
>
> **Mise en ligne (à faire avec l'accord du responsable)** :
> 1. En local : `npm run build`, puis commit (le dossier `public/build` doit être à jour).
> 2. Envoyer la branche sur GitHub et la fusionner dans `main`.
> 3. Sur le serveur, en SSH : `cd ~/public_html/topinfo-main && bash deploy.sh` (sauvegarde automatique, récupération de `main`, images et styles copiés, migrations, cache).
> 4. Vérifier : `.env` du serveur (`APP_LOCALE=fr`, `APP_URL`), puis la liste du § 6.
> 5. En cas de problème : la commande de retour arrière est affichée à la fin de `deploy.sh`.
>
> Le reste de ce document décrit le travail fait pendant la refonte sur l'ancienne copie ; il sert de référence.

> **Pourquoi ce document.** La refonte a été faite sur une copie (zip) **plus ancienne** que le site en ligne (www.topinfocongo.com). Le site en ligne a des éléments que cette copie n'a pas : notamment une **gestion de la page SFEC depuis l'admin**, l'inscription fermée et un suivi des clics. Ce document liste **chaque fichier** créé ou modifié par la refonte, et ce qu'il faut en faire au moment de passer sur le vrai code.
>
> Le guide de style complet est dans [DESIGN.md](DESIGN.md). Rédigé le 20/12/2026.

---

## 0. Avant de commencer

1. **Sauvegarder** le code et la base du serveur, ainsi que le fichier `.env` du serveur.
2. Mettre le code à jour dans un dossier de travail séparé (idéalement un dépôt Git, avec une branche `refonte-design`), **jamais directement sur le serveur**.
3. Garder cette copie (« le zip ») à côté pour copier les fichiers.

**Légende**
- **Copier** : le fichier n'existe pas dans le code à jour. On le copie tel quel.
- **Remplacer** : on prend la version de la refonte. Avant d'écraser, vérifier que la version en ligne n'a rien de plus.
- **Fusionner** : la version en ligne a sa propre logique. On **reporte les changements à la main** sans écraser le fichier.
- **Ne pas reprendre** : le changement ne concerne que la copie locale.

---

## 1. Fichiers nouveaux : à copier tels quels

| Fichier | Rôle |
|---|---|
| `DESIGN.md` | Guide de style : couleurs, typographie, composants, animations |
| `FUSION.md` | Ce document |
| `resources/css/site.css` | Styles du site public (accueil, navigation, pied de page, fêtes…) |
| `resources/js/site.js` | Comportements du site public : apparitions, navigation intelligente, compteurs, horaires en direct, visionneuse, retour en haut |
| `resources/js/festive.js` | Décorations de fin d'année : Noël du 1er au 31/12, Nouvel an du 1er au 10/01, bascule automatique |
| `resources/js/constellation.js` | Fond animé « constellation » (section Services, page de connexion) |
| `resources/css/sfec.css` | Améliorations de la page SFEC |
| `resources/js/sfec.js` | Améliorations de la page SFEC : facture animée, guide, formulaire, barre mobile… |
| `resources/css/auth.css` | Style des pages de connexion |
| `resources/js/auth.js` | Pages de connexion : constellation, afficher le mot de passe, état d'envoi |
| `resources/views/partials/site-header.blade.php` | Barre utilitaire, navigation et menu mobile, communs à l'accueil et à `/sfec` |
| `resources/views/partials/site-footer.blade.php` | Pied de page et bouton « retour en haut », communs aux deux pages (`$footerVariant = 'sfec'` pour la variante SFEC) |
| `resources/views/partials/icons.php` | Icônes SVG partagées |
| `lang/fr/auth.php`, `lang/fr/passwords.php` | Messages de connexion en français |
| `public/images/personnage-sfec-500.png` | Visuel du bandeau SFEC (**sans doute déjà sur le serveur**, à vérifier) |
| `public/images/sfec/clients/*.png` (5 logos) | Logos des clients SFEC (**sans doute déjà sur le serveur**, voir § 3.2) |
| `resources/views/partials/seo.blade.php` | Aperçu de partage (WhatsApp, Facebook, LinkedIn) et données structurées Google (adresses, téléphones, horaires des deux agences). Inclus dans l'accueil et `/sfec`. |
| `resources/views/errors/*.blade.php` | Pages d'erreur en français aux couleurs TOP INFO (404, 403, 419, 429, 500, 503) : remplacent la page anglaise par défaut de Laravel, que le site en ligne affiche encore. |
| `public/images/opt/*` | Images allégées : `bureau-1600.webp` et `bureau-900.webp` (fond du hero, 47 Ko au lieu de 2,4 Mo), `personnage-sfec-500.webp`, `logo-sotra-400.webp`, `logo-topinfo-mark.webp` (logo recadré : navigation et centre de l'orbite du hero), et les images de partage `og-topinfo.jpg` et `og-sfec.jpg` (1200×630). Les originaux restent en place. |

---

## 2. Fichiers modifiés : à remplacer

| Fichier | Ce qui a changé | Vérifier avant d'écraser |
|---|---|---|
| `resources/views/welcome.blade.php` | Refonte complète de l'accueil : bandeau SFEC, hero, cartes de contact, À propos, Services sombres avec constellation, partenaires, galerie, actualités (dates en français). Les sections Projets et Produits sont retirées, comme en ligne. Les styles et scripts intégrés à la page sont remplacés par `@vite(['resources/css/site.css', 'resources/js/site.js'])`. | Si la version en ligne contient un **script de suivi des clics** (fonction `window.topinfoTrack`) ou un contenu chargé depuis la base qui manque ici (bandeau SFEC piloté par l'admin, par exemple), le reporter. Les variables utilisées sont `$services`, `$actualities`, `$partenaires`, `$galeries`. |
| `resources/views/layouts/guest.blade.php` | Pages de connexion : textes du site en ligne, nouveau style, constellation | Rien de particulier : les textes sont déjà ceux d'en ligne. |
| `resources/views/auth/login.blade.php` | Nouveau style, bouton « afficher le mot de passe », pas de lien « Créer un compte » | Idem |
| `resources/views/auth/forgot-password.blade.php` | En français, même style | Idem |
| `vite.config.js` | Ajout des fichiers CSS et JS ci-dessus dans `input` | Garder les autres entrées éventuelles de la version en ligne. |
| `tests/Feature/Auth/RegistrationTest.php` | Vérifie maintenant que l'inscription est **fermée** (404) | Si la version en ligne a déjà adapté ce test, garder la sienne. |

---

## 3. Fichiers à fusionner à la main (attention)

### 3.1 `app/Http/Controllers/PageController.php`
- **Refonte :** la lecture des produits et des projets est retirée (`$produits`, `$projects`), puisque ces sections ne sont plus sur l'accueil.
- **À faire :** **garder la version en ligne.** Retirer seulement `$produits` et `$projects` s'ils ne servent plus. Vérifier que les quatre variables listées plus haut sont toujours transmises.

### 3.2 `resources/views/sfec.blade.php` — le point le plus délicat
- **Refonte :** cette page a été **reconstruite à partir du HTML affiché par le site en ligne**. Son contenu (catégories, clients, vidéos, textes officiels) est donc **écrit en dur**, alors qu'en ligne il vient de l'admin (boucles `@foreach`).
- **À faire : ne pas remplacer le fichier en ligne.** Reporter ces changements dans le Blade en ligne :
  1. **Dans `<head>`** : ajouter `family=JetBrains+Mono:wght@500` à Google Fonts, le petit script qui pose la classe `js` (voir le début du fichier de la refonte), puis :
     - `@vite(['resources/css/site.css', 'resources/js/site.js'])` **avant** le `<style>` de la page ;
     - `@vite(['resources/css/sfec.css', 'resources/js/sfec.js'])` **après** le `</style>`.
  2. **Dans le `<style>` de la page** : supprimer les blocs `NAV`, `FOOTER` et `.reveal`, ainsi que les règles responsive `nav`, `.nav-links` et `.nav-burger`.
  3. **Navigation** : remplacer le `<nav>` par le bloc `@php $navLinks … extract(require resource_path('views/partials/icons.php')) @endphp` suivi de `@include('partials.site-header')`. Le bloc est à copier depuis la refonte.
  4. **Pied de page** : remplacer le `<footer>` par `@include('partials.site-footer', ['footerVariant' => 'sfec'])`.
  5. **Animations** : remplacer chaque classe `reveal` par l'attribut `data-reveal`.
  6. **Hero** :
     - ajouter `id="contenu"` sur `<section class="s-hero">` ;
     - remplacer le bloc `.countdown` par le bloc `.inv-scene` (facture animée) ;
     - ajouter `<svg class="s-hero-arc">` juste avant `</section>`, puis le bloc `.sfec-trust` (logos clients) juste après. *Si les clients viennent de l'admin, générer les logos de `.sfec-trust` avec la même boucle que la section « Références ».*
  7. **Attributs à ajouter** :
     - `data-flow` sur `.flow` ;
     - `data-since="AAAA-MM-JJ"` et `<span class="live-badge" hidden><i></i><span>En vigueur</span></span>` dans chaque `.cat-date`. *Si les dates viennent de l'admin, générer `data-since` depuis la date stockée.*
     - `data-steps` sur `.steps` ;
     - `<span class="cl-pill" aria-hidden="true"></span>` en premier enfant de `.cl-filters` ;
     - `data-sol="factura|tconnector|tpe|mesure"` et `id="sol-…"` sur chaque carte `.prod`. *Si les solutions viennent de l'admin, définir une correspondance nom → clé.*
  8. **Guide « Quelle solution pour moi ? »** : insérer le bloc `.guide` juste avant `.prod-grid`.
  9. **Vidéos** :
     - ajouter la classe `is-single` sur `.vid-grid`, mais **seulement s'il n'y a qu'une vidéo** (`@if($videos->count() === 1)`) ;
     - ajouter `.vid-kicker` et `.vid-cta` dans `.vid-body`.
  10. **Formulaire d'audit** :
      - icônes à la place des emojis 📞 ;
      - `aria-describedby` et `<small class="f-err" …>` sous les champs nom, téléphone et entreprise ;
      - bloc `.f-done` avant `.note`.
  11. **Barre mobile** : ajouter le bloc `.sfec-bar` juste avant l'inclusion du pied de page.
  12. **Script de la page** : retirer les parties « FORMULAIRE → WHATSAPP », « FILTRE DES RÉFÉRENCES », « SCROLL REVEAL » et « MENU MOBILE », désormais gérées par `sfec.js` et `site.js`. **Garder** le suivi des clics s'il existe (`sfec.js` appelle déjà `window.topinfoTrack?.('audit_whatsapp', …)`) ainsi que le chargement des vidéos.

  Le plus simple est d'ouvrir les deux fichiers côte à côte : chaque ajout de la refonte est repérable par son commentaire `{{-- … --}}`.

### 3.3 `routes/web.php`
- **Refonte :** ajout de `Route::view('/sfec', 'sfec')->name('sfec');`.
- **À faire : ne pas reprendre.** La route `/sfec` existe déjà en ligne, sans doute avec un contrôleur qui charge les données de l'admin.

### 3.4 `routes/auth.php`
- **Refonte :** routes `register` supprimées (inscription fermée).
- **À faire :** en ligne, l'inscription est déjà fermée (`/register` renvoie une erreur 404). **Garder la version en ligne.**

---

## 4. À ne pas reprendre : changements locaux uniquement

| Élément | Pourquoi |
|---|---|
| `.env` (dont `APP_LOCALE=fr`) | Configuration de la copie locale. **Sur le serveur**, vérifier que `APP_LOCALE=fr` (messages de connexion en français) et que `APP_NAME="TOP INFO"`. **`APP_URL=https://www.topinfocongo.com`** est indispensable : les liens des aperçus de partage en dépendent. |
| `database/database.sqlite` et `storage/app/public/*` | Base de test et images copiées depuis le site en ligne pour les essais. Le serveur a déjà le vrai contenu. |
| `public/hot` | **Ne jamais l'envoyer sur le serveur.** Ce fichier fait charger le site depuis le serveur de développement local, et le site s'afficherait sans style. |
| `package-lock.json` | Régénéré localement. Garder celui du code à jour, puis lancer `npm install`. |

---

## 5. Mise en ligne

```bash
npm install
npm run build        # génère public/build (CSS et JS compilés)
php artisan view:clear && php artisan config:clear
php artisan test     # voir la remarque ci-dessous
```

1. Envoyer sur le serveur les fichiers des § 1 à 3, ainsi que **le dossier `public/build` complet**.
2. **Vérifier qu'aucun fichier `public/hot` n'est présent** sur le serveur.
3. Vider les caches sur le serveur (`php artisan view:clear`, `config:clear`).

**Remarque sur les tests** : `tests/Feature/ExampleTest.php` échouait déjà avant la refonte. Il appelle la page d'accueil sans base de test (« no such table: services »). Ce problème n'est pas lié à la refonte : on peut ajouter `use RefreshDatabase;` à ce test.

---

## 6. Vérifications après mise en ligne

**Accueil**
- [ ] Barre utilitaire, navigation qui devient translucide et se cache au défilement, menu mobile plein écran
- [ ] Bandeau SFEC, hero avec le mot qui change (réseaux, logiciels, sites web), chiffres animés, orbite des services qui tourne autour du logo, sans s'arrêter au survol
- [ ] Badge « Ouvert / Fermé » des horaires (lun–ven 8h–16h, heure de Brazzaville)
- [ ] Services sur fond sombre avec constellation, ruban des partenaires continu
- [ ] Galerie avec visionneuse (flèches, clavier, balayage), actualités avec dates en français
- [ ] Pied de page et bouton « retour en haut »

**Fêtes**
- [ ] En décembre : neige, guirlande, bonnet de Noël sur le logo, « Joyeuses fêtes de fin d'année ! »
- [ ] Aperçu du Nouvel an : `/?fete=nouvel-an` (chapeau de fête sur le logo, confettis, « Bonne année »)

**Page `/sfec`**
- [ ] Facture animée, logos clients, guide « Quelle solution pour moi ? », étapes qui se remplissent, filtre des références, formulaire vers WhatsApp, barre mobile
- [ ] **Le contenu géré dans l'admin s'affiche toujours** : clients, vidéos, textes officiels

**Connexion**
- [ ] Aucun lien « Espace admin » / « Connexion » visible sur l'accueil, la page SFEC, le menu mobile et le pied de page (déconnecté). `/login` fonctionne en le tapant.
- [ ] `/login` en français, avec le nouveau style
- [ ] `/register` renvoie une erreur 404

**Partage et référencement**
- [ ] Coller l'adresse du site dans WhatsApp : l'aperçu montre l'image TOP INFO (ou SFEC pour `/sfec`)
- [ ] Vérifier l'aperçu avec l'outil de Facebook : https://developers.facebook.com/tools/debug/
- [ ] Vérifier les données structurées : https://search.google.com/test/rich-results

**Pages d'erreur**
- [ ] Ouvrir une adresse qui n'existe pas (par exemple `/page-test`) : page « Cette page est introuvable » en français

**Général**
- [ ] Rien ne déborde sur mobile : tester sur un vrai téléphone
- [ ] Aucune erreur dans la console du navigateur (F12)

---

## 7. Revenir en arrière

- **Tout annuler** : restaurer la sauvegarde du § 0.
- **Annuler seulement les améliorations de la page SFEC** : retirer la ligne `@vite(['resources/css/sfec.css', 'resources/js/sfec.js'])` et les blocs ajoutés (§ 3.2).
- **Retirer la constellation** de la section Services : enlever l'attribut `data-constellation` de la section.
- **Retirer les décorations de fêtes** : retirer `initFestive();` dans `resources/js/site.js`.
