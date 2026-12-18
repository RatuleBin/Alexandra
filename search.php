<?php
/**
 * Search results template.
 */
get_header();
?>
<main id="content">
	<div class="simple-content"><div class="content-wrap">
		<h1 class="page-hero-title">Search Results<?php if ( get_search_query() ) : ?> for <em>&ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</em><?php endif; ?></h1>
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-list-item post-list-item--compact' ); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; the_posts_pagination(); else : ?>
			<div class="page-hero-lead page-hero-lead--compact">
				<p>No articles matched your search. Try different keywords, or explore the links below.</p>
				<form class="site-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
					<label class="screen-reader-text" for="results-search"><?php esc_attr_e( 'Search the site', 'alexandra' ); ?></label>
					<input type="search" id="results-search" name="s" placeholder="<?php esc_attr_e( 'Search the site&#8230;', 'alexandra' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
					<button type="submit"><?php esc_html_e( 'Search', 'alexandra' ); ?></button>
				</form>
				<ul class="quick-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'alexandra' ); ?></a></li>
					<li><a href="<?php echo esc_url( ara_content_url( 'blog' ) ); ?>"><?php esc_html_e( 'Journal', 'alexandra' ); ?></a></li>
					<li><a href="<?php echo esc_url( ara_content_url( 'reiki' ) ); ?>"><?php esc_html_e( 'Reiki Academy', 'alexandra' ); ?></a></li>
					<li><a href="<?php echo esc_url( ara_content_url( 'vedic-healing' ) ); ?>"><?php esc_html_e( 'Vedic Healing', 'alexandra' ); ?></a></li>
				</ul>
			</div>
		<?php endif; ?>
	</div></div>
</main>
<?php
get_footer();
