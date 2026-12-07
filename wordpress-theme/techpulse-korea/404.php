<?php
get_header();
?>
<main class="wrap page-shell">
  <div class="eyebrow">404</div>
  <h1><?php esc_html_e('Page not found', 'dwell-washington'); ?></h1>
  <p><?php esc_html_e('The page may have moved. Use the site navigation or return to the homepage.', 'dwell-washington'); ?></p>
  <a class="btn primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Return home', 'dwell-washington'); ?></a>
</main>
<?php get_footer(); ?>
