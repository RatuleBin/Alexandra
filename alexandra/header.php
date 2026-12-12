<?php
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
    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Alexandra_Savithri_Amba_logo.png' ); ?>" alt="American Reiki &amp; Sound Healing Academy logo">
  </a>
  <?php ara_render_nav(); ?>
  <button class="mobile-nav-toggle" aria-label="Open menu" aria-expanded="false" onclick="toggleMobileNav()">
    <span></span><span></span><span></span>
  </button>
  <div class="mobile-nav-drawer" id="mobileNavDrawer">
    <?php ara_render_mobile_nav(); ?>
  </div>
</header>
