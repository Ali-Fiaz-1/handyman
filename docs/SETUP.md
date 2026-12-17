# Setup note

## Where things are

| Path | What |
|---|---|
| `public/` | The web root. Point the domain here. |
| `public/admin/` | The dashboard (`/admin/`) |
| `inc/` | Code (not served). `bootstrap.php` has the database layer and settings, `content.php` pages and redirects, `seo.php` head tags, schema, sitemap, robots, `suggest.php` the Suggestions rules |
| `data/site.db` | The SQLite database (pages, settings, enquiries, admin hash). Not served: `data/.htaccess` denies it and it is outside `public/` |
| `public/uploads/` | Pictures you upload. Scripts cannot run there |
| `bin/set_admin.php` | Creates or resets the one admin account |
| `tests/` | Automated checks (not part of the site, do not upload) |

There is no config file with secrets. The only secret is the admin password hash in the database.

## Create or reset the admin account

On the machine that has PHP and the site folder:

```
php bin/set_admin.php
```

It asks for a username and a password (12 characters or more), stores only a hash, and replaces any existing account. This is also how you reset a lost password. There is no "forgot password" screen on purpose.

No shell on the host? Run `php bin/set_admin.php --sql` on your own computer. It prints two SQL lines you paste into phpMyAdmin or any SQLite tool.

## Running it locally

```
php -S 127.0.0.1:8099 -t public public/router.php
```

Then open http://127.0.0.1:8099/ and http://127.0.0.1:8099/admin/ .

## Deploying (when you decide to)

1. Needs PHP 8.1 or newer with `pdo_sqlite`, `gd` (with WebP), `fileinfo`, `dom`, `mbstring`. Apache with `mod_rewrite` and `.htaccess` allowed (the rewrite rules are in `public/.htaccess`). On nginx, send every request that is not an existing file to `public/page.php`, `/robots.txt` to `robots.php` and `/sitemap.xml` to `sitemap.php`.
2. Upload the whole folder. Make `data/` and `public/uploads/` writable by PHP.
3. Run `bin/set_admin.php` once.
4. Sign in, open SEO tools, set the **public site address** (for example `https://handyman.systematicitsolutions.com`) and, when ready to go live, switch off Discourage search engines.
5. Use HTTPS. The session cookie gets the Secure flag automatically on HTTPS.
6. Set the "Email that receives new enquiries" in Settings. PHP `mail()` must be configured on the host; the enquiry list shows whether each notice was sent.

## Backups

Dashboard, Backup, Download. Also copy `public/uploads/`. To restore, replace `data/site.db` with the downloaded file.

## If something breaks

* White page or error: read the PHP error log. Check `data/` is writable.
* Locked out after wrong passwords: wait 15 minutes, or run `php bin/set_admin.php` (it clears the lock).
* A page change does not show: nothing is cached by the CMS. Clear your browser cache or any CDN cache.
* Wrong content after an edit: Page editor, Advanced tab, Earlier versions, Restore.
* Site hidden from Google by mistake: SEO tools, untick Discourage search engines.
