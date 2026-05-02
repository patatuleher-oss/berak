# OTPVerify — SMS Verification Platform

A complete cPanel-friendly OTP / SMS-verification platform built in **plain PHP** (no framework), with MySQL.
Single front controller (`index.php`) routes everything; static assets bypass the router via `.htaccess`.

## Features

### Public landing page
- Hero with animated "live SMS" mockup
- Live AJAX inventory & pricing (3-row preview + global "View all")
- Why-Us, Testimonials, FAQ, CTA, footer (4 columns, all editable in admin)
- Optional site-wide popup (image + link + dismiss-N-days)

### Member area
- Sidebar navigation (mockup-style)
- Dashboard with KPIs and recent orders
- Top-up flow via Rampex (Stripe / PayPal / Coinbase / Crypto.com / Robinhood)
  - 30-min expiry, 5-min cancel cooldown, max 2 active deposits
- "New Order" wizard: search service → pick country → pick provider (sorted by cheapest)
  - Result list grouped by service (max one row per provider, not per country)
  - AJAX numeric pagination (1, 2, ... 99, 100); pagination disappears when ≤20 results
  - Pinned/favourite services
- Order detail with live SMS polling, copy-OTP, countdown, sound notification, cancel-after-5-minutes
- All-prices page with realtime search + AJAX pagination
- Affiliate / Referral system
- Help-desk tickets to admin
- Profile (change PIN, set custom user webhook)

### Auth
- Register: name, email (no dot in local part — `ad.aw@gmail.com` rejected client + server side), 6-12 digit PIN
- Login by email + PIN; balance 0 → forced redirect to deposit
- Forgot PIN via SMTP (configurable in admin)
- Brute-force / rate-limit protection, CSRF on every POST

### Core engine
- Universal **provider adapter** (`providers/Adapter.php`) with 5 implementations:
  `otpcepat`, `ditznesia`, `otpku`, `herosms`, `fivesim`
- Inventory engine: per-provider tables + unified `inventory_cache_master`; cron-driven (timeout 300s/provider)
- Order engine: max 5 active per user, debit on SMS received only, 20-min timeout
  - **Waiting / menunggu / time out / timeout** SMS texts are NEVER treated as OTP
- User outgoing webhook on SMS delivery
- IDR → USD via configurable divisor (default 17000) + admin markup %
- Soft errors to user (e.g. "OTPCepat failed to process") + full raw error logged for admin
- Audit log + webhook log + per-provider health scoring
- In-Memory caching (Redis or filesystem fallback)

### Admin area
- Dashboard with charts (Chart.js)
- Member monitor (search, view, add balance, suspend, impersonate, promote/demote)
- Provider monitor: enable/disable, edit API key, manual sync per provider, check balance, set IDR rate, set markup
- Logs: audit log + webhook log
- SEO: name, tagline, meta description/keywords, OG image, Twitter handle, Google Indexing API service-account
- Pricing markup, IDR→USD rate
- Telegram alert configuration (bot token, chat ID, per-event toggle, per-event custom message)
- SMTP settings
- Footer (4 columns), Site popup
- Mini-CMS blog: CRUD, HTML editor with live preview iframe, per-post SEO, sitemap auto-includes posts, "export all post links" button
- Support tickets

### SEO
- JSON-LD schema (WebSite, FAQPage, BlogPosting, CollectionPage)
- Dynamic title / meta description / canonical / robots
- Open Graph + Twitter cards
- `sitemap.xml` (dynamic, includes blog posts)
- `robots.txt` with sitemap link
- `Permissions-Policy`, `Referrer-Policy`, `X-Content-Type-Options`, `X-Frame-Options` (`.htaccess` + runtime)
- Clean URLs (`/blog/<slug>.html`, `/member/order/<id>`)
- Faceted navigation: `noindex` for member/admin/auth pages

### Security hardening
- Strict CSRF tokens on every POST
- Per-IP rate-limit middleware (login, register, deposit, public API)
- Bcrypt-hashed PIN with HMAC pepper
- Httponly + SameSite secure session cookies
- Audit log on every privileged action
- Input/Output escaping helpers (`e()`)
- Webhook HMAC-SHA256 signature verification

## Project layout

```
/index.php          Front controller
/install.php        Installer (token-protected)
/.htaccess          Routing + security headers
/config.example.php Copy to config.php and edit
/lib/               Bootstrap + libraries
/providers/         Provider adapters (Adapter base + 5 implementations)
/routes/            One file per top-level route group
/views/             Templates (no framework, plain PHP)
/sql/schema.sql     MySQL schema
/storage/           Sessions, cache, error logs (writable)
```

## Install

1. Upload to cPanel public_html (or document root).
2. Copy `config.example.php` → `config.php`, fill DB credentials, change `install_token`, change `pepper`/`csrf_secret`.
3. Visit `/install.php?token=YOUR_TOKEN&action=migrate` to create tables.
4. Visit `/install.php?token=YOUR_TOKEN&action=seed` to seed defaults + providers.
5. Visit `/install.php?token=YOUR_TOKEN&action=createadmin` to create the first admin.
6. Set up cron jobs:

```
* * * * *   curl -s "https://yoursite.com/cron/orders?token=YOUR_TOKEN" >/dev/null
* * * * *   curl -s "https://yoursite.com/cron/deposits?token=YOUR_TOKEN" >/dev/null
0 */6 * * * curl -s "https://yoursite.com/cron/sync-inventory?provider=all&token=YOUR_TOKEN" >/dev/null
*/30 * * * * curl -s "https://yoursite.com/cron/balances?token=YOUR_TOKEN" >/dev/null
```

7. Configure Rampex webhook URL → `https://yoursite.com/webhook/rampex`.
8. Done.

## Requirements

- PHP 8.1+
- MySQL 5.7+ / 8.x
- `curl`, `mbstring`, `json`, `pdo_mysql` extensions
- (optional) `redis` extension; otherwise filesystem cache fallback is used
