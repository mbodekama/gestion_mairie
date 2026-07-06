#!/usr/bin/env bash
set -e

cd /var/www

# --- Dépendances -----------------------------------------------------------
# Le code est monté depuis l'hôte (bind-mount ./:/var/www). Sur un hôte
# fraîchement cloné (typiquement la PROD), vendor/ n'existe pas : il faut donc
# l'installer au démarrage. En DEV, vendor/ est déjà présent sur l'hôte, cette
# étape est ignorée et le live-edit reste immédiat.
if [ ! -f vendor/autoload.php ]; then
    if [ "${APP_ROLE}" = "worker" ]; then
        # Un seul conteneur installe les dépendances : le worker attend que
        # l'app ait terminé pour éviter une écriture concurrente dans vendor/.
        echo "[entrypoint] worker : attente de vendor/autoload.php…"
        while [ ! -f vendor/autoload.php ]; do sleep 2; done
    else
        echo "[entrypoint] vendor/ absent — composer install…"
        composer install --no-interaction --optimize-autoloader ${COMPOSER_FLAGS:-}
    fi
fi

# --- Squelette storage / cache --------------------------------------------
# Recréé au cas où l'hôte cloné ne porte pas ces dossiers (ignorés par git).
mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# --- Droits ----------------------------------------------------------------
chown -R www-data:www-data storage bootstrap/cache vendor 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

exec "$@"
