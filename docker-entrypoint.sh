#!/bin/bash
set -e
cd /var/www/html

# SQLite database file (created on first boot; resets on redeploy on free tiers without a disk)
touch database/database.sqlite

# Run migrations (safe to re-run)
php artisan migrate --force || true

# Seed a demo admin + one test user only if the users table is empty
php artisan tinker --execute="if (\App\Models\User::count() === 0) { \App\Models\User::create(['name'=>'Demo Admin','email'=>'admin@example.com','password'=>bcrypt('password'),'role'=>'admin','status'=>'active']); \App\Models\User::create(['name'=>'Test User','email'=>'test@example.com','password'=>bcrypt('password'),'role'=>'user','status'=>'active']); echo 'seeded demo users'; }" || true

exec "$@"
