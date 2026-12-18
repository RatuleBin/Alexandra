<?php
/** Template part: Blog (The Journal). */
$ara_blog_state = ara_blog_filter_state();
$ara_blog_archive = is_category() || is_tag();
$ara_blog_filter = $ara_blog_state['slug'];
$ara_blog_type = $ara_blog_state['type'];
$ara_blog_count = 0;
$ara_blog_cards = array();

foreach ( ara_blog_articles() as $ara_blog_slug => $ara_blog_article ) {
	$ara_blog_match = ara_blog_article_matches( $ara_blog_article, $ara_blog_type, $ara_blog_filter );
	if ( $ara_blog_archive && ! $ara_blog_match ) {
		continue;
	}
	$ara_blog_card = ara_blog_card( $ara_blog_slug );
	if ( ! $ara_blog_card ) {
		continue;
	}
	if ( $ara_blog_match ) {
		$ara_blog_count++;
	}
	$ara_blog_cards[] = array( 'html' => $ara_blog_card, 'match' => $ara_blog_match );
}

if ( ( $ara_blog_archive || is_home() ) && have_posts() ) {
	while ( have_posts() ) {
		the_post();
		if ( isset( ara_content_posts()[ get_post_field( 'post_name', get_the_ID() ) ] ) ) {
			continue;
		}
		$ara_blog_custom = ara_blog_custom_card( get_post() );
		if ( ! $ara_blog_custom ) {
			continue;
		}
		$ara_blog_count++;
		$ara_blog_cards[] = array( 'html' => $ara_blog_custom, 'match' => true );
	}
	wp_reset_postdata();
}

$ara_blog_has_featured = ( ! $ara_blog_filter && ! $ara_blog_archive && $ara_blog_cards );
$ara_blog_count_label = 1 === $ara_blog_count
	? __( '1 essay', 'alexandra' )
	/* translators: %d: number of journal essays. */
	: sprintf( __( '%d essays', 'alexandra' ), $ara_blog_count );
?>
<section class="ara-blog" aria-labelledby="ara-blog-title" data-active-filter="<?php echo esc_attr( $ara_blog_filter ); ?>" data-active-type="<?php echo esc_attr( $ara_blog_type ); ?>" data-tags="<?php echo esc_attr( implode( ',', ara_blog_tag_slugs() ) ); ?>" data-archive="<?php echo $ara_blog_archive ? '1' : '0'; ?>">
  <div class="ara-blog-hero">
    <span class="ara-blog-orb" aria-hidden="true"></span>
    <div class="ara-blog-hero-inner">
      <div class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><span class="eyebrow-text">The Journal</span></div>
      <h1 class="ara-blog-title" id="ara-blog-title">Reflections on <em>healing</em> &amp; the spiritual path</h1>
      <p class="ara-blog-lead">Reiki, Vedic healing, meditation, mantra, and the sacred arts &mdash; essays by Alexandra Savithri Amba.</p>
      <p class="ara-blog-count"><?php echo esc_html( $ara_blog_count_label ); ?></p>
    </div>
  </div>

  <div class="ara-blog-bar">
    <div class="ara-blog-bar-inner">
      <span class="ara-blog-bar-label">Browse</span>
      <nav class="ara-blog-filters" aria-label="Article categories">
        <a href="<?php echo esc_url( ara_content_url( 'blog' ) ); ?>" data-filter="all"<?php if ( ! $ara_blog_filter ) : ?> aria-current="page"<?php endif; ?>>All</a>
        <?php foreach ( ara_blog_categories() as $ara_blog_category_slug => $ara_blog_category_name ) : ?>
          <a href="<?php echo esc_url( ara_blog_taxonomy_url( 'category', $ara_blog_category_slug ) ); ?>" data-filter="<?php echo esc_attr( $ara_blog_category_slug ); ?>"<?php if ( 'category' === $ara_blog_type && $ara_blog_filter === $ara_blog_category_slug ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $ara_blog_category_name ); ?></a>
        <?php endforeach; ?>
      </nav>
      <form class="site-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
        <label class="screen-reader-text" for="blog-search"><?php esc_attr_e( 'Search articles', 'alexandra' ); ?></label>
        <input type="search" id="blog-search" name="s" placeholder="<?php esc_attr_e( 'Search articles&#8230;', 'alexandra' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
        <button type="submit"><?php esc_html_e( 'Search', 'alexandra' ); ?></button>
      </form>
    </div>
  </div>

  <div class="ara-blog-inner">
    <h2 class="screen-reader-text">Latest articles</h2>
    <div class="blog-grid<?php echo $ara_blog_has_featured ? ' has-featured' : ''; ?>">
      <?php
      foreach ( $ara_blog_cards as $ara_blog_index => $ara_blog_item ) :
        $ara_blog_html = $ara_blog_item['html'];
        if ( ! $ara_blog_item['match'] ) {
          $ara_blog_html = str_replace( '<article class="ara-card"', '<article class="ara-card" hidden', $ara_blog_html );
        }
        if ( $ara_blog_has_featured && 0 === $ara_blog_index ) {
          $ara_blog_html = preg_replace( '/class="ara-card([^"]*)"/', 'class="ara-card$1 ara-card-featured"', $ara_blog_html, 1 );
          $ara_blog_html = str_replace( '<div class="ara-card-body">', '<div class="ara-card-body"><span class="ara-card-flag">Featured</span>', $ara_blog_html );
        }
        echo $ara_blog_html;
      endforeach;
      ?>
    </div>
    <p class="ara-blog-empty" role="status" aria-live="polite"<?php if ( $ara_blog_count ) : ?> hidden<?php endif; ?>>No articles found.</p>

    <div class="ara-blog-subscribe">
      <div class="ara-blog-subscribe-copy">
        <div class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span><span class="eyebrow-text">Stay in touch</span></div>
        <h2>New essays, by email</h2>
        <p>Occasional letters with new writing, class announcements and gatherings from the American Reiki Academy and the Vedic Healing Center.</p>
      </div>
      <div class="ara-blog-subscribe-form">
        <label class="newsletter-label" for="newsletter-email">Email Address</label>
        <?php echo ara_newsletter_form(); ?>
      </div>
    </div>
  </div>
</section>
