# Account Management System — Payment Management

A web-based shop management app for small kirana shops in Nepal:
products & stock, sales, purchases, customer dues, supplier dues, payments,
returns with refunds, expenses, simple reports, logs, and in-app
notifications. No accounting knowledge required. See `PRD.md` for the full
product spec.

**Stack:** Laravel 13 · Livewire 4 · Alpine.js (via Livewire) · Tailwind CSS 4 ·
Vite · PostgreSQL · PHPUnit.

> Current state: fully database-driven. Registration creates a user, a shop,
> and seeded master data (units, payment methods, expense categories). All
> business routes require login. Money uses exact decimal arithmetic, stock
> mutations run inside locked database transactions, and completed
> transactions are immutable (adjustments happen through payments, returns,
> and refunds — never edits).

---

## 1. Prerequisites

| Tool | Version | Check with |
|---|---|---|
| PHP (+ `pdo_pgsql`, `bcmath` extensions) | ^8.3 | `php -v` |
| Composer | 2.x | `composer -V` |
| Node.js | 20 LTS or newer | `node --version` |
| PostgreSQL | 16+ (18 used in dev) | `psql --version` |

Ports **8000** (app) and **5173** (Vite dev server) should be free.

## 2. Fresh install (new device)

From the project root (`khata-cha/`):

```bash
# 1. PHP dependencies
composer install

# 2. Environment file + app key
copy .env.example .env          # Windows
# cp .env.example .env          # macOS / Linux
php artisan key:generate

# 3. Database (PostgreSQL must exist — see .env.example for defaults)
php artisan migrate

# 4. Public storage link (product/customer photos, avatars)
php artisan storage:link

# 5. JS dependencies + production assets
npm install
npm run build

# 6. Serve
php artisan serve
```

Open **http://127.0.0.1:8000/dashboard** ( `/` redirects there, `/login`
if you are logged out).

### Demo account (local development only)

Run the seeder after migrating to create a fully populated demo shop:

```bash
php artisan db:seed
```

| Field | Value |
|---|---|
| Email | `demo@khata.local` |
| Password | `KhataDemo2026!` |
| Shop | ABC Kirana Store |

It seeds products, customers, suppliers, purchases, sales, payments,
returns with refunds, expenses, and in-app notifications. It is safe to run
more than once, and it **refuses to run when `APP_ENV=production`** so fake
business data can never enter a live shop. Register at `/register` for a
real, empty shop.

Shortcut — steps 1–4 in one command:

```bash
composer setup
php artisan serve
```

### Daily development (instead of steps 5–6)

```bash
npm run dev          # terminal 1 — Vite with hot reload
php artisan serve    # terminal 2 — Laravel
```

With `npm run dev` running, CSS/JS updates appear on save (hard-refresh
once with Ctrl+Shift+R if styles look stale). Any new Tailwind class needs
a production `npm run build` before it appears in `public/build`.

## 3. Windows notes (PowerShell)

If `npm` is blocked with *"running scripts is disabled on this system"*:

```powershell
cmd /c npm install
cmd /c npm run build
```

(or once per machine: `Set-ExecutionPolicy -Scope CurrentUser RemoteSigned`).

PowerShell has no `&&` / `head` — run commands one at a time.

## 4. Configuration

| File | What to set |
|---|---|
| `.env` | `APP_NAME="Account Management System"`, `APP_URL=http://localhost:8000` |
| `.env` DB | `DB_CONNECTION=pgsql` + `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD` (see `.env.example`) |
| `.env` timezone | `APP_TIMEZONE=Asia/Kathmandu` |
| `public/images/logo.webp` | Sidebar/login logo (square WebP, 256px ideal — currently 474×474) |

Default currency/timezone are `NPR` / `Asia/Kathmandu` (see `PRD.md` §7).

## 5. Troubleshooting

| Symptom | Fix |
|---|---|
| Page has no styling | `npm run build` (or keep `npm run dev` running), then hard-refresh |
| `Vite manifest not found` | Same as above — `public/build` isn't generated yet |
| `Unresolved import './bootstrap'` | Already fixed — don't re-add that import to `resources/js/app.js` |
| Port 8000 busy | `php artisan serve --port=8001` (and match `APP_URL`) |
| Route/view errors after pulling changes | `php artisan view:clear` and `php artisan route:clear` |
| Sidebar/header buttons dead | Hard-refresh; interactivity is Livewire-driven (`@livewireScriptConfig` + Alpine bundle). If the browser console shows Alpine `x-for` errors, a Livewire morph likely touched an Alpine-template region — keep dynamic lists server-rendered (`@foreach`) |
| New Tailwind class has no effect | Rebuild: `cmd /c npm run build` (production CSS only includes classes seen at build time) |
| Uploaded photos 404 | `php artisan storage:link` (the `public/storage` symlink must exist) |
| `php` / `composer` not found | Install PHP 8.3 + Composer, restart the terminal |

## 6. Useful commands

```bash
php artisan route:list              # all routes
php artisan view:clear              # clear compiled Blade views
php artisan test                    # full test suite (SQLite in-memory)
php artisan db:seed                 # local demo account + sample data
php artisan notifications:sync      # regenerate alerts for all shops
cmd /c npm run build                # rebuild production CSS/JS (Windows)
```

## 7. Docs (read in this order)

1. `PRD.md` — what the product is (source of truth)
2. `BUSINESS-RULES.md` — exact business behavior (authoritative for logic)
3. `DATABASE.md` — schema (includes product decisions amending the original spec)
4. `UI-SCREENS.md` + `Ui prompt.md` — screens and design system
5. `ARCHITECTURE.md` — Laravel/Livewire structure
6. `AGENTS.md` / `Agents1.md` — contributor guardrails
7. `RAILWAY.md` — Railway variables, volumes, build/deploy commands

Product decisions that override the original text are stamped inline with
dates (e.g. returns in MVP 2026-10-07, customer/supplier photos 2026-10-13,
gross/net reporting 2026-10-13). When docs and code disagree, the dated
decision wins — then update the doc.

## License

MIT — see [LICENSE](https://opensource.org/licenses/MIT).
