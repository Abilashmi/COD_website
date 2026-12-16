# BRIX COD website

The marketing site for **BRIX COD**, the Shopify Cash on Delivery app. It has an
interactive homepage, features and pricing pages, a blog and case studies served
from MySQL, and an admin panel for all of it.

PHP 8.2, MySQL/MariaDB and vanilla JavaScript. No framework, no Composer, no build
step. The only JavaScript library is GSAP, stored in the project and loaded on the
homepage for the hero animation. These are the same conventions as the other BRIX PHP
projects.

---

## 1. Run it locally (XAMPP on Windows)

```bash
cp .env.example .env                      # adjust DB_* if your MySQL is not root/no password
php database/install.php                  # creates DB brix_cod_site, tables and sample content
php -S localhost:8095 -t public router.php
```

Open http://localhost:8095. On XAMPP, `php` is `C:\xampp\php\php.exe` and MySQL must
be running.

**First admin.** Choose one:

- Open http://localhost:8095/admin/setup and create the owner account. This page only
  works while no admin exists.
- Or set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` (or the environment) before
  running the installer, then remove the password from `.env`.

The installer is safe to re-run. It never overwrites content you edited in the admin.
`php database/install.php --fresh --yes` drops every table and starts over.

### Optional: WebP copies of uploads

Uploads are always accepted as JPG, PNG, WebP or GIF. When PHP's **GD** extension is
enabled, the media library also saves a WebP copy (up to 2400px wide), and the site
serves it through `<picture>`. On XAMPP, uncomment `extension=gd` in
`C:\xampp\php\php.ini` and restart. Without GD everything still works; uploads just
don't get a WebP copy.

## 2. Deploy (Apache)

- Point the virtual host's **DocumentRoot at `public/`**. Nothing outside `public/`
  should be reachable from the web.
- Enable `mod_rewrite`, plus `mod_expires`, `mod_headers` and `mod_deflate` for caching
  and compression. `public/.htaccess` already configures them.
- `public/uploads/.htaccess` blocks script execution in the uploads folder. Keep it.
- Make `public/uploads/` and `storage/logs/` writable by the web server.
- In `.env` set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL=https://your-domain`.
  - In production, pages are indexable and `robots.txt` allows crawling.
  - In any other environment, every page sends `noindex` and `robots.txt` disallows
    everything, so a staging copy never gets indexed.
- Serve over HTTPS. Session cookies become `Secure` automatically, and HSTS is sent.

For nginx, route every request that isn't a real file to `public/index.php`, and deny
`.php` under `/uploads/`.

## 3. Before launch

1. **Install link.** In Admin › Settings, set **Install URL** to the Shopify App Store
   listing.
   - Until it's set, "Install" buttons go to `/pricing`.
   - Plan buttons open the contact form as an install request for that plan, so leads
     land in Admin › Enquiries.
2. **Pricing.** Check the plans against your App Store listing.
   - Plans are Free ($0), Lite ($9), Starter ($29), Growth ($59) and Scale ($99) per
     month. Every plan includes every feature and unlimited COD orders; transaction
     fees are 1.25%, 1%, 0.5%, 0.25% and 0%, respectively.
   - Paid annual prices are 10× monthly (about 2 months free); paid plans retain a
     7-day trial.
   - To update an existing database, back it up and run
     `database/update_pricing.sql` once before deploying the updated PHP. New installs
     get the same plans from `database/seed.php`. The currency symbol, trial length and
     pricing note are the `currency_symbol`, `trial_days` and `pricing_note` rows in
     `site_settings`. There is no plan editor in the admin panel; future plan changes
     require updating the database.
3. **Contact email and social links.** Set these in Admin › Settings. Empty social links
   show no icon.
4. **Sample content.**
   - The seed adds 7 blog articles (5 live, 1 scheduled, 1 draft) that only restate
     product facts from the original site copy. Review them, edit them, or delete them.
   - The seed also adds one **draft** case study template full of `[placeholders]`. It
     can't be published until the placeholders are replaced.
5. **Social image.** Optionally pick a default social share image in Settings.
   `public/assets/img/og-default.png` is used otherwise.

## 4. What's where

```
public/                 web root
  index.php             front controller
  assets/css/           brix.css (design system, shared), home.css, minis.css (feature demos),
                        pages.css (inner pages), admin.css
  assets/js/            brix.js (global), stage.js (hero animation), home.js (homepage sections),
                        demo.js (the sample COD order), minis.js (feature demos), contact.js,
                        admin.js
  assets/vendor/gsap/   GSAP, used by stage.js only
  uploads/              media library files, no script execution
app/
  Core/                 Router, View, DB (PDO), Session, Csrf, Auth, RateLimit, Config
  Models/               Blog, Category, Tag, CaseStudy, Media, Enquiry, Setting, Plan, Activity, Admin
  Support/              HtmlSanitizer, Toc, Uploader, Slug, Schema (JSON-LD), EnquiryHandler
  Controllers/          Site, Blog, CaseStudy, Api, Seo, Admin/*
  Views/                layouts, partials, home (one file per section), pages, blog,
                        case-studies, admin, errors
config/
  app.php, env.php      settings from .env
  routes.php            every URL
  content.php           marketing copy (features, FAQs, steps…), product facts verbatim
  art.php               the line illustrations (parcel, door, banknote…); use one with art('name')
database/
  schema.sql            tables, keys, indexes
  seed.php              sample content
  install.php           installer
  sample_content.sql    the seeded content as SQL, for phpMyAdmin users
router.php              routing for PHP's built-in server
```

### Pages

| URL | What |
| --- | --- |
| `/` | Homepage, in this order: hero that follows one COD order from phone to doorstep, what BRIX COD is, COD problems and answers, the 12 features with demos, who it is for with a suggested setup, how it works, a sample COD order to place, COD calculator, pricing, customer stories, FAQ, final CTA |
| `/features` | Every feature with its working demo and the questions about it |
| `/pricing` | Plans with a monthly/yearly toggle, comparison table, pricing FAQ |
| `/contact` | Enquiry form (AJAX, with a no-JS fallback) |
| `/blog`, `/blog/category/{slug}`, `/blog/tag/{slug}`, `/blog?q=` | Listing, filters and search |
| `/blog/{slug}` | Article with table of contents, share links, related posts |
| `/case-studies`, `/case-studies?industry=` | Stories with industry filter |
| `/case-studies/{slug}` | Story in chapters |
| `/api/blogs`, `/api/case-studies` | JSON for the AJAX filters |
| `/api/enquiries` (POST) | JSON endpoint for the contact form |
| `/sitemap.xml`, `/robots.txt` | Generated from the database |
| `/admin` | Admin panel |

## 5. Admin panel

Sign in at `/admin/login`. Sign-in is throttled to 5 failures per 15 minutes per IP
and email, plus 20 per IP across all emails. Sessions end after 2 hours idle.

- **Dashboard**
  - Totals for blogs (published, draft, scheduled), case studies, new enquiries and
    media.
  - Recently edited content, plus a feed and 14-day chart of content activity.
- **Blogs**
  - Create, edit, delete, save as draft, publish or unpublish, and schedule.
  - Scheduled posts go live on their own when their time comes. No cron needed.
  - Rich-text editor, featured image from the media library, category and tags, author,
    reading time (auto or manual), SEO title and meta description with a search
    preview, URL slug.
  - **Alt text**: type it under the featured image, or in the image picker when you
    insert an image into the article. Double-click an image in the editor to change
    its alt text later.
  - **Preview** shows unsaved changes in the real page template.
- **Categories / Tags**: add, rename and delete.
- **Case studies**
  - Brand, logo, industry, challenge, problems with the old COD process, solution,
    implementation, results, the BRIX COD features used, testimonial, featured image,
    SEO, draft and publish. The logo and featured image each have an alt text field.
  - **Metrics** are a repeater with a *Verified* checkbox per metric. Only verified
    metrics appear on the site, and only they get animated counters.
- **Media**
  - Upload by drag and drop. Files are checked by content (finfo and getimagesize):
    JPG, PNG, WebP or GIF only, up to `UPLOAD_MAX_MB` (default 5 MB) and 6000px.
  - Edit alt text and copy URLs. Alt text belongs to the image, so editing it beside a
    featured image, a logo, or in the picker updates it everywhere that image is used.
  - Delete is **safe**: a file that a post, story or setting still uses can't be
    deleted, and the admin shows where it's used.
- **Enquiries**: the contact form inbox, with status (new, read, replied, archived)
  and a CSV export that is protected against spreadsheet formula injection.
- **Settings**
  - Install URL, contact email, footer text, default meta description, social image,
    posts per page and social links.
  - Your own name, email and password.

## 6. Security

- **Database:** every query is a PDO prepared statement with real (not emulated)
  prepares, in strict SQL mode.
- **Passwords:** `password_hash`, rehashed on sign-in when PHP's default algorithm
  changes, and a constant-time check for unknown emails.
- **Sessions:** strict mode, HttpOnly, SameSite=Lax, Secure on HTTPS, and a new session
  ID on sign-in and password change. Public pages without forms set no cookie at all.
- **CSRF:** a token on every POST, sent as a form field or an `X-CSRF-Token` header.
  A wrong or missing token gets 419.
- **Output:** escaped everywhere with `e()`. Rich text is cleaned on save by an
  allowlist sanitiser that removes scripts, event handlers, `javascript:` URLs, iframes
  and forms.
- **Headers:** a strict Content-Security-Policy (scripts only from this site, plus a
  per-request nonce), `X-Frame-Options`, `nosniff`, `Referrer-Policy` and
  `Permissions-Policy`. Admin pages send `noindex` and `no-store`.
- **Contact form spam:** a honeypot, a time trap and a rate limit of 5 per hour per IP.
  IPs are stored only as salted hashes.
- **Uploads:** checked by content, saved under random names, with execution disabled
  in the uploads folder. SVG is refused because SVG files can contain scripts.

## Design rules

- The brand is black and white. Only `#000` and `#fff` on the public site: no greys, no
  blended gradients, soft shadows, blur or see-through layers.
- It is a product website for store owners, not a game: no scores, levels or missions.
- Illustrations show real Cash on Delivery things: the parcel and its label, the delivery
  stamp, the door, the banknote, the barcode. They live in `config/art.php`.
- One typeface, Archivo, for everything. Sora is used only in the logo.
- Thin 1.5px lines and 8, 12 or 24px corners. `.brix-on-black` and `.brix-on-white` swap
  the two colours inside a block.
- Content slides or wipes into place. It never fades, because a fade passes through grey.

## 7. SEO and performance

- **SEO:**
  - Clean URLs, a title, description and canonical URL per page, and Open Graph and
    Twitter tags.
  - JSON-LD: Organization, WebSite with search, SoftwareApplication with the price
    range, FAQPage, BlogPosting, Article and BreadcrumbList.
  - A generated XML sitemap and robots.txt.
- **Performance:**
  - Images are lazy-loaded with width and height set, with WebP when GD is available.
  - Asset URLs carry a version, so `.htaccess` can cache them for a year.
  - GSAP loads on the homepage only. Everything else is plain CSS and JavaScript.
- **Accessibility:** `prefers-reduced-motion` turns off autoplay and motion, and the hero
  has a Pause button.
  Tabs, accordions and toggles are keyboard-accessible ARIA widgets.

## 8. Content rules

- Product facts come word for word from the original BRIX COD page (`preview 1.html`):
  features, the "what / why / who" sections, the three steps and all 12 FAQs.
  Headlines the redesign brief asked for are marked in `config/content.php`.
- The demos (homepage features, feature page, the sample COD order) use
  **sample data** and are labelled as such. The calculator states that its numbers are
  illustrative estimates built from the visitor's own inputs.
- No customer stories, logos, ratings or performance numbers are invented. Case-study
  metrics publish only when an admin marks them verified.

## 9. The sample COD order

- On the homepage (`/#challenge`), visitors place a COD order as the shopper and see what
  the store gets at each step: phone, OTP, address and shipping rule, payment, then the
  order moving from placed to shipped to delivered.
- "Outside India" skips the OTP step, because OTP works for Indian (+91) numbers only.
- Nothing is sent or saved. The code is in `public/assets/js/demo.js`, the markup in
  `app/Views/home/demo.php`.
