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

<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'alexandra' ); ?></a>
<header class="site-header<?php echo is_front_page() ? ' transparent' : ''; ?>">
  <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="American Reiki Academy home">
    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Alexandra_Savithri_Amba_logo.png' ); ?>" alt="American Reiki &amp; Sound Healing Academy logo" width="112" height="112">
  </a>
  <?php ara_render_nav(); ?>
  <button type="button" class="mobile-nav-toggle" aria-label="<?php echo esc_attr__( 'Open menu', 'alexandra' ); ?>" aria-expanded="false" aria-controls="mobileNavDrawer" data-open-label="<?php echo esc_attr__( 'Open menu', 'alexandra' ); ?>" data-close-label="<?php echo esc_attr__( 'Close menu', 'alexandra' ); ?>">
    <span></span><span></span><span></span>
  </button>
  <div class="mobile-nav-drawer" id="mobileNavDrawer" hidden>
    <?php ara_render_mobile_nav(); ?>
  </div>
</header>
