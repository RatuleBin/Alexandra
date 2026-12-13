<?php
/**
 * Alexandra Theme functions and definitions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALEXANDRA_VERSION', '1.2.1' );

/*
 * Temporary diagnostic. Request any URL with ?ara_diag=1 to receive the PHP
 * error that a fatal page (e.g. /vedic-healing/) is throwing. Remove after use.
 */
if ( isset( $_GET['ara_diag'] ) ) {
	ini_set( 'display_errors', '1' );
	error_reporting( E_ALL );
	$GLOBALS['ara_diag_trace'] = array();
	register_shutdown_function( function () {
		$error = error_get_last();
		$lines = array();
		$lines[] = 'REQUEST_URI: ' . ( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '' );
		$lines[] = 'MEMORY: ' . memory_get_peak_usage( true );
		$lines[] = 'IS_404: ' . ( function_exists( 'is_404' ) && is_404() ? 'yes' : 'no' );
		if ( function_exists( 'ara_current_slug' ) ) {
			$lines[] = 'SLUG: ' . ara_current_slug();
		}
		if ( $error ) {
			$lines[] = 'FATAL TYPE: ' . $error['type'];
			$lines[] = 'FATAL MSG: ' . $error['message'];
			$lines[] = 'FATAL FILE: ' . $error['file'] . ':' . $error['line'];
		} else {
			$lines[] = 'FATAL: none';
		}
		$lines[] = 'TRACE: ' . implode( ' > ', (array) $GLOBALS['ara_diag_trace'] );
		$payload = implode( "\n", $lines ) . "\n";
		update_option( 'ara_diag_last', $payload, false );
		update_option( 'ara_diag_theme_dir_writable', is_writable( get_template_directory() ) ? 'yes' : 'no', false );
		$uploads = wp_upload_dir( null, false );
		update_option( 'ara_diag_uploads', wp_json_encode( array( 'error' => isset( $uploads['error'] ) ? $uploads['error'] : '', 'basedir' => isset( $uploads['basedir'] ) ? $uploads['basedir'] : '', 'writable' => ! empty( $uploads['basedir'] ) && is_writable( $uploads['basedir'] ) ) ), false );
		http_response_code( 200 );
		echo "\n<!--ARA_DIAG\n" . $payload . "ARA_DIAG-->\n";
	} );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'ara-diag/v1', '/log', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			return array(
				'last'     => get_option( 'ara_diag_last', 'EMPTY' ),
				'steps'    => get_option( 'ara_diag_steps', 'EMPTY' ),
				'writable' => get_option( 'ara_diag_theme_dir_writable', 'n/a' ),
				'uploads'  => get_option( 'ara_diag_uploads', 'n/a' ),
				'version'  => ALEXANDRA_VERSION,
			);
		},
	) );
} );

function ara_diag_mark( $label ) {
	if ( ! isset( $_GET['ara_diag'] ) ) {
		return;
	}
	if ( isset( $GLOBALS['ara_diag_trace'] ) ) {
		$GLOBALS['ara_diag_trace'][] = $label;
	}
	// Write immediately so progress survives a hard crash (OOM / timeout).
	$existing = get_option( 'ara_diag_steps', '' );
	$existing = is_string( $existing ) ? $existing : '';
	update_option( 'ara_diag_steps', $existing . gmdate( 'H:i:s' ) . ' ' . $label . "\n", false );
}

ara_diag_mark( 'functions.php loaded' );

function ara_content_pages() {
	return array(
		'home' => 'Alexandra Savithri Amba',
		'about' => 'About',
		'private-sessions' => 'Private Sessions',
		'reiki' => 'American Reiki Academy',
		'vedic-healing' => 'Vedic Healing',
		'spiritual-mentorship' => 'Spiritual Mentorship',
		'gatherings' => 'Gatherings',
		'pilgrimages-to-india' => 'Pilgrimages to India',
		'spiritual-wealth-podcast' => 'Spiritual Wealth Podcast',
		'digital-offerings' => 'Digital Offerings',
		'blog' => 'Blog',
		'privacy-policy' => 'Privacy Policy',
		'terms-conditions' => 'Terms & Conditions',
	);
}

function ara_content_posts() {
	return array(
		'what-to-expect-first-reiki-session' => 'What to Expect in Your First Reiki Session',
		'five-minutes-of-mantra-daily-practice' => 'Five Minutes of Mantra: A Simple Daily Practice',
		'why-a-pilgrimage-to-india-changes-you' => 'Why a Pilgrimage to India Stays With You',
		'healing-is-not-linear' => 'Healing Is Not Linear',
		'finding-a-spiritual-mentor' => 'Do You Need a Spiritual Mentor?',
		'gathering-in-sacred-sound' => 'Gathering in Sacred Sound',
	);
}

function ara_blog_categories() {
	return array(
		'gatherings-journeys' => 'Gatherings & Journeys',
		'reiki' => 'Reiki',
		'spiritual-practice' => 'Spiritual Practice',
		'vedic-healing' => 'Vedic Healing',
	);
}

function ara_blog_articles() {
	return array(
		'gathering-in-sacred-sound' => array(
			'category' => 'gatherings-journeys', 'tag' => 'gatherings', 'image' => 'photo-1778694276944-66df489166e6.jpg', 'alt' => 'Gatherings',
			'excerpt' => 'Meditation, mantra and sacred sound feel different when shared. Here is what a gathering is like, and why practicing in community matters.',
			'grid' => 'Meditation, mantra and sacred sound feel different when shared. Here is what a gathering is like, and why practicing in community matters.',
			'related' => 'Meditation, mantra and sacred sound feel different when shared. Here is what a gathering is like, and why…',
			'next' => array( 'why-a-pilgrimage-to-india-changes-you', 'finding-a-spiritual-mentor', 'healing-is-not-linear' ),
		),
		'finding-a-spiritual-mentor' => array(
			'category' => 'spiritual-practice', 'tag' => 'mentorship', 'image' => 'photo-1522075782449-e45a34f1ddfbcropentropycstinysrgbfitcropfmjpgq85w1100ext-2.jpg', 'alt' => 'Mentorship',
			'excerpt' => 'When books and classes are no longer enough, personal guidance can help. Here is what a spiritual mentor offers and how to know if the time is right.',
			'grid' => 'When books and classes are no longer enough, personal guidance can help. Here is what a spiritual mentor offers and how to…',
			'related' => 'When books and classes are no longer enough, personal guidance can help. Here is what a spiritual mentor…',
			'next' => array( 'gathering-in-sacred-sound', 'healing-is-not-linear', 'why-a-pilgrimage-to-india-changes-you' ),
		),
		'healing-is-not-linear' => array(
			'category' => 'reiki', 'tag' => 'healing', 'image' => 'photo-1611934180042-da791b4091e7cropentropycstinysrgbfitcropfmjpgq85w1200ext-1.jpg', 'alt' => 'Healing',
			'excerpt' => 'We expect healing to move in a straight line. It rarely does. Here is why the heavy days matter, and how to support yourself through them.',
			'grid' => 'We expect healing to move in a straight line. It rarely does. Here is why the heavy days matter, and how to…',
			'related' => 'We expect healing to move in a straight line. It rarely does. Here is why the heavy days…',
			'next' => array( 'what-to-expect-first-reiki-session', 'gathering-in-sacred-sound', 'finding-a-spiritual-mentor' ),
		),
		'why-a-pilgrimage-to-india-changes-you' => array(
			'category' => 'gatherings-journeys', 'tag' => 'india', 'image' => 'photo-1504448252408-b32799ff32f3.jpg', 'alt' => 'Pilgrimages to India',
			'excerpt' => 'A pilgrimage is not a holiday with temples added. It is a journey with intention at its center, and the changes often continue long after you return.',
			'grid' => 'A pilgrimage is not a holiday with temples added. It is a journey with intention at its center, and the changes often…',
			'related' => 'A pilgrimage is not a holiday with temples added. It is a journey with intention at its center,…',
			'next' => array( 'gathering-in-sacred-sound', 'finding-a-spiritual-mentor', 'healing-is-not-linear' ),
		),
		'five-minutes-of-mantra-daily-practice' => array(
			'category' => 'vedic-healing', 'tag' => 'mantra', 'image' => 'photo-1576668440011-0f41679d5418.jpg', 'alt' => 'Vedic Healing',
			'excerpt' => 'You do not need hours or any experience. Here is a five-minute mantra practice you can start tomorrow morning, and why a little every day goes further than a lot once in a while.',
			'grid' => 'You do not need hours or any experience. Here is a five-minute mantra practice you can start tomorrow morning, and why a…',
			'related' => 'You do not need hours or any experience. Here is a five-minute mantra practice you can start tomorrow…',
			'next' => array( 'gathering-in-sacred-sound', 'finding-a-spiritual-mentor', 'healing-is-not-linear' ),
		),
		'what-to-expect-first-reiki-session' => array(
			'category' => 'reiki', 'tag' => 'reiki', 'image' => 'photo-1528319725582-ddc096101511cropentropycstinysrgbfitcropfmjpgq85w1400ext-1.jpg', 'alt' => 'Reiki',
			'excerpt' => 'Curious about Reiki but not sure what actually happens? Here is a gentle walkthrough of a first session, from arriving to the quiet moments afterward.',
			'grid' => 'Curious about Reiki but not sure what actually happens? Here is a gentle walkthrough of a first session, from arriving to the…',
			'related' => 'Curious about Reiki but not sure what actually happens? Here is a gentle walkthrough of a first session,…',
			'next' => array( 'healing-is-not-linear', 'gathering-in-sacred-sound', 'finding-a-spiritual-mentor' ),
		),
	);
}

function ara_blog_tag_slugs() {
	return array_merge( array( 'demo' ), array_column( ara_blog_articles(), 'tag' ) );
}

function ara_known_blog_filter( $taxonomy, $slug ) {
	if ( ! is_string( $slug ) || '' === $slug ) {
		return '';
	}
	if ( 'category' === $taxonomy && isset( ara_blog_categories()[ $slug ] ) ) {
		return $slug;
	}
	if ( 'tag' === $taxonomy && in_array( $slug, ara_blog_tag_slugs(), true ) ) {
		return $slug;
	}
	return '';
}

function ara_blog_filter_state() {
	$empty = array( 'type' => '', 'slug' => '' );
	if ( ! function_exists( 'is_category' ) ) {
		return $empty;
	}
	if ( is_category() || is_tag() ) {
		$term = get_queried_object();
		$taxonomy = is_category() ? 'category' : 'tag';
		if ( $term instanceof WP_Term && ara_known_blog_filter( $taxonomy, $term->slug ) ) {
			return array( 'type' => $taxonomy, 'slug' => $term->slug );
		}
		return $empty;
	}
	$category = get_query_var( 'ara_blog_category' );
	if ( ara_known_blog_filter( 'category', $category ) ) {
		return array( 'type' => 'category', 'slug' => $category );
	}
	$tag = get_query_var( 'ara_blog_tag' );
	if ( ara_known_blog_filter( 'tag', $tag ) ) {
		return array( 'type' => 'tag', 'slug' => $tag );
	}
	return $empty;
}

function ara_blog_article_matches( $article, $type, $slug ) {
	if ( ! $type || ! $slug || ( 'tag' === $type && 'demo' === $slug ) ) {
		return true;
	}
	return isset( $article[ $type ] ) && $article[ $type ] === $slug;
}

function ara_blog_taxonomy_url( $taxonomy, $slug ) {
	if ( ! empty( $GLOBALS['ara_bundled_importing'] ) ) {
		return '/' . ( 'category' === $taxonomy ? 'category' : 'tag' ) . '/' . $slug . '/';
	}
	$term = get_term_by( 'slug', $slug, 'category' === $taxonomy ? 'category' : 'post_tag' );
	if ( $term && ! is_wp_error( $term ) ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			return $url;
		}
	}
	return add_query_arg( 'ara_blog_' . $taxonomy, $slug, ara_content_url( 'blog' ) );
}

function ara_blog_post_title( $slug ) {
	$titles = ara_content_posts();
	if ( ! isset( $titles[ $slug ] ) ) {
		return '';
	}
	$canonical = $titles[ $slug ];
	if ( ! empty( $GLOBALS['ara_bundled_importing'] ) ) {
		return $canonical;
	}
	$post = ara_existing_content( $slug );
	if ( ! $post ) {
		return $canonical;
	}
	$title = $post->post_title;
	$aliases = ara_content_title_aliases( $slug );
	if ( in_array( $title, $aliases, true ) ) {
		return $canonical;
	}
	return $title;
}

function ara_blog_post_date( $slug ) {
	$date = array( 'iso' => '2026-11-18', 'display' => 'November 18, 2026' );
	if ( empty( $GLOBALS['ara_bundled_importing'] ) ) {
		$post = ara_existing_content( $slug );
		if ( $post && $post->post_date ) {
			$date = array( 'iso' => get_the_date( 'Y-m-d', $post ), 'display' => get_the_date( 'F j, Y', $post ) );
		}
	}
	return $date;
}

function ara_blog_article_visible( $slug ) {
	if ( ! empty( $GLOBALS['ara_bundled_importing'] ) ) {
		return true;
	}
	return ! ara_unpublished_bundled_content( $slug ) || (bool) ara_existing_content( $slug );
}

function ara_local_image_dimensions( $url ) {
	if ( ! function_exists( 'getimagesize' ) ) {
		return array();
	}
	$base = get_template_directory_uri();
	if ( 0 !== strpos( (string) $url, $base ) ) {
		return array();
	}
	$file = get_template_directory() . substr( (string) $url, strlen( $base ) );
	if ( ! is_readable( $file ) ) {
		return array();
	}
	$size = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( ! is_array( $size ) || empty( $size[0] ) || empty( $size[1] ) ) {
		return array();
	}
	return array( (int) $size[0], (int) $size[1] );
}

function ara_blog_read_time( $slug ) {
	$minutes = array(
		'gathering-in-sacred-sound'              => 2,
		'finding-a-spiritual-mentor'             => 2,
		'healing-is-not-linear'                  => 2,
		'why-a-pilgrimage-to-india-changes-you'  => 2,
		'five-minutes-of-mantra-daily-practice'  => 2,
		'what-to-expect-first-reiki-session'     => 2,
	);
	$value = isset( $minutes[ $slug ] ) ? (int) $minutes[ $slug ] : 2;
	/* translators: %d: estimated reading time in minutes. */
	return sprintf( __( '%d min read', 'alexandra' ), $value );
}

function ara_blog_card( $slug, $context = 'grid' ) {
	$articles = ara_blog_articles();
	if ( ! isset( $articles[ $slug ] ) || ! ara_blog_article_visible( $slug ) ) {
		return '';
	}
	$article = $articles[ $slug ];
	$categories = ara_blog_categories();
	$url = esc_url( ara_content_url( $slug ) );
	$category_url = esc_url( ara_blog_taxonomy_url( 'category', $article['category'] ) );
	$image = esc_url( get_template_directory_uri() . '/assets/images/' . $article['image'] );
	$excerpt = 'related' === $context ? $article['related'] : $article['grid'];
	$title = ara_blog_post_title( $slug );
	$date = ara_blog_post_date( $slug );
	$card = '<article class="ara-card" data-category="' . esc_attr( $article['category'] ) . '" data-tag="' . esc_attr( $article['tag'] ) . '">';
	$dimensions = ara_local_image_dimensions( $image );
	$size_attr = $dimensions ? ' width="' . $dimensions[0] . '" height="' . $dimensions[1] . '"' : '';
	$card .= '<a class="ara-card-image" href="' . $url . '" tabindex="-1" aria-hidden="true"><img src="' . $image . '" alt=""' . $size_attr . ' loading="lazy" decoding="async"></a>';
	$card .= '<div class="ara-card-body"><a class="ara-card-category" href="' . $category_url . '">' . esc_html( $categories[ $article['category'] ] ) . '</a>';
	$card .= '<h3><a href="' . $url . '">' . esc_html( $title ) . '</a></h3><p>' . esc_html( $excerpt ) . '</p>';
	$card .= '<div class="ara-card-meta"><time datetime="' . esc_attr( $date['iso'] ) . '">' . esc_html( $date['display'] ) . '</time><span>' . esc_html( ara_blog_read_time( $slug ) ) . '</span></div>';
	if ( 'grid' === $context ) {
		$card .= '<a class="ara-card-read" href="' . $url . '">Read article <span aria-hidden="true">&rarr;</span></a>';
	}
	return $card . '</div></article>';
}

function ara_blog_custom_card( $post ) {
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	$url = esc_url( get_permalink( $post ) );
	$image = get_the_post_thumbnail( $post, 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) );
	$categories = get_the_category( $post->ID );
	$category = $categories ? $categories[0] : null;
	$card = '<article class="ara-card ara-custom-card" data-archive-post="1">';
	if ( $image ) {
		$card .= '<a class="ara-card-image" href="' . $url . '" tabindex="-1" aria-hidden="true">' . $image . '</a>';
	}
	$card .= '<div class="ara-card-body">';
	if ( $category ) {
		$card .= '<a class="ara-card-category" href="' . esc_url( get_term_link( $category ) ) . '">' . esc_html( $category->name ) . '</a>';
	}
	$card .= '<h3><a href="' . $url . '">' . esc_html( get_the_title( $post ) ) . '</a></h3><p>' . esc_html( wp_strip_all_tags( get_the_excerpt( $post ) ) ) . '</p>';
	$words = str_word_count( wp_strip_all_tags( (string) $post->post_content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	$card .= '<div class="ara-card-meta"><time datetime="' . esc_attr( get_the_date( 'Y-m-d', $post ) ) . '">' . esc_html( get_the_date( 'F j, Y', $post ) ) . '</time><span>' . esc_html( $minutes . ' min read' ) . '</span></div>';
	$card .= '<a class="ara-card-read" href="' . $url . '">Read article <span aria-hidden="true">&rarr;</span></a></div></article>';
	return $card;
}

function ara_local_avatar_url() {
	return get_template_directory_uri() . '/assets/images/author-avatar.png';
}

function ara_bundled_gravatar_url( $url ) {
	return is_string( $url ) && (bool) preg_match( '~^(?:https?:)?//(?:[a-z0-9-]+\.)?gravatar\.com/avatar/51acb7ceaa3e998e5faf64d2f54a86f921d70475c901d405effe1b11367f71b4(?:\.[a-z0-9]+)?(?:[?#].*)?$~i', $url );
}

function ara_localize_bundled_avatar( $content, $replacement = null ) {
	if ( ! is_string( $content ) || false === stripos( $content, 'gravatar.com' ) ) {
		return $content;
	}
	if ( null === $replacement ) {
		$replacement = ara_local_avatar_url();
	}
	return preg_replace_callback( '~<img\b[^>]*>~i', function ( $match ) use ( $replacement ) {
		$tag = $match[0];
		if ( ara_bundled_gravatar_url( ara_html_attribute( $tag, 'src' ) ) ) {
			$tag = ara_set_html_attribute( $tag, 'src', $replacement );
		}
		foreach ( array( 'srcset', 'data-src', 'data-srcset' ) as $attribute ) {
			$value = ara_html_attribute( $tag, $attribute );
			if ( ! $value || false === stripos( $value, 'gravatar.com' ) ) {
				continue;
			}
			$updated = preg_replace_callback( '~(?:https?:)?//(?:[a-z0-9-]+\.)?gravatar\.com/avatar/51acb7ceaa3e998e5faf64d2f54a86f921d70475c901d405effe1b11367f71b4(?:\.[a-z0-9]+)?(?:[?#][^,\s<>"\']*)?~i', function () use ( $replacement ) {
				return $replacement;
			}, $value );
			if ( $updated !== $value ) {
				$tag = ara_set_html_attribute( $tag, $attribute, $updated );
			}
		}
		return $tag;
	}, $content );
}

function ara_persist_bundled_avatar( $post ) {
	if ( ! $post instanceof WP_Post || ! isset( ara_content_posts()[ ara_canonical_content_slug( $post ) ] ) ) {
		return;
	}
	$old = $post->post_content;
	$new = ara_localize_bundled_avatar( $old, '/wp-content/themes/alexandra/assets/images/author-avatar.png' );
	if ( $old === $new ) {
		return;
	}
	$fresh = get_post( $post->ID );
	if ( ! $fresh || $fresh->post_content !== $old ) {
		return;
	}
	$priority = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( false !== $priority ) {
		remove_filter( 'content_save_pre', 'wp_filter_post_kses', $priority );
	}
	try {
		wp_update_post( wp_slash( array( 'ID' => $fresh->ID, 'post_content' => $new ) ), true );
	} finally {
		if ( false !== $priority ) {
			add_filter( 'content_save_pre', 'wp_filter_post_kses', $priority );
		}
	}
}

function ara_blog_article_header( $slug ) {
	$articles = ara_blog_articles();
	if ( ! isset( $articles[ $slug ] ) ) {
		return '';
	}
	$article = $articles[ $slug ];
	$categories = ara_blog_categories();
	$blog = esc_url( ara_content_url( 'blog' ) );
	$category = esc_url( ara_blog_taxonomy_url( 'category', $article['category'] ) );
	$image = esc_url( get_template_directory_uri() . '/assets/images/' . $article['image'] );
	$avatar = ara_local_avatar_url();
	$title = ara_blog_post_title( $slug );
	$date = ara_blog_post_date( $slug );
	return '<header class="ara-article-header"><a class="ara-article-back" href="' . $blog . '"><span aria-hidden="true">&larr;</span> All articles</a><a class="ara-card-category" href="' . $category . '">' . esc_html( $categories[ $article['category'] ] ) . '</a><h1 id="ara-article-title">' . esc_html( $title ) . '</h1><p class="ara-article-excerpt">' . esc_html( $article['excerpt'] ) . '</p><div class="ara-article-meta"><img src="' . esc_url( $avatar ) . '" alt="" width="36" height="36" loading="lazy"><span>admin</span><time datetime="' . esc_attr( $date['iso'] ) . '">' . esc_html( $date['display'] ) . '</time><span>1 min read</span></div><img class="ara-article-feature" src="' . $image . '" alt="' . esc_attr( $article['alt'] ) . '" decoding="async"></header>';
}

function ara_blog_article_footer( $slug ) {
	$articles = ara_blog_articles();
	if ( ! isset( $articles[ $slug ] ) ) {
		return '';
	}
	$article = $articles[ $slug ];
	$footer = '<section class="ara-related" aria-labelledby="ara-related-title"><h2 id="ara-related-title">Continue reading</h2><div class="ara-grid">';
	foreach ( $article['next'] as $next ) {
		$footer .= ara_blog_card( $next, 'related' );
	}
	$footer .= '</div></section><div class="ara-article-tags">Tagged <a href="' . esc_url( ara_blog_taxonomy_url( 'tag', 'demo' ) ) . '">demo</a>, <a href="' . esc_url( ara_blog_taxonomy_url( 'tag', $article['tag'] ) ) . '">' . esc_html( $article['tag'] ) . '</a></div>';
	return $footer;
}

function ara_blog_comments() {
	$post = get_post();
	if ( $post && $post->ID ) {
		if ( ! empty( $GLOBALS['ara_comments_rendered'][ $post->ID ] ) ) {
			return '';
		}
		$GLOBALS['ara_comments_rendered'][ $post->ID ] = true;
		ob_start();
		comments_template( '/comments.php', true );
		return ob_get_clean();
	}
	return '<div class="ara-comments ara-comments-contact"><h2>Share your reflection</h2><p>This article is part of the bundled journal, so replies are handled by email. Write to <a href="mailto:hello@americanreikiacademy.com">hello@americanreikiacademy.com</a> and your note will reach Alexandra directly.</p></div>';
}
add_shortcode( 'alexandra_article_comments', 'ara_blog_comments' );

function ara_blog_archive_filter() {
	$state = ara_blog_filter_state();
	return $state['slug'];
}

function ara_content_title_aliases( $slug ) {
	$pages = ara_content_pages();
	$posts = ara_content_posts();
	$canonical = isset( $posts[ $slug ] ) ? $posts[ $slug ] : ( isset( $pages[ $slug ] ) ? $pages[ $slug ] : '' );
	if ( ! $canonical ) {
		return array();
	}
	$aliases = array( $canonical, $canonical . ' – American Reiki Academy' );
	$site = function_exists( 'get_bloginfo' ) ? get_bloginfo( 'name' ) : '';
	if ( $site && $site !== 'American Reiki Academy' ) {
		$aliases[] = $canonical . ' – ' . $site;
	}
	$legacy = array(
		'home' => array( 'Home', 'Home – American Reiki Academy', 'American Reiki Academy – Vedic Healing Center' ),
		'reiki' => array( 'American Reiki Academy – Reiki Training' ),
		'vedic-healing' => array( 'Vedic Healing Center', 'Vedic Healing Center – American Reiki Academy' ),
		'finding-a-spiritual-mentor' => array( 'Finding a Spiritual Mentor', 'Finding a Spiritual Mentor – American Reiki Academy' ),
		'why-a-pilgrimage-to-india-changes-you' => array( 'Why a Pilgrimage to India Changes You', 'Why a Pilgrimage to India Changes You – American Reiki Academy' ),
		'five-minutes-of-mantra-daily-practice' => array( 'Five Minutes of Mantra: A Daily Practice', 'Five Minutes of Mantra: A Daily Practice – American Reiki Academy' ),
	);
	if ( isset( $legacy[ $slug ] ) ) {
		$aliases = array_merge( $aliases, $legacy[ $slug ] );
	}
	return array_values( array_unique( $aliases ) );
}

function ara_content_marker( $slug ) {
	$markers = array( 'home' => 'home-hero', 'about' => 'about-hero', 'private-sessions' => 'healing-hero', 'gatherings' => 'gatherings-hero', 'reiki' => 'reiki-hero', 'vedic-healing' => 'vedic-hero', 'spiritual-mentorship' => 'mentorship-hero', 'pilgrimages-to-india' => 'pilgrimage-hero', 'spiritual-wealth-podcast' => 'podcast-hero', 'digital-offerings' => 'digital-hero', 'blog' => 'ara-blog', 'privacy-policy' => 'privacy-title', 'terms-conditions' => 'terms-title' );
	if ( isset( ara_content_posts()[ $slug ] ) ) {
		return 'ara-article';
	}
	return isset( $markers[ $slug ] ) ? $markers[ $slug ] : '';
}

function ara_content_type( $slug ) {
	if ( ! is_string( $slug ) || '' === $slug ) {
		return '';
	}
	if ( isset( ara_content_pages()[ $slug ] ) ) {
		return 'page';
	}
	if ( isset( ara_content_posts()[ $slug ] ) ) {
		return 'post';
	}
	return '';
}

function ara_existing_content( $slug ) {
	$type = ara_content_type( $slug );
	if ( ! $type ) {
		return null;
	}
	$exact = get_page_by_path( $slug, OBJECT, $type );
	if ( $exact && 'publish' === $exact->post_status ) {
		return $exact;
	}

	// WordPress can reserve a slug for a draft (for example, its default Privacy Policy page).
	$aliases = ara_content_title_aliases( $slug );
	for ( $i = 2; $i <= 10; $i++ ) {
		$candidate = get_page_by_path( $slug . '-' . $i, OBJECT, $type );
		if ( $candidate && 'publish' === $candidate->post_status ) {
			$marker = ara_content_marker( $slug );
			if ( $marker && false !== strpos( $candidate->post_content, $marker ) ) {
				return $candidate;
			}
			if ( ara_is_legacy_bundled_content( $slug, $candidate->post_content ) ) {
				return $candidate;
			}
			foreach ( $aliases as $alias ) {
				if ( false !== stripos( $candidate->post_title, $alias ) ) {
					return $candidate;
				}
			}
			if ( 'home' === $slug && false !== stripos( $candidate->post_title, 'American Reiki Academy' ) ) {
				return $candidate;
			}
		}
	}
	return null;
}

function ara_canonical_content_slug( $post ) {
	if ( ! $post instanceof WP_Post ) {
		return '';
	}
	if ( ara_content_type( $post->post_name ) === $post->post_type ) {
		return $post->post_name;
	}
	if ( preg_match( '/^(.+)-[0-9]+$/', $post->post_name, $matches ) && ara_content_type( $matches[1] ) === $post->post_type ) {
		$existing = ara_existing_content( $matches[1] );
		if ( $existing && $existing->ID === $post->ID ) {
			return $matches[1];
		}
	}
	return '';
}

function ara_content_url( $slug = '' ) {
	if ( ! empty( $GLOBALS['ara_bundled_importing'] ) ) {
		return ! $slug || 'home' === $slug ? '/' : '/' . $slug . '/';
	}
	if ( ! $slug || 'home' === $slug ) {
		return home_url( '/' );
	}

	static $urls = array();
	if ( isset( $urls[ $slug ] ) ) {
		return $urls[ $slug ];
	}

	$existing = ara_existing_content( $slug );
	if ( $existing ) {
		$urls[ $slug ] = get_permalink( $existing );
		return $urls[ $slug ];
	}

	// WordPress's default (plain) permalink setting cannot resolve /slug/ on its own.
	$permalinks = get_option( 'permalink_structure' );
	if ( $permalinks ) {
		$prefix = 0 === strpos( $permalinks, '/index.php/' ) ? '/index.php/' : '/';
		$urls[ $slug ] = home_url( $prefix . $slug . '/' );
	} else {
		$urls[ $slug ] = add_query_arg( 'ara_page', $slug, home_url( '/' ) );
	}
	return $urls[ $slug ];
}

function ara_current_slug() {
	$virtual = get_query_var( 'ara_page' );
	if ( $virtual && ara_content_type( $virtual ) ) {
		return $virtual;
	}
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			return ara_canonical_content_slug( $post ) ?: $post->post_name;
		}
	}
	if ( is_home() ) {
		return 'blog';
	}
	return '';
}

function ara_nav_active( $slug, $current ) {
	if ( ! $slug ) {
		return 'home' === $current;
	}
	if ( 'blog' === $slug && isset( ara_content_posts()[ $current ] ) ) {
		return true;
	}
	return $slug === $current;
}

// Primary navigation definition (mirrors the original site structure).
function ara_nav_items() {
	return array(
		array( 'Home', '' ),
		array( 'About', 'about' ),
		array( 'Private Sessions', 'private-sessions' ),
		array( 'American Reiki Academy', 'reiki' ),
		array( 'Vedic Healing Center', 'vedic-healing' ),
		array( 'Podcast', 'spiritual-wealth-podcast' ),
		array( 'Explore', '#', array(
			array( 'Spiritual Mentorship', 'spiritual-mentorship' ),
			array( 'Gatherings', 'gatherings' ),
			array( 'Pilgrimages to India', 'pilgrimages-to-india' ),
			array( 'Digital Offerings', 'digital-offerings' ),
			array( 'Blog', 'blog' ),
		) ),
	);
}

function ara_render_nav() {
	echo '<nav class="main-nav" aria-label="' . esc_attr__( 'Primary navigation', 'alexandra' ) . '">';
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'main-nav-list', 'depth' => 2, 'fallback_cb' => false ) );
		echo '</nav>';
		return;
	}

	$current = ara_current_slug();
	foreach ( ara_nav_items() as $item ) {
		list( $label, $slug ) = $item;
		if ( isset( $item[2] ) ) {
			$active = false;
			foreach ( $item[2] as $sub ) {
				$active = $active || ara_nav_active( $sub[1], $current );
			}
			echo '<div class="nav-item has-dropdown">';
			echo '<button type="button" class="nav-link' . ( $active ? ' active' : '' ) . '" aria-expanded="false" aria-controls="explore-menu">' . esc_html( $label ) . '<span class="nav-caret" aria-hidden="true"><svg viewBox="0 0 10 6" xmlns="http://www.w3.org/2000/svg"><path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></button>';
			echo '<div class="dropdown-menu" id="explore-menu" hidden>';
			foreach ( $item[2] as $sub ) {
				$active = ara_nav_active( $sub[1], $current );
				echo '<a class="dropdown-item' . ( $active ? ' active' : '' ) . '" href="' . esc_url( ara_content_url( $sub[1] ) ) . '"' . ( $active ? ' aria-current="page"' : '' ) . '>' . esc_html( $sub[0] ) . '</a>';
			}
			echo '</div></div>';
		} else {
			$active = ara_nav_active( $slug, $current );
			echo '<a class="nav-link' . ( $active ? ' active' : '' ) . '" href="' . esc_url( ara_content_url( $slug ) ) . '"' . ( $active ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
		}
	}
	echo '</nav>';
}

function ara_render_mobile_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'mobile-nav-inner', 'depth' => 2, 'fallback_cb' => false ) );
		return;
	}

	$current = ara_current_slug();
	echo '<div class="mobile-nav-inner">';
	foreach ( ara_nav_items() as $item ) {
		list( $label, $slug ) = $item;
		if ( isset( $item[2] ) ) {
			echo '<div class="mobile-nav-group"><span class="mobile-nav-label">' . esc_html( $label ) . '</span>';
			foreach ( $item[2] as $sub ) {
				$active = ara_nav_active( $sub[1], $current );
				echo '<a class="mobile-nav-link sub' . ( $active ? ' active' : '' ) . '" href="' . esc_url( ara_content_url( $sub[1] ) ) . '"' . ( $active ? ' aria-current="page"' : '' ) . '>' . esc_html( $sub[0] ) . '</a>';
			}
			echo '</div>';
		} else {
			$active = ara_nav_active( $slug, $current );
			echo '<a class="mobile-nav-link' . ( $active ? ' active' : '' ) . '" href="' . esc_url( ara_content_url( $slug ) ) . '"' . ( $active ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
		}
	}
	echo '</div>';
}

function ara_virtual_slug() {
	if ( is_admin() || is_feed() || is_search() || is_preview() || is_trackback() ) {
		return '';
	}

	$slug = get_query_var( 'ara_page' );
	if ( is_array( $slug ) ) {
		return '';
	}
	if ( ! $slug ) {
		if ( ! is_404() ) {
			return '';
		}
		$slug = get_query_var( 'pagename' );
		if ( ! is_string( $slug ) || ! $slug ) {
			$slug = get_query_var( 'name' );
		}
		if ( ! is_string( $slug ) || ! $slug ) {
			$slug = '';
		}
		if ( ! $slug && isset( $_SERVER['REQUEST_URI'] ) ) {
			$path = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
			$base = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
			$path = rawurldecode( (string) $path );
			$base = rtrim( (string) $base, '/' );
			if ( $base && 0 === strpos( $path, $base . '/' ) ) {
				$path = substr( $path, strlen( $base ) );
			} elseif ( $base && $path !== $base ) {
				return '';
			}
			$slug = trim( $path, '/' );
			if ( 0 === strpos( $slug, 'index.php/' ) ) {
				$slug = substr( $slug, strlen( 'index.php/' ) );
			}
		}
	}

	$slug = trim( (string) $slug, '/' );
	if ( 0 === strpos( $slug, 'blog/' ) && isset( ara_content_posts()[ substr( $slug, 5 ) ] ) ) {
		$slug = substr( $slug, 5 );
	}
	if ( false !== strpos( $slug, '/' ) ) {
		return '';
	}
	$slug = sanitize_title( $slug );
	return ara_content_type( $slug ) ? $slug : '';
}

function ara_unpublished_bundled_content( $slug ) {
	$type = ara_content_type( $slug );
	if ( ! $type ) {
		return null;
	}
	$post = get_page_by_path( $slug, OBJECT, $type );
	if ( ! $post || $post->post_type !== $type || 'publish' === $post->post_status ) {
		return null;
	}
	if ( 'privacy-policy' === $slug && (int) get_option( 'wp_page_for_privacy_policy' ) === (int) $post->ID && false === strpos( $post->post_content, ara_content_marker( $slug ) ) && ! ara_is_legacy_bundled_content( $slug, $post->post_content ) ) {
		return null;
	}
	return $post;
}

function ara_route_virtual_content() {
	if ( isset( $_GET['ara_diag'] ) ) {
		global $wp_query;
		$q = $wp_query;
		ara_diag_mark( 'is404=' . ( is_404() ? '1' : '0' ) . ' is_singular=' . ( is_singular() ? '1' : '0' ) . ' is_single=' . ( is_single() ? '1' : '0' ) . ' is_page=' . ( is_page() ? '1' : '0' ) . ' is_attachment=' . ( is_attachment() ? '1' : '0' ) . ' is_home=' . ( is_home() ? '1' : '0' ) . ' is_archive=' . ( is_archive() ? '1' : '0' ) );
		ara_diag_mark( 'pagename=' . var_export( get_query_var( 'pagename' ), true ) . ' name=' . var_export( get_query_var( 'name' ), true ) . ' attachment=' . var_export( get_query_var( 'attachment' ), true ) . ' post_type=' . var_export( get_query_var( 'post_type' ), true ) );
		ara_diag_mark( 'posts=' . ( isset( $q->posts ) ? count( (array) $q->posts ) : '0' ) . ' ids=' . ( isset( $q->posts ) && $q->posts ? implode( ',', wp_list_pluck( (array) $q->posts, 'ID' ) ) : 'none' ) . ' types=' . ( isset( $q->posts ) && $q->posts ? implode( ',', wp_list_pluck( (array) $q->posts, 'post_type' ) ) : 'none' ) );
		ara_diag_mark( 'matched_rule=' . var_export( isset( $q->matched_rule ) ? $q->matched_rule : '', true ) . ' qv=' . wp_json_encode( (array) ( isset( $q->query_vars ) ? $q->query_vars : array() ) ) );
	}
	ara_diag_mark( 'template_redirect:enter' );
	$slug = ara_virtual_slug();
	ara_diag_mark( 'slug=' . var_export( $slug, true ) );
	if ( ! $slug ) {
		return;
	}
	ara_diag_mark( 'existing=' . ( ara_existing_content( $slug ) ? 'yes' : 'no' ) );

	if ( 'home' === $slug && get_query_var( 'ara_page' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	$type = ara_content_type( $slug );
	$existing = ara_existing_content( $slug );
	if ( $existing ) {
		if ( get_query_var( 'ara_page' ) || $existing->post_name !== $slug ) {
			$url = get_permalink( $existing );
			if ( 'blog' === $slug ) {
				$state = ara_blog_filter_state();
				if ( $state['slug'] ) {
					$url = add_query_arg( 'ara_blog_' . $state['type'], $state['slug'], $url );
				}
			}
			wp_safe_redirect( $url );
			exit;
		}
		return;
	}
	if ( ara_unpublished_bundled_content( $slug ) ) {
		if ( get_query_var( 'ara_page' ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
		return;
	}

	global $wp_query, $post;
	$posts = 'post' === $type ? ara_content_posts() : ara_content_pages();
	$post = new WP_Post( (object) array(
		'ID' => 0,
		'post_author' => 0,
		'post_name' => $slug,
		'post_title' => $posts[ $slug ],
		'post_type' => $type,
		'post_status' => 'publish',
		'post_parent' => 0,
		'post_content' => '',
		'post_excerpt' => '',
		'comment_status' => 'closed',
		'ping_status' => 'closed',
		'filter' => 'raw',
	) );

	$wp_query->set( 'ara_page', $slug );
	$wp_query->set( 'error', '' );
	$wp_query->set( 'pagename', 'page' === $type ? $slug : '' );
	$wp_query->set( 'name', 'post' === $type ? $slug : '' );
	$wp_query->is_404 = false;
	$wp_query->is_page = 'page' === $type;
	$wp_query->is_single = 'post' === $type;
	$wp_query->is_singular = true;
	$wp_query->is_home = false;
	$wp_query->is_front_page = false;
	$wp_query->is_archive = false;
	$wp_query->is_search = false;
	$wp_query->is_feed = false;
	$wp_query->is_attachment = false;
	$wp_query->is_paged = false;
	$wp_query->queried_object = $post;
	$wp_query->queried_object_id = 0;
	$wp_query->posts = array( $post );
	$wp_query->post = $post;
	$wp_query->post_count = 1;
	$wp_query->found_posts = 1;
	$wp_query->max_num_pages = 1;
	$wp_query->current_post = -1;
	status_header( 200 );
	remove_action( 'wp_head', 'rel_canonical' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	add_action( 'wp_head', 'ara_virtual_canonical', 10 );
}
add_action( 'template_redirect', 'ara_route_virtual_content', 1 );

function ara_virtual_query_vars( $vars ) {
	$vars[] = 'ara_page';
	$vars[] = 'ara_blog_category';
	$vars[] = 'ara_blog_tag';
	return $vars;
}
add_filter( 'query_vars', 'ara_virtual_query_vars' );

function ara_is_bundled_vedic_title( $title ) {
	return in_array( $title, array( 'Vedic Healing', 'Vedic Healing Center', 'Vedic Healing Center – American Reiki Academy' ), true );
}

function ara_virtual_document_title( $title ) {
	$slug = get_query_var( 'ara_page' );
	if ( 'vedic-healing' === $slug ) {
		return 'Vedic Healing – ' . get_bloginfo( 'name' );
	}
	if ( 'vedic-healing' === ara_current_slug() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && ara_is_bundled_vedic_title( $post->post_title ) ) {
			return 'Vedic Healing – ' . get_bloginfo( 'name' );
		}
	}
	if ( ! ara_content_type( $slug ) ) {
		$slug = ara_current_slug();
		if ( ! ara_content_type( $slug ) || in_array( $slug, array( 'home', 'reiki', 'vedic-healing' ), true ) ) {
			return $title;
		}
		$post = get_queried_object();
		$titles = 'post' === ara_content_type( $slug ) ? ara_content_posts() : ara_content_pages();
		$canonical = $titles[ $slug ];
		if ( $post instanceof WP_Post && in_array( $post->post_title, ara_content_title_aliases( $slug ), true ) ) {
			return $canonical . ' – ' . get_bloginfo( 'name' );
		}
		return $title;
	}
	if ( 'home' === $slug ) {
		return get_bloginfo( 'name' );
	}
	$titles = 'post' === ara_content_type( $slug ) ? ara_content_posts() : ara_content_pages();
	return $titles[ $slug ] . ( 'reiki' === $slug ? ' | ' : ' – ' ) . get_bloginfo( 'name' );
}
add_filter( 'pre_get_document_title', 'ara_virtual_document_title' );

function ara_virtual_canonical_redirect( $redirect ) {
	return ara_content_type( get_query_var( 'ara_page' ) ) ? false : $redirect;
}
add_filter( 'redirect_canonical', 'ara_virtual_canonical_redirect' );

function ara_virtual_rest_route( $route ) {
	return ara_content_type( get_query_var( 'ara_page' ) ) ? '' : $route;
}
add_filter( 'rest_queried_resource_route', 'ara_virtual_rest_route' );

function ara_virtual_canonical() {
	$slug = get_query_var( 'ara_page' );
	if ( ara_content_type( $slug ) ) {
		echo '<link rel="canonical" href="' . esc_url( ara_content_url( $slug ) ) . '">' . "\n";
	}
}

function ara_html_attribute_pattern( $name ) {
	return '~"[^"]*"(*SKIP)(*F)|\'[^\']*\'(*SKIP)(*F)|\s' . preg_quote( $name, '~' ) . '(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?(?=\s|>)~i';
}

function ara_html_has_attribute( $tag, $name ) {
	return (bool) preg_match( ara_html_attribute_pattern( $name ), $tag );
}

function ara_set_html_attribute( $tag, $name, $value = null ) {
	$pattern = ara_html_attribute_pattern( $name );
	if ( null === $value ) {
		return preg_replace( $pattern, '', $tag );
	}
	$attribute = ' ' . $name . '="' . esc_attr( $value ) . '"';
	if ( preg_match( $pattern, $tag ) ) {
		return preg_replace( $pattern, $attribute, $tag );
	}
	return substr( $tag, 0, -1 ) . $attribute . '>';
}

function ara_html_attribute( $tag, $name ) {
	$pattern = '~"[^"]*"(*SKIP)(*F)|\'[^\']*\'(*SKIP)(*F)|\s' . preg_quote( $name, '~' ) . '\s*=\s*(?:"(?<double>[^"]*)"|\'(?<single>[^\']*)\'|(?<bare>[^\s>]+))~i';
	if ( preg_match( $pattern, $tag, $match ) ) {
		foreach ( array( 'double', 'single', 'bare' ) as $key ) {
			if ( isset( $match[ $key ] ) && '' !== $match[ $key ] ) {
				return html_entity_decode( $match[ $key ], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			}
		}
	}
	return '';
}

function ara_refresh_imported_article_meta( $content, $slug ) {
	$aliases = ara_content_title_aliases( $slug );
	$title = ara_blog_post_title( $slug );
	$date = ara_blog_post_date( $slug );
	$content = preg_replace_callback( '~(<h1\b[^>]*\bid=["\']ara-article-title["\'][^>]*>)(.*?)(</h1>)~is', function ( $match ) use ( $aliases, $title ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $match[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		if ( in_array( $text, $aliases, true ) && $text !== $title && strip_tags( $match[2] ) === $match[2] ) {
			return $match[1] . esc_html( $title ) . $match[3];
		}
		return $match[0];
	}, $content );
	if ( false === strpos( $content, 'ara-article-header' ) ) {
		$content = preg_replace_callback( '~(<h3\b[^>]*>\s*<a\b[^>]*>)(.*?)(</a>\s*</h3>)~is', function ( $match ) use ( $aliases, $title ) {
			$text = trim( html_entity_decode( wp_strip_all_tags( $match[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			if ( in_array( $text, $aliases, true ) && $text !== $title && strip_tags( $match[2] ) === $match[2] ) {
				return $match[1] . esc_html( $title ) . $match[3];
			}
			return $match[0];
		}, $content );
	}
	return preg_replace_callback( '~<time\b[^>]*>.*?</time>~is', function ( $match ) use ( $date ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $match[0] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		if ( 'November 18, 2026' === $text && 'November 18, 2026' !== $date['display'] ) {
			return '<time datetime="' . esc_attr( $date['iso'] ) . '">' . esc_html( $date['display'] ) . '</time>';
		}
		return $match[0];
	}, $content, 1 );
}

function ara_refresh_imported_blog_markup( $content ) {
	$post = get_post();
	$slug = $post instanceof WP_Post ? ara_canonical_content_slug( $post ) : '';
	if ( 'blog' === $slug && false !== strpos( $content, 'ara-blog' ) ) {
		$state = ara_blog_filter_state();
		$content = preg_replace_callback( '~<section\b(?=[^>]*\bclass=["\'][^"\']*\bara-blog(?:\s|["\']))[^>]*>~i', function ( $match ) use ( $state ) {
			$tag = ara_set_html_attribute( $match[0], 'data-active-filter', $state['slug'] );
			$tag = ara_set_html_attribute( $tag, 'data-active-type', $state['type'] );
			return ara_set_html_attribute( $tag, 'data-tags', implode( ',', ara_blog_tag_slugs() ) );
		}, $content );
		$content = preg_replace_callback( '~<a\b(?=[^>]*\bdata-filter=)[^>]*>~i', function ( $match ) use ( $state ) {
			$filter = ara_html_attribute( $match[0], 'data-filter' );
			$active = ( 'all' === $filter && ! $state['slug'] ) || ( 'category' === $state['type'] && $filter === $state['slug'] );
			return ara_set_html_attribute( $match[0], 'aria-current', $active ? 'page' : null );
		}, $content );
		$visible = 0;
		$content = preg_replace_callback( '~<article\b(?=[^>]*\bclass=["\'][^"\']*\bara-card(?:\s|["\']))[^>]*>.*?</article>~is', function ( $match ) use ( $state, &$visible ) {
			$tag = substr( $match[0], 0, strpos( $match[0], '>' ) + 1 );
			$category = ara_html_attribute( $tag, 'data-category' );
			$article_tag = ara_html_attribute( $tag, 'data-tag' );
			$article = array( 'category' => $category, 'tag' => $article_tag );
			$updated = $match[0];
			$hidden = ara_html_has_attribute( $tag, 'hidden' );
			foreach ( ara_blog_articles() as $article_slug => $definition ) {
				if ( $definition['tag'] === $article_tag ) {
					if ( ! ara_blog_article_visible( $article_slug ) ) {
						return '';
					}
					$updated = ara_refresh_imported_article_meta( $updated, $article_slug );
					break;
				}
			}
			$archive_card = ara_html_has_attribute( $tag, 'data-archive-post' );
			$match_filter = $archive_card || ( ( $category || $article_tag ) ? ara_blog_article_matches( $article, $state['type'], $state['slug'] ) : ( ! $state['slug'] || ( 'tag' === $state['type'] && 'demo' === $state['slug'] ) ) );
			if ( $match_filter && ! $hidden ) {
				$visible++;
			}
			if ( ! $match_filter && ! $hidden ) {
				$updated = substr( $tag, 0, -1 ) . ' hidden>' . substr( $updated, strlen( $tag ) );
			}
			return $updated;
		}, $content );
		$content = preg_replace_callback( '~<p\b(?=[^>]*\bclass=["\'][^"\']*\bara-blog-empty(?:\s|["\']))[^>]*>~i', function ( $match ) use ( $visible ) {
			$tag = ara_set_html_attribute( $match[0], 'role', 'status' );
			$tag = ara_set_html_attribute( $tag, 'aria-live', 'polite' );
			if ( $visible ) {
				return ara_html_has_attribute( $tag, 'hidden' ) ? $tag : substr( $tag, 0, -1 ) . ' hidden>';
			}
			return ara_set_html_attribute( $tag, 'hidden', null );
		}, $content );
	} elseif ( isset( ara_content_posts()[ $slug ] ) && false !== strpos( $content, 'ara-article' ) ) {
		$content = ara_refresh_imported_article_meta( $content, $slug );
		$content = preg_replace_callback( '~<article\b(?=[^>]*\bclass=["\'][^"\']*\bara-card(?:\s|["\']))[^>]*>.*?</article>~is', function ( $match ) {
			$tag = substr( $match[0], 0, strpos( $match[0], '>' ) + 1 );
			$article_tag = ara_html_attribute( $tag, 'data-tag' );
			foreach ( ara_blog_articles() as $article_slug => $definition ) {
				if ( $definition['tag'] === $article_tag ) {
					return ara_blog_article_visible( $article_slug ) ? ara_refresh_imported_article_meta( $match[0], $article_slug ) : '';
				}
			}
			return $match[0];
		}, $content );
	}
	return $content;
}

function ara_fix_imported_content( $content ) {
	$append_suffix = function ( $url, $suffix ) {
		if ( ! $suffix ) {
			return $url;
		}
		$fragment = '';
		$hash = strpos( $suffix, '#' );
		if ( false !== $hash ) {
			$fragment = substr( $suffix, $hash );
			$suffix = substr( $suffix, 0, $hash );
		}
		if ( $suffix ) {
			$url .= ( false === strpos( $url, '?' ) ? '?' : '&' ) . substr( $suffix, 1 );
		}
		return $url . $fragment;
	};
	$content = preg_replace_callback( '~(?<![\w:-])href\s*=\s*(["\'])/(category|tag)/([a-z0-9-]+)/?([?#][^"\']*)?\1~i', function ( $match ) use ( $append_suffix ) {
		$taxonomy = strtolower( $match[2] );
		$slug = strtolower( $match[3] );
		$known = 'category' === $taxonomy ? isset( ara_blog_categories()[ $slug ] ) : in_array( $slug, ara_blog_tag_slugs(), true );
		if ( ! $known ) {
			return $match[0];
		}
		return 'href=' . $match[1] . esc_url( $append_suffix( ara_blog_taxonomy_url( $taxonomy, $slug ), isset( $match[4] ) ? $match[4] : '' ) ) . $match[1];
	}, $content );
	$content = preg_replace_callback( '~(?<![\w:-])href\s*=\s*(["\'])(/?)([a-z0-9-]+)/?([?#][^"\']*)?\1~i', function ( $match ) use ( $append_suffix ) {
		$slug = strtolower( $match[3] );
		if ( ! ara_content_type( $slug ) ) {
			return $match[0];
		}
		return 'href=' . $match[1] . esc_url( $append_suffix( ara_content_url( $slug ), isset( $match[4] ) ? $match[4] : '' ) ) . $match[1];
	}, $content );
	$content = preg_replace_callback( '~(?<![\w:-])href\s*=\s*(["\'])/([?#][^"\']*)?\1~i', function ( $match ) use ( $append_suffix ) {
		return 'href=' . $match[1] . esc_url( $append_suffix( home_url( '/' ), isset( $match[2] ) ? $match[2] : '' ) ) . $match[1];
	}, $content );
	$content = preg_replace( '!(?:https?://[^/"\']+)?(?:/[a-z0-9._~%-]+)*/wp-content/themes/alexandra/assets/!i', esc_url_raw( get_template_directory_uri() ) . '/assets/', $content );
	$content = ara_localize_bundled_avatar( $content );
	return ara_refresh_imported_blog_markup( $content );
}

add_filter( 'the_content', 'ara_fix_imported_content', 8 );

function ara_bundled_content_fingerprint( $content ) {
	if ( ! is_string( $content ) ) {
		return '';
	}
	$content = preg_replace( '/<!--.*?-->/s', '', $content );
	$content = preg_replace( '!(?:https?://[^/"\']+)?(?:/[a-z0-9._~%-]+)*/wp-content/themes/alexandra/assets/!i', '/wp-content/themes/alexandra/assets/', $content );
	$content = ara_localize_bundled_avatar( $content, '/wp-content/themes/alexandra/assets/images/author-avatar.png' );
	$content = html_entity_decode( $content, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$content = preg_replace( '/[\s\p{Z}]+/u', ' ', $content );
	return is_string( $content ) ? hash( 'sha256', trim( $content ) ) : '';
}

function ara_reiki_content_fingerprint( $content ) {
	return ara_bundled_content_fingerprint( $content );
}

function ara_migratable_content_slugs() {
	return array( 'home', 'about', 'reiki', 'vedic-healing', 'spiritual-mentorship', 'pilgrimages-to-india', 'spiritual-wealth-podcast', 'digital-offerings', 'blog', 'privacy-policy', 'terms-conditions', 'gathering-in-sacred-sound', 'finding-a-spiritual-mentor', 'healing-is-not-linear', 'why-a-pilgrimage-to-india-changes-you', 'five-minutes-of-mantra-daily-practice', 'what-to-expect-first-reiki-session' );
}

function ara_bundled_title_update( $slug, $title ) {
	$titles = array(
		'finding-a-spiritual-mentor' => array( 'Finding a Spiritual Mentor', 'Finding a Spiritual Mentor – American Reiki Academy' ),
		'why-a-pilgrimage-to-india-changes-you' => array( 'Why a Pilgrimage to India Changes You', 'Why a Pilgrimage to India Changes You – American Reiki Academy' ),
		'five-minutes-of-mantra-daily-practice' => array( 'Five Minutes of Mantra: A Daily Practice', 'Five Minutes of Mantra: A Daily Practice – American Reiki Academy' ),
	);
	if ( 'vedic-healing' === $slug && ara_is_bundled_vedic_title( $title ) ) {
		return 'Vedic Healing';
	}
	if ( isset( $titles[ $slug ] ) && in_array( $title, $titles[ $slug ], true ) ) {
		return ara_content_posts()[ $slug ];
	}
	return '';
}

function ara_is_legacy_bundled_content( $slug, $content ) {
	$hashes = array(
		'reiki' => 'ce8137a845e4083338fff20a055243564689f5d593af1ad4874d76f9a7a43fbf',
		'vedic-healing' => array( 'df5216d651e6a25e72088ee2c85eaf87c2913a33176b50eb7600463bec78a6dc', '6d8def11d28b3291b5114cf817ee6135d1a084f70c79b50f4659db9ef80f5dc0' ),
		'about' => array( 'c271b7306fd13dd0558476a47ad6a658568372520ccb5b97bfb819ff9ee3459e', '9bec58f3c5f1d0f23dc68a2860959c3e5510ce8497270690444912a645dbf71b' ),
		'spiritual-mentorship' => 'bcdd4d2b6255f2f15b2ca5ce494ab1e8a5980cfd05360beb248e71afe300641b',
		'pilgrimages-to-india' => 'd302023fa5a63d3392b668df49f93322bfc1c076955b12e1e31e98301c9c053a',
		'spiritual-wealth-podcast' => '0a042e447e2f6c06610f56c64f95db4e3495f1d0bab06aeaeceeaf40a17625c7',
		'digital-offerings' => 'dd817f027188658adb8a5a359586d662ece930363b7bd6de12bfaa6f582e7607',
		'blog' => '8dc62de0bcf7252850eb9924355a427e6b4e9123f19aee0f1554052d5b7a9f22',
		'privacy-policy' => array( '63607d853e6c216a9ce73e526ef6328723bcfee609da3bd1fc1230704b9a54d1', 'ad1589e6f0138ec8458cd22506f8bd1bbbbe0a3fd226fe6612d207d4f42246e1' ),
		'terms-conditions' => array( '8e48d97891b2ed6c1bc174d4ab635b13b6186ae8db13620ee1f4f5fea6cc6bca', 'cf6fa41c33ae171a50b5712c9406bf4e105a6c4b20d0d2002bcb31bd591eaff3' ),
		'gathering-in-sacred-sound' => '12c392abe134bcd7c63e7fbcc177ff80694d27c4f232882f94bb684e60d89084',
		'finding-a-spiritual-mentor' => '04073fe98f3d0896f5d534c18e95bd7e45d1c376e53b2e66084b19bee336c260',
		'healing-is-not-linear' => '3aa978b1efc08fef515712f49ac86e50f2a83b4e56c525fac835a5beb59f9873',
		'why-a-pilgrimage-to-india-changes-you' => '5d72c9c524a456890fea4a2008c6b6671ca46aaf53c20c1b580ac5e1967915d0',
		'five-minutes-of-mantra-daily-practice' => 'df1a5fcb095fd1092c325812269178052705f571d25bd81c32e446c4e89f6ac2',
		'what-to-expect-first-reiki-session' => '4992864d1c361e5cc0326d3161cec1a9a5d5f04fc5bfda264ee594f338f23c29',
	);
	// Bundled layouts are also recognised by section markers, so redesigned pages
	// refresh even when the stored copy was filtered differently on import.
	$markers = array(
		'home'                     => array( 'journey-card-overlay', 'EXPLORE REIKI TRAINING' ),
		'spiritual-wealth-podcast' => array( 'podcast-hero', 'podcast-cover' ),
	);
	if ( isset( $markers[ $slug ] ) ) {
		foreach ( $markers[ $slug ] as $marker ) {
			if ( false !== strpos( (string) $content, $marker ) ) {
				return true;
			}
		}
	}

	// Only unchanged bundled content is eligible; editor changes are preserved.
	$candidates = isset( $hashes[ $slug ] ) ? (array) $hashes[ $slug ] : array();
	return in_array( ara_bundled_content_fingerprint( $content ), $candidates, true );
}

function ara_is_legacy_reiki_content( $content ) {
	return ara_is_legacy_bundled_content( 'reiki', $content );
}

function ara_is_legacy_vedic_content( $content ) {
	return ara_is_legacy_bundled_content( 'vedic-healing', $content );
}

function ara_bundled_import_content( $slug ) {
	if ( ! in_array( $slug, ara_migratable_content_slugs(), true ) ) {
		return '';
	}
	$previous = isset( $GLOBALS['ara_bundled_importing'] ) ? $GLOBALS['ara_bundled_importing'] : null;
	$GLOBALS['ara_bundled_importing'] = true;
	ob_start();
	try {
		include get_template_directory() . '/template-parts/content-' . $slug . '.php';
		$content = ob_get_contents();
	} finally {
		ob_end_clean();
		if ( null === $previous ) {
			unset( $GLOBALS['ara_bundled_importing'] );
		} else {
			$GLOBALS['ara_bundled_importing'] = $previous;
		}
	}
	return trim( str_replace( get_template_directory_uri(), '/wp-content/themes/alexandra', $content ) );
}

function ara_reiki_bundled_import_content() {
	return ara_bundled_import_content( 'reiki' );
}

function ara_vedic_bundled_import_content() {
	return ara_bundled_import_content( 'vedic-healing' );
}

function ara_migrate_bundled_blog_taxonomy( $post, $slug ) {
	$articles = ara_blog_articles();
	if ( ! isset( $articles[ $slug ] ) ) {
		return;
	}
	$article = $articles[ $slug ];
	$categories = wp_get_post_terms( $post->ID, 'category', array( 'fields' => 'slugs' ) );
	if ( is_array( $categories ) && ( empty( $categories ) || array( 'blog' ) === $categories ) ) {
		$term = get_term_by( 'slug', $article['category'], 'category' );
		if ( ! $term ) {
			$created = wp_insert_term( ara_blog_categories()[ $article['category'] ], 'category', array( 'slug' => $article['category'] ) );
			$term = ! is_wp_error( $created ) ? get_term( $created['term_id'], 'category' ) : null;
		}
		if ( $term && ! is_wp_error( $term ) ) {
			wp_set_post_terms( $post->ID, array( $term->term_id ), 'category', false );
		}
	}
	$tags = wp_get_post_terms( $post->ID, 'post_tag', array( 'fields' => 'slugs' ) );
	if ( is_array( $tags ) && empty( $tags ) ) {
		$ids = array();
		foreach ( array( 'demo', $article['tag'] ) as $tag ) {
			$term = get_term_by( 'slug', $tag, 'post_tag' );
			if ( ! $term ) {
				$created = wp_insert_term( $tag, 'post_tag', array( 'slug' => $tag ) );
				$term = ! is_wp_error( $created ) ? get_term( $created['term_id'], 'post_tag' ) : null;
			}
			if ( $term && ! is_wp_error( $term ) ) {
				$ids[] = $term->term_id;
			}
		}
		if ( $ids ) {
			wp_set_post_terms( $post->ID, $ids, 'post_tag', false );
		}
	}
}

function ara_migrate_legacy_bundled_content( $post, $slug ) {
	if ( ! $post instanceof WP_Post || ! ara_is_legacy_bundled_content( $slug, $post->post_content ) ) {
		return false;
	}
	$fresh = get_post( $post->ID );
	if ( ! $fresh || ! ara_is_legacy_bundled_content( $slug, $fresh->post_content ) ) {
		return false;
	}

	// The replacement is trusted bundled markup; retain its SVG arrows for anonymous visitors too.
	$priority = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( false !== $priority ) {
		remove_filter( 'content_save_pre', 'wp_filter_post_kses', $priority );
	}
	try {
		$data = array( 'ID' => $fresh->ID, 'post_content' => ara_bundled_import_content( $slug ) );
		$title = ara_bundled_title_update( $slug, $fresh->post_title );
		if ( $title ) {
			$data['post_title'] = $title;
		}
		if ( isset( ara_content_posts()[ $slug ] ) && ( '2026-12-12 00:00:00' === $fresh->post_date || '2026-12-12 00:00:00' === $fresh->post_date_gmt ) ) {
			$data['post_date'] = '2026-11-18 00:00:00';
			$data['post_date_gmt'] = '2026-11-18 00:00:00';
		}
		$updated = wp_update_post( wp_slash( $data ), true );
	} finally {
		if ( false !== $priority ) {
			add_filter( 'content_save_pre', 'wp_filter_post_kses', $priority );
		}
	}
	if ( is_wp_error( $updated ) || ! $updated ) {
		return false;
	}
	ara_migrate_bundled_blog_taxonomy( $fresh, $slug );
	return true;
}

function ara_migrate_legacy_reiki_content( $post ) {
	return ara_migrate_legacy_bundled_content( $post, 'reiki' );
}

function ara_migrate_legacy_vedic_content( $post ) {
	return ara_migrate_legacy_bundled_content( $post, 'vedic-healing' );
}

function ara_migrate_bundled_editor() {
	if ( empty( $_GET['post'] ) || ! is_scalar( $_GET['post'] ) ) {
		return;
	}
	$post = get_post( absint( $_GET['post'] ) );
	if ( $post && current_user_can( 'edit_post', $post->ID ) ) {
		$slug = ara_canonical_content_slug( $post );
		if ( in_array( $slug, ara_migratable_content_slugs(), true ) ) {
			ara_migrate_legacy_bundled_content( $post, $slug );
		}
		ara_persist_bundled_avatar( $post );
	}
}
add_action( 'load-post.php', 'ara_migrate_bundled_editor' );

function ara_is_degenerate_content( $content ) {
	if ( ! is_string( $content ) || '' === trim( $content ) ) {
		return true;
	}
	$text = wp_strip_all_tags( $content );
	$text = trim( (string) preg_replace( '/\s+/', ' ', $text ) );
	// Treat as degenerate when there is essentially no readable text (for example,
	// an imported or edited page that was reduced to a single hero image).
	return '' === $text || strlen( $text ) < 60;
}

function ara_render_content( $slug ) {
	// The blog is a dynamic listing rendered by the theme; always use the current layout.
	if ( 'blog' === $slug ) {
		get_template_part( 'template-parts/content', $slug );
		return;
	}
	$post = get_post();
	if ( $post && $post->ID && ara_current_slug() === $slug && trim( $post->post_content ) !== '' && is_singular() ) {
		ara_persist_bundled_avatar( $post );
		if ( in_array( $slug, ara_migratable_content_slugs(), true ) && ara_is_legacy_bundled_content( $slug, $post->post_content ) ) {
			ara_migrate_legacy_bundled_content( $post, $slug );
			get_template_part( 'template-parts/content', $slug );
			return;
		}

		// Curated pages ship a canonical layout in the theme. Stored copies can be
		// damaged (reduced to a single image) or contain markup that errors while
		// rendering, which left pages like /vedic-healing/ showing only a hero
		// image or failing outright. Render the bundled layout instead so these
		// pages always display in full.
		$bundled = ara_has_bundled_layout( $slug ) && apply_filters( 'ara_use_bundled_layout', true, $slug, $post );
		if ( $bundled ) {
			get_template_part( 'template-parts/content', $slug );
			return;
		}

		// These bundled layouts already contain their paragraphs; avoid extra ones from wpautop.
		$marker = ara_content_marker( $slug );
		$structured = $marker && false !== strpos( $post->post_content, $marker );
		$autop = $structured ? has_filter( 'the_content', 'wpautop' ) : false;
		if ( false !== $autop ) {
			remove_filter( 'the_content', 'wpautop', $autop );
		}
		ob_start();
		the_content();
		$rendered = ob_get_clean();
		if ( false !== $autop ) {
			add_filter( 'the_content', 'wpautop', $autop );
		}

		// A stored page that renders to nothing but an image (or almost no text)
		// is broken; fall back to the canonical bundled layout.
		if ( $marker && ara_is_degenerate_content( $rendered ) ) {
			$rendered = '';
		}
		if ( '' === $rendered ) {
			get_template_part( 'template-parts/content', $slug );
			return;
		}
		echo $rendered;
		return;
	}
	get_template_part( 'template-parts/content', $slug );
}

/**
 * Whether the theme ships a bundled layout for a slug.
 */
function ara_has_bundled_layout( $slug ) {
	if ( ! is_string( $slug ) || '' === $slug || ! preg_match( '/\A[a-z0-9-]+\z/', $slug ) ) {
		return false;
	}
	return is_readable( get_template_directory() . '/template-parts/content-' . $slug . '.php' );
}

function ara_newsletter_message( $state ) {
	if ( 'success' === $state ) {
		return __( 'Thank you! Your newsletter request has been sent.', 'alexandra' );
	}
	if ( 'invalid' === $state ) {
		return __( 'Please enter a valid email address.', 'alexandra' );
	}
	return __( 'We could not send your request. Please try again or email us directly.', 'alexandra' );
}

function ara_newsletter_form() {
	if ( ! empty( $GLOBALS['ara_bundled_importing'] ) ) {
		return '[alexandra_newsletter]';
	}
	$state = isset( $_GET['newsletter'] ) && is_string( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
	$state = in_array( $state, array( 'success', 'invalid', 'error' ), true ) ? $state : '';
	static $forms = 0;
	$forms++;
	$submitted = isset( $_GET['ara_newsletter_form'] ) && is_string( $_GET['ara_newsletter_form'] ) && ctype_digit( $_GET['ara_newsletter_form'] ) ? (int) $_GET['ara_newsletter_form'] : 1;
	if ( $forms !== $submitted ) {
		$state = '';
	}
	$suffix = $forms > 1 ? '-' . $forms : '';
	ob_start();
	?>
	<form class="newsletter-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-sending="<?php echo esc_attr__( 'Sending…', 'alexandra' ); ?>" data-error="<?php echo esc_attr( ara_newsletter_message( 'error' ) ); ?>">
		<input type="hidden" name="action" value="alexandra_newsletter">
		<input type="hidden" name="ara_newsletter_form" value="<?php echo esc_attr( $forms ); ?>">
		<input type="hidden" id="alexandra_newsletter_nonce<?php echo esc_attr( $suffix ); ?>" name="alexandra_newsletter_nonce" value="<?php echo esc_attr( wp_create_nonce( 'alexandra_newsletter' ) ); ?>">
		<?php wp_referer_field(); ?>
		<div class="newsletter-honeypot" aria-hidden="true"><label for="newsletter-website<?php echo esc_attr( $suffix ); ?>">Website</label><input type="text" id="newsletter-website<?php echo esc_attr( $suffix ); ?>" name="website" tabindex="-1" autocomplete="off"></div>
		<input type="email" id="newsletter-email<?php echo esc_attr( $suffix ); ?>" name="email" placeholder="<?php echo esc_attr__( 'Email Address', 'alexandra' ); ?>" aria-label="<?php echo esc_attr__( 'Email address', 'alexandra' ); ?>" aria-describedby="newsletter-status<?php echo esc_attr( $suffix ); ?>" autocomplete="email" maxlength="254" required>
		<button type="submit"><?php esc_html_e( 'Join the List', 'alexandra' ); ?></button>
	</form>
	<p class="newsletter-status" id="newsletter-status<?php echo esc_attr( $suffix ); ?>" role="status" aria-live="polite" data-state="<?php echo esc_attr( $state ); ?>"><?php echo $state ? esc_html( ara_newsletter_message( $state ) ) : ''; ?></p>
	<p class="newsletter-help"><a href="mailto:hello@americanreikiacademy.com"><?php esc_html_e( 'Prefer email? Contact us directly.', 'alexandra' ); ?></a></p>
	<?php
	return ob_get_clean();
}
add_shortcode( 'alexandra_newsletter', 'ara_newsletter_form' );

function ara_handle_newsletter() {
	$redirect = home_url( '/' );
	$invalid_referer = isset( $_POST['_wp_http_referer'] ) && ! is_string( $_POST['_wp_http_referer'] );
	if ( isset( $_POST['_wp_http_referer'] ) && is_string( $_POST['_wp_http_referer'] ) && '' !== $_POST['_wp_http_referer'] ) {
		$referer = esc_url_raw( wp_unslash( $_POST['_wp_http_referer'] ) );
		if ( $referer && wp_validate_redirect( $referer, $redirect ) === $referer ) {
			$redirect = $referer;
		}
	}
	$state = 'error';
	$nonce = isset( $_POST['alexandra_newsletter_nonce'] ) && is_string( $_POST['alexandra_newsletter_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['alexandra_newsletter_nonce'] ) ) : '';
	$email = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$honeypot = isset( $_POST['website'] ) && is_string( $_POST['website'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['website'] ) ) ) : '';
	$invalid_ajax = isset( $_POST['ara_newsletter_ajax'] ) && ! is_string( $_POST['ara_newsletter_ajax'] );
	$invalid_form = isset( $_POST['ara_newsletter_form'] ) && ( ! is_string( $_POST['ara_newsletter_form'] ) || ! ctype_digit( $_POST['ara_newsletter_form'] ) );
	$form = isset( $_POST['ara_newsletter_form'] ) && is_string( $_POST['ara_newsletter_form'] ) && ctype_digit( $_POST['ara_newsletter_form'] ) ? (int) $_POST['ara_newsletter_form'] : 1;
	$form = $form > 1 && $form <= 999 ? $form : 1;
	if ( $invalid_referer || $invalid_ajax || $invalid_form || ( isset( $_POST['website'] ) && ! is_string( $_POST['website'] ) ) ) {
		$state = 'error';
	} elseif ( $honeypot ) {
		$state = 'success';
	} elseif ( ! $nonce || ! wp_verify_nonce( $nonce, 'alexandra_newsletter' ) ) {
		$state = 'error';
	} elseif ( ! $email || strlen( $email ) > 254 || ! is_email( $email ) ) {
		$state = 'invalid';
	} else {
		$recipient = apply_filters( 'alexandra_newsletter_recipient', get_option( 'admin_email' ) );
		if ( is_email( $recipient ) ) {
			$subject = sprintf( __( 'Newsletter request from %s', 'alexandra' ), get_bloginfo( 'name' ) );
			$message = sprintf( __( 'A visitor requested to join the newsletter: %s', 'alexandra' ), $email );
			if ( wp_mail( $recipient, $subject, $message, array( 'Reply-To: ' . $email ) ) ) {
				$state = 'success';
			}
		}
	}

	if ( $invalid_ajax || ( isset( $_POST['ara_newsletter_ajax'] ) && '1' === $_POST['ara_newsletter_ajax'] ) ) {
		if ( 'success' === $state ) {
			wp_send_json_success( array( 'message' => ara_newsletter_message( $state ), 'state' => $state ) );
		}
		wp_send_json_error( array( 'message' => ara_newsletter_message( $state ), 'state' => $state ) );
	}
	$redirect = add_query_arg( 'newsletter', $state, remove_query_arg( array( 'newsletter', 'ara_newsletter_form' ), $redirect ) );
	if ( $form > 1 ) {
		$redirect = add_query_arg( 'ara_newsletter_form', $form, $redirect );
	}
	wp_safe_redirect( $redirect . '#newsletter-status' . ( $form > 1 ? '-' . $form : '' ) );
	exit;
}
add_action( 'admin_post_alexandra_newsletter', 'ara_handle_newsletter' );
add_action( 'admin_post_nopriv_alexandra_newsletter', 'ara_handle_newsletter' );

/**
 * Print the bundled logo favicon unless the site owner chose a Site Icon
 * in the Customizer (Appearance → Customize → Site Identity).
 */
function ara_favicon_tags() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$images = get_template_directory_uri() . '/assets/images';
	$tags   = array(
		'<link rel="icon" href="' . esc_url( $images . '/favicon.ico' ) . '" sizes="any">',
		'<link rel="icon" type="image/png" href="' . esc_url( $images . '/favicon-32x32.png' ) . '" sizes="32x32">',
		'<link rel="icon" type="image/png" href="' . esc_url( $images . '/favicon-192x192.png' ) . '" sizes="192x192">',
		'<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $images . '/apple-touch-icon.png' ) . '">',
		'<link rel="icon" type="image/png" href="' . esc_url( $images . '/favicon-512x512.png' ) . '" sizes="512x512">',
		'<meta name="theme-color" content="#493B53">',
	);
	echo "\n" . implode( "\n", $tags ) . "\n";
}
add_action( 'wp_head', 'ara_favicon_tags', 5 );

function alexandra_scripts() {
	wp_enqueue_style( 'alexandra-theme', get_template_directory_uri() . '/assets/css/theme.css', array(), ALEXANDRA_VERSION );
	wp_enqueue_style( 'alexandra-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'alexandra-theme' ), ALEXANDRA_VERSION );
	wp_enqueue_script( 'alexandra-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), ALEXANDRA_VERSION, true );
	wp_enqueue_script( 'alexandra-legal', get_template_directory_uri() . '/assets/js/legal.js', array(), ALEXANDRA_VERSION, true );
	wp_enqueue_script( 'alexandra-motion', get_template_directory_uri() . '/assets/js/motion.js', array( 'alexandra-nav' ), ALEXANDRA_VERSION, true );
	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'alexandra_scripts' );

function alexandra_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'caption', 'comment-form', 'comment-list', 'gallery', 'search-form', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height' => 300,
		'width' => 300,
		'flex-height' => true,
		'flex-width' => true,
	) );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'alexandra' ),
		'footer' => __( 'Footer Menu', 'alexandra' ),
	) );
}
add_action( 'after_setup_theme', 'alexandra_setup' );

function alexandra_widgets() {
	register_sidebar( array(
		'name' => __( 'Footer Widget Area', 'alexandra' ),
		'id' => 'sidebar-1',
		'before_widget' => '<div class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
}
add_action( 'widgets_init', 'alexandra_widgets' );

require_once get_template_directory() . '/inc/media.php';
