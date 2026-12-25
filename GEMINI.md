# GEMINI.md — Taekwondo Club Manager (Whitelabel)

Project context and conventions for AI coding assistants (Google Gemini / Antigravity).

## Overview
- **Stack:** Zero-dependency PHP 8.1+ front-controller (`portal/index.php`) with PDO SQLite (`portal/data/taekwondo.sqlite`). No Composer or Node build step required.
- **Entry & Routing:** All requests route through `portal/app/bootstrap.php` and `portal/app/routes.php`.
- **Database & Migrations:** `portal/app/db.php` (`db_migrate()` runs idempotent `CREATE TABLE IF NOT EXISTS` / `ALTER TABLE` migrations automatically on startup).

## Key Files
- `portal/app/bootstrap.php` — `.env` loader, session cookie setup, `e()` HTML escaping, `csrf_check()`, `asset()` (routes `private/uploads/` to `/uploads/`), and security headers.
- `portal/app/auth.php` — Role helpers (`user_is_admin()`, `user_is_sensei()`, `require_login()`, `require_sensei()`, `require_admin()`), `auth_login()` with SQLite-backed rate limiting.
- `portal/app/db.php` — SQLite schema, `db_migrate()`, `user_credentials()`, `kiosk_pin_hash()` / `kiosk_pin_verify()`, `role_requests_*`, `store_order_*`, `rate_limit_*`.
- `portal/app/syllabus.php` — Grade definitions, progression pathways, and `documents()` library.
- `portal/app/dolibarr.php` — Optional Dolibarr REST API + Stripe payment integration (`integrations/dolibarr/dolirecurring-1.0.6.zip`).
- `portal/app/views/` — PHP view templates (e.g. `_credentials_editor.php`, `store.php`, `kiosk.php`, `admin.php`, `admin_settings.php`).

## Conventions & Security Rules
- **Escaping & SQL:** Always escape output with `e()` and use PDO prepared statements with bound parameters.
- **CSRF:** Call `csrf_check()` on every state-changing `POST` route.
- **Private Uploads:** Store sensitive user files (credential PDFs/images, signatures, personal seals) in `portal/data/uploads/` (`private/uploads/...`), served only via the authenticated `/uploads/{filename}` route.
- **Kiosk PINs:** Always hash `kiosk_pin` with `kiosk_pin_hash()` and verify with `kiosk_pin_verify()` (`password_verify()`). Sensei/Admin kiosk unlock requires account password confirmation.
- **Admin Approvals:** Non-admin Senseis requesting `is_sensei` promotion must create a `role_requests` entry for Admin approval.

## Verification & Packaging
- **PHP Syntax Check:** `find portal -name "*.php" -print0 | xargs -0 -n1 php -l`
- **Local Dev Server:** `./run-local.sh`
- **Release Archive:** `./build-release.sh` (excludes `.env`, `portal/data/`, `backups/`, `audit/`, `security/`, and `dist/`).

*Originally built with Google Gemini / Antigravity.*
