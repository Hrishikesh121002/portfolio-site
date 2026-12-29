# Hrishikesh Mudgal — personal portfolio

A single-page, mobile-first portfolio built with PHP 8.2+, PDO/MySQL, Bootstrap 5.3, CSS and vanilla JavaScript. PHP is the server-rendered application because this site has a small page surface and one database-backed workflow; it avoids a framework runtime while retaining prepared statements and explicit security boundaries.

> The profile, education, two project entries, and résumé file are based on the provided résumé. Confirm the contact URLs and the Akshar Softweb date discrepancy before publishing. Project links are omitted until you provide working URLs.

## Architecture

- Apache serves only `public/`; application code and configuration live outside the document root.
- `src/bootstrap.php` loads environment values, starts a hardened session, and creates a PDO connection.
- `public/contact.php` validates and stores inquiries using prepared statements, CSRF, honeypot, and a five-per-15-minute IP-hash limit.
- `database/schema.sql` defines projects, contact messages, and rate-limit storage, with two résumé-based project entries.
- `java-service/` is an optional independent Java 17 / Spring Boot JSON API with health and profile endpoints.
- UI uses Bootstrap grid, custom CSS, a localStorage theme toggle, scroll progress, staggered IntersectionObserver reveals, a parallax hero gradient, a sticky project-story column, and reduced-motion support.
- External runtime assets are Bootstrap 5.3.3 from jsDelivr. Pin or self-host assets if your CSP / supply-chain policy requires it.

## Structure

```text
portfolio-site/
├── .env.example
├── .gitignore
├── composer.json
├── Dockerfile
├── docker-compose.yml
├── deploy.sh
├── README.md
├── docker/entrypoint.sh
├── database/schema.sql
├── config/env.php
├── src/{bootstrap.php,security.php}
├── public/
│   ├── .htaccess
│   ├── index.php
│   ├── contact.php
│   ├── sitemap.php
│   ├── robots.php
│   └── assets/{css/site.css,js/site.js,js/theme-init.js,resume.pdf}
├── storage/logs/.gitkeep
└── java-service/
    ├── Dockerfile
    ├── pom.xml
    └── src/main/{java/com/portfolio/api/*.java,resources/application.properties}
```

## Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, and Apache `mod_rewrite`, `mod_headers`, `mod_expires`.
- MySQL 8+ (MariaDB 10.6+ is also suitable).
- Docker Engine + Compose for the container option.
- Java 17 + Maven 3.9 only if running the optional API outside Docker.

## Local setup: XAMPP / LAMP

1. Create a MySQL database and application user, then select that database and import `database/schema.sql`.
2. Copy `.env.example` to `.env`. Set database host/name/user/password, a random `APP_KEY` (32+ random characters), and your actual profile and social details. Never commit `.env`.
3. Point the Apache virtual host document root to the project's `public/` directory. Enable the required modules and allow `.htaccess` overrides.
4. Ensure PHP extensions `pdo_mysql` and `mbstring` are enabled. Start Apache and MySQL.
5. Browse to your virtual host. For PHP's development server only, from this directory run `php -S 127.0.0.1:8080 -t public` after MySQL is running and use `DB_HOST=127.0.0.1`.

Example random key generation: `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`.

## InfinityFree deployment

InfinityFree is the simplest PHP/MySQL free deployment for this project. It supports PHP/MySQL and `.htaccess`; its provided free subdomains receive platform SSL automatically. Java does not run on this shared host, so deploy the optional Java API separately if you want its endpoints public.

1. Create an InfinityFree account, then create a free hosting account and choose a free subdomain or attach a domain. Open the hosting account’s Control Panel.
2. In **MySQL Databases**, create a database. Record the exact **Database Hostname**, database name, username and password shown by the panel. The hostname is not `localhost`; use the hosting-account database password, not the Client Area login password.
3. In `.env`, replace the local database values with the host values from that panel:

   Before:
   ```env
   DB_HOST=127.0.0.1
   DB_NAME=portfolio
   DB_USER=portfolio
   DB_PASSWORD=local-password
   SITE_URL=http://127.0.0.1:8080
   ```

   After (example values only; use your own panel values):
   ```env
   DB_HOST=sql123.example-host.com
   DB_NAME=if0_12345678_portfolio
   DB_USER=if0_12345678
   DB_PASSWORD=your-hosting-account-database-password
   SITE_URL=https://your-subdomain.rf.gd
   APP_KEY=your-own-64-character-random-hex-secret
   COOKIE_SECURE=true
   ```

   Generate `APP_KEY` locally with `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`. Do not put `.env` inside `htdocs` or commit it.
4. Build Composer dependencies locally with `composer install --no-dev --optimize-autoloader`. InfinityFree does not provide shell/Composer access; upload the generated `vendor/` folder from your computer.
5. Connect with FileZilla using the FTP host, username and port shown in the InfinityFree account details. The domain’s exact web root is its **`htdocs/`** folder. Upload the contents of this repository’s `public/` into `htdocs/` (including `.htaccess`, `index.php`, `contact.php`, `sitemap.php`, `robots.php`, and `assets/`). Upload `src/`, `config/`, `vendor/`, and `.env` as sibling paths beside `htdocs/`, outside the public web root. Upload `database/schema.sql` somewhere private or keep the local copy.
6. Open phpMyAdmin from the hosting Control Panel, select the database you created, choose **Import**, and import `database/schema.sql`. It intentionally does not create or select a database, because shared-host database names are account-prefixed.
7. For an InfinityFree free subdomain, open the site over HTTPS; the platform certificate is automatic. For a custom domain, add the domain to the hosting account, open **Free SSL Certificates** in the Client Area, create the certificate order, add the displayed CNAME validation records (or use automatic DNS setup with InfinityFree nameservers), then complete installation as the panel directs. After TLS works, force HTTPS in the panel or add a redirect rule.
8. Browse to your exact `SITE_URL`. Check the home page, `https://your-domain/sitemap.xml`, `https://your-domain/robots.txt`, PDF link, theme toggle, and a contact submission. Configure external SMTP over port 587; PHP `mail()` is restricted on free hosting.

## Railway free backup deployment

Railway supports Docker services and a MySQL template. Its current Free plan includes a monthly usage allowance and services can sleep while idle; check the current usage page before launch. This is a hobby-tier option, not an uptime or backup guarantee.

1. Sign up at Railway, create a project, then use **New → Database → MySQL**. In its Variables view, note `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, and `MYSQLDATABASE`.
2. Add a service from this repository (GitHub is the normal path) with the repository root as its root directory, so Railway detects the root `Dockerfile`.
3. In the PHP service’s Variables, set `DB_HOST=${{MySQL.MYSQLHOST}}`, `DB_PORT=${{MySQL.MYSQLPORT}}`, `DB_NAME=${{MySQL.MYSQLDATABASE}}`, `DB_USER=${{MySQL.MYSQLUSER}}`, and `DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}` using Railway’s variable-reference picker (service name may differ). Also set `APP_KEY`, profile values, `SITE_URL`, and SMTP values. The PHP Docker entrypoint listens on Railway’s injected `PORT`.
4. Import `database/schema.sql` into the Railway MySQL service. Use a temporary local SQL client with Railway’s connection values or its public TCP proxy; disable public database access afterward. Keep the web service’s database connection private where possible.
5. Deploy the PHP service, then open **Settings → Networking → Generate Domain**. Railway supplies the public URL and TLS. Set `SITE_URL` to that HTTPS URL and redeploy. For a custom domain, add it in Networking and apply the provided DNS records.
6. Optionally add a second service with root directory `java-service` to deploy the Spring Boot API. It uses the injected `PORT` and can receive its own Railway domain.
7. Test page, project cards, sitemap, robots, contact persistence, SMTP, and Java health endpoint if deployed. Watch the Free usage meter and export database backups.

`./deploy.sh` supports `DEPLOY_TARGET=compose` for Docker Compose and `DEPLOY_TARGET=railway` for Railway CLI after you link the project. InfinityFree deployment uses the FTP upload steps above.

## Docker local setup

1. Copy `.env.example` to `.env`. Change both database passwords; add a random `APP_KEY`.
2. Run `docker compose up --build -d`.
3. Visit `http://localhost:8080`; Java endpoints are at `http://localhost:8081/api/health` and `/api/profile`.
4. Schema seed data is imported on first database-volume creation. If you change schema after initialization, apply it manually with your database client or a migration.

Note: change the Docker Compose root password by setting `DB_ROOT_PASSWORD` in `.env`; it is separate from the application `DB_PASSWORD`.

## Environment variables

| Name | Purpose |
| --- | --- |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` | MySQL connection |
| `APP_KEY` | Secret HMAC key used to hash client IPs for rate limiting |
| `SITE_URL` | Canonical URL |
| `PORTFOLIO_NAME`, `PORTFOLIO_ROLE`, `PORTFOLIO_LOCATION`, `PORTFOLIO_EMAIL` | Profile details |
| `LINKEDIN_URL`, `GITHUB_URL` | Social links |
| `MAIL_TO` | Notification destination |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_ENCRYPTION`, `SMTP_FROM` | Authenticated PHPMailer SMTP delivery |
| `COOKIE_SECURE` | Set `true` when TLS terminates in front of PHP |

### SMTP email (recommended)

Database storage works without a mail server. The included fallback uses PHP `mail()`, which many hosts disable or deliver unreliably. PHPMailer is included in `composer.json` and the contact handler uses it when Composer dependencies are installed. Run `composer install --no-dev` in the project root and set `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_ENCRYPTION`, and `SMTP_FROM`. Without Composer dependencies the handler falls back to PHP `mail()`. Use authenticated SMTP and never place credentials in source control.

## Java integration

The Java service is an independent Spring Boot 3 REST API. It currently exposes `GET /api/health` and `GET /api/profile` as JSON. This demonstrates Java in a real deployable feature; the PHP-rendered portfolio remains usable independently. In Docker Compose the service is reachable internally as `http://java-api:8081`. Add an Apache reverse-proxy route or call it from a trusted backend if the PHP site needs Java data. Do not expose secrets in a browser-facing API.

## Deployment

### Option A — Shared hosting (cPanel)

1. In cPanel create a MySQL database and a least-privilege database user; grant access to that database.
2. Create a subdomain or domain and set its document root to the uploaded project's `public/` folder. If hosting forces `public_html`, upload only the contents of `public/` there and put `src/` and `config/` one directory above it; adjust bootstrap paths if your host layout differs.
3. Upload `src/`, `config/`, and `public/` using SFTP. Keep `.env` outside the web root, with permissions 600 where supported.
4. Import `database/schema.sql` using phpMyAdmin. Update environment settings in the hosting panel or a private `.env` file.
5. Set PHP 8.2+, enable PDO MySQL and mbstring, enable HTTPS in cPanel AutoSSL, and force HTTPS only after certificate issuance.
6. Test contact submissions and mail delivery. Configure authenticated SMTP if host mail is unavailable.

### Option B — Ubuntu VPS + Nginx + PHP-FPM

1. Point the domain's A/AAAA records at the VPS IP. Install Nginx, MySQL, PHP-FPM, `php-mysql`, and `php-mbstring`.
2. Create a database and least-privilege user; import `database/schema.sql`.
3. Deploy the repository to `/var/www/portfolio`. Put secrets in a root-owned environment file outside the web root; set ownership and permissions so PHP can read application code and write only required runtime storage.
4. Configure Nginx with `root /var/www/portfolio/public;`, `index index.php;`, `try_files $uri $uri/ /index.php?$query_string;`, and a PHP-FPM location. Deny dotfiles and PHP execution in upload directories. Set fastcgi parameters and socket path for your installed PHP version.
5. Install Certbot's Nginx plugin, run `sudo certbot --nginx -d example.com -d www.example.com`, and verify auto-renewal with `sudo certbot renew --dry-run`.
6. Set `SITE_URL=https://example.com`, `COOKIE_SECURE=true`, and use TLS SMTP. Confirm HTTPS redirect and headers.

Nginx server-block essentials (adapt domain/socket):
```nginx
server {
  listen 80; server_name example.com www.example.com;
  root /var/www/portfolio/public; index index.php;
  location / { try_files $uri $uri/ /index.php?$query_string; }
  location ~ \.php$ { include snippets/fastcgi-php.conf; fastcgi_pass unix:/run/php/php8.3-fpm.sock; }
  location ~ /\. { deny all; }
}
```

### Option C — Docker + cloud platform

For Railway’s current free usage plan, follow the detailed Railway section above. Its usage allowance, sleep behavior, and database persistence terms can change; review the live plan and arrange separate database backups before relying on it. Render can run the Docker app, but its free managed relational database is Postgres, not MySQL, so it is not a like-for-like free MySQL deployment for this project.

## deploy.sh

Run `bash deploy.sh` for local Docker Compose. After installing and linking Railway CLI, use `DEPLOY_TARGET=railway bash deploy.sh` to upload a Railway deployment. It does not provision an InfinityFree FTP account, domain, certificate, or database backup.

## Before launch

- Confirm the contact and social links, the Akshar Softweb date, and any public project/source URLs.
- Skill bars are visual focus accents rather than résumé-sourced proficiency scores.
- Confirm the supplied PDF is the version you want public at `public/assets/resume.pdf`.
- Set unique secrets and production database credentials; keep `.env` out of version control and web root.
- Configure SMTP and verify sender authentication, bounce handling, and reply address.
- Use HTTPS, set secure cookies, test redirects, and confirm CSP permits only the assets you use.
- Verify database backups, restore procedure, log rotation, and least-privilege access.
- Test keyboard-only navigation, visible focus, 200% zoom, reduced-motion mode, color contrast, mobile layouts, and form error/success paths.
- Check Core Web Vitals, HTML metadata, canonical URL, Open Graph preview, and image alt text when adding images.
- Update dependencies, remove unused sample endpoints, and monitor PHP / web server / database logs.

