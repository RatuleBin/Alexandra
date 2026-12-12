<?php
/** Template part: Blog. */
$ara_blog_state = ara_blog_filter_state();
$ara_blog_archive = is_category() || is_tag();
$ara_blog_filter = $ara_blog_state['slug'];
$ara_blog_type = $ara_blog_state['type'];
$ara_blog_count = 0;
?>
<section class="ara-blog" aria-label="Blog articles" data-active-filter="<?php echo esc_attr( $ara_blog_filter ); ?>" data-active-type="<?php echo esc_attr( $ara_blog_type ); ?>" data-tags="<?php echo esc_attr( implode( ',', ara_blog_tag_slugs() ) ); ?>" data-archive="<?php echo $ara_blog_archive ? '1' : '0'; ?>">
  <h1 class="screen-reader-text">Blog</h1>
  <nav class="ara-blog-filters" aria-label="Article categories">
    <a href="<?php echo esc_url( ara_content_url('blog') ); ?>" data-filter="all"<?php if ( ! $ara_blog_filter ) : ?> aria-current="page"<?php endif; ?>>All</a>
    <?php foreach ( ara_blog_categories() as $category_slug => $name ) : ?>
      <a href="<?php echo esc_url( ara_blog_taxonomy_url('category', $category_slug) ); ?>" data-filter="<?php echo esc_attr( $category_slug ); ?>"<?php if ( 'category' === $ara_blog_type && $ara_blog_filter === $category_slug ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $name ); ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="ara-grid blog-grid">
    <?php foreach ( ara_blog_articles() as $article_slug => $article ) : ?>
      <?php
      $ara_blog_match = ara_blog_article_matches( $article, $ara_blog_type, $ara_blog_filter );
      if ( $ara_blog_archive && ! $ara_blog_match ) { continue; }
      $ara_blog_card = ara_blog_card( $article_slug );
      if ( $ara_blog_card && $ara_blog_match ) { $ara_blog_count++; }
      if ( ! $ara_blog_match ) { $ara_blog_card = str_replace( '<article class="ara-card"', '<article hidden class="ara-card"', $ara_blog_card ); }
      ?>
      <?php echo $ara_blog_card; ?>
    <?php endforeach;
      if ( $ara_blog_archive && have_posts() ) {
        while ( have_posts() ) {
          the_post();
          if ( isset( ara_content_posts()[ get_post_field( 'post_name', get_the_ID() ) ] ) ) { continue; }
          $ara_blog_custom = ara_blog_custom_card( get_post() );
          if ( $ara_blog_custom ) { $ara_blog_count++; }
          echo $ara_blog_custom;
        }
      }
    ?>
  </div>
  <p class="ara-blog-empty" role="status" aria-live="polite"<?php if ( $ara_blog_count ) : ?> hidden<?php endif; ?>>No articles found.</p>
</section>
