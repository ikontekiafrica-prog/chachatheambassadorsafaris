# Chacha The Ambassador Safaris — Full-Stack PHP 8 + MySQL 8 Platform

Production implementation featuring **60 non-cannibalising SEO tour packages** across Zanzibar and Mainland Tanzania, direct MySQL + SMTP booking workflow, automatic server-side image optimization (`<= 250 KB`), and a session-protected `/admin` portal.

## Stack & Requirements
- **PHP 8.3+** with `pdo_mysql`, `gd`, `openssl`, `fileinfo`, `mbstring`, `exif`
- **MySQL 8.4+** (InnoDB, `utf8mb4_unicode_ci`)
- **Apache (`mod_rewrite`)** via `.htaccess` (or local `php -S 127.0.0.1:8080 router.php`)
- **Vanilla JS + Bootstrap 4 Grid + Editorial Design System** (`css/safari-luxury.css`)

## Project Structure
- `app/` — Protected core runtime (`Env.php`, `Database.php`, `Security.php`, `ImageOptimizer.php`, `Mailer.php`, `Repositories.php`, `View.php`, `bootstrap.php`)
- `api/` — Booking (`book.php`) and live header search (`search.php`) JSON/POST endpoints
- `admin/` — Session-authenticated portal (`login.php`, `index.php`, `inquiries.php`, `packages.php`, `package_edit.php`, `stories.php`, `story_edit.php`, `settings.php`, `logout.php`)
- `database/` — Schema (`schema.sql`), modular 60-package & 6-story catalog seeds (`data/`, `packages_catalog.php`, `stories_catalog.php`), idempotent CLI seeder (`seed.php`), and exported `seed.sql`
- `data/keyword-index.json` — Single-file SEO keyword cannibalisation audit ledger mapping all 60 packages to distinct primary keywords and search intents
- `img/safari/` & `img/uploads/` — Strictly optimized assets (`<= 250 KB`)
- Public Dynamic Views: `index.php`, `safaris.php`, `safari.php`, `stories.php`, `story.php`, `about.php`, `contact.php`, `privacy-policy.php`, `terms-and-conditions.php`, `sitemap.php`, `404.php`

## Setup & Deployment Steps
1. Copy `.env.example` to `.env` and fill your production `DB_*`, `SMTP_*`, `MAIL_TO`, `MAIL_ALT`, `APP_URL`, and `ADMIN_SEED_*` values (`.htaccess` denies HTTP access to `.env`, `app/`, `database/`, `data/`, and `picha/`).
2. Ensure PHP extensions `pdo_mysql` and `gd` are enabled.
3. Run the database installer & 60-package keyword auditor once from CLI:
   ```bash
   php database/seed.php
   ```
   *(Or manually import `database/schema.sql` then `database/seed.sql` into MySQL / phpMyAdmin.)*
4. Visit `/admin/login.php`, sign in with your configured `.env` seed credentials, and immediately change the admin password under **Logo & Password**.

## Image Size Policy (<= 250 KB)
Every existing file in `img/` (excluding the temporary raw `picha/` folder) and every uploaded logo, package cover, or story image in `/admin` passes through `ImageOptimizer` (`app/ImageOptimizer.php`), automatically resizing and compressing images (preserving transparent PNG channels for logos) until `filesize <= 250,000 bytes`.
