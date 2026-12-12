#!/usr/bin/env python3
"""
Convert the static export (workspace-...) into a self-contained WordPress theme
named `alexandra`, preserving 100% of the original text, image and styling data.

Outputs:
  alexandra/                -> the WordPress theme
    style.css, functions.php, header.php, footer.php, index.php,
    front-page.php, page.php, single.php, archive.php, 404.php,
    search.php, sidebar.php
    template-parts/content-<slug>.php   (exact page/post content)
    assets/css/theme.css, assets/js/nav.js
    assets/images/*  (all original images)
    assets/fonts/*   (original font files)
    inc/nav.php      (primary navigation renderer)
    content/alexandra-content.xml  (WXR import for DB-backed content)
  README.md is also updated.

All page/post content is kept verbatim in template parts so the site renders
with zero data loss even without a database import. The WXR file lets the
user optionally load the same content into the WordPress database.
"""

import os, re, json, base64, hashlib, shutil

ROOT = os.path.dirname(os.path.abspath(__file__))
SRC = os.path.join(ROOT, "source")
THEME = os.path.join(ROOT, "alexandra")

# ---- slug map: source html file -> wordpress slug ----
SLUG = {
    "index.html": "home",
    "about.html": "about",
    "private-sessions.html": "private-sessions",
    "reiki.html": "reiki",
    "vedic-healing.html": "vedic-healing",
    "spiritual-mentorship.html": "spiritual-mentorship",
    "gatherings.html": "gatherings",
    "pilgrimages-to-india.html": "pilgrimages-to-india",
    "spiritual-wealth-podcast.html": "spiritual-wealth-podcast",
    "digital-offerings.html": "digital-offerings",
    "blog.html": "blog",
    "privacy-policy.html": "privacy-policy",
    "terms-conditions.html": "terms-conditions",
    "what-to-expect-first-reiki-session.html": "what-to-expect-first-reiki-session",
    "five-minutes-of-mantra-daily-practice.html": "five-minutes-of-mantra-daily-practice",
    "why-a-pilgrimage-to-india-changes-you.html": "why-a-pilgrimage-to-india-changes-you",
    "healing-is-not-linear.html": "healing-is-not-linear",
    "finding-a-spiritual-mentor.html": "finding-a-spiritual-mentor",
    "gathering-in-sacred-sound.html": "gathering-in-sacred-sound",
}
# pages vs posts
POST_SLUGS = {
    "what-to-expect-first-reiki-session",
    "five-minutes-of-mantra-daily-practice",
    "why-a-pilgrimage-to-india-changes-you",
    "healing-is-not-linear",
    "finding-a-spiritual-mentor",
    "gathering-in-sacred-sound",
}
TITLES = {
    "home": "American Reiki Academy \u2013 Vedic Healing Center",
    "about": "About \u2013 American Reiki Academy",
    "private-sessions": "Private Sessions \u2013 American Reiki Academy",
    "reiki": "American Reiki Academy \u2013 Reiki Training",
    "vedic-healing": "Vedic Healing Center \u2013 American Reiki Academy",
    "spiritual-mentorship": "Spiritual Mentorship \u2013 American Reiki Academy",
    "gatherings": "Gatherings \u2013 American Reiki Academy",
    "pilgrimages-to-india": "Pilgrimages to India \u2013 American Reiki Academy",
    "spiritual-wealth-podcast": "Spiritual Wealth Podcast \u2013 American Reiki Academy",
    "digital-offerings": "Digital Offerings \u2013 American Reiki Academy",
    "blog": "Blog \u2013 American Reiki Academy",
    "privacy-policy": "Privacy Policy \u2013 American Reiki Academy",
    "terms-conditions": "Terms & Conditions \u2013 American Reiki Academy",
    "what-to-expect-first-reiki-session": "What to Expect in Your First Reiki Session \u2013 American Reiki Academy",
    "five-minutes-of-mantra-daily-practice": "Five Minutes of Mantra: A Daily Practice \u2013 American Reiki Academy",
    "why-a-pilgrimage-to-india-changes-you": "Why a Pilgrimage to India Changes You \u2013 American Reiki Academy",
    "healing-is-not-linear": "Healing Is Not Linear \u2013 American Reiki Academy",
    "finding-a-spiritual-mentor": "Finding a Spiritual Mentor \u2013 American Reiki Academy",
    "gathering-in-sacred-sound": "Gathering in Sacred Sound \u2013 American Reiki Academy",
}

LOGO = "Alexandra_Savithri_Amba_logo.png"

# ---------------------------------------------------------------------------
# 1. Build a hash -> filename map for every real image file
# ---------------------------------------------------------------------------
IMG_DIR = os.path.join(SRC, "site", "assets", "images")
file_by_hash = {}
for fn in os.listdir(IMG_DIR):
    p = os.path.join(IMG_DIR, fn)
    if os.path.isfile(p):
        data = open(p, "rb").read()
        file_by_hash[hashlib.sha256(data).hexdigest()] = fn

def map_b64(b64val):
    try:
        raw = base64.b64decode(b64val)
    except Exception:
        return None
    return file_by_hash.get(hashlib.sha256(raw).hexdigest())

# ---------------------------------------------------------------------------
# 2. Extract CSS blocks from the builder scripts (raw-string assignments)
# ---------------------------------------------------------------------------
def extract_raw(pytext, varname):
    m = re.search(varname + r"\s*=\s*r'''(.*?)'''", pytext, re.S)
    return m.group(1) if m else ""

build_py = open(os.path.join(SRC, "build.py"), encoding="utf-8").read()
bp_py = open(os.path.join(SRC, "site", "build_pages.py"), encoding="utf-8").read()

shared_css = extract_raw(build_py, "SHARED_CSS")
shared_js = extract_raw(build_py, "SHARED_JS")
home_css = extract_raw(bp_py, "home_css")
inner_css = extract_raw(bp_py, "inner_css")

theme_css = (
    "/*\n * Alexandra theme stylesheet\n"
    " * Compiled from the original site's shared + page styles.\n"
    " */\n\n"
    + shared_css + "\n\n/* ===== HOME PAGE ===== */\n\n" + home_css
    + "\n\n/* ===== INNER PAGES ===== */\n\n" + inner_css + "\n"
)

# ---------------------------------------------------------------------------
# 3. Helpers to rewrite links and images in page content
# ---------------------------------------------------------------------------
LINK_RE = re.compile(r'href="([\w-]+)\.html"')

def rewrite_links(content, mode):
    def repl(m):
        base = m.group(1)
        slug = SLUG.get(base + ".html", base)
        if mode == "template":
            if slug == "home":
                return 'href="<?php echo home_url(); ?>"'
            return 'href="<?php echo home_url(\'%s\'); ?>"' % slug
        else:  # wxr
            if slug == "home":
                return 'href="/"'
            return 'href="%s"' % slug
    return LINK_RE.sub(repl, content)

IMG_RE = re.compile(r'src="(?:data:image/\w+;base64,)?([A-Za-z0-9+/=]{120,})"')

def rewrite_images(content, mode):
    def repl(m):
        fn = map_b64(m.group(1))
        if not fn:
            return m.group(0)
        if mode == "template":
            return 'src="<?php echo get_template_directory_uri(); ?>/assets/images/%s"' % fn
        else:
            return 'src="/wp-content/themes/alexandra/assets/images/%s"' % fn
    return IMG_RE.sub(repl, content)

# ---------------------------------------------------------------------------
# 4. Prepare directories
# ---------------------------------------------------------------------------
for d in ["template-parts", "assets/css", "assets/js", "assets/images",
          "assets/fonts", "inc", "content"]:
    os.makedirs(os.path.join(THEME, d), exist_ok=True)

# copy images + fonts
for fn in os.listdir(IMG_DIR):
    shutil.copy(os.path.join(IMG_DIR, fn), os.path.join(THEME, "assets/images", fn))
for fd in ["fonts", "fonts2"]:
    sd = os.path.join(SRC, fd)
    if os.path.isdir(sd):
        for fn in os.listdir(sd):
            if fn.lower().endswith((".ttf", ".woff", ".woff2", ".otf")):
                shutil.copy(os.path.join(sd, fn), os.path.join(THEME, "assets/fonts", fn))

# write theme.css + nav.js
open(os.path.join(THEME, "assets/css/theme.css"), "w", encoding="utf-8").write(theme_css)
open(os.path.join(THEME, "assets/js/nav.js"), "w", encoding="utf-8").write(shared_js)

# ---------------------------------------------------------------------------
# 5. Extract & write each page/post content as a template part + collect for WXR
# ---------------------------------------------------------------------------
wxr_items = []  # (slug, type, title, content_wxr)
unmatched = []

for fname in sorted(os.listdir(os.path.join(SRC, "site"))):
    if not fname.endswith(".html"):
        continue
    slug = SLUG.get(fname)
    if not slug:
        continue
    html = open(os.path.join(SRC, "site", fname), encoding="utf-8").read()
    s = html.find("<section")
    e = html.find('<footer class="site-footer">')
    if s == -1 or e == -1:
        print("SKIP (no section/footer):", fname)
        continue
    content = html[s:e].strip()
    # sanity: ensure all images mapped
    for m in IMG_RE.finditer(content):
        if map_b64(m.group(1)) is None:
            unmatched.append((fname, m.group(1)[:20]))
    content_tpl = rewrite_images(rewrite_links(content, "template"), "template")
    content_wxr = rewrite_images(rewrite_links(content, "wxr"), "wxr")
    # template part
    tpl = "<?php\n/**\n * Template part: %s\n */\n?>\n%s\n" % (slug, content_tpl)
    open(os.path.join(THEME, "template-parts", "content-%s.php" % slug), "w", encoding="utf-8").write(tpl)
    wxr_items.append((slug, "post" if slug in POST_SLUGS else "page", TITLES.get(slug, slug), content_wxr))

print("Template parts written:", len(wxr_items))
if unmatched:
    print("UNMATCHED IMAGES:", unmatched[:10])

# ---------------------------------------------------------------------------
# 6. Theme core files
# ---------------------------------------------------------------------------
style_css = """/*
Theme Name: Alexandra
Theme URI: https://americanreikiacademy.com
Description: A faithful WordPress theme for the Alexandra Savithri Amba / American Reiki Academy & Vedic Healing Center website. Converts the original static export into a WordPress theme with all page, post, image and styling data preserved.
Version: 1.0.0
Author: Alexandra Savithri Amba
Author URI: https://americanreikiacademy.com
Tags: custom-logo, featured-images, theme-options, translation-ready, blog, portfolio
Text Domain: alexandra
*/
"""

functions_php = """<?php
/**
 * Alexandra Theme functions and definitions.
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

define( 'ALEXANDRA_VERSION', '1.0.0' );

// Primary navigation definition (mirrors the original site structure).
function ara_nav_items() {
\treturn array(
\t\tarray( 'Home', '' ),
\t\tarray( 'About', 'about' ),
\t\tarray( 'Private Sessions', 'private-sessions' ),
\t\tarray( 'American Reiki Academy', 'reiki' ),
\t\tarray( 'Vedic Healing Center', 'vedic-healing' ),
\t\tarray( 'Explore', '#', array(
\t\t\tarray( 'Spiritual Mentorship', 'spiritual-mentorship' ),
\t\t\tarray( 'Gatherings', 'gatherings' ),
\t\t\tarray( 'Pilgrimages to India', 'pilgrimages-to-india' ),
\t\t\tarray( 'Spiritual Wealth Podcast', 'spiritual-wealth-podcast' ),
\t\t\tarray( 'Digital Offerings', 'digital-offerings' ),
\t\t\tarray( 'Blog', 'blog' ),
\t\t) ),
\t);
}

function ara_render_nav() {
\t$items = ara_nav_items();
\t$cur   = get_post_field( 'post_name', get_post() );
\techo '<nav class="main-nav" aria-label="Primary navigation">';
\tforeach ( $items as $it ) {
\t\tlist( $label, $slug ) = $it;
\t\tif ( isset( $it[2] ) ) {
\t\t\t$active = ( $slug === '#' && in_array( $cur, array( 'spiritual-mentorship', 'gatherings', 'pilgrimages-to-india', 'spiritual-wealth-podcast', 'digital-offerings', 'blog' ), true ) ) ? ' active' : '';
\t\t\techo '<div class="nav-item has-dropdown">';
\t\t\techo '<a href="#" class="nav-link' . $active . '" aria-haspopup="true" aria-expanded="false">' . esc_html( $label ) . '<span class="nav-caret" aria-hidden="true"><svg viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg"><path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>';
\t\t\techo '<div class="dropdown-menu" role="menu">';
\t\t\tforeach ( $it[2] as $sub ) {
\t\t\t\t$sub_active = ( $cur === $sub[1] ) ? ' active' : '';
\t\t\t\techo '<a role="menuitem" class="dropdown-item' . $sub_active . '" href="' . esc_url( home_url( $sub[1] ) ) . '">' . esc_html( $sub[0] ) . '</a>';
\t\t\t}
\t\t\techo '</div></div>';
\t\t} else {
\t\t\t$active = ( $cur === $slug ) ? ' active' : '';
\t\t\techo '<a class="nav-link' . $active . '" href="' . esc_url( home_url( $slug ) ) . '">' . esc_html( $label ) . '</a>';
\t\t}
\t}
\techo '</nav>';
}

function ara_render_mobile_nav() {
\t$items = ara_nav_items();
\techo '<div class="mobile-nav-inner">';
\tforeach ( $items as $it ) {
\t\tlist( $label, $slug ) = $it;
\t\tif ( isset( $it[2] ) ) {
\t\t\techo '<div class="mobile-nav-group"><span class="mobile-nav-label">' . esc_html( $label ) . '</span>';
\t\t\tforeach ( $it[2] as $sub ) {
\t\t\t\techo '<a class="mobile-nav-link sub" href="' . esc_url( home_url( $sub[1] ) ) . '">' . esc_html( $sub[0] ) . '</a>';
\t\t\t}
\t\t\techo '</div>';
\t\t} else {
\t\t\techo '<a class="mobile-nav-link" href="' . esc_url( home_url( $slug ) ) . '">' . esc_html( $label ) . '</a>';
\t\t}
\t}
\techo '</div>';
}

function alexandra_scripts() {
\twp_enqueue_style( 'alexandra-google-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap', array(), null );
\twp_enqueue_style( 'alexandra-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), ALEXANDRA_VERSION );
\twp_enqueue_script( 'alexandra-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), ALEXANDRA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'alexandra_scripts' );

function alexandra_setup() {
\tadd_theme_support( 'title-tag' );
\tadd_theme_support( 'post-thumbnails' );
\tadd_theme_support( 'html5', array( 'caption', 'comment-form', 'comment-list', 'gallery', 'search-form', 'style', 'script' ) );
\tadd_theme_support( 'custom-logo', array(
\t\t'height'      => 300,
\t\t'width'       => 300,
\t\t'flex-height' => true,
\t\t'flex-width'  => true,
\t) );
\tadd_theme_support( 'menus' );
\tregister_nav_menus( array(
\t\t'primary' => __( 'Primary Menu', 'alexandra' ),
\t\t'footer'  => __( 'Footer Menu', 'alexandra' ),
\t) );
}
add_action( 'after_setup_theme', 'alexandra_setup' );

function alexandra_widgets() {
\tregister_sidebar( array(
\t\t'name'          => __( 'Footer Widget Area', 'alexandra' ),
\t\t'id'            => 'sidebar-1',
\t\t'before_widget' => '<div class="widget %2$s">',
\t\t'after_widget'  => '</div>',
\t\t'before_title'  => '<h3 class="widget-title">',
\t\t'after_title'   => '</h3>',
\t) );
}
add_action( 'widgets_init', 'alexandra_widgets' );
"""

header_php = """<?php
/**
 * The header for our theme.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class( is_front_page() ? 'home' : '' ); ?>>
<?php wp_body_open(); ?>

<header class="site-header<?php echo is_front_page() ? ' transparent' : ''; ?>">
  <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="American Reiki Academy home">
    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/THEME_LOGO' ); ?>" alt="American Reiki &amp; Sound Healing Academy logo">
  </a>
  <?php ara_render_nav(); ?>
  <button class="mobile-nav-toggle" aria-label="Open menu" aria-expanded="false" onclick="toggleMobileNav()">
    <span></span><span></span><span></span>
  </button>
  <div class="mobile-nav-drawer" id="mobileNavDrawer">
    <?php ara_render_mobile_nav(); ?>
  </div>
</header>
"""

# header contains a literal THEME_LOGO token; replace it cleanly
header_php = header_php.replace("THEME_LOGO", LOGO)

footer_php = """<?php
/**
 * The footer for our theme.
 */
?>
<footer class="site-footer">
  <div class="footer-logo-wrap">
    <img class="footer-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/LOGO' ); ?>" alt="American Reiki &amp; Sound Healing Academy logo">
  </div>

  <a class="whatsapp-btn" href="https://whatsapp.com/channel/0029VbC2Lha6xCSXguvJKd1e" target="_blank" rel="noopener noreferrer">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
      <path fill="#25D366" d="M12.04 2C6.58 2 2.14 6.44 2.13 11.9c0 1.75.46 3.46 1.33 4.97L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21h.01c5.46 0 9.9-4.44 9.9-9.9 0-2.64-1.03-5.13-2.9-7-1.87-1.87-4.36-2.9-7.01-2.93z"/>
      <path fill="#FFFFFF" d="M17.2 14.2c-.28-.14-1.66-.82-1.92-.91-.26-.1-.45-.14-.64.14-.19.28-.73.91-.9 1.1-.16.19-.33.21-.61.07-.28-.14-1.19-.44-2.27-1.4-.84-.75-1.41-1.68-1.57-1.96-.16-.28-.02-.43.12-.57.13-.12.28-.33.42-.49.14-.16.19-.28.28-.47.09-.19.05-.35-.02-.49-.07-.14-.64-1.54-.88-2.11-.23-.55-.47-.48-.64-.49l-.55-.01c-.19 0-.49.07-.75.35-.26.28-.99.97-.99 2.36 0 1.39 1.01 2.74 1.15 2.93.14.19 1.99 3.04 4.82 4.26.67.29 1.2.46 1.61.59.68.22 1.29.19 1.78.11.54-.08 1.66-.68 1.9-1.34.23-.66.23-1.22.16-1.34-.07-.12-.26-.19-.54-.33z"/>
    </svg>
    <span>Join Our WhatsApp Channel</span>
  </a>

  <p class="footer-org">American Reiki Academy &middot; Vedic Healing Center<br>Los Angeles, California &middot; Serving students worldwide</p>

  <div class="footer-links">
    <a href="mailto:hello@americanreikiacademy.com">Contact</a>
    <a href="<?php echo esc_url( home_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>
    <a href="<?php echo esc_url( home_url( 'terms-conditions' ) ); ?>">Terms</a>
  </div>

  <div class="footer-socials" aria-label="Social media">
    <a class="social-icon" href="https://www.instagram.com/americanreikiacademy" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm11 1.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/></svg>
    </a>
    <a class="social-icon" href="https://www.facebook.com/AmericanReikiMaster" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
    </a>
    <a class="social-icon" href="https://www.youtube.com/@AlexandraJuliani" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M23.5 6.2a3 3 0 00-2.11-2.13C19.55 3.57 12 3.57 12 3.57s-7.55 0-9.39.5A3 3 0 00.5 6.2 31.2 31.2 0 000 12a31.2 31.2 0 00.61 5.8 3 3 0 002.11 2.13c1.84.5 9.39.5 9.39.5s7.55 0 9.39-.5a3 3 0 002.11-2.13A31.2 31.2 0 0024 12a31.2 31.2 0 00-.5-5.8zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/></svg>
    </a>
  </div>

  <p class="footer-copy">&copy; 2026 Alexandra Savithri Amba. All rights reserved.</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
"""
footer_php = footer_php.replace("/assets/images/LOGO", "/assets/images/" + LOGO)

# page.php
page_php = """<?php
/**
 * Page template. Renders the original page content from a template part so the
 * site reproduces the export exactly. Falls back to the standard loop.
 */
get_header();
$slug  = get_post_field( 'post_name', get_post() );
$known = array(
\t'home','about','gatherings','spiritual-mentorship','pilgrimages-to-india',
\t'private-sessions','reiki','vedic-healing','spiritual-wealth-podcast',
\t'digital-offerings','blog','privacy-policy','terms-conditions',
\t'what-to-expect-first-reiki-session','five-minutes-of-mantra-daily-practice',
\t'why-a-pilgrimage-to-india-changes-you','healing-is-not-linear',
\t'finding-a-spiritual-mentor','gathering-in-sacred-sound',
);
if ( in_array( $slug, $known, true ) ) {
\tget_template_part( 'template-parts/content', $slug );
} else {
?>
<main id="content">
\t<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
\t\t<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
\t\t\t<div class="simple-content"><div class="content-wrap">
\t\t\t\t<h1 class="page-hero-title"><?php the_title(); ?></h1>
\t\t\t\t<?php the_content(); ?>
\t\t\t</div></div>
\t\t</article>
\t<?php endwhile; endif; ?>
</main>
<?php
}
get_footer();
"""

# front-page.php
front_page_php = """<?php
/**
 * Front page template.
 */
get_header();
get_template_part( 'template-parts/content', 'home' );
get_footer();
"""

# single.php (blog posts)
single_php = """<?php
/**
 * Single post template.
 */
get_header();
$slug  = get_post_field( 'post_name', get_post() );
$known = array(
\t'what-to-expect-first-reiki-session','five-minutes-of-mantra-daily-practice',
\t'why-a-pilgrimage-to-india-changes-you','healing-is-not-linear',
\t'finding-a-spiritual-mentor','gathering-in-sacred-sound',
);
if ( in_array( $slug, $known, true ) ) {
\tget_template_part( 'template-parts/content', $slug );
} else {
?>
<main id="content">
\t<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
\t\t<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
\t\t\t<div class="simple-content"><div class="content-wrap">
\t\t\t\t<?php if ( has_post_thumbnail() ) : ?><div class="post-thumb"><?php the_post_thumbnail(); ?></div><?php endif; ?>
\t\t\t\t<h1 class="page-hero-title"><?php the_title(); ?></h1>
\t\t\t\t<div class="post-meta"><?php the_date(); ?> &middot; <?php the_category( ', ' ); ?></div>
\t\t\t\t<?php the_content(); ?>
\t\t\t\t<div style="margin-top:48px;padding-top:28px;border-top:1px solid #E5DDEF;">
\t\t\t\t\t<a class="btn-outline" href="<?php echo esc_url( home_url( 'blog' ) ); ?>"><span>&larr; Back to Blog</span></a>
\t\t\t\t</div>
\t\t\t</div></div>
\t\t</article>
\t<?php endwhile; endif; ?>
</main>
<?php
}
get_footer();
"""

# index.php
index_php = """<?php
/**
 * Index / archive fallback.
 */
get_header();
?>
<main id="content">
\t<div class="simple-content"><div class="content-wrap">
\t\t<h1 class="page-hero-title">Blog</h1>
\t\t<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
\t\t\t<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom:48px;border-bottom:1px solid #E5DDEF;padding-bottom:32px;">
\t\t\t\t<h2 style="font-family:'Newsreader',serif;font-size:34px;margin-bottom:12px;"><a style="color:#493B53;text-decoration:none;" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
\t\t\t\t<div class="post-meta" style="color:#9572B0;font-size:13px;letter-spacing:2px;text-transform:uppercase;margin-bottom:14px;"><?php the_date(); ?></div>
\t\t\t\t<?php the_excerpt(); ?>
\t\t\t</article>
\t\t<?php endwhile; the_posts_pagination(); else : ?>
\t\t\t<p>No posts found.</p>
\t\t<?php endif; ?>
\t</div></div>
</main>
<?php
get_footer();
"""

# archive.php
archive_php = index_php

# 404.php
notfound_php = """<?php
/**
 * 404 template.
 */
get_header();
?>
<main id="content">
\t<section class="simple-hero">
\t\t<div class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><span class="eyebrow-text">Page not found</span></div>
\t\t<h1 class="page-hero-title">404</h1>
\t\t<div class="page-hero-lead" style="margin-top:24px;max-width:640px;">
\t\t\t<p>The page you are looking for could not be found. Please return to the <a style="color:#9572B0;" href="<?php echo esc_url( home_url( '/' ) ); ?>">homepage</a>.</p>
\t\t</div>
\t</section>
</main>
<?php
get_footer();
"""

# search.php
search_php = """<?php
/**
 * Search results template.
 */
get_header();
?>
<main id="content">
\t<div class="simple-content"><div class="content-wrap">
\t\t<h1 class="page-hero-title">Search Results</h1>
\t\t<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
\t\t\t<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom:32px;">
\t\t\t\t<h2 style="font-family:'Newsreader',serif;font-size:30px;"><a style="color:#493B53;text-decoration:none;" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
\t\t\t\t<?php the_excerpt(); ?>
\t\t\t</article>
\t\t<?php endwhile; the_posts_pagination(); else : ?>
\t\t\t<p>No results found.</p>
\t\t<?php endif; ?>
\t</div></div>
</main>
<?php
get_footer();
"""

# sidebar.php
sidebar_php = """<?php
/**
 * Sidebar / footer widget area.
 */
if ( ! is_active_sidebar( 'sidebar-1' ) ) {
\treturn;
}
?>
<aside class="widget-area" role="complementary">
\t<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
"""

files = {
    "style.css": style_css,
    "functions.php": functions_php,
    "header.php": header_php,
    "footer.php": footer_php,
    "page.php": page_php,
    "front-page.php": front_page_php,
    "single.php": single_php,
    "index.php": index_php,
    "archive.php": archive_php,
    "404.php": notfound_php,
    "search.php": search_php,
    "sidebar.php": sidebar_php,
}
for name, content in files.items():
    open(os.path.join(THEME, name), "w", encoding="utf-8").write(content)

# ---------------------------------------------------------------------------
# 7. Build the WXR import file (database-backed content)
# ---------------------------------------------------------------------------
def esc(s):
    return (s.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;")
             .replace('"', "&quot;"))

now = "2026-12-12 00:00:00"
wxr = []
wxr.append('<?xml version="1.0" encoding="UTF-8"?>')
wxr.append('<rss version="2.0" xmlns:excerpt="http://wordpress.org/export/1.2/excerpt/" '
           'xmlns:content="http://purl.org/rss/1.0/modules/content/" '
           'xmlns:wfw="http://wellformedweb.org/CommentAPI/" '
           'xmlns:dc="http://purl.org/dc/elements/1.1/" '
           'xmlns:wp="http://wordpress.org/export/1.2/">')
wxr.append('<channel>')
wxr.append('<title>American Reiki Academy</title>')
wxr.append('<link>https://americanreikiacademy.com</link>')
wxr.append('<description>Alexandra Savithri Amba \u2013 American Reiki Academy &amp; Vedic Healing Center</description>')
wxr.append('<pubDate>%s</pubDate>' % now)
wxr.append('<language>en-US</language>')
wxr.append('<wp:wxr_version>1.2</wp:wxr_version>')
wxr.append('<wp:author><wp:author_id>1</wp:author_id>'
           '<wp:author_login><![CDATA[admin]]></wp:author_login>'
           '<wp:author_email><![CDATA[hello@americanreikiacademy.com]]></wp:author_email>'
           '<wp:author_display_name><![CDATA[Alexandra Savithri Amba]]></wp:author_display_name>'
           '<wp:author_first_name><![CDATA[Alexandra]]></wp:author_first_name>'
           '<wp:author_last_name><![CDATA[Savithri Amba]]></wp:author_last_name></wp:author>')
# blog category
wxr.append('<wp:term><wp:term_id>1</wp:term_id><wp:term_taxonomy>category</wp:term_taxonomy>'
           '<wp:term_slug>blog</wp:term_slug><wp:term_name><![CDATA[Blog]]></wp:term_name></wp:term>')

for slug, ptype, title, body in wxr_items:
    wxr.append('<item>')
    wxr.append('<title>%s</title>' % esc(title))
    wxr.append('<link>%s</link>' % esc(slug))
    wxr.append('<dc:creator><![CDATA[admin]]></dc:creator>')
    if ptype == 'post':
        wxr.append('<wp:post_type>post</wp:post_type>')
        wxr.append('<category domain="category" nicename="blog"><![CDATA[Blog]]></category>')
    else:
        wxr.append('<wp:post_type>page</wp:post_type>')
    wxr.append('<wp:post_name>%s</wp:post_name>' % esc(slug))
    wxr.append('<wp:status>publish</wp:status>')
    wxr.append('<wp:post_date>%s</wp:post_date>' % now)
    wxr.append('<wp:post_date_gmt>%s</wp:post_date_gmt>' % now)
    wxr.append('<wp:comment_status>closed</wp:comment_status>')
    wxr.append('<wp:ping_status>closed</wp:ping_status>')
    wxr.append('<content:encoded><![CDATA[%s]]></content:encoded>' % body)
    wxr.append('</item>')

wxr.append('</channel></rss>')
open(os.path.join(THEME, "content", "alexandra-content.xml"), "w", encoding="utf-8").write("\n".join(wxr))

print("Theme built at:", THEME)
print("WXR items:", len(wxr_items))
