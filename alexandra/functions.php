<?php
/**
 * Alexandra Theme functions and definitions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALEXANDRA_VERSION', '1.0.0' );

// Primary navigation definition (mirrors the original site structure).
function ara_nav_items() {
	return array(
		array( 'Home', '' ),
		array( 'About', 'about' ),
		array( 'Private Sessions', 'private-sessions' ),
		array( 'American Reiki Academy', 'reiki' ),
		array( 'Vedic Healing Center', 'vedic-healing' ),
		array( 'Explore', '#', array(
			array( 'Spiritual Mentorship', 'spiritual-mentorship' ),
			array( 'Gatherings', 'gatherings' ),
			array( 'Pilgrimages to India', 'pilgrimages-to-india' ),
			array( 'Spiritual Wealth Podcast', 'spiritual-wealth-podcast' ),
			array( 'Digital Offerings', 'digital-offerings' ),
			array( 'Blog', 'blog' ),
		) ),
	);
}

function ara_render_nav() {
	$items = ara_nav_items();
	$cur   = get_post_field( 'post_name', get_post() );
	echo '<nav class="main-nav" aria-label="Primary navigation">';
	foreach ( $items as $it ) {
		list( $label, $slug ) = $it;
		if ( isset( $it[2] ) ) {
			$active = ( $slug === '#' && in_array( $cur, array( 'spiritual-mentorship', 'gatherings', 'pilgrimages-to-india', 'spiritual-wealth-podcast', 'digital-offerings', 'blog' ), true ) ) ? ' active' : '';
			echo '<div class="nav-item has-dropdown">';
			echo '<a href="#" class="nav-link' . $active . '" aria-haspopup="true" aria-expanded="false">' . esc_html( $label ) . '<span class="nav-caret" aria-hidden="true"><svg viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg"><path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>';
			echo '<div class="dropdown-menu" role="menu">';
			foreach ( $it[2] as $sub ) {
				$sub_active = ( $cur === $sub[1] ) ? ' active' : '';
				echo '<a role="menuitem" class="dropdown-item' . $sub_active . '" href="' . esc_url( home_url( $sub[1] ) ) . '">' . esc_html( $sub[0] ) . '</a>';
			}
			echo '</div></div>';
		} else {
			$active = ( $cur === $slug ) ? ' active' : '';
			echo '<a class="nav-link' . $active . '" href="' . esc_url( home_url( $slug ) ) . '">' . esc_html( $label ) . '</a>';
		}
	}
	echo '</nav>';
}

function ara_render_mobile_nav() {
	$items = ara_nav_items();
	echo '<div class="mobile-nav-inner">';
	foreach ( $items as $it ) {
		list( $label, $slug ) = $it;
		if ( isset( $it[2] ) ) {
			echo '<div class="mobile-nav-group"><span class="mobile-nav-label">' . esc_html( $label ) . '</span>';
			foreach ( $it[2] as $sub ) {
				echo '<a class="mobile-nav-link sub" href="' . esc_url( home_url( $sub[1] ) ) . '">' . esc_html( $sub[0] ) . '</a>';
			}
			echo '</div>';
		} else {
			echo '<a class="mobile-nav-link" href="' . esc_url( home_url( $slug ) ) . '">' . esc_html( $label ) . '</a>';
		}
	}
	echo '</div>';
}

function alexandra_scripts() {
	wp_enqueue_style( 'alexandra-google-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&display=swap', array(), null );
	wp_enqueue_style( 'alexandra-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), ALEXANDRA_VERSION );
	wp_enqueue_script( 'alexandra-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), ALEXANDRA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'alexandra_scripts' );

function alexandra_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'caption', 'comment-form', 'comment-list', 'gallery', 'search-form', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 300,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'menus' );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'alexandra' ),
		'footer'  => __( 'Footer Menu', 'alexandra' ),
	) );
}
add_action( 'after_setup_theme', 'alexandra_setup' );

function alexandra_widgets() {
	register_sidebar( array(
		'name'          => __( 'Footer Widget Area', 'alexandra' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'alexandra_widgets' );
