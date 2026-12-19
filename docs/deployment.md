# Deployment

How to run NoopTools on our own VPS at `https://nooptools.com`, ship new releases without downtime, and check that search engines and social sites see the site correctly.

The commands assume **Ubuntu 24.04 LTS** with Nginx, PHP-FPM 8.4 and MySQL 8. Replace `nooptools.com` and the paths if yours differ.

## Contents

1. [Server overview](#server-overview)
2. [One-time server setup](#one-time-server-setup)
3. [Production `.env`](#production-env)
4. [Nginx and HTTPS](#nginx-and-https)
5. [Deploying a release](#deploying-a-release)
6. [Rollback](#rollback)
7. [Queue worker and scheduler](#queue-worker-and-scheduler)
8. [Backups and maintenance](#backups-and-maintenance)
9. [Favicon, icons and social image](#favicon-icons-and-social-image)
10. [What the SEO setup provides](#what-the-seo-setup-provides)
11. [Post-deploy checklist](#post-deploy-checklist)
12. [Troubleshooting](#troubleshooting)

## Server overview

| Component | Choice |
| --- | --- |
| OS | Ubuntu 24.04 LTS, at least 1 vCPU / 2 GB RAM (the build runs `npm`) |
| Web server | Nginx → PHP-FPM 8.4 over a Unix socket |
| PHP extensions | `fpm cli mysql mbstring xml curl zip bcmath intl gd opcache redis` |
| Database | MySQL 8 on the same server (SQLite is for local only) |
| Node.js | 22, only to build assets during deploy |
| TLS | Let's Encrypt via Certbot, auto-renewing |
| Deploy user | `deploy`; owns the app, runs Composer, npm and Artisan |

Directory layout (each release is a full copy; `current` is a symlink that is switched atomically):

```
/var/www/nooptools/
├── current -> releases/20261216093000   # Nginx serves current/public
├── releases/
│   ├── 20261215180000/
│   └── 20261216093000/
├── shared/
│   ├── .env                              # linked into every release
│   └── storage/{app,logs}                # uploads and logs survive deploys
├── repo/                                 # bare git mirror, speeds up clones
└── deploy.sh
```

`storage/framework` (compiled views, cache files) is **not** shared: each release builds its own, so stale compiled views from an old release can never break a new one.

## One-time server setup

Run as `root` (or with `sudo`).

### 1. Base packages, firewall and deploy user

```bash
apt update && apt upgrade -y
apt install -y nginx git unzip curl ufw software-properties-common mysql-server certbot python3-certbot-nginx

ufw allow OpenSSH && ufw allow 'Nginx Full' && ufw --force enable

adduser --disabled-password --gecos "" deploy
usermod -aG www-data deploy
mkdir -p /home/deploy/.ssh && cp ~/.ssh/authorized_keys /home/deploy/.ssh/
chown -R deploy:deploy /home/deploy/.ssh && chmod 700 /home/deploy/.ssh
```

Disable password and root SSH logins in `/etc/ssh/sshd_config` (`PasswordAuthentication no`, `PermitRootLogin prohibit-password`), then `systemctl reload ssh`.

### 2. PHP 8.4 and Composer

Ubuntu 24.04 ships PHP 8.3, so add the `ondrej/php` PPA:

```bash
add-apt-repository -y ppa:ondrej/php && apt update
apt install -y php8.4-fpm php8.4-cli php8.4-mysql php8.4-mbstring php8.4-xml php8.4-curl \
    php8.4-zip php8.4-bcmath php8.4-intl php8.4-gd php8.4-opcache php8.4-redis

curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
```

Run PHP-FPM as `deploy` so the app can write to `storage/` without permission fights. In `/etc/php/8.4/fpm/pool.d/www.conf`:

```ini
user = deploy
group = www-data
listen.owner = www-data
listen.group = www-data
```

Production PHP settings, in `/etc/php/8.4/fpm/conf.d/99-nooptools.ini`:

```ini
memory_limit = 256M
upload_max_filesize = 20M
post_max_size = 21M
expose_php = Off

opcache.enable = 1
opcache.memory_consumption = 192
opcache.max_accelerated_files = 20000
opcache.validate_timestamps = 0   ; code only changes on deploy, and deploy.sh reloads FPM
```

```bash
systemctl restart php8.4-fpm
```

### 3. Node.js 22

```bash
curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
apt install -y nodejs
```

### 4. MySQL database

```bash
mysql_secure_installation
mysql -e "CREATE DATABASE nooptools CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
          CREATE USER 'nooptools'@'localhost' IDENTIFIED BY 'CHANGE-ME-LONG-RANDOM';
          GRANT ALL ON nooptools.* TO 'nooptools'@'localhost'; FLUSH PRIVILEGES;"
```

### 5. App directories and code access

```bash
mkdir -p /var/www/nooptools/{releases,shared/storage/app/public,shared/storage/logs}
chown -R deploy:www-data /var/www/nooptools
```

The deploy script pulls from Git. As `deploy`, create an SSH key and add it to the repository as a **read-only deploy key**:

```bash
sudo -u deploy ssh-keygen -t ed25519 -N "" -f /home/deploy/.ssh/id_ed25519
cat /home/deploy/.ssh/id_ed25519.pub   # add to GitHub/GitLab → Deploy keys
sudo -u deploy git clone --mirror git@github.com:OWNER/nooptools.git /var/www/nooptools/repo
```

> The project folder is not a Git repository yet. Run `git init`, push it to a private remote, and then set up the mirror above.

## Production `.env`

Create `/var/www/nooptools/shared/.env` (owner `deploy`, mode `640`) from `.env.example`, then change these values:

```dotenv
APP_NAME=NoopTools
APP_ENV=production
APP_DEBUG=false
APP_KEY=                      # php artisan key:generate --show  (generate once, never change)
APP_URL=https://nooptools.com

LOG_CHANNEL=daily
LOG_LEVEL=warning
LOG_DAILY_DAYS=14

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nooptools
DB_USERNAME=nooptools
DB_PASSWORD=CHANGE-ME-LONG-RANDOM

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp              # or resend / ses / postmark
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="hello@nooptools.com"
```

Why these matter:

- **`APP_ENV=production`**: `/robots.txt` only allows crawling and lists the sitemap in production. Any other value blocks every crawler.
- **`APP_URL`**: used for absolute URLs outside a request (mail, CLI). Canonical host, `https`, no trailing slash.
- **`APP_KEY`**: encrypts sessions and cookies. Changing it logs everyone out.
- The config is cached on deploy. After editing `.env`, run a deploy or `cd /var/www/nooptools/current && php artisan config:cache && sudo systemctl reload php8.4-fpm`.

Generate the key once and paste it into `APP_KEY`:

```bash
php -r 'echo "base64:".base64_encode(random_bytes(32)), PHP_EOL;'
```

## Nginx and HTTPS

### 1. Get the certificate

Point the `A`/`AAAA` records for `nooptools.com` and `www.nooptools.com` to the server, then:

```bash
certbot certonly --nginx -d nooptools.com -d www.nooptools.com --agree-tos -m hello@nooptools.com --no-eff-email
```

Certbot installs a systemd timer that renews automatically; `certbot renew --dry-run` checks it.

### 2. Site config

`/etc/nginx/sites-available/nooptools.com`:

```nginx
# http → https, www → apex
server {
    listen 80;
    listen [::]:80;
    server_name nooptools.com www.nooptools.com;
    return 301 https://nooptools.com$request_uri;
}

server {
    listen 443 ssl;
    listen [::]:443 ssl;
    http2 on;
    server_name www.nooptools.com;

    ssl_certificate     /etc/letsencrypt/live/nooptools.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/nooptools.com/privkey.pem;

    return 301 https://nooptools.com$request_uri;
}

server {
    listen 443 ssl;
    listen [::]:443 ssl;
    http2 on;
    server_name nooptools.com;

    root /var/www/nooptools/current/public;
    index index.php;
    charset utf-8;
    client_max_body_size 21M;

    ssl_certificate     /etc/letsencrypt/live/nooptools.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/nooptools.com/privkey.pem;
    include /etc/letsencrypt/options-ssl-nginx.conf;

    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    gzip on;
    gzip_vary on;
    gzip_types text/plain text/css application/javascript application/json application/xml
               application/manifest+json image/svg+xml;

    # robots.txt and the sitemaps are served by Laravel, so they must fall through to index.php.
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Fingerprinted Vite assets never change.
    location /build/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    # Icons and the social image keep fixed names.
    location ~* ^/(favicon\.(ico|svg)|apple-touch-icon\.png|icon-[\w-]+\.png|og-image\.png|site\.webmanifest)$ {
        expires 7d;
        add_header Cache-Control "public";
        access_log off;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT   $realpath_root;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known) {
        deny all;
    }

    error_page 404 /index.php;
}
```

`$realpath_root` resolves the `current` symlink, so PHP-FPM and OPcache always see the real release path. That is what makes the symlink switch atomic.

```bash
ln -s /etc/nginx/sites-available/nooptools.com /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx
```

Let `deploy` reload PHP-FPM without a password. `deploy.sh` runs non-interactively over SSH, so without this rule the deploy stops at *Switching traffic* with `sudo: a password is required`. Install the rule with `visudo`, which refuses a file with a syntax error:

```bash
echo 'deploy ALL=(root) NOPASSWD: /usr/bin/systemctl reload php8.4-fpm' > /tmp/deploy.sudoers
visudo -cf /tmp/deploy.sudoers
install -m 0440 -o root -g root /tmp/deploy.sudoers /etc/sudoers.d/deploy
rm /tmp/deploy.sudoers
```

Check it as `deploy`. It must print the command, not ask for a password:

```bash
sudo -u deploy sudo -n -l /usr/bin/systemctl reload php8.4-fpm
```

If it still asks for a password:

- `command -v systemctl` must print `/usr/bin/systemctl`, and the PHP-FPM service must be named `php8.4-fpm` (`systemctl list-units 'php*-fpm*'`). The rule only allows that exact command.
- `/etc/sudoers` must still contain `@includedir /etc/sudoers.d` (or `#includedir`), and the file name must not contain a `.` or end in `~`, or sudo ignores it.

## Deploying a release

Save this as `/var/www/nooptools/deploy.sh` (owner `deploy`, `chmod +x`). It builds the new release next to the live one and only switches traffic once everything succeeded, so a failed build never takes the site down.

```bash
#!/usr/bin/env bash
set -euo pipefail

APP=/var/www/nooptools
REF=${1:-main}                 # branch, tag or commit SHA
KEEP=5
RELEASE=$APP/releases/$(date +%Y%m%d%H%M%S)

if ! [[ "$REF" =~ ^[A-Za-z0-9._/-]+$ ]]; then
    echo "Invalid ref: $REF" >&2
    exit 1
fi

# Fail before building if the passwordless PHP-FPM reload is not set up (see /etc/sudoers.d/deploy).
if ! sudo -n -l /usr/bin/systemctl reload php8.4-fpm >/dev/null 2>&1; then
    echo "deploy cannot run 'sudo systemctl reload php8.4-fpm' without a password. Add /etc/sudoers.d/deploy." >&2
    exit 1
fi

echo "→ Fetching $REF"
git -C "$APP/repo" remote update --prune
COMMIT=$(git -C "$APP/repo" rev-parse --verify "$REF^{commit}")
mkdir -p "$RELEASE"
git -C "$APP/repo" archive "$COMMIT" | tar -x -C "$RELEASE"
echo "$COMMIT" > "$RELEASE/REVISION"

echo "→ Linking shared files"
ln -s "$APP/shared/.env" "$RELEASE/.env"
rm -rf "$RELEASE/storage/app" "$RELEASE/storage/logs"
ln -s "$APP/shared/storage/app"  "$RELEASE/storage/app"
ln -s "$APP/shared/storage/logs" "$RELEASE/storage/logs"
mkdir -p "$RELEASE"/storage/framework/{cache/data,sessions,views}
# PHP-FPM must be able to write compiled views and caches, whichever user it runs as.
chgrp -R www-data "$RELEASE/storage/framework" "$RELEASE/bootstrap/cache"
chmod -R ug+rwX "$RELEASE/storage/framework" "$RELEASE/bootstrap/cache"

cd "$RELEASE"

echo "→ Installing dependencies and building assets"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress
npm ci --no-audit --no-fund
npm run build
rm -rf node_modules

echo "→ Caching and migrating"
php artisan optimize
php artisan migrate --force

echo "→ Switching traffic"
ln -sfn "$RELEASE" "$APP/current.tmp"
mv -Tf "$APP/current.tmp" "$APP/current"
sudo -n /usr/bin/systemctl reload php8.4-fpm
php artisan queue:restart || true

echo "→ Cleaning old releases"
ls -1dt "$APP"/releases/* | tail -n +$((KEEP + 1)) | xargs -r rm -rf

echo "✓ Deployed ${COMMIT:0:7} as $(basename "$RELEASE")"
curl -fsS -o /dev/null -w "Health check: %{http_code}\n" https://nooptools.com/up
```

Deploy from your machine:

```bash
git push origin main
ssh deploy@nooptools.com /var/www/nooptools/deploy.sh
```

Notes:

- **Migrations run before the switch,** while the old release is still live. Keep them backward compatible: add columns in one release and drop old ones in a later one.
- **`.npmrc` sets `ignore-scripts=true`.** The Linux native build binaries (`@rollup/rollup-linux-x64-gnu`, `lightningcss-linux-x64-gnu`, `@tailwindcss/oxide-linux-x64-gnu`) are optional dependencies, so the build works on x64 servers. On an ARM VPS, install the matching `-linux-arm64-gnu` packages.
- **Caching:** `php artisan optimize` caches config, routes, views and events. The tool and category routes come from `config/tools.php`, so a new tool goes live only with a new release.
- **`env()` after caching:** `env()` returns `null` outside config files. Read settings through `config()`.
- **Two deploys at once:** don't run them; the script has no lock.

### Automatic deploys from GitHub Actions

`.github/workflows/deploy.yml` deploys every push to `main` once the `tests` workflow has passed on it. It deploys exactly the commit that was tested (by SHA), not whatever `main` points to by then. It can also be started by hand (**Actions → deploy → Run workflow**) with any branch, tag or SHA, which is also a quick way to roll back to an older commit.

What it does:

1. Waits for `tests` to succeed on a push to `main`. Pull requests and failed runs never deploy.
2. Runs one deploy at a time (`concurrency: deploy-production`). A newer push waits; it never cancels a deploy halfway.
3. SSHes to the server and runs `deploy.sh <commit-sha>`.
4. Smoke-tests the live site: `/up` must return 200, `/robots.txt` must list the sitemap and must not contain `Disallow: /`, and `/sitemap.xml` must load. A failed check marks the run red, so a wrong `APP_ENV` is caught right away.

#### One-time setup

1. **Create a CI-only SSH key** on your machine (not the server's own key), and allow it to log in as `deploy`:

   ```bash
   ssh-keygen -t ed25519 -N "" -C "github-actions-deploy" -f ./gha_deploy_key
   ssh-copy-id -i ./gha_deploy_key.pub deploy@nooptools.com
   ssh-keyscan -p 22 nooptools.com > ./gha_known_hosts
   ```

   Check the fingerprints in `gha_known_hosts` against `ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub` on the server.

2. **Create a `production` environment** in GitHub: **Settings → Environments → New environment**. Under **Deployment branches and tags**, allow only `main`. Optionally add yourself as a **required reviewer** to approve each deploy by hand.

3. **Add environment secrets** (in the `production` environment):

   | Secret | Value |
   | --- | --- |
   | `DEPLOY_SSH_KEY` | contents of `gha_deploy_key` (the private key) |
   | `DEPLOY_KNOWN_HOSTS` | contents of `gha_known_hosts` |

4. **Add environment variables:**

   | Variable | Value | Default |
   | --- | --- | --- |
   | `DEPLOY_HOST` | server IP or hostname | required |
   | `SITE_URL` | `https://nooptools.com` (no trailing slash) | required |
   | `DEPLOY_USER` | SSH user | `deploy` |
   | `DEPLOY_PORT` | SSH port | `22` |
   | `DEPLOY_PATH` | app directory on the server | `/var/www/nooptools` |

5. Delete the local `gha_deploy_key` files once they are stored in GitHub.

`workflow_run` triggers only work once `deploy.yml` is on the default branch (`main`). Until then, use the manual **Run workflow** button.

**Restrict the key (recommended).** In `/home/deploy/.ssh/authorized_keys`, prefix the CI key's line with `restrict` so it cannot open port, agent or X11 forwarding or get an interactive terminal:

```
restrict ssh-ed25519 AAAA... github-actions-deploy
```

## Rollback

Point `current` back at the previous release, then reload PHP-FPM:

```bash
cd /var/www/nooptools
PREVIOUS=$(ls -1dt releases/* | sed -n 2p)
ln -sfn "$PWD/$PREVIOUS" current.tmp && mv -Tf current.tmp current
sudo systemctl reload php8.4-fpm
```

This does not undo migrations. If a migration must be undone, run `php artisan migrate:rollback --step=1` from the **newer** release folder *before* switching back, and only when it is safe for the data.

## Queue worker and scheduler

Both are required by the background remover: each upload is a queued `RemoveImageBackground` job, and the scheduler runs `background-removals:prune` every 15 minutes to delete uploads older than an hour. Run **one** worker only, so rembg jobs run one at a time. On a 2 GB server keep the default `silueta` model (or `u2netp` for the least memory) and add a 2 GB swap file: heavier models such as `isnet-general-use` get killed by the out-of-memory killer (signal 9 in the log).

**rembg:** the job runs the [rembg](https://github.com/danielgatis/rembg) CLI. Install it for the `deploy` user, then run it once so the model is downloaded before the first visitor waits for it:

```bash
apt install -y pipx
sudo -u deploy pipx install "rembg[cpu,cli]"
sudo -u deploy /home/deploy/.local/bin/rembg i -m silueta /path/to/any.jpg /tmp/out.png
```

Set `REMBG_BINARY=/home/deploy/.local/bin/rembg` in `shared/.env` (and `REMBG_MODEL` to use another rembg model: `u2netp` is lighter, `isnet-general-use` is sharper but needs a server with 4 GB or more).

**Queue worker:** a systemd unit, `/etc/systemd/system/nooptools-queue.service`:

```ini
[Unit]
Description=NoopTools queue worker
After=network.target mysql.service

[Service]
User=deploy
Group=www-data
Restart=always
WorkingDirectory=/var/www/nooptools/current
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

```bash
systemctl daemon-reload && systemctl enable --now nooptools-queue
```

`deploy.sh` already runs `queue:restart`, so the worker exits and systemd restarts it on the new release.

**Scheduler:** `crontab -u deploy -e`:

```cron
* * * * * cd /var/www/nooptools/current && php artisan schedule:run >> /dev/null 2>&1
```

## Backups and maintenance

- **Database backups:** nightly dump, kept for 14 days. `crontab -u deploy -e`:

  ```cron
  15 3 * * * mysqldump --single-transaction nooptools | gzip > /var/backups/nooptools/db-$(date +\%F).sql.gz && find /var/backups/nooptools -name 'db-*.sql.gz' -mtime +14 -delete
  ```

  Put the DB credentials in `/home/deploy/.my.cnf` (mode `600`), create `/var/backups/nooptools` owned by `deploy`, and copy the backups off the server (object storage or another host). Test a restore at least once.
- **Also back up:** `/var/www/nooptools/shared/` (`.env` and uploads).
- **Logs:** Laravel writes `shared/storage/logs/laravel-YYYY-MM-DD.log` and keeps 14 days. Nginx logs are rotated by `logrotate`.
- **OS updates:** `apt install unattended-upgrades` for security patches. After a PHP minor update, run `systemctl restart php8.4-fpm`.
- **Maintenance mode:** `php artisan down --retry=60` / `php artisan up`, run in `current/`.

## Favicon, icons and social image

All brand assets live in `public/` and match the header logo: an indigo → violet → fuchsia tile with a white wrench and screwdriver.

| File | Size | Used by |
| --- | --- | --- |
| `favicon.svg` | vector | Modern browsers (`<link rel="icon" type="image/svg+xml">`) |
| `favicon.ico` | 16, 32, 48 px | Older browsers, Google search results, bookmarks |
| `apple-touch-icon.png` | 180 px, full-bleed | iOS home screen |
| `icon-192.png`, `icon-512.png` | 192 / 512 px | Web app manifest, Android, `Organization.logo` JSON-LD |
| `icon-maskable-512.png` | 512 px, icon inside the safe zone | Android adaptive icons |
| `site.webmanifest` | | Install prompt, theme color |
| `og-image.png` | 1200 × 630 | Open Graph and Twitter/X cards for every public page |

Nginx caches these for 7 days. After changing one, bump a query string on the `<link>` tags (`/favicon.svg?v=2`) and re-scrape the page with the social debuggers below.

## What the SEO setup provides

Wired up in `resources/views/layouts/site.blade.php`, `resources/views/partials/head.blade.php` and `SiteController`:

- Per page: `<title>`, meta description, canonical, `hreflang` alternates and `x-default`.
- Open Graph (`og:title`, `og:description`, `og:url`, `og:image` with its size, `og:locale` and `og:locale:alternate`) and a Twitter `summary_large_image` card.
- JSON-LD: `WebSite` and `Organization` on the home page; `SoftwareApplication`, `BreadcrumbList` and `FAQPage` on tool pages.
- `/sitemap.xml`: a sitemap index pointing to one sitemap per locale (`/sitemaps/en.xml`, `/sitemaps/vi.xml`, …). Each lists every page in that locale, with hreflang alternates.
- `/robots.txt`: in production it allows crawling, blocks `/dashboard` and `/settings`, and links the sitemap. In every other environment it blocks everything.
- Account and auth pages (login, register, dashboard, settings) send `noindex, nofollow`.

## Post-deploy checklist

Run through this after the first deploy and after any change to layouts, routing or the server config.

- [ ] `https://nooptools.com/up` returns 200.
- [ ] `http://nooptools.com` and `https://www.nooptools.com` redirect with a 301 to `https://nooptools.com/`.
- [ ] `https://nooptools.com/` redirects to a locale (for example `/en`), and every locale home page loads.
- [ ] `https://nooptools.com/robots.txt` shows `Sitemap: https://nooptools.com/sitemap.xml` and **not** `Disallow: /`. If it shows `Disallow: /`, `APP_ENV` is not `production`.
- [ ] `https://nooptools.com/sitemap.xml` lists `https://nooptools.com/sitemaps/{locale}.xml` for every locale, and each of those lists `https://nooptools.com/...` URLs.
- [ ] Page source of a tool page: canonical, hreflang, `og:image` and JSON-LD all use absolute `https://nooptools.com/...` URLs.
- [ ] The favicon shows in the browser tab, in light and dark mode.
- [ ] [SSL Labs](https://www.ssllabs.com/ssltest/) grades the certificate A or better.
- [ ] The social preview looks right in the [Facebook Sharing Debugger](https://developers.facebook.com/tools/debug/), the [LinkedIn Post Inspector](https://www.linkedin.com/post-inspector/) and by pasting the URL into an X/Slack message.
- [ ] [Google Rich Results Test](https://search.google.com/test/rich-results) finds `SoftwareApplication`, `BreadcrumbList` and `FAQPage` on a tool page with no errors.
- [ ] [PageSpeed Insights](https://pagespeed.web.dev/) on mobile meets the [performance budgets](seo-performance-privacy.md#performance-budgets).

### Search console registration (once)

1. **Google Search Console:** add a *Domain* property for `nooptools.com` and verify it with a DNS TXT record. Submit `https://nooptools.com/sitemap.xml` under **Sitemaps**.
2. **Bing Webmaster Tools:** import the site from Google Search Console. This also covers DuckDuckGo and Yahoo.
3. About a week later, check **Pages → Indexing** and the hreflang reports for errors.

## Troubleshooting

| Symptom | Likely cause and fix |
| --- | --- |
| `robots.txt` blocks everything in production | `APP_ENV` is not `production` in `shared/.env`. Fix it, then redeploy (or `php artisan config:cache` + reload FPM). |
| Deploy fails at *Switching traffic* with `sudo: a password is required` | The passwordless PHP-FPM reload rule is missing or does not match. Install `/etc/sudoers.d/deploy` as shown in [Site config](#2-site-config), then check it with `sudo -u deploy sudo -n -l /usr/bin/systemctl reload php8.4-fpm`. |
| Changes to `.env` have no effect | Config is cached. Run `php artisan config:cache` in `current/` and `sudo systemctl reload php8.4-fpm`. |
| New code deployed but the old version still shows | OPcache with `validate_timestamps=0`. FPM was not reloaded: `sudo systemctl reload php8.4-fpm`. |
| Sitemap or canonical URLs use `http://` | A proxy or CDN (for example Cloudflare) terminates TLS in front of Nginx. Trust it in `bootstrap/app.php` with `$middleware->trustProxies(at: [...proxy IPs...])`, and use Cloudflare SSL mode *Full (strict)*. |
| `502 Bad Gateway` | PHP-FPM is down or the socket path is wrong: `systemctl status php8.4-fpm`, and check `/var/log/nginx/error.log`. |
| `500` with permission errors in `storage/` | `shared/storage` or `releases/*/storage/framework` is not writable by `deploy`: `chown -R deploy:www-data /var/www/nooptools`. |
| `Unable to locate file in Vite manifest` | `npm run build` failed during deploy. Read the deploy output. The script stops before switching traffic, so the live site is unaffected. |
| A new tool or translation does not appear | Routes and config are cached per release. Deploy a new release. |
| Build killed with no message | The server ran out of memory during `npm run build`. Add 2 GB of swap (`fallocate -l 2G /swapfile && chmod 600 /swapfile && mkswap /swapfile && swapon /swapfile`, plus an `/etc/fstab` entry). |
| `500` with `filemtime(): stat failed` for a compiled view | Stale compiled views from another path. Run `php artisan view:clear && php artisan view:cache`. Releases never share compiled views, so this should only happen on a hand-edited setup. |
