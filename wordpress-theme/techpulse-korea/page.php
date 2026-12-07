<?php
get_header();
?>
<?php while (have_posts()) : the_post(); ?>
  <?php if ('' === trim(wp_strip_all_tags(get_the_content()))) : ?>
    <?php
    $route_slug = get_post_field('post_name', get_the_ID());
    include get_template_directory() . '/template-parts/site-page.php';
    ?>
  <?php else : ?>
    <main class="wrap page-shell">
      <article <?php post_class('content-page'); ?>>
        <div class="eyebrow"><?php esc_html_e('Dwell Washington · The Schneider Team', 'dwell-washington'); ?></div>
        <h1><?php the_title(); ?></h1>
        <?php if (has_post_thumbnail()) : ?>
          <div class="page-featured-image"><?php the_post_thumbnail('large'); ?></div>
        <?php endif; ?>
        <div class="page-content">
          <?php
          the_content();
          wp_link_pages(array('before' => '<nav class="page-links">', 'after' => '</nav>'));
          ?>
        </div>
      </article>
    </main>
  <?php endif; ?>
<?php endwhile; ?>
<?php get_footer(); ?>
