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
		<div class="page-hero-lead" style="margin-top:24px;max-width:640px;">
			<p>The page you are looking for could not be found. Please return to the <a style="color:#9572B0;" href="<?php echo esc_url( home_url( '/' ) ); ?>">homepage</a>.</p>
		</div>
	</section>
</main>
<?php
get_footer();
