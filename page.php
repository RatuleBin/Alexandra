<?php
/**
 * Page template. Renders the original page content from a template part so the
 * site reproduces the export exactly. Falls back to the standard loop.
 */
get_header();
$slug  = get_post_field( 'post_name', get_post() );
$known = array(
	'home','about','gatherings','spiritual-mentorship','pilgrimages-to-india',
	'private-sessions','reiki','vedic-healing','spiritual-wealth-podcast',
	'digital-offerings','blog','privacy-policy','terms-conditions',
	'what-to-expect-first-reiki-session','five-minutes-of-mantra-daily-practice',
	'why-a-pilgrimage-to-india-changes-you','healing-is-not-linear',
	'finding-a-spiritual-mentor','gathering-in-sacred-sound',
);
if ( in_array( $slug, $known, true ) ) {
	get_template_part( 'template-parts/content', $slug );
} else {
?>
<main id="content">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="simple-content"><div class="content-wrap">
				<h1 class="page-hero-title"><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</div></div>
		</article>
	<?php endwhile; endif; ?>
</main>
<?php
}
get_footer();
