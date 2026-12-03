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
- **Activity log** — every user create/update/delete and every login is recorded (who, what, when, IP) in the `activity_logs` table. Admins can view it at `/activity-log` (paginated, newest first); normal users get a 403.
- **JSON API** — Sanctum token auth (see below). `GET /api/users` (search + pagination), `GET /api/users/{id}`, and admin-only `POST` / `PUT` / `DELETE /api/users/{id}`.
- **Dark mode** — class-based Tailwind dark mode. The toggle in the navigation (and on the Users pages) switches the `dark` class on `<html>` and saves the choice in `localStorage`; it also respects the OS preference on first visit.
- **Performance** — list/stats/charts cached for 60 seconds and flushed on create/update/delete (measured ~0.58s uncached → ~0.06s cached).

## API

Token auth with Laravel Sanctum. Get a token, then send it as a `Bearer` token:

```bash
# 1. Log in and get a token (demo admin: admin@example.com / password)
curl -X POST http://localhost:8000/api/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"admin@example.com","password":"password"}'
# → {"token":"1|...","token_type":"Bearer","user":{...}}

# 2. List users (search + pagination: ?search=...&per_page=10)
curl http://localhost:8000/api/users?search=Day \
  -H 'Authorization: Bearer 1|...'

# 3. Create / update / delete (admins only — normal users get 403)
curl -X POST http://localhost:8000/api/users \
  -H 'Authorization: Bearer 1|...' -H 'Content-Type: application/json' \
  -d '{"name":"New User","email":"new@example.com","password":"password123","role":"user","status":"active"}'

curl -X PUT http://localhost:8000/api/users/2 \
  -H 'Authorization: Bearer 1|...' -H 'Content-Type: application/json' \
  -d '{"name":"Renamed"}'

curl -X DELETE http://localhost:8000/api/users/2 \
  -H 'Authorization: Bearer 1|...'

# 4. Revoke the token when done
curl -X POST http://localhost:8000/api/logout \
  -H 'Authorization: Bearer 1|...'
```

All endpoints return JSON. Unauthenticated requests get `401`; non-admin write attempts get `403`.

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
- **Enhancements** — activity log, Sanctum JSON API, class-based dark mode (38 tests passing).

## License

MIT.
