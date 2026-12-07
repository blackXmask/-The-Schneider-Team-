<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f2ede2">
  <script>
    const storedTheme = localStorage.getItem('dwell-theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.dataset.theme = storedTheme === 'dark' || (storedTheme !== 'light' && systemPrefersDark) ? 'dark' : 'light';
  </script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <div class="topline">
    <div class="wrap">
      <span><?php esc_html_e('华府安家 · 华盛顿都会区房地产资讯', 'dwell-washington'); ?></span>
      <div class="toplinks">
        <a href="<?php echo esc_url(home_url('/#past')); ?>"><?php esc_html_e('最近期刊', 'dwell-washington'); ?></a>
        <a href="<?php echo esc_url(techpulse_page_url('registration', 'services')); ?>"><?php esc_html_e('读者服务', 'dwell-washington'); ?></a>
      </div>
    </div>
  </div>
  <header class="masthead">
    <div class="wrap mastrow">
      <div class="mastnote">
        <strong><?php esc_html_e('华盛顿都会区中文资讯', 'dwell-washington'); ?></strong>
        <?php esc_html_e('实用 · 本地 · 专业', 'dwell-washington'); ?>
      </div>
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Dwell Washington / 华府安家首页', 'dwell-washington'); ?>">
        <span class="brand-mark">The Schneider Team</span>
        <h1 class="brand-title">华府安家</h1>
        <p class="brand-subtitle" lang="ko">내집장만 · 워싱턴 광역권 부동산 정보</p>
      </a>
      <div class="mast-actions">
        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark theme" aria-pressed="false" title="Switch to dark theme">
          <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.1A8.3 8.3 0 0 1 8.9 3.8 8.7 8.7 0 1 0 20.2 15.1Z"/></svg>
          <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
        </button>
        <a class="btn primary" href="<?php echo esc_url(techpulse_page_url('contact', 'contact')); ?>"><?php esc_html_e('咨询置业', 'dwell-washington'); ?></a>
      </div>
    </div>
  </header>
  <nav class="nav" aria-label="<?php esc_attr_e('主要导航', 'dwell-washington'); ?>">
    <div class="wrap">
      <button class="mobile-toggle" type="button" aria-controls="navrow" aria-expanded="false"><?php esc_html_e('☰ 菜单', 'dwell-washington'); ?></button>
      <?php
      wp_nav_menu(array(
          'theme_location' => 'primary',
          'container' => false,
          'menu_id' => 'navrow',
          'menu_class' => 'navrow',
          'fallback_cb' => 'techpulse_fallback_menu',
      ));
      ?>
    </div>
  </nav>
  <div class="ticker">
    <div class="wrap">
      <span class="ticker-label"><?php esc_html_e('最新资讯', 'dwell-washington'); ?></span>
      <span class="ticker-dot">•</span>
      <span><?php esc_html_e('华盛顿都会区购房、贷款、社区与生活实用指南', 'dwell-washington'); ?></span>
      <span class="ticker-dot">•</span>
      <span><?php esc_html_e('在线期刊与往期封面均可浏览', 'dwell-washington'); ?></span>
    </div>
  </div>
