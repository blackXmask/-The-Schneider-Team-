  <footer class="footer">
    <div class="wrap">
      <div class="footer-grid">
        <div>
          <div class="footer-brand">华府安家</div>
          <p>华盛顿都会区中文房地产资讯报<br>The Schneider Team</p>
        </div>
        <p>Realty One Group Capital<br>7925 Jones Branch Dr #3100 / #4275<br>McLean, VA 22102<br>703-928-5990 · k@dwellwashington.com</p>
        <div class="footer-links">
          <a href="<?php echo esc_url(home_url('/#past')); ?>"><?php esc_html_e('期刊', 'dwell-washington'); ?></a>
          <a href="<?php echo esc_url(techpulse_page_url('our-areas', 'areas')); ?>"><?php esc_html_e('服务区域', 'dwell-washington'); ?></a>
          <a href="<?php echo esc_url(techpulse_page_url('our-agents', 'team')); ?>"><?php esc_html_e('团队', 'dwell-washington'); ?></a>
          <a href="<?php echo esc_url(techpulse_page_url('contact', 'contact')); ?>"><?php esc_html_e('联系我们', 'dwell-washington'); ?></a>
        </div>
      </div>
      <div class="copyright">&copy; <?php echo esc_html(wp_date('Y')); ?> 华府安家 · Dwell Washington</div>
    </div>
  </footer>
  <?php if (is_front_page() && empty($_GET['site_page'])) : ?>
    <div class="reader-overlay" id="reader" role="dialog" aria-modal="true" aria-labelledby="reader-title">
      <div class="reader">
        <div class="reader-head">
          <strong id="reader-title"><?php esc_html_e('期刊封面', 'dwell-washington'); ?></strong>
          <button class="reader-close" type="button" aria-label="<?php esc_attr_e('关闭预览', 'dwell-washington'); ?>">×</button>
        </div>
        <div class="reader-body">
          <div class="reader-cover"><img id="reader-image" alt=""></div>
          <div class="reader-copy">
            <div class="eyebrow"><?php esc_html_e('数字期刊预览', 'dwell-washington'); ?></div>
            <h2 id="reader-heading">华府安家</h2>
            <p>本期聚焦华盛顿都会区购房、社区与生活资讯。</p>
            <p id="reader-location"><strong>覆盖区域：</strong>华府都会区</p>
            <p><strong>本期内页：</strong>购房指南 · 市场观察 · 社区介绍 · 贷款资讯</p>
            <div class="reader-actions">
              <button class="btn" id="reader-prev" type="button">← 上一期</button>
              <button class="btn primary" id="reader-next" type="button">下一期 →</button>
              <a class="btn red" id="reader-full" href="#" target="_blank" rel="noopener">打开完整期刊</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php wp_footer(); ?>
</body>
</html>
