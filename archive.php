<?php
/**
 * Index / archive fallback.
 */
get_header();
?>
<main id="content">
	<?php if ( ara_blog_archive_filter() ) : ?>
		<?php get_template_part( 'template-parts/content', 'blog' ); ?>
	<?php else : ?>
	<div class="simple-content"><div class="content-wrap">
		<h1 class="page-hero-title"><?php the_archive_title(); ?></h1>
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-list-item' ); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="post-meta"><?php the_date(); ?></div>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; the_posts_pagination(); else : ?>
			<p>No posts found.</p>
		<?php endif; ?>
	</div></div>
	<?php endif; ?>
</main>
<?php
get_footer();
