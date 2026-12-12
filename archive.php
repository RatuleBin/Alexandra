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
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom:48px;border-bottom:1px solid #E5DDEF;padding-bottom:32px;">
				<h2 style="font-family:'Newsreader',serif;font-size:34px;margin-bottom:12px;"><a style="color:#493B53;text-decoration:none;" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="post-meta" style="color:#9572B0;font-size:13px;letter-spacing:2px;text-transform:uppercase;margin-bottom:14px;"><?php the_date(); ?></div>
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
