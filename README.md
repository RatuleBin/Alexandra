# Alexandra — WordPress Theme

A complete WordPress theme that reproduces the **Alexandra Savithri Amba / American Reiki Academy & Vedic Healing Center** website, converted from the original static export with **100% of the data preserved** (all page copy, blog posts, images, fonts and styling).

The repository root is the theme; there is no extra theme directory to unpack.

## What's inside

```
./
├── style.css                 # Theme header (name, author, version, supports)
├── functions.php             # Enqueues assets, registers menus, theme supports, nav renderer
├── header.php                # Site header + primary navigation (with mobile drawer)
├── footer.php                # Site footer (WhatsApp, socials, copyright)
├── index.php                 # Blog index / archive fallback
├── front-page.php            # Home page
├── page.php                  # Generic page (renders the matching template part)
├── single.php                # Blog post
├── comments.php              # Native WordPress comments and reply form
├── archive.php / 404.php / search.php / sidebar.php
├── template-parts/
│   └── content-<slug>.php    # Verbatim content of every original page & post
├── inc/media.php             # Local avatars and background Media Library import
├── assets/
│   ├── css/theme.css         # All original shared + page + home styles (no data lost)
│   ├── css/motion.css        # Progressive scroll reveals and hover effects
│   ├── js/nav.js             # Navigation, filters and newsletter behavior
│   ├── js/legal.js           # "On this page" table of contents + scroll spy for legal pages
│   ├── js/motion.js          # Scroll reveals and reading progress
│   ├── images/               # Every original image, the local avatar fallback and the favicon set
│   └── fonts/                # DM Sans + Newsreader (ttf + woff2)
├── content/
│   ├── alexandra-content.xml # WXR import — loads all pages/posts into the DB
│   └── image-manifest.json   # Image titles, alt text and usage for Media Library
└── README.md
```

## How the data is preserved

The original site was exported as a static HTML workspace. This theme keeps **every word and every image**:

1. **Page & post copy** lives verbatim in `template-parts/content-<slug>.php`, so the site renders exactly as the original with **no database import required**.
2. **Images** are bundled in `assets/images/` (mapped 1:1 from the original by content hash, so nothing is dropped) and referenced through `get_template_directory_uri()`.
3. **Styling** is preserved in `assets/css/theme.css`, built from the original shared, home and inner-page stylesheets.
4. **Typography** (DM Sans / Newsreader) is loaded from the bundled font files in `assets/fonts/`; no external font service is required.
5. **Database option**: `content/alexandra-content.xml` is a standard WordPress WXR file. Import it (Tools → Import → WordPress) to populate the Pages and Posts in the database while the theme still styles them.

## Installation

1. Copy this repository's contents (with `style.css` at the top level) into `wp-content/themes/alexandra/`. If you download the GitHub ZIP, rename its top-level `Alexandra-<branch>` folder to `alexandra` before copying it; do not add another folder inside it.
2. In WordPress, go to **Appearance → Themes** and activate **Alexandra**.
3. (Recommended) Go to **Tools → Import → WordPress** and import `content/alexandra-content.xml` so the Pages/Posts exist in the database. Set the imported "Home" page as the static front page under **Settings → Reading**.
4. The theme renders correctly even **without** the import because each page falls back to its `template-parts/content-<slug>.php`. The bundled links also work with WordPress’s default permalink setting; if you import the content, edits made in WordPress are displayed instead of the bundled copy.
5. Existing installations that imported unmodified bundled content receive the refreshed Home, Podcast, Mentorship, Pilgrimages, Digital Offerings, Blog, Privacy Policy, Terms & Conditions, Private Sessions hero, Vedic Healing hero and six journal posts automatically, alongside the prior Reiki and Vedic Healing updates. Unmodified bundled content is migrated; custom WordPress editor content and titles are preserved. No re-import is necessary. Fresh imports also include the journal categories, tags and comment settings.
6. The Blog page always renders the theme's dynamic listing, so its layout updates on upgrade without editing the page in WordPress.

## Images and the old website

- All 45 image files used or retained by the theme are bundled in `assets/images/`. The manifest lists 39 files for optional Media Library import; theme-only assets (the favicons and Vedic Healing shrine hero) remain served directly from the theme. The theme and WXR reference local files rather than the old website.
- The theme also includes `author-avatar.png`, a neutral local avatar. The original journal markup pointed to Gravatar rather than an old-site photo; its image could not be retrieved. The bundled avatar is used instead for the journal author and for native comment avatars on the public site (custom avatar plugins can override it). The Spotify podcast player is still an external embed; it is not a site photo.
- On activation or an administrator’s next dashboard visit, WordPress schedules a copy of the 39 manifest-listed images into **Media → Library**. It processes small batches in the background; opening Media → Library also advances a batch. It does not overwrite existing uploads or re-import deleted attachments. The theme continues to serve the bundled originals even if the upload directory is unavailable. If an import fails, WordPress retries and shows a warning on the Media Library screen.
- Existing imported journal posts automatically replace only the known Gravatar author avatar, preserving custom editor content. The WXR and fallback templates already reference the local avatar. The website does not need the old site to remain online for its photos.

## Navigation

The primary menu is hard-coded in `functions.php` (`ara_nav_items()`) and mirrored in `header.php` (Home, About, Private Sessions, American Reiki Academy, Vedic Healing Center, Podcast, and an Explore dropdown with Spiritual Mentorship, Gatherings, Pilgrimages to India, Digital Offerings and Blog). You can also assign a WordPress menu to the **Primary Menu** location.

## Automatic cache management

`inc/cache.php` keeps caches fresh without manual steps:

- **Asset fingerprinting** — enqueued CSS/JS get a version string built from each file's modification time and size (`ara_asset_version()`), so editing `theme.css`, `motion.css`, `nav.js`, `legal.js` or `motion.js` automatically changes the query string and browsers fetch the new files. No more hand-editing `ALEXANDRA_VERSION` to bust the cache. Override with the `ara_asset_version` filter.
- **Purging on change** — publishing, editing, trashing or commenting on content, updating a menu, or saving the Customizer clears page caches held by common plugins (WP Super Cache, W3 Total Cache, WP Rocket, LiteSpeed Cache, Cache Enabler, WP Fastest Cache, Cloudflare, Breeze). Each purger is guarded, so anything not installed is skipped; other plugins can hook `ara_purge_page_caches`. Disable with the `ara_auto_purge_enabled` filter.
- **Manual trigger** — a **Clear Cache** item in the WP admin bar purges every supported page cache on demand (nonce-protected, admins only) and confirms with a ✓.
- **Direct deployments** — On requests reaching WordPress, the theme checks PHP, CSS and JS file contents at most once per five minutes after a successful check. The first check and changed fingerprints trigger a supported page-cache purge. If every public request is cached upstream, open the WordPress dashboard after the interval to trigger a check. Disable with `ara_auto_purge_enabled`.
- **Upgrade purges** — finishing a plugin, theme or core update, or switching themes, also clears page caches automatically.
- **Nightly sweep** — a daily WP-Cron event (`ara_daily_cache_clean`) deletes expired transients, purges page caches (`ara_nightly_purge_page_caches` filter) and flushes the persistent object cache if one is present (`ara_nightly_flush_object_cache` filter).

## Recent design updates

- **Favicon** — the site logo is used as the favicon (`favicon.ico`, 32/192/512 px PNGs and an Apple touch icon in `assets/images/`). A Site Icon chosen in the Customizer still takes precedence.
- **Home — Begin Your Journey** — the offering cards are now separated by a responsive gap (and a soft hover shadow) instead of sharing edges.
- **Vedic Healing Center** — the page hero uses the new garden-shrine photograph (`vedic-healing-center-shrine.jpg`).
- **Journal (blog)** — redesigned as an editorial page: soft gradient hero with the essay count, a sticky pill filter bar, one full-width featured essay, white article cards with large images, category labels, serif headlines, dates, reading times and "Read article" links, related reading cards on article pages, and a closing newsletter band. On phones the filters scroll horizontally so the sticky bar stays one line.
- **Privacy Policy & Terms & Conditions** — redesigned legal layout with a soft gradient hero, "last updated" meta, a sticky "On this page" table of contents with scroll spy, numbered sections, refined lists and a contact card.
- **Client feedback round** — the homepage hero restores the ALL CAPS credential line (18 px) and a 44 px name, both founder descriptions are 18 px black text, the two hero buttons share one dark-purple style, and every homepage button and card link lost its arrow. Cards show the photograph above the Title Case title, description and link; "Begin Your Journey" and "Spiritual Wealth Podcast" use the approved headings, and the Sanskrit prayer is 32 px Newsreader with an 18 px translation.
- **Homepage palette** — the homepage now uses the About page's pale lavender (`#F5F0FA` panels alternating with `#EEE8F8`); the exact shade is still open for a final decision.
- **Navigation** — Podcast moved into the primary menu before Explore and out of the Explore dropdown.
- **Footer** — only the two school names are set in ALL CAPS; the location line keeps upper- and lower-case lettering.
- **Podcast page** — rebuilt around the Spiritual Wealth artwork: "The Podcast" eyebrow, "Spiritual Wealth" title, byline, the approved teaching copy, the 155+ episodes / 106 countries / since 2023 stats line, an "Explore the Teachings" section, the Buzzsprout player and Apple Podcasts/Spotify links.
- **Device support** — responsive styles cover desktop, tablet and phone breakpoints, with mobile layout changes for the page heroes, cards, footer, legal pages, podcast player and navigation. Tap targets and form text are sized for touch devices. Static stylesheet checks do not replace rendered viewport testing; verify representative pages in a browser at phone, tablet and desktop widths after deployment.

## Notes

- The WhatsApp channel, Instagram, Facebook and YouTube links are preserved from the original site.
- General contact links use `mailto:hello@reikiacademy.org`; the Vedic Healing training inquiry links to `mailto:alexandrapj108@gmail.com` as on the current site.
- The theme is self-contained; no build or conversion step is required.
- The homepage newsletter form sends requests to the WordPress administration email. Configure WordPress mail delivery (for example, SMTP) so requests can be delivered; the `alexandra_newsletter_recipient` filter can override the recipient.
- The journal supports native WordPress comments and replies when comments are open. Blog category and tag filters work with or without JavaScript; category `reiki` and tag `reiki` are distinct.
- Scroll reveals, a reading-progress indicator, and subtle hover effects are progressive enhancements. They respect reduced-motion preferences; content stays visible without JavaScript. Add `data-ara-motion="off"` to a container to opt it out of scroll reveals.
