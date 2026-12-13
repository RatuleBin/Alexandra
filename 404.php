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
			<p>The page you are looking for could not be found. Please return to the <a class="accent-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">homepage</a>.</p>
		</div>
	</section>
</main>
<?php
get_footer();
