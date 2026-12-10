#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
: "${1:?Indicați tagul}"
: "${HEALTH_URL:?Indicați adresa HTTPS health}"
git fetch --tags origin
git checkout --detach "$1"
composer install --no-dev --optimize-autoloader --no-interaction
php bin/migrate.php
chmod -R u+rwX,g+rwX,o-rwx var
sudo systemctl reload php8.4-fpm
curl --fail --silent --show-error "$HEALTH_URL"
