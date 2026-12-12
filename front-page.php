<?php
/**
 * Front page template.
 */
get_header();
?>
<main id="content">
	<?php if ( is_page() && get_post() && 'home' !== ara_canonical_content_slug( get_post() ) && trim( get_post()->post_content ) !== '' ) : ?>
		<div class="simple-content"><div class="content-wrap"> <?php the_content(); ?> </div></div>
	<?php else : ?>
		<?php ara_render_content( 'home' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
