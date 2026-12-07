<?php
get_header();
?>
<main class="wrap page-shell">
  <header class="page-heading">
    <div class="eyebrow"><?php esc_html_e('Search', 'dwell-washington'); ?></div>
    <h1><?php printf(esc_html__('Results for: %s', 'dwell-washington'), esc_html(get_search_query())); ?></h1>
  </header>
  <?php if (have_posts()) : ?>
    <div class="post-list">
      <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('template-parts/content', 'card'); ?>
      <?php endwhile; ?>
    </div>
    <nav class="pagination" aria-label="<?php esc_attr_e('Search result pages', 'dwell-washington'); ?>">
      <?php the_posts_pagination(); ?>
    </nav>
  <?php else : ?>
    <p><?php esc_html_e('No results found. Try another search.', 'dwell-washington'); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
