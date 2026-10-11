# Khata-cha — Payment Management System

A lightweight web-based shop management app for small kirana shops in Nepal:
products & stock, sales, purchases, customer dues, supplier dues, payments,
expenses, simple reports, and in-app notifications. No accounting knowledge
required. See `PRD.md` for the full product spec.

**Stack:** Laravel 13 · Livewire 4 · Alpine.js (via Livewire) · Tailwind CSS 4 ·
Vite · SQLite by default (PostgreSQL-ready, see `DATABASE.md`).

> Current state: demo UI with in-code demo data. No login required — all
> routes are open. Backend persistence (models/migrations for shop data)
> is still to come.

---

## 1. Prerequisites

| Tool | Version | Check with |
|---|---|---|
| PHP (+ `sqlite3` extension for the default DB) | ^8.3 | `php -v` |
| Composer | 2.x | `composer -V` |
| Node.js | 20 LTS or newer | `node --version` |

- **PostgreSQL** (optional): only if you switch `DB_CONNECTION` to `pgsql`.
- Ports **8000** (app) and **5173** (Vite dev server) should be free.

## 2. Fresh install (new device)

From the project root (`khata-cha/`):

```bash
# 1. PHP dependencies
composer install

# 2. Environment file + app key
copy .env.example .env          # Windows
# cp .env.example .env          # macOS / Linux
php artisan key:generate

# 3. Database (SQLite needs no server)
php artisan migrate

# 4. JS dependencies + production assets
npm install
npm run build

# 5. Serve
php artisan serve
```

Open **http://127.0.0.1:8000/dashboard** ( `/` redirects there).

Shortcut — steps 1–4 in one command:

```bash
composer setup
php artisan serve
```

### Daily development (instead of steps 4–5)

```bash
npm run dev          # terminal 1 — Vite with hot reload
php artisan serve    # terminal 2 — Laravel
```

With `npm run dev` running, CSS/JS updates appear on save (hard-refresh
once with Ctrl+Shift+R if styles look stale).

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
| `.env` | `APP_NAME=Khata-cha`, `APP_URL=http://localhost:8000` |
| `.env` DB (default) | `DB_CONNECTION=sqlite` — no server needed |
| `.env` DB (optional) | `DB_CONNECTION=pgsql` + `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD` |
| `public/images/logo.png` | Sidebar logo (square PNG, 128px+; 256px ideal) |

Default currency/timezone are `NPR` / `Asia/Kathmandu` (see `PRD.md` §7).

## 5. Troubleshooting

| Symptom | Fix |
|---|---|
| Page has no styling | `npm run build` (or keep `npm run dev` running), then hard-refresh |
| `Vite manifest not found` | Same as above — `public/build` isn't generated yet |
| `Unresolved import './bootstrap'` | Already fixed — don't re-add that import to `resources/js/app.js` |
| Port 8000 busy | `php artisan serve --port=8001` (and match `APP_URL`) |
| Route/view errors after pulling changes | `php artisan view:clear` and `php artisan route:clear` |
| Sidebar/header buttons dead | Hard-refresh; interactivity is Livewire-driven (`@livewireScripts`) |
| `php` / `composer` not found | Install PHP 8.3 + Composer, restart the terminal |

## 6. Useful commands

```bash
php artisan route:list              # all routes
php artisan view:clear              # clear compiled Blade views
php artisan test                    # test suite
cmd /c npm run build                # rebuild production CSS/JS (Windows)
```

## 7. Docs (read in this order)

1. `PRD.md` — what the product is (source of truth)
2. `BUSINESS-RULES.md` — exact business behavior
3. `DATABASE.md` / `DEVELOPMENT-PLAN.md` — schema (note: `DATABASE.md` doubles as the dev plan in this repo)
4. `UI-SCREENS.md` + `Ui prompt.md` — screens and design system
5. `ARCHITECTURE.md` — Laravel/Livewire structure
6. `AGENTS.md` / `Agents1.md` — contributor guardrails

## License

MIT — see [LICENSE](https://opensource.org/licenses/MIT).
