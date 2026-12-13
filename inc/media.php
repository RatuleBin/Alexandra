<?php
/**
 * Local image ownership and WordPress Media Library import.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ara_bundled_image_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$path = get_template_directory() . '/content/image-manifest.json';
		$data = is_readable( $path ) ? json_decode( file_get_contents( $path ), true ) : array();
		$manifest = array();
		if ( is_array( $data ) ) {
			foreach ( $data as $entry ) {
				if ( isset( $entry['file'] ) && is_string( $entry['file'] ) && preg_match( '/\A[A-Za-z0-9_.-]+\.(?:jpe?g|png)\z/i', $entry['file'] ) ) {
					$manifest[ $entry['file'] ] = $entry;
				}
			}
		}
	}
	return $manifest;
}

function ara_bundled_media_state() {
	$state = get_option( 'alexandra_bundled_media_v1', array() );
	if ( ! is_array( $state ) ) {
		$state = array();
	}
	$state = array(
		'files' => isset( $state['files'] ) && is_array( $state['files'] ) ? $state['files'] : array(),
		'errors' => isset( $state['errors'] ) && is_array( $state['errors'] ) ? $state['errors'] : array(),
	);
	// Older imports let an image claim a page slug (an attachment titled
	// "Vedic Healing" took over /vedic-healing/), which replaced the page with
	// the raw image. Repair existing media libraries once per version.
	$repaired = get_option( 'alexandra_bundled_media_slug_repair', '' );
	if ( ALEXANDRA_VERSION !== $repaired ) {
		ara_release_attachment_page_slugs();
		update_option( 'alexandra_bundled_media_slug_repair', ALEXANDRA_VERSION, false );
	}
	return $state;
}

function ara_bundled_media_pending( $state ) {
	$pending = array();
	foreach ( ara_bundled_image_manifest() as $filename => $entry ) {
		if ( ! isset( $state['files'][ $filename ] ) ) {
			$pending[ $filename ] = $entry;
		}
	}
	return $pending;
}

function ara_schedule_bundled_media( $state = null ) {
	if ( ! is_array( $state ) ) {
		$state = ara_bundled_media_state();
	}
	$pending = ara_bundled_media_pending( $state );
	if ( ! $pending ) {
		wp_clear_scheduled_hook( 'ara_import_bundled_media' );
		return;
	}
	if ( wp_next_scheduled( 'ara_import_bundled_media' ) ) {
		return;
	}
	$next = time() + 10;
	$retry = array();
	$untried = false;
	foreach ( $pending as $filename => $entry ) {
		if ( isset( $state['errors'][ $filename ]['retry_at'] ) ) {
			$retry[] = (int) $state['errors'][ $filename ]['retry_at'];
		} else {
			$untried = true;
		}
	}
	if ( ! $untried && $retry ) {
		$next = max( $next, min( $retry ) );
	}
	wp_schedule_single_event( $next, 'ara_import_bundled_media' );
}

function ara_schedule_bundled_media_admin() {
	if ( current_user_can( 'upload_files' ) && ! ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
		ara_schedule_bundled_media();
	}
}
add_action( 'after_switch_theme', 'ara_schedule_bundled_media' );
add_action( 'admin_init', 'ara_schedule_bundled_media_admin' );

/**
 * Attachment titles also become their slug, and an attachment slug can capture a
 * page URL (an image titled "Vedic Healing" served /vedic-healing/). Keep image
 * titles away from any slug the theme owns.
 */
function ara_safe_attachment_title( $title ) {
	$title = trim( (string) $title );
	$slug = sanitize_title( $title );
	if ( '' === $slug || ( function_exists( 'ara_content_type' ) && ! ara_content_type( $slug ) ) ) {
		return $title;
	}
	return $title . ' image';
}

/**
 * Detach page and post slugs from bundled attachments that captured them.
 */
function ara_release_attachment_page_slugs() {
	if ( ! function_exists( 'ara_content_type' ) ) {
		return;
	}
	$slugs = array_merge( array_keys( ara_content_pages() ), array_keys( ara_content_posts() ) );
	foreach ( $slugs as $slug ) {
		$attachments = get_posts( array(
			'post_type' => 'attachment',
			'post_status' => 'any',
			'posts_per_page' => 5,
			'fields' => 'ids',
			'post_name__in' => array( $slug ),
		) );
		if ( ! $attachments ) {
			continue;
		}
		$suffix = 0;
		foreach ( $attachments as $attachment_id ) {
			$new_slug = $slug . '-image';
			$candidate = $new_slug;
			while ( get_page_by_path( $candidate, OBJECT, 'attachment' ) ) {
				$suffix++;
				$candidate = $new_slug . '-' . $suffix;
			}
			wp_update_post( array(
				'ID' => $attachment_id,
				'post_name' => $candidate,
			) );
		}
	}
}

/**
 * Run the slug repair once per theme version, including front-end requests, so
 * a hijacked page URL is released without waiting for an admin visit.
 */
function ara_maybe_release_attachment_page_slugs() {
	if ( get_option( 'alexandra_bundled_media_slug_repair', '' ) === ALEXANDRA_VERSION ) {
		return;
	}
	ara_release_attachment_page_slugs();
	update_option( 'alexandra_bundled_media_slug_repair', ALEXANDRA_VERSION, false );
}
add_action( 'wp_loaded', 'ara_maybe_release_attachment_page_slugs' );

function ara_import_bundled_image( $entry ) {
	$filename = $entry['file'];
	$existing = get_posts( array(
		'post_type' => 'attachment',
		'post_status' => array( 'inherit', 'private', 'publish', 'draft', 'trash' ),
		'posts_per_page' => 1,
		'fields' => 'ids',
		'meta_key' => '_alexandra_bundled_image',
		'meta_value' => $filename,
	) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$path = get_template_directory() . '/assets/images/' . $filename;
	if ( ! is_readable( $path ) ) {
		return new WP_Error( 'alexandra_image_missing', __( 'The bundled image could not be read.', 'alexandra' ) );
	}
	$type = wp_check_filetype( $filename );
	if ( empty( $type['type'] ) || 0 !== strpos( $type['type'], 'image/' ) ) {
		return new WP_Error( 'alexandra_image_type', __( 'The bundled image type is not supported.', 'alexandra' ) );
	}
	$contents = file_get_contents( $path );
	if ( false === $contents || '' === $contents ) {
		return new WP_Error( 'alexandra_image_empty', __( 'The bundled image is empty.', 'alexandra' ) );
	}
	$upload = wp_upload_bits( $filename, null, $contents );
	if ( ! empty( $upload['error'] ) ) {
		return new WP_Error( 'alexandra_image_upload', $upload['error'] );
	}
	$id = wp_insert_attachment( array(
		'post_title' => ara_safe_attachment_title( sanitize_text_field( isset( $entry['title'] ) ? $entry['title'] : $filename ) ),
		'post_mime_type' => $type['type'],
		'guid' => $upload['url'],
		'post_status' => 'inherit',
	), $upload['file'], 0, true );
	if ( is_wp_error( $id ) || ! $id ) {
		wp_delete_file( $upload['file'] );
		return is_wp_error( $id ) ? $id : new WP_Error( 'alexandra_image_attachment', __( 'The attachment could not be created.', 'alexandra' ) );
	}
	update_post_meta( $id, '_alexandra_bundled_image', $filename );
	if ( isset( $entry['alt'] ) && '' !== $entry['alt'] ) {
		update_post_meta( $id, '_wp_attachment_image_alt', sanitize_text_field( $entry['alt'] ) );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $id, $upload['file'] );
	if ( is_array( $metadata ) && $metadata ) {
		wp_update_attachment_metadata( $id, $metadata );
	}
	return (int) $id;
}

function ara_process_bundled_media( $limit = 6 ) {
	$state = ara_bundled_media_state();
	if ( ! ara_bundled_media_pending( $state ) || get_transient( 'alexandra_bundled_media_lock' ) ) {
		return $state;
	}
	set_transient( 'alexandra_bundled_media_lock', 1, 5 * MINUTE_IN_SECONDS );
	$processed = 0;
	try {
		foreach ( ara_bundled_media_pending( $state ) as $filename => $entry ) {
			if ( $processed >= $limit ) {
				break;
			}
			if ( isset( $state['errors'][ $filename ]['retry_at'] ) && $state['errors'][ $filename ]['retry_at'] > time() ) {
				continue;
			}
			$processed++;
			$id = ara_import_bundled_image( $entry );
			if ( is_wp_error( $id ) ) {
				$state['errors'][ $filename ] = array( 'message' => $id->get_error_message(), 'retry_at' => time() + HOUR_IN_SECONDS );
				continue;
			}
			$state['files'][ $filename ] = $id;
			unset( $state['errors'][ $filename ] );
		}
		if ( $processed ) {
			update_option( 'alexandra_bundled_media_v1', $state, false );
		}
	} finally {
		delete_transient( 'alexandra_bundled_media_lock' );
	}
	ara_schedule_bundled_media( $state );
	return $state;
}
add_action( 'ara_import_bundled_media', 'ara_process_bundled_media' );

function ara_bundled_media_library() {
	if ( current_user_can( 'upload_files' ) ) {
		ara_process_bundled_media();
	}
}
add_action( 'load-upload.php', 'ara_bundled_media_library' );

function ara_bundled_media_notice() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'upload' !== $screen->id || ! current_user_can( 'upload_files' ) ) {
		return;
	}
	$state = ara_bundled_media_state();
	$pending = ara_bundled_media_pending( $state );
	if ( ! $pending ) {
		return;
	}
	if ( $state['errors'] ) {
		printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html__( 'Some Alexandra images could not be copied to the Media Library. Check that the uploads directory is writable; WordPress will retry automatically. The website images are still available in the theme.', 'alexandra' ) );
		return;
	}
	printf( '<div class="notice notice-info"><p>%s</p></div>', esc_html( sprintf( __( 'Alexandra is copying its website images to the Media Library (%1$d of %2$d complete). Refresh this page to continue if the automatic import is paused.', 'alexandra' ), count( $state['files'] ), count( ara_bundled_image_manifest() ) ) ) );
}
add_action( 'admin_notices', 'ara_bundled_media_notice' );

function ara_local_comment_avatar( $args, $id_or_email ) {
	if ( ! is_admin() && $id_or_email instanceof WP_Comment && empty( $args['url'] ) ) {
		$args['url'] = ara_local_avatar_url();
		$args['found_avatar'] = false;
	}
	return $args;
}
add_filter( 'pre_get_avatar_data', 'ara_local_comment_avatar', 20, 2 );
