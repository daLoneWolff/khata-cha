#!/usr/bin/env bash
set -e

# Runs during the Railway build step, so generated assets and the public
# storage symlink are baked into the image.
npm ci
npm run build
php artisan storage:link --force
