<?php
get_header();
?>
<main class="wrap page-shell">
  <header class="page-heading">
    <div class="eyebrow"><?php esc_html_e('TechPulse Korea · Published articles', 'dwell-washington'); ?></div>
    <?php if (is_home()) : ?>
      <h1><?php esc_html_e('置业资讯', 'dwell-washington'); ?></h1>
    <?php else : ?>
      <?php the_archive_title('<h1>', '</h1>'); ?>
    <?php endif; ?>
    <?php the_archive_description('<div class="page-content">', '</div>'); ?>
  </header>
  <?php if (have_posts()) : ?>
    <div class="post-list">
      <?php while (have_posts()) : the_post(); ?>
        <?php get_template_part('template-parts/content', 'card'); ?>
      <?php endwhile; ?>
    </div>
    <nav class="pagination" aria-label="<?php esc_attr_e('Article pages', 'dwell-washington'); ?>">
      <?php the_posts_pagination(); ?>
    </nav>
  <?php else : ?>
    <p><?php esc_html_e('No published articles are available yet.', 'dwell-washington'); ?></p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
