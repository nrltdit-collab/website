# Deployment — Namecheap shared hosting + Cloudflare

## Requirements

- Namecheap shared hosting (cPanel) with **PHP 8.4** selected
  (cPanel → *MultiPHP Manager* — the app needs PHP ≥ 8.4).
- A MySQL database + user (cPanel → *MySQL Databases*).
- Cloudflare in front of the domain (optional but recommended).

## 1. Build the release locally

```powershell
composer install --no-dev --optimize-autoloader
npm run build
node scripts/make-release.cjs
```

This produces `release/fundcms-deploy.tar.gz` containing the application,
`vendor/`, and the built front-end assets. Your local `.env` is **not**
included — the installer creates it on the server.

## 2. Upload and extract

1. cPanel → *File Manager* → upload `fundcms-deploy.tar.gz`.
2. Extract it into a folder **outside** `public_html`, e.g. `~/apps/fundcms`
   (or `~/public_html/fundcms` if you prefer — the folder just must not be
   the web root itself).
3. Point the domain's document root at the `public` folder of the app:
   cPanel → *Domains* → set *Document Root* to e.g. `/home/USER/apps/fundcms/public`.
4. Make sure `storage/` and `bootstrap/cache/` are writable (755 usually works).

## 3. Run the installer

Open `https://yourdomain.com/install` and fill in:

- the final **https** site URL,
- the cPanel database credentials,
- the dashboard administrator account (email + password, min 10 characters).

The wizard checks the server requirements, writes `.env` (with a generated
application key), runs the migrations, seeds the site content, creates the
admin user, and then **locks itself** — `/install` returns 404 afterwards.

## 4. Cloudflare

- SSL/TLS mode: **Full (strict)** (use a free Cloudflare Origin Certificate on
  the server) — *not* Flexible, or secure cookies will break.
- *Always Use HTTPS*: On.
- Do **not** enable "Cache Everything" page rules for HTML — the application
  has its own page cache and Cloudflare HTML caching will serve stale pages.
- Optional: Security → create a WAF rule to block `/install`.

## 5. Verify

- `https://yourdomain.com/up` returns 200.
- `https://yourdomain.com/login` — sign in with the admin account from step 3.
- `https://yourdomain.com/sitemap.xml` (generate with `php artisan sitemap:generate`
  if it is missing — cPanel *Terminal* or locally against the production DB).

## Security notes

- The installer refuses to run twice (it writes `storage/installed.lock` and
  also detects a configured `.env`).
- `.env` is outside the web root and Apache rules in `public/.htaccess` deny
  dotfiles as a second line of defense.
- All `/dashboard` routes require login; public forms are CSRF-protected,
  honeypot-filtered, and rate-limited.
- Security headers (HSTS in production, X-Frame-Options, nosniff,
  Referrer-Policy, Permissions-Policy) are applied by middleware.
