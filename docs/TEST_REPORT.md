# Test report, additions and audit

Run on the local site (PHP 8.2 built-in server). Final run: round trip 58 of 58, security and quality 31 of 31. The scripts are `tests/cms_test.php` and `tests/quality_test.php`; raw results are in `tests/last_result.json` and `tests/last_quality.json`. All test data was removed afterwards (leftover test pages: 0, leftover test enquiries: 0).

## 1. Round trip tests (dashboard change, then the public HTML source)

| # | Change | Result |
|---|---|---|
| 1 | H1 and paragraph | Pass. New text in the source, old text gone, undo restores it |
| 2 | Bold, italic, H3, list, table | Pass. `<strong> <em> <h3> <ul> <table>`; a pasted `<script>` is stripped |
| 3 | Internal link, then slug change | Pass. Link follows the new address; old URL (and the child's old URL) 301 |
| 4 | External link new tab and nofollow | Pass. `target="_blank"` and `rel="nofollow noopener"` |
| 5 | SEO title and description | Pass. `<title>`, description, Open Graph and Twitter all match |
| 6 | Canonical, noindex, untick sitemap | Pass. All three, and undo returns the page |
| 7 | Upload image, replace, alt rule | Pass. WebP and 480/960 sizes made; replace keeps id, path and alt; publish blocked without alt; PHP, SVG and HTML uploads refused |
| 8 | Hide, show, reorder section | Pass |
| 9 | Menu item and footer | Pass. Shows on every page |
| 10 | Phone, hours, address in Settings | Pass. Header, footer, contact page and schema |
| 11 | FAQ edit | Pass. On the page and in FAQPage schema; schema only on the owning page |
| 12 | Schedule | Pass. Hidden and out of the sitemap before the time, live and in the sitemap after, with no action |
| 13 | 410, 301, delete, restore | Pass. A live page cannot be deleted without a 301 or 410 |
| 14 | New page under a parent | Pass. Nested URL, breadcrumb schema, sitemap, link picker |
| 15 | Restore older revision | Pass |
| 16 | Redirect manager | Pass. Chain flattened to one hop, loop refused, CSV import, 404 logged |
| 17 | robots.txt and discourage switch | Pass. Protected lines stay, a bare `Disallow: /` is dropped, discourage gives noindex plus red warning bar |
| 18 | Custom JSON-LD | Pass. Valid output, invalid JSON refused |
| extra | Two editors on one page | Pass. The stale save is refused with a warning |

Business pack: new service page (Service schema, breadcrumb, in lists and sitemap), new area page (starts hidden, noindex, 404 publicly), project, quote form to enquiry, status change, form without a CSRF token refused. All pass.
Product pack: not applicable. This is a business site with no shop, so there is no Orders area.

## 2. Quality tests

| Area | Result |
|---|---|
| Signed out access | Every admin page redirects to login; signed out POSTs and the JSON endpoints refused |
| Login | Same message for wrong user and wrong password; locked after 5 wrong tries (even the right password is refused); lock clears; session expires after 60 minutes idle; logout works |
| CSRF | Every admin POST without a token returns 400 and changes nothing |
| SQL injection | Injection strings in every search box and the login do nothing |
| XSS | Script and event handler payloads in titles, headings, text, rich text and the public form are escaped or stripped; `javascript:` links removed; CSV export neutralises formulas |
| Uploads | `.php`, `.php.jpg`, fake GIF with PHP, SVG, HTML and a path traversal name all refused; uploads folder has a no script rule |
| Direct access | Database, `inc/`, `tests/`, `bin/`, README not downloadable |
| Headers | Admin sends noindex and no-store; cookie HttpOnly and SameSite=Strict (Secure is added on HTTPS, not testable on http) |
| Schema | Every JSON-LD block parses; every URL inside is absolute |
| Links and images | No broken internal links or images; every `img` has alt; one H1 per page |
| Mobile | Public pages checked at 375, 768 and 1024 earlier this session with no sideways scroll. Admin checked at 375: no sideways scroll on 16 screens after one fix, buttons and fields 44px tall |

## 3. Baseline versus final (same URLs, before and after)

| URL | Before | After |
|---|---|---|
| `/index.php` | 200, no canonical | 200, same title, description, H1, schema type, image count, no missing alt. Canonical `/` added. 1081 words, now 1075 (see note) |
| `/services.php` | 200 | Same. 15 images, 550 words now 547 |
| `/about.php` | 200 | Same. 261 words now 258 |
| `/contact.php` | 200 | Same. 338 words now 335 |
| `/thanks.php` | 200, indexable | Same, now `noindex` and out of the sitemap |
| `/robots.txt`, `/sitemap.xml` | 404 | 200 |
| `/admin/` | 302 | 302 to login |

Note on the word counts: the 3 to 6 word difference is in the footer and call to action wording that is now taken from Blocks. I could not re-read the exact old FAQ answers (the old file was overwritten during the move), so the FAQ and banner text were rebuilt from the earlier version of the site. Please read the five FAQs once.

## 4. Before and after audit of the problems found

| Problem found | What happened |
|---|---|
| No canonical tag on any page | Fixed. Canonical on every page, absolute, editable per page |
| No robots.txt | Fixed. Generated, protects admin, api, cart, checkout, account and links the sitemap |
| No sitemap.xml | Fixed. Generated from the database with images and last change |
| Thank you page indexable | Fixed. Noindex, out of the sitemap |
| Same business schema on every page | Fixed. Adds WebSite, BreadcrumbList (inner pages), Service, FAQPage (owning page only) |
| Open Graph image was a relative path | Fixed. Absolute, plus Twitter cards and per page overrides |
| Opening hours schema was free text | Fixed. Separate field in Settings in the format Google reads (`Mo-Sa 07:00-18:00`) |
| Images had no stored alt text, no sizes | Fixed. Alt in the Media library, width and height set, WebP and 480 and 960 sizes, lazy loading below the fold |
| No way to edit pages, SEO fields or menus | Fixed. The dashboard |
| Placeholder phone and email (`555`, `example.com`) | Not fixed, needs real details. Shown as a High suggestion |
| No privacy policy page | Not fixed, needs real text. High suggestion |
| No Search Console code, no analytics | Not fixed, needs your accounts. High suggestions |
| 12 service pages have no content | Created as hidden placeholders (draft, noindex). They show only as list items until written |

## 5. Additions list (features I added beyond the request)

| Feature | Why | Where | Tested |
|---|---|---|---|
| Launch checklist | The owner needs a short list before going live | Overview | Saved and read back |
| Link and image report | Finds broken links, orphans, missing alt, missing files | SEO tools | Quality tests |
| One click database backup | Safe edits | Backup | Downloaded a valid SQLite file with all 18 pages |
| Autosave and restore of unsaved work | Browser crash or timeout | Page editor | Autosave saved, banner shown, restore loaded it, live page untouched |
| Edit conflict warning | Two people editing | Page editor | Round trip 08e |
| Add enquiry by hand (call, WhatsApp) | Spec lists source, so calls need an entry point | Enquiries | Created with source call |
| Cookie consent bar (only if tracking IDs are set and the box is ticked) | Law in some regions | Settings | Code reviewed, not run in a browser |
| Per page 301 redirect field | Quick one off redirect | Advanced tab | 301 given, undo restores 200 |
| Dismiss and bring back suggestions | Keep the list useful | Suggestions | 6 to 5 to 6 |
| Draft preview for the logged in admin | Check before publishing | Preview button | Draft shows to admin with noindex and a banner, 404 to everyone else |
| Branded 404 page that logs the address | Feeds the 404 log | Public site | 404 and noindex checked |
| Test suite | Repeat the whole check after every change | `tests/` | Runs |

## 6. Not built (proposals, ask first)

| Proposal | Why it was held back |
|---|---|
| Testimonials and review schema | Needs real reviews and written permission. None exist, and I may not invent them |
| Blog | Not requested and a blog needs a writer. Easy to add later |
| Search Console keyword import and traffic reports | Needs the owner's Google access |
| Email replies to enquiries from inside the dashboard | New service and personal data flow |
| Other languages | Pages store a locale, so it can be added without changing URLs |
| Image focal point, content calendar, bulk edit of titles | Nice to have, can add on request |

## 7. Not done, or not verified

* The cookie bar, and Secure cookie flag, were not run in a browser or over HTTPS.
* PHP `mail()` is not set up on this PC, so the enquiry email could not be sent or received here. The dashboard records `no notify email set` or `failed`. It needs checking on the real host.
* The rich text editor was checked by clicking through the page and by posting its output, not by an automated browser test of every toolbar button.
* Admin mobile was checked for overflow and tap size, not used end to end on a real phone.
* The real domain, Search Console, Business Profile and real content are not in place.
