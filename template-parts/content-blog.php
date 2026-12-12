<?php
/** Template part: Blog. */
$ara_blog_filter = ara_blog_archive_filter();
$ara_blog_archive = is_category() || is_tag();
?>
<section class="ara-blog" aria-label="Blog articles" data-active-filter="<?php echo esc_attr( $ara_blog_filter ); ?>" data-archive="<?php echo $ara_blog_archive ? '1' : '0'; ?>">
  <h1 class="screen-reader-text">Blog</h1>
  <nav class="ara-blog-filters" aria-label="Article categories">
    <a href="<?php echo esc_url( ara_content_url('blog') ); ?>" data-filter="all"<?php if ( ! $ara_blog_filter ) : ?> aria-current="page"<?php endif; ?>>All</a>
    <?php foreach ( ara_blog_categories() as $category_slug => $name ) : ?>
      <a href="<?php echo esc_url( ara_blog_taxonomy_url('category', $category_slug) ); ?>" data-filter="<?php echo esc_attr( $category_slug ); ?>"<?php if ( $ara_blog_filter === $category_slug ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $name ); ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="ara-grid blog-grid">
    <?php foreach ( ara_blog_articles() as $article_slug => $article ) : ?>
      <?php if ( $ara_blog_archive && $ara_blog_filter && 'demo' !== $ara_blog_filter && $article['category'] !== $ara_blog_filter && $article['tag'] !== $ara_blog_filter ) { continue; } ?>
      <?php echo ara_blog_card( $article_slug ); ?>
    <?php endforeach; ?>
  </div>
  <p class="ara-blog-empty" hidden>No articles found.</p>
</section>
