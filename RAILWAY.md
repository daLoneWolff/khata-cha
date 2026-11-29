# Railway deployment

This app is ready for Railway with **no Tesseract/OCR binary**. Purchase bills are read by Gemini Vision.

`railway.json` already sets:

- Build command: `railway/build.sh` — builds Vite assets and creates the public storage link. Railpack installs Node packages itself.
- Pre-deploy command: `railway/init-app.sh` — runs `php artisan migrate --force`.

Railway pre-deploy commands run in a separate container, so they must not create filesystem caches or write to volumes. Leave the start command unset; Railpack starts Laravel with PHP-FPM and Caddy.

Railpack reads the PHP version from `composer.json`. Keep the `php` requirement at `^8.4` — Laravel 13 and Symfony 8.2 need PHP 8.4.1 or newer, so a lower constraint makes `composer install` fail during the build.

## 1. Create the project

1. Create a Railway project from this GitHub repository.
2. Add a **PostgreSQL** service to the same project.
3. In the app service settings, generate a public domain under **Networking**.

Root directory should be the Laravel app root (`khata-cha/` when deploying from the `khata-cha` repository).

## 2. Volumes (important for uploads)

Railway's default filesystem is ephemeral. Add volumes to the app service:

| Mount path | Purpose |
|---|---|
| `/app/storage/app/private` | Private assistant bill images (Laravel `local` disk) |
| `/app/storage/app/public` | Product, customer, supplier, and user photos (Laravel `public` disk) |

If the app cannot write to a mounted volume, add:

```env
RAILWAY_RUN_UID=0
```

Volumes are mounted at runtime, not during build or pre-deploy. Do not run migrations or cache commands against volume paths in a pre-deploy step.

## 3. Variables

Set these in the app service's **Variables** tab. Never commit `.env`.

```env
APP_NAME="Account Management System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-railway-domain
APP_TIMEZONE=Asia/Kathmandu

DB_CONNECTION=pgsql
DB_URL=${{Postgres.DATABASE_URL}}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local

LOG_CHANNEL=stderr
LOG_STDERR_FORMATTER=\Monolog\Formatter\JsonFormatter

ASSISTANT_ENABLED=true
ASSISTANT_MAX_FILES=4
ASSISTANT_MAX_UPLOAD_KB=3072
GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.5-flash-lite
AI_TIMEOUT=60
```

**`APP_KEY` is required.** Without it, every page returns a 500 with `No application encryption key has been specified`. Generate a fresh key locally and paste the whole value (including the `base64:` prefix) into Railway Variables:

```bash
php artisan key:generate --show
```

Do not commit the generated key. Changing it later invalidates existing encrypted cookies and sessions.

Fill `GEMINI_API_KEY` with the real key from your Google AI Studio account. Leave it empty in `.env.example` and in GitHub.

## 4. Deploy

Push to `main`. Railway will:

1. Railpack installs Node packages, then `npm run build` compiles the Vite assets.
2. Create `public/storage` with `php artisan storage:link --force`.
3. Run `php artisan migrate --force`.
4. Start the app with the generated PHP-FPM/Caddy command.

After the first deploy, check:

- `/login` opens with styling.
- Register a real shop.
- `/assistant` shows the purchase-bill assistant.
- Uploading a small bill creates a **draft** only.
- **Review purchase draft** → **Confirm and save purchase** creates the real purchase.
- `/logs` is reachable while logged in.

## 5. Demo data

Do **not** seed demo data in production. `DemoSeeder` refuses to run when `APP_ENV=production`.

For a staging/demo Railway environment only:

```bash
railway run php artisan db:seed --class=DemoSeeder --force
```

Demo login: `demo@khata.local` / `KhataDemo2026!`.

## 6. Troubleshooting

| Symptom | Check |
|---|---|
| Mixed Content: CSS/JS blocked, assets requested over `http://` | Use `APP_URL=https://...` and keep `trustProxies(at: '*')` in `bootstrap/app.php` so forwarded HTTPS is trusted |
| 500: `No application encryption key has been specified` | Set `APP_KEY` in Railway Variables to a `base64:` key, then redeploy |
| `composer install` says packages require `php >=8.4.1` | Keep `composer.json` PHP requirement at `^8.4`; Railpack uses that value |
| `npm error EBUSY ... node_modules/.cache` | Don't run `npm ci` in `railway/build.sh`; Railpack already installs Node packages |
| `Please provide a valid cache path` | Keep `storage/framework/views/.gitignore` in git so the compiled-view directory exists |
| Vite manifest missing | Confirm build command ran `npm run build` |
| Photos 404 | Confirm `public/storage` symlink exists in the image |
| Bill images disappear after deploy | Volume must be mounted at `/app/storage/app/private` |
| Permission denied on volume | Add `RAILWAY_RUN_UID=0` |
| AI says key not configured | Set `GEMINI_API_KEY` in Railway Variables, then redeploy |
| Migration fails | Check `DB_URL` references `${{Postgres.DATABASE_URL}}` |
| No logs in Railway | Set `LOG_CHANNEL=stderr` |

Rotate the API keys that were pasted in chat if that conversation may be shared.
