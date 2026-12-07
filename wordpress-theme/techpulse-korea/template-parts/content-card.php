<article <?php post_class('post-card'); ?>>
  <div class="post-meta"><?php echo esc_html(get_the_date()); ?></div>
  <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
  <div class="page-content"><?php the_excerpt(); ?></div>
  <a class="issue-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read article →', 'dwell-washington'); ?></a>
</article>
