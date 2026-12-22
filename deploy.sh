#!/usr/bin/env bash
#
# Déploiement du site TOP INFO depuis GitHub.
#
# À lancer sur le serveur, en SSH :
#     cd ~/public_html/topinfo-main && bash deploy.sh
#
# Ce que fait le script :
#   1. sauvegarde le code actuel (les 5 dernières sauvegardes sont gardées dans ~/)
#   2. récupère la dernière version depuis GitHub (branche main)
#   3. copie les images publiques dans public_html/images
#      et les styles/scripts compilés dans public_html/build
#   4. installe les dépendances PHP si composer.lock a changé
#   5. crée les nouvelles tables (migrations) et vide le cache
#
# Les fichiers propres au serveur ne sont jamais touchés : .env, vendor/,
# et les fichiers envoyés depuis le back-office (storage/app/public).

set -euo pipefail

BRANCH="${1:-main}"
APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PUBLIC_ROOT="$(dirname "$APP_DIR")"   # public_html
BACKUP="$HOME/sauvegarde-deploiement-$(date +%Y%m%d-%H%M%S).tar.gz"

cd "$APP_DIR"

echo "→ Sauvegarde du code actuel dans $BACKUP"
tar -czf "$BACKUP" --exclude=./vendor --exclude=./node_modules --exclude=./storage/app/public .
ls -1t "$HOME"/sauvegarde-deploiement-*.tar.gz | tail -n +6 | xargs -r rm --

echo "→ Récupération de la dernière version ($BRANCH)"
OLD_COMMIT="$(git rev-parse HEAD)"
git fetch --quiet origin "$BRANCH"
git reset --hard --quiet "origin/$BRANCH"
NEW_COMMIT="$(git rev-parse HEAD)"

if [ "$OLD_COMMIT" = "$NEW_COMMIT" ]; then
    echo "  Déjà à jour."
else
    git --no-pager log --oneline "$OLD_COMMIT..$NEW_COMMIT"
fi

echo "→ Images publiques → $PUBLIC_ROOT/images"
mkdir -p "$PUBLIC_ROOT/images"
cp -r public/images/. "$PUBLIC_ROOT/images/"

# Styles et scripts compilés (npm run build, fait en local et versionné) :
# Laravel lit le manifeste dans public/build, le navigateur charge public_html/build.
echo "→ Styles et scripts compilés → $PUBLIC_ROOT/build"
if [ -f public/build/manifest.json ]; then
    rm -rf "$PUBLIC_ROOT/build.new"
    cp -r public/build "$PUBLIC_ROOT/build.new"
    rm -rf "$PUBLIC_ROOT/build"
    mv "$PUBLIC_ROOT/build.new" "$PUBLIC_ROOT/build"
else
    echo "  ⚠ public/build absent du dépôt : styles non mis à jour (lancer npm run build en local)."
fi

if ! git diff --quiet "$OLD_COMMIT" "$NEW_COMMIT" -- composer.lock; then
    echo "→ composer.lock a changé : installation des dépendances"
    composer install --no-dev --optimize-autoloader --no-interaction
fi

echo "→ Base de données"
php artisan migrate --force

echo "→ Cache"
php artisan optimize:clear

echo "✓ Déploiement terminé : $(git log -1 --format='%h %s')"
echo "  En cas de problème : cd $APP_DIR && tar -xzf $BACKUP && php artisan optimize:clear"
