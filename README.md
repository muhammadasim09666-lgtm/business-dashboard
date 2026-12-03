# Business Dashboard

A Laravel full-stack admin dashboard for managing users — built from scratch in 30 days, one hour a day, as a portfolio project. Users CRUD, live search and pagination, stat cards and charts, login with admin/user roles, CSV import, real Excel export, and an offline "Ask your data" box.

**Repository:** https://github.com/muhammadasim09666-lgtm/business-dashboard

## Screenshots

Real captures of the running app (login, users list, add-user form):

![Login](https://muse.ai/files/1380135265193332/2448498425684134/iax3jfocr5pyjpietz4cm0w7/login.png)

![Users list](https://muse.ai/files/1380135265193332/1165162363091277/04ndcgd1lz3tkzoa1bhyocf1/users.png)

![Add user](https://muse.ai/files/1380135265193332/1138779849023520/7a4qrkn9ew7dp68wtj96jc6p/create.png)

> Note: these screenshots were taken in a sandboxed headless browser where the Chart.js and Vue CDNs were unreachable, so the two chart panels render blank and the Vue search hints show as literal text in the captures. On a normal connection the charts render from the live database and the hints work — the chart and Vue code paths were verified live by HTTP and by the data they receive.

**Demo video (17 seconds):** [business-dashboard-demo.mp4](https://muse.ai/files/1380135265193332/1880734083107016/dgglb1m28e7hwvru2ax85vbm/business-dashboard-demo.mp4) — login → users list → search → Ask your data → add-user form. (Screenshot/video links are hosted preview links.)

## Features

- **Users CRUD** — create, read, update, delete users with validation (unique email, password min. 8 characters, role `admin`/`user`, status `active`/`inactive`).
- **Search + pagination** — search by name or email, 5 users per page, query string preserved across pages.
- **Stat cards + charts** — live counts from the database and two Chart.js charts (users per month, users by role). Verified live data: **12 users, 11 active, 3 admins**.
- **Auth + roles** — Laravel Breeze login/register. Guests are redirected to `/login`. Only admins can add, edit, delete, import or export; normal users are view-only and get a 403 on those routes.
- **CSV import** — upload a `.csv`, each row is validated, bad rows are listed with row numbers and skipped, good rows are imported.
- **Excel export** — downloads a real `.xlsx` (maatwebsite/excel) with the same columns as the table: Name, Email, Role, Status, Created.
- **"Ask your data"** — ask questions like "How many admins are there?" or "How many new users this month?" and get answers computed from the live database. Runs in offline demo mode with no API key; adding a `GEMINI_API_KEY` to `.env` enables the real Gemini path.
- **Performance** — list/stats/charts cached for 60 seconds and flushed on create/update/delete (measured ~0.58s uncached → ~0.06s cached).

## Tech stack

- Laravel 13 (PHP 8.3), Blade, Laravel Breeze (Blade + Alpine.js)
- Tailwind CSS 3, Chart.js 4, Vue 3 (CDN, live search hints + password-strength meter)
- maatwebsite/excel 4 for `.xlsx` export
- SQLite database, database-backed sessions/cache/queue

## Run it locally

```bash
composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000 and log in as the demo admin:

- **Email:** admin@example.com
- **Password:** password

(Change the demo password after first login. The seeded demo data is 12 users: 11 seeded users + the demo admin.)

## Deploy

The repo is deploy-ready for Render (free tier): `Dockerfile`, `render.yaml` and `docker-entrypoint.sh` are included. The entrypoint runs migrations on boot and seeds the demo admin if the users table is empty. Note: Render asks for a card on file even for its free tier, so deployment was left un-deployed — see `render.yaml` for the service definition.

## Project history

Built in 3 weeks, 1 hour/day, $0 budget:

- **Week 1** — Laravel from zero: users table, factory + seeding, full CRUD, search + pagination.
- **Week 2** — Tailwind polish, responsive table, stat cards + charts, Vue hints, toast, caching.
- **Week 3** — Breeze auth, admin/user roles, CSV import, Excel export, "Ask your data".
- **Week 4** — Portfolio: this README, screenshots, demo video, GitHub.

## License

MIT.
