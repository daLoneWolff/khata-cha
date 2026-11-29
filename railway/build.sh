#!/usr/bin/env bash
set -e

# Runs during the Railway build step, so generated assets and the public
# storage symlink are baked into the image.
# Railpack already installs Node packages; running npm ci here removes
# node_modules and races with Railpack's cache/prune steps (EBUSY).
npm run build
php artisan storage:link --force
