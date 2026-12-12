<?php
/**
 * Index / blog fallback.
 */
get_header();
?>
<main id="content">
	<?php if ( is_home() ) : ?>
		<?php get_template_part( 'template-parts/content', 'blog' ); ?>
		<?php
		$ara_custom_posts = array();
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				if ( ! isset( ara_content_posts()[ get_post_field( 'post_name', get_the_ID() ) ] ) ) {
					$ara_custom_posts[] = get_post();
				}
			}
			wp_reset_postdata();
		}
		if ( $ara_custom_posts ) : ?>
			<div class="simple-content"><div class="content-wrap">
			<?php foreach ( $ara_custom_posts as $ara_custom_post ) : ?>
				<article id="post-<?php echo esc_attr( $ara_custom_post->ID ); ?>" <?php post_class( '', $ara_custom_post->ID ); ?>>
					<h2><a href="<?php echo esc_url( get_permalink( $ara_custom_post ) ); ?>"><?php echo esc_html( get_the_title( $ara_custom_post ) ); ?></a></h2>
					<?php echo wp_kses_post( get_the_excerpt( $ara_custom_post ) ); ?>
				</article>
			<?php endforeach; ?>
			<?php the_posts_pagination(); ?>
			</div></div>
		<?php endif; ?>
	<?php else : ?>
		<div class="simple-content"><div class="content-wrap">
			<h1 class="page-hero-title">Blog</h1>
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
