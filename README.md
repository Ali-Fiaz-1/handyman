# Valley Fix Handyman (Phoenix, AZ)
PHP 8 + SQLite, Tailwind (CDN), GSAP. No build step. Includes a single-admin SEO CMS at `/admin/`.

* Run locally: `php -S 127.0.0.1:8099 -t public public/router.php`
* Create or reset the admin account: `php bin/set_admin.php`
* Docs: `docs/EDITOR_GUIDE.md` (for the SEO person), `docs/SETUP.md` (setup, deploy, backup), `docs/TEST_REPORT.md` (tests, additions, audit)
* Tests: `CMS_USER=... CMS_PASS=... php tests/cms_test.php` and `php tests/quality_test.php`
