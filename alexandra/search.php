<?php
/**
 * Search results template.
 */
get_header();
?>
<main id="content">
	<div class="simple-content"><div class="content-wrap">
		<h1 class="page-hero-title">Search Results</h1>
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom:32px;">
				<h2 style="font-family:'Newsreader',serif;font-size:30px;"><a style="color:#493B53;text-decoration:none;" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; the_posts_pagination(); else : ?>
			<p>No results found.</p>
		<?php endif; ?>
	</div></div>
</main>
<?php
get_footer();
