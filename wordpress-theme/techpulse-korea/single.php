<?php
get_header();
?>
<main class="wrap page-shell">
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('single-entry'); ?>>
      <div class="eyebrow"><?php echo wp_kses_post(get_the_category_list(' · ')); ?></div>
      <h1><?php the_title(); ?></h1>
      <p class="post-meta"><?php echo esc_html(get_the_date()); ?> · <?php echo esc_html(get_the_author()); ?></p>
      <?php if (has_post_thumbnail()) : ?>
        <div class="page-featured-image"><?php the_post_thumbnail('large'); ?></div>
      <?php endif; ?>
      <div class="page-content"><?php the_content(); ?></div>
      <?php the_post_navigation(); ?>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
