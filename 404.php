<?php
/**
 * 404 template.
 */
get_header();
?>
<main id="content">
	<section class="simple-hero">
		<div class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><span class="eyebrow-text">Page not found</span></div>
		<h1 class="page-hero-title">404</h1>
		<div class="page-hero-lead page-hero-lead--compact">
			<p>The page you are looking for could not be found. Try a search, or jump back in:</p>
			<form class="site-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
				<label class="screen-reader-text" for="notfound-search"><?php esc_attr_e( 'Search the site', 'alexandra' ); ?></label>
				<input type="search" id="notfound-search" name="s" placeholder="<?php esc_attr_e( 'Search the site&#8230;', 'alexandra' ); ?>">
				<button type="submit"><?php esc_html_e( 'Search', 'alexandra' ); ?></button>
			</form>
			<ul class="quick-links">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'alexandra' ); ?></a></li>
				<li><a href="<?php echo esc_url( ara_content_url( 'reiki' ) ); ?>"><?php esc_html_e( 'Reiki Academy', 'alexandra' ); ?></a></li>
				<li><a href="<?php echo esc_url( ara_content_url( 'vedic-healing' ) ); ?>"><?php esc_html_e( 'Vedic Healing', 'alexandra' ); ?></a></li>
				<li><a href="<?php echo esc_url( ara_content_url( 'blog' ) ); ?>"><?php esc_html_e( 'Journal', 'alexandra' ); ?></a></li>
			</ul>
		</div>
	</section>
</main>
<?php
get_footer();
