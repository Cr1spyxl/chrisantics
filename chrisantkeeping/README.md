# ChrisAntics

ChrisAntics is a CodeIgniter 4.7 / PHP 8.2 ant-keeping journal. The public site contains colony profiles, a field journal, a photo gallery, and click-to-load YouTube players. A single owner account manages content in the private studio.

## Local XAMPP setup

1. Create a MySQL database named `chrisantics` with `utf8mb4`.
2. Copy `.env.example` to `.env` and keep `.env` out of Git. Set `APP_BASE_URL` to the local URL that serves `public/` (the existing project location may use `http://localhost/chrisantics/chrisantkeeping/public/`). Set the local database values and generate an application key, for example in PowerShell: `php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"`.
3. Point the XAMPP virtual host's document root at this project's `public/` directory. If using the existing nested localhost path, ensure Apache rewrite support is enabled.
4. Set XAMPP PHP limits to `upload_max_filesize=8M`, `post_max_size=10M`, and `memory_limit=256M`. The application rejects photo payloads above 8 MiB, non-raster formats, unsupported extensions, oversized dimensions, and invalid image data.
5. From this directory, run `php spark migrate` and then `php spark owner:create your-email@example.com`. The CLI prompts for the password; use at least 14 characters. There is no public registration route and no built-in owner password.
6. Visit the `APP_BASE_URL` in a browser. Use `/login` to enter the owner studio.

For local MySQL, set `DB_DRIVER=MySQLi`. The application defaults to file sessions locally so the existing XAMPP setup works.

## Production settings

Use environment variables in the host dashboard; do not copy production secrets into `.env`, source control, or an image. Required settings:

| Variable | Purpose |
| --- | --- |
| `CI_ENVIRONMENT` | Set to `production`. |
| `APP_BASE_URL` | Canonical HTTPS origin ending with `/`. Set to the Render hostname for Render-only, or the public Vercel/custom domain for the proxy arrangement. |
| `APP_ENCRYPTION_KEY` | Unique random secret, at least 32 characters. Keep stable across deploys. |
| `DB_DRIVER` | `Postgre` for the included Render Postgres blueprint, or `MySQLi` for MySQL. |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection values. |
| `MEDIA_STORAGE_PATH` | Persistent mounted media directory. Render blueprint uses `/var/data/media`. |
| `MEDIA_CDN_ORIGIN` | Optional exact HTTPS media origin added to the CSP allowlist. |
| `TRUSTED_PROXIES` | Comma-separated trusted proxy source IPs/CIDRs from the hosting provider. Leave empty until verified; do not use `*` or broad public ranges. |
| `TRUSTED_PROXY_HEADER` | Header used only from those trusted proxy sources. Defaults to `CF-Connecting-IP`; do not switch to caller-controlled `X-Forwarded-For`. |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_CRYPTO`, `SMTP_FROM_EMAIL`, `SMTP_FROM_NAME` | SMTP settings for password recovery. Recovery email is not operational until a provider is configured and tested. |

Production uses CodeIgniter's database-backed session handler and the migration-created `ci_sessions` table. Cookies are Secure in production, HttpOnly, SameSite=Lax, and expire after 30 minutes of inactivity. Render/Vercel must terminate HTTPS at the edge. Configure only verified proxy source addresses in `TRUSTED_PROXIES`; the application uses the Cloudflare-overwritten `CF-Connecting-IP` header only from those trusted sources. If you cannot verify those source ranges, leave it empty; account-based throttling still works and caller-controlled `X-Forwarded-For` is never trusted.

## Deploy option A: Render hosts the whole site

1. Push this project directory to a Git repository or connect the repository that contains it. If the repository has a parent folder, set the Render Blueprint root to this project directory.
2. Create the Blueprint from `render.yaml`. It provisions the Docker web service, a managed Postgres database, health check at `/health`, and a persistent disk mounted at `/var/data`.
3. In the Render dashboard, set the actual `APP_BASE_URL` for the service and set `TRUSTED_PROXIES` to Render's currently published proxy addresses. Add SMTP settings if password recovery should be enabled.
4. Confirm the first service is healthy, open its Render Shell, and run `php spark migrate` once for the release. Then run `php spark owner:create your-email@example.com` in the Shell to create the initial owner. Do not put the owner password in environment variables or deployment commands.
5. Verify `/health`, public pages, `/login`, photo upload/publication, and reset email delivery before sharing the site.

The web container listens on Render's assigned `PORT`; Apache serves only `public/`. Code, dependencies, logs, and writable internals are outside the document root. The attached Render disk is durable filesystem storage, not S3-compatible object storage. It is single-instance storage, and Render notes that disk-backed deploys have a brief interruption while the service instance is replaced. For multi-instance scaling or object-store durability, configure an external object storage service and move media delivery there.

## Deploy option B: Vercel domain proxies to Render

1. Deploy option A first and keep the CodeIgniter service running on Render.
2. In `vercel.json`, replace the example `https://chrisantics.onrender.com` origin with the exact Render service origin.
3. Import this directory as a Vercel project and deploy. The wildcard external rewrite preserves paths and forwards requests to Render; requests stay on the Vercel domain in the browser.
4. Set Render's `APP_BASE_URL` to the final HTTPS Vercel/custom domain so generated links and reset URLs use the public canonical host. Session cookies are host-only and will be returned to the browser through the rewrite. Verify redirects, login/logout, password reset, query strings, and cookies on the final domain.
5. Keep owner responses `private, no-store`. Do not enable rewrite/CDN caching for owner, login, recovery, draft, preview, or media-management paths. External rewrites are not cached by default; keep that default and verify response headers after deployment.

This arrangement is still a PHP application on Render; Vercel is only the entry point/reverse proxy. It does not run PHP natively. Proxy upload limits and timeouts depend on the Vercel plan and current routing behavior, and a proxy adds another network hop. The current photo limit is 8 MiB and should be tested through the final domain. Large video files are not uploaded to this app: use YouTube links, or add a signed direct upload to persistent object storage with owner authorization and server-side finalization checks before accepting larger media.

## Release and operations

1. Build the Docker image and run local checks before release.
2. Deploy the image to Render. Run pending migrations exactly once through Render Shell before routing traffic to code that requires the new schema. Keep schema changes backward-compatible during rollouts.
3. After deployment, verify `/health`, public visibility, the owner studio, and error logs. Production debug output and the toolbar are disabled.
4. Re-test restore procedures after material schema or media changes.

### Backups and restore

- Use Render Postgres automated backups where available and keep periodic off-platform logical exports. Example with a protected `DATABASE_URL`: `pg_dump --format=custom "$DATABASE_URL" --file chrisantics-YYYY-MM-DD.dump`. Store exports in encrypted backup storage, not in this project.
- Copy `/var/data/media` to an encrypted off-platform backup. The Render disk is attached to one service, so this app is intentionally a single instance while storing media there.
- To restore, provision an empty compatible Postgres database, restore with `pg_restore --clean --if-exists --dbname "$DATABASE_URL" chrisantics-YYYY-MM-DD.dump`, restore the media directory to the configured mount, confirm file ownership/permissions, set the environment variables, and deploy. Run `php spark migrate:status` and check published media before reopening traffic.
- Preserve a backup of the application encryption key. Losing it can invalidate encrypted application data and rate-limit fingerprints.

## Implemented behavior and integrations

- Implemented: explicit routes; automatic routing disabled; global CSRF for session requests; owner-only route filter; generic login errors; database-backed login/recovery throttles; password hashing and rehash; session regeneration and idle timeout; secure production cookies; private-by-default media; image MIME/extension/size/dimension validation and JPEG re-encoding; private care logs; public queries limited to published content; escaped plain-text stories; validated YouTube IDs and click-to-load privacy-enhanced embeds; health, robots, and published-only sitemap routes.
- The existing starter had no authentication package or account flow. A single-owner authentication path is implemented here, but CodeIgniter Shield was not added: Composer could not reach Packagist in this workspace. Shield is compatible with current CodeIgniter versions; resolve package installation and review the auth integration before production.
- Content entered in the journal is plain text and escaped on output. Rich HTML editing is intentionally not enabled because this environment cannot download and lock the maintained HTML Purifier dependency; do not treat owner-entered HTML as supported.
- SMTP recovery requires provider credentials. Render persistent disk is configured for photo storage; an S3-compatible object-storage provider and signed direct upload integration are not configured. The current small-photo workflow does not accept videos.
- `vercel.json` contains an example origin that must be replaced with your actual Render hostname. No deployment has been performed from this workspace.

## Verification

Run `php spark routes`, `php spark migrate:status`, and PHPUnit. In this XAMPP CLI, SQLite's PDO driver is present but `sqlite3` is not enabled by default, so the suite can be run without changing `php.ini` as `php -d extension=php_sqlite3.dll vendor\bin\phpunit` (or enable `extension=sqlite3` for Composer's `composer test` script). Run `composer audit` on a network-enabled machine; Composer's advisory lookup could not reach Packagist from this workspace.
