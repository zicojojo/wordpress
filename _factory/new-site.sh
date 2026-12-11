#!/usr/bin/env bash
set -euo pipefail
site=$1; url=$2; port=$3
root="$HOME/Documents/Projects/wordpress"
dir="$root/$site"
[ -e "$dir" ] && { echo "$dir exists"; exit 1; }
cp -r "$root/_factory/template" "$dir"; cd "$dir"
mkdir -p data out
python3 "$root/_factory/extract/tokens.py" "$url" > storefront/assets/css/tokens.css
python3 "$root/_factory/extract/pages.py" "$url" > PARITY.md
python3 "$root/_factory/extract/detect.py" "$url" --run
sed -i "s/__SITE__/$site/g; s#__URL__#$url#g; s/__PORT__/$port/g" \
  AGENTS.md site.config.json docker-compose.yml
docker compose up -d
until curl -s -o /dev/null "http://localhost:$port"; do sleep 2; done
docker compose run --rm cli core install --url="http://localhost:$port" \
  --title="$site" --admin_user=admin --admin_password=admin \
  --admin_email=admin@example.com --skip-email
docker compose run --rm cli plugin install woocommerce --activate
echo "ready: $dir  http://localhost:$port  admin/admin"
