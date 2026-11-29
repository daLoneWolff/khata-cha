#!/usr/bin/env bash
set -e

# Railway pre-deploy commands run in a separate container and volumes are not
# mounted there, so only database work belongs in this script. Laravel caches
# are created at runtime by the app container, not here.
php artisan migrate --force
