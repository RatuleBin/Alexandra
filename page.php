<?php
/**
 * Page template. Renders bundled content when a page has no database content.
 */
get_header();
$slug = ara_current_slug();
?>
<main id="content">
	<?php if ( isset( ara_content_pages()[ $slug ] ) || isset( ara_content_posts()[ $slug ] ) ) : ?>
		<?php ara_render_content( $slug ); ?>
	<?php else : ?>
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="simple-content"><div class="content-wrap">
					<h1 class="page-hero-title"><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</div></div>
			</article>
		<?php endwhile; endif; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
