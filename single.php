<?php
/**
 * Single post template.
 */
get_header();
$slug = ara_current_slug();
?>
<main id="content">
	<?php if ( isset( ara_content_posts()[ $slug ] ) ) : ?>
		<?php ara_render_content( $slug ); ?>
		<?php if ( get_post() && get_the_ID() && empty( $GLOBALS['ara_comments_rendered'][ get_the_ID() ] ) ) : ?><div class="ara-article-comments"><?php comments_template(); ?></div><?php endif; ?>
	<?php else : ?>
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="simple-content"><div class="content-wrap">
					<?php if ( has_post_thumbnail() ) : ?><div class="post-thumb"><?php the_post_thumbnail(); ?></div><?php endif; ?>
					<h1 class="page-hero-title"><?php the_title(); ?></h1>
					<div class="post-meta"><?php the_date(); ?> &middot; <?php the_category( ', ' ); ?></div>
					<?php the_content(); ?>
					<div class="post-back-link">
						<a class="btn-outline" href="<?php echo esc_url( ara_content_url( 'blog' ) ); ?>"><span>&larr; Back to Blog</span></a>
					</div>
				</div></div>
				<?php if ( empty( $GLOBALS['ara_comments_rendered'][ get_the_ID() ] ) ) : ?><div class="ara-article-comments"><?php comments_template(); ?></div><?php endif; ?>
			</article>
		<?php endwhile; endif; ?>
	<?php endif; ?>
</main>
<?php
get_footer();
