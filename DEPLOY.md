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

This produces `release/fundcms-deploy.tar.gz`. The archive is laid out for
shared hosting: its contents are already a complete web root (front
`index.php` + `.htaccess` + assets) with the application in `laravel-app/`.
Your local `.env` is **not** included — the installer creates it on the server.

## 2. Upload and extract

1. cPanel → *File Manager* → go to `public_html` (or the folder your domain
   serves — an addon domain usually has its own folder like
   `public_html/yourdomain.com`).
2. Upload `fundcms-deploy.tar.gz` **there** and extract it. The folder should
   end up containing `index.php`, `.htaccess`, `build/`, `images/`,
   `laravel-app/`, and so on directly — not a single wrapper folder.
3. Make sure `laravel-app/storage/` and `laravel-app/bootstrap/cache/` are
   writable (755 usually works).

No Document Root changes are needed: whatever folder you extracted into is
the web root.

## 3. Run the installer

Open `https://yourdomain.com/install` and fill in:

- the final **https** site URL (include a subdirectory if you extracted into
  one, e.g. `https://yourdomain.com/fundcms`),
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

## 5. Verify

- `https://yourdomain.com/up` returns 200.
- `https://yourdomain.com/login` — sign in with the admin account from step 3.
- `https://yourdomain.com/sitemap.xml` (generate with `php artisan sitemap:generate`
  from cPanel *Terminal* inside `laravel-app/` if it is missing).

## Security notes

- The installer refuses to run twice (it writes `laravel-app/storage/installed.lock`
  and also detects a configured `.env`).
- `.env` lives in `laravel-app/`, outside the web root, and `.htaccess` denies
  dotfiles as a second line of defense.
- All `/dashboard` routes require login; public forms are CSRF-protected,
  honeypot-filtered, and rate-limited.
- Security headers (HSTS in production, X-Frame-Options, nosniff,
  Referrer-Policy, Permissions-Policy) are applied by middleware.
- Dashboard uploads are stored under `public/storage/` in the web root — no
  `php artisan storage:link` step is needed.

## Troubleshooting

**"Not Found — The requested URL was not found on this server." on /install**
That is Apache's 404, meaning the request never reached the application. The
archive contents are not where the domain is looking. In File Manager, the
folder the domain serves must directly contain `index.php` and `laravel-app/`.
Re-extract the archive there (or move the extracted files up one level).

**Cannot log in to /login (password rejected)**

1. In File Manager create an **empty file** named `reset-admin` inside
   `laravel-app/storage/`.
2. Open `https://yourdomain.com/install` — it now shows a *Reset admin
   password* form instead of 404.
3. Enter the dashboard email and a new password. The recovery file is removed
   automatically (and the mode expires by itself after 24 hours).

**Where are the logs?**
`laravel-app/storage/logs/laravel.log` is created only when something is
actually logged — on a healthy site it may not exist at all. The *Forgot
password* flow emails through the `log` mailer, so its reset link (if you use
that flow) lands in that file once it exists.

## Cloudflare Turnstile (optional form captcha)

Set `TURNSTILE_SITE_KEY` and `TURNSTILE_SECRET_KEY` in `laravel-app/.env` to
enable the captcha on the public forms. When both are empty the forms work
without it.

- Create the widget at dash.cloudflare.com → Turnstile for the **exact
  domain** the site serves (e.g. `mrfundtest.com`, plus `www.` if used) — a
  widget made for another domain will never issue a token.
- Copy the **site key and secret from the same widget**.
- The error shown on the form names the failure (missing token vs Cloudflare
  rejection code), and `laravel-app/storage/logs/laravel.log` records the
  full reason after each attempt.
- Changing the keys invalidates cached pages automatically (the cache key
  includes the captcha state).
