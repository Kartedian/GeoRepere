#!/usr/bin/env sh
# Installe le CMS en local : ./installer.sh
# Variables facultatives : CMS_PORT (8081), REPO_NOM, REPO_URL
set -e
cd "$(dirname "$0")"
export MSYS_NO_PATHCONV=1 # Git Bash (Windows) : ne pas transformer '/%postname%/' en chemin Windows

PORT="${CMS_PORT:-8081}"
REPO_NOM="${REPO_NOM:-temps-libre}"
REPO_URL="${REPO_URL:-}"
wp() { docker compose run --rm cli wp "$@"; }

docker compose up -d
echo "Attente de WordPress..."
until docker compose exec -T wordpress test -f wp-config.php 2>/dev/null; do sleep 2; done
until wp db check >/dev/null 2>&1; do sleep 2; done

if ! wp core is-installed >/dev/null 2>&1; then
  # Sans --admin_password, WP-CLI génère un mot de passe et l'affiche : le noter.
  wp core install --url="http://localhost:$PORT" --title="Temps Libre" \
    --admin_user=admin --admin_email=admin@example.com --skip-email
fi

wp language core install fr_FR --activate || echo "Langue fr_FR non installée (pas de réseau ?)"
wp option update date_format 'j F Y'
wp option update blogdescription "Carte et agenda des points d'intérêt, SAE BUT3 Informatique"
wp rewrite structure '/%postname%/'
wp theme activate temps-libre
wp theme mod set tl_repo_nom "$REPO_NOM"
[ -n "$REPO_URL" ] && wp theme mod set tl_repo_url "$REPO_URL"
# Recharge WordPress : crée les types de production et régénère les URL
wp rewrite flush

echo "CMS prêt : http://localhost:$PORT  (admin : http://localhost:$PORT/wp-admin)"
