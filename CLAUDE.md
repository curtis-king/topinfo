# CLAUDE.md — TOP INFO

Site vitrine de TOP INFO (Brazzaville · Pointe-Noire) : Laravel 13, Blade, SQLite en local (MySQL sur le serveur Obambu), Vite. Code sur GitHub (`topinfo-siteweb`), déployé avec `deploy.sh`.
Répondre en **français**.

## Avant toute modification de l'interface
- **Lire [DESIGN.md](DESIGN.md)** : couleurs, typographie, composants, animations, gestes, règles à suivre et à éviter. Toute nouvelle page ou modification visuelle s'y conforme.
- **[FUSION.md](FUSION.md)** : la refonte est fusionnée dans le vrai code (branche `refonte-design`) ; ce fichier décrit la mise en ligne (`deploy.sh`) et l'historique de la fusion.

## Règles fixées par l'équipe
- On garde l'identité TOP INFO : **bleu et blanc**, pas de jaune ni d'ambre dans l'interface (les couleurs de fête sont permises ; le vert est réservé au SFEC).
- Les textes et le contenu viennent **du site en ligne**. Ne rien reprendre d'un autre site (ads-cg, nexoracongo…) sans demander.
- Pas de bouton « Demander un devis » : l'action principale est « Nous contacter ».
- **Aucun lien vers l'admin sur le site public** : on y accède en tapant `/login`. Seul « Tableau de bord » s'affiche, une fois connecté.
- Effets de fêtes **automatiques**, sans bouton : Noël du 1er au 31 décembre, Nouvel an du 1er au 10 janvier (`resources/js/festive.js`, aperçu avec `?fete=noel` ou `?fete=nouvel-an`).
- Avancer par petites étapes et **vérifier le rendu** (ordinateur 1440 px et mobile 390 px) avant de passer à la suite. Les essais visuels se gardent seulement si l'équipe les valide.

## Où sont les choses
- Pages publiques : `resources/views/welcome.blade.php`, `resources/views/sfec.blade.php`.
- Communs : `resources/views/partials/` (navigation, pied de page, icônes, aperçu de partage).
- Styles et scripts : `resources/css/site.css`, `sfec.css`, `auth.css` ; `resources/js/site.js`, `sfec.js`, `auth.js`, `festive.js`, `constellation.js`. JavaScript natif, sans bibliothèque.
- Images allégées : `public/images/opt/` (WebP).

## Lancer et vérifier
- `php artisan serve` + `npx vite` (développement).
- **`npm run build` puis commit avant toute mise en ligne** : `public/build` est versionné, car le serveur ne compile pas.
- Ne jamais envoyer `public/hot` sur le serveur.
- `php artisan test` : les 2 tests de `ClientSfecTest` demandent l'extension PHP GD.
- Contenu géré dans le back-office (partenaires, clients SFEC, vidéos, galerie, actualités, services) : ne jamais l'écrire en dur dans les pages.
