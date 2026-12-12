<?php
/**
 * Single post template.
 */
get_header();
$slug  = get_post_field( 'post_name', get_post() );
$known = array(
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
				<?php if ( has_post_thumbnail() ) : ?><div class="post-thumb"><?php the_post_thumbnail(); ?></div><?php endif; ?>
				<h1 class="page-hero-title"><?php the_title(); ?></h1>
				<div class="post-meta"><?php the_date(); ?> &middot; <?php the_category( ', ' ); ?></div>
				<?php the_content(); ?>
				<div style="margin-top:48px;padding-top:28px;border-top:1px solid #E5DDEF;">
					<a class="btn-outline" href="<?php echo esc_url( home_url( 'blog' ) ); ?>"><span>&larr; Back to Blog</span></a>
				</div>
			</div></div>
		</article>
	<?php endwhile; endif; ?>
</main>
<?php
}
get_footer();
