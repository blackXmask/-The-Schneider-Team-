<?php
if (!isset($route_slug)) {
    $route_slug = isset($_GET['site_page']) && is_string($_GET['site_page'])
        ? sanitize_text_field(wp_unslash($_GET['site_page']))
        : '';
}
$source_content = get_page_by_path($route_slug, OBJECT, array('page', 'post'));
if (
    $source_content instanceof WP_Post
    && 'publish' === $source_content->post_status
    && '' !== trim(wp_strip_all_tags($source_content->post_content))
) {
    global $post;
    $post = $source_content;
    setup_postdata($post);
    ?>
    <main class="wrap page-shell">
      <article <?php post_class('content-page'); ?>>
        <div class="eyebrow"><?php esc_html_e('TechPulse Korea · The Schneider Team', 'dwell-washington'); ?></div>
        <h1><?php the_title(); ?></h1>
        <?php if (has_post_thumbnail()) : ?>
          <div class="page-featured-image"><?php the_post_thumbnail('large'); ?></div>
        <?php endif; ?>
        <div class="page-content"><?php the_content(); ?></div>
      </article>
    </main>
    <?php
    wp_reset_postdata();
    return;
}
$service_pages = array(
    'residential' => array('Residential homes', 'Residential', 'Explore residential buying and selling services across the Washington metropolitan area.', 'listing'),
    'buy' => array('Buying a home', 'Buyer services', 'Get support with planning, choosing an area, preparing an offer, inspections, financing, and closing.', 'consult'),
    'selling' => array('Selling a home', 'Seller services', 'Discuss pricing, preparation, marketing, offers, and the steps from listing through closing.', 'consult'),
    'properties' => array('Property search', 'Find a home', 'Share your preferred area, budget, and home requirements to request current options.', 'listing'),
    'perfect-home-finder' => array('Perfect Home Finder', 'Personalized search', 'Share your budget, target areas, timing, and must-have features so the team can help narrow your search.', 'finder'),
    'whats-my-home-worth' => array('What is my home worth?', 'Home valuation', 'Request a property review. A valuation requires a property address and a current market analysis from an agent.', 'valuation'),
    'mortgage-calculator' => array('Mortgage payment calculator', 'Planning tool', 'Estimate principal and interest from a purchase price, down payment, rate, and loan term.', 'calculator'),
    'commercial-for-sale' => array('Commercial real estate', 'Commercial', 'Request information about commercial property and investment opportunities in the service area.', 'listing'),
    'business' => array('Businesses for sale', 'Business opportunities', 'Contact the team to discuss business listings and acquisition requirements.', 'listing'),
    'recent-properties' => array('Recent properties', 'Property search', 'Ask for current listing information. Availability and prices change and should be confirmed with an agent.', 'listing'),
    'recently-sold' => array('Recently sold', 'Market activity', 'Request recent sales information for a particular neighborhood or property type.', 'listing'),
    'virginia' => array('Virginia communities', 'Service areas', 'The team serves Fairfax, Loudoun, Prince William, Arlington, Stafford, Spotsylvania, and Fauquier.', 'area'),
    'maryland' => array('Maryland communities', 'Service areas', 'The team serves Howard, Montgomery, Anne Arundel, Prince George’s, Baltimore, and Frederick.', 'area'),
    'washington-d-c' => array('Washington, D.C.', 'Service areas', 'Request guidance for Washington, D.C. and nearby metropolitan communities.', 'area'),
    'our-areas' => array('Featured communities', 'Service areas', 'Explore McLean, Bethesda, Potomac, Reston, Ashburn, Vienna, Rockville, and surrounding communities.', 'area'),
    'our-agents' => array('Meet the team', 'The Schneider Team', 'Meet local real estate professionals serving clients across the Washington metropolitan area.', 'agents'),
    'seminars' => array('Seminars and home tours', 'The Schneider Team', 'Browse seminar titles and summaries preserved from the original homepage.', 'seminars'),
    'news' => array('News and articles', 'Editorial', 'Browse published articles and import the original archive before launch.', 'news'),
    'registration' => array('Reader and company registration', 'Registration', 'Provide company and contact details and attach supporting documents for review.', 'registration'),
    'paper-subscription' => array('Paper and digital journal subscription', 'Journal subscription', 'Register your organization and contact details to request print or digital journal updates.', 'subscription'),
    'contact' => array('Contact the team', 'The Schneider Team', 'Contact the team to discuss a home purchase, sale, community, or publication question.', 'contact'),
);
$archive_pages = array(
    'how-trees-can-affect-a-property-the-benefits-risks-and-costs-buyers-often-miss' => array('How Trees Can Affect a Property', 'Benefits, risks, and costs buyers often miss.', 'article'),
    'should-you-make-a-backup-offer-on-a-house-how-backup-offers-actually-work' => array('Should You Make A Backup Offer?', 'How backup offers work when a home is already under contract.', 'article'),
    'buying-a-home-with-a-shared-driveway-what-to-know-before-you-commit' => array('Buying A Home With A Shared Driveway', 'Understand access, use, ownership, and maintenance responsibilities.', 'article'),
    'buying-a-home-with-a-retaining-wall-warning-signs-and-questions-to-ask' => array('Buying A Home With A Retaining Wall', 'Warning signs and questions to ask before making an offer.', 'article'),
    'what-is-a-rent-back-agreement-how-sellers-can-stay-in-their-home-after-closing' => array('What Is A Rent-Back Agreement?', 'How sellers can stay in their home after closing.', 'article'),
    'property-tax-reassessment-after-buying-a-home-why-your-tax-bill-could-change' => array('Property Tax Reassessment', 'Why a tax bill could change after buying a home.', 'article'),
    'buying-a-home-with-a-private-well-water-testing-maintenance-and-questions-to-ask' => array('Buying A Home With A Private Well', 'Water testing, maintenance, and questions to ask.', 'article'),
    'what-stays-with-the-house-when-you-move-fixtures-appliances-and-personal-property-explained' => array('What Stays With The House When You Move?', 'Fixtures, appliances, and personal property explained.', 'article'),
    'buying-a-home-with-a-septic-system-what-you-should-check-first' => array('Buying A Home With A Septic System', 'What to check before making an offer.', 'article'),
    'how-to-estimate-a-homes-utility-costs-before-you-buy' => array('Estimate A Home’s Utility Costs', 'How to estimate utilities before you buy.', 'article'),
    'unpermitted-renovations-what-home-buyers-need-to-know-before-making-an-offer' => array('Unpermitted Renovations', 'What home buyers should know before making an offer.', 'article'),
    'what-is-a-sewer-scope-inspection-and-is-it-worth-getting-one' => array('What Is A Sewer Scope Inspection?', 'When a sewer scope inspection may be worth considering.', 'article'),
    'pros-and-cons-of-buying-a-home-near-a-school-2' => array('Buying Near A School: Pros And Cons', 'Consider the surrounding environment as part of a home search.', 'article'),
    'is-it-always-a-good-idea-to-make-a-20-down-payment-for-a-new-home' => array('Is 20% Down Always The Best Idea?', 'Consider your finances and plans when choosing a down payment.', 'article'),
    'do-you-have-problematic-neighbors-here-are-your-options-2' => array('How To Handle Problematic Neighbors', 'Understand options for resolving neighborhood concerns.', 'article'),
    'how-to-stage-a-bathroom-to-sell' => array('How To Stage A Bathroom To Sell', 'Prepare a bathroom to support a home sale.', 'article'),
    'radon-라돈-가스에-대해-알아-본다' => array('Radon: What Homeowners Should Know', 'An introduction to radon risks and possible entry into a home.', 'article'),
    '지하실-습기-제거-팁' => array('지하실 습기 제거 팁', '차가운 수도관 결로와 습기 제어를 위한 기본 점검 방법.', 'article'),
    '집장만-보조금과-관리-1월4일-5일-2023년' => array('집장만 보조금과 관리', '정부 보조금, 지붕 교체, 태양열 전지, 에어컨 교체 정보를 안내합니다.', 'seminar'),
    '집장만-보조금과-관리-1월4일-5일-2023년-copy' => array('내집에 관한 상식', '나무 관리, 집 유지, 데크, 사이딩 등 주택 관리 핵심 주제를 다룹니다.', 'seminar'),
    '집장만-보조금과-관리-1월4일-5일-2023년-copy-copy' => array('새집 Tour', '버지니아와 메릴랜드의 신축 주택을 한자리에서 투어합니다.', 'seminar'),
);
$agent_profiles = array(
    'k-kyung-ho-soung' => array('K Kyung Ho Soung', 'President · CEO · Realtor'),
    'juliet-lee-쥴리엣리' => array('Juliet Lee · 쥴리엣리', 'Team Leader · Realtor'),
    'sam-kang-강상구' => array('Sam Kang · 강상구', 'Agent · Realtor'),
    'sarah-lee-이수경' => array('Sarah Lee · 이수경', 'Agent · Realtor'),
    'julie-park-박주연' => array('Julie Park · 박주연', 'Agent · Realtor'),
    'angela-yoon-엔젤라-윤' => array('Angela Yoon · 엔젤라 윤', 'Agent · Realtor'),
    '서동진-jin-suh' => array('서동진 · Jin Suh', 'Agent · Realtor'),
    '엠마-리-emma-lee' => array('엠마 리 · Emma Lee', 'Agent · Realtor'),
    '케니정-kenny-jung' => array('케니정 · Kenny Jung', 'Agent · Realtor'),
    'aiden-choi-에이든최' => array('Aiden Choi · 에이든최', 'Realtor'),
);
$page = $service_pages[$route_slug] ?? null;
$archive_page = $archive_pages[$route_slug] ?? null;
$agent_profile = $agent_profiles[$route_slug] ?? null;
$title = $page[0] ?? $archive_page[0] ?? $agent_profile[0] ?? ucwords(str_replace('-', ' ', $route_slug));
$eyebrow = $page[1] ?? ('seminar' === ($archive_page[2] ?? '') ? 'Seminar archive' : ($agent_profile[1] ?? 'TechPulse Korea archive'));
$description = $page[2] ?? $archive_page[1] ?? ('This page is part of the rebuilt website.');
$kind = $page[3] ?? ($archive_page[2] ?? ($agent_profile ? 'profile' : 'article'));
$local_url = static function ($slug) {
    return esc_url(techpulse_page_url($slug));
};
?>
<main class="wrap page-shell site-page">
  <p class="eyebrow"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <?php echo esc_html($eyebrow); ?></p>
  <header class="site-page-header">
    <h1><?php echo esc_html($title); ?></h1>
    <p><?php echo esc_html($description); ?></p>
  </header>
  <?php if ('calculator' === $kind) : ?>
    <section class="site-page-panel">
      <h2>Monthly payment estimate</h2>
      <form class="site-page-form" id="mortgage-form">
        <label>Purchase price ($)<input name="price" type="number" min="0" value="650000" required></label>
        <label>Down payment ($)<input name="down" type="number" min="0" value="130000" required></label>
        <label>Annual interest rate (%)<input name="rate" type="number" min="0" step="0.01" value="6.5" required></label>
        <label>Loan term<select name="years"><option>15</option><option selected>30</option></select></label>
        <div class="full">
          <button class="btn primary" type="submit">Calculate payment</button>
          <p id="mortgage-result" class="site-page-result" aria-live="polite"></p>
          <p class="site-page-note">Estimate includes principal and interest only. Taxes, insurance, HOA fees, PMI, and lender terms are not included.</p>
        </div>
      </form>
    </section>
  <?php elseif (in_array($kind, array('consult', 'finder', 'valuation', 'registration', 'subscription', 'contact'), true)) : ?>
    <section class="site-page-panel">
      <h2><?php echo esc_html(in_array($kind, array('registration', 'subscription'), true) ? 'Registration details' : 'Tell us how to reach you'); ?></h2>
      <p class="site-page-note">This preview validates form fields only. It does not send email or store submissions/files. Connect and test a secure WordPress form service before collecting real information.</p>
      <form class="site-page-form" data-demo-form novalidate>
        <?php if (in_array($kind, array('registration', 'subscription'), true)) : ?>
          <label>Company name<input name="company" type="text"></label>
        <?php endif; ?>
        <label>Full name<input name="name" type="text" required></label>
        <label>Email<input name="email" type="email" required></label>
        <?php if ('registration' === $kind) : ?>
          <label>Phone<input name="phone" type="tel"></label>
          <label class="full">Supporting file<input name="file" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></label>
        <?php elseif ('subscription' === $kind) : ?>
          <label>Subscription type<select name="format"><option>Digital</option><option>Print</option><option>Digital and print</option></select></label>
        <?php elseif ('valuation' === $kind) : ?>
          <label class="full">Property address<input name="address" type="text" required></label>
          <label class="full">Additional details<textarea name="details" rows="4"></textarea></label>
        <?php elseif ('finder' === $kind) : ?>
          <label>Budget<input name="budget" type="number" min="0"></label>
          <label>Preferred areas<input name="areas" type="text"></label>
          <label class="full">What are you looking for?<textarea name="requirements" rows="4"></textarea></label>
        <?php else : ?>
          <label>Phone<input name="phone" type="tel"></label>
          <label class="full">How can we help?<textarea name="message" rows="4"></textarea></label>
        <?php endif; ?>
        <div class="full">
          <button class="btn primary" type="submit"><?php echo esc_html('subscription' === $kind ? 'Request subscription' : 'Submit request'); ?> →</button>
          <p class="site-page-form-status" role="status" aria-live="polite"></p>
        </div>
      </form>
      <?php if ('contact' === $kind) : ?>
        <div class="site-page-actions">
          <a class="btn" href="mailto:k@dwellwashington.com">Email the team</a>
          <a class="btn" href="tel:7039285990">703-928-5990</a>
          <a class="btn" href="https://www.google.com/maps/search/?api=1&amp;query=7925+Jones+Branch+Dr%2C+McLean%2C+VA+22102" target="_blank" rel="noopener">Directions ↗</a>
        </div>
      <?php endif; ?>
    </section>
  <?php elseif ('listing' === $kind) : ?>
    <section class="site-page-panel">
      <h2>Request current availability</h2>
      <p class="site-page-note">A live listing feed is not connected. No sample or invented properties are displayed. Contact the team for current inventory.</p>
      <div class="site-page-actions"><a class="btn primary" href="<?php echo $local_url('contact'); ?>">Request current listings →</a></div>
    </section>
  <?php elseif ('area' === $kind) : ?>
    <section class="site-page-panel">
      <h2>Local guidance</h2>
      <p>Share the community, home type, budget, and timing that matter to you. The team can discuss local buying and selling options.</p>
      <div class="site-page-actions"><a class="btn primary" href="<?php echo $local_url('contact'); ?>">Ask about this area →</a><a class="btn" href="<?php echo $local_url('our-areas'); ?>">All service areas</a></div>
    </section>
  <?php elseif ('agents' === $kind) : ?>
    <div class="site-page-grid">
      <?php
      $agents = array(
          array('K Kyung Ho Soung', 'k-kyung-ho-soung', 'President · CEO · Realtor'),
          array('Juliet Lee', 'juliet-lee-쥴리엣리', 'Team Leader · Realtor'),
          array('Sam Kang', 'sam-kang-강상구', 'Agent · Realtor'),
          array('Sarah Lee', 'sarah-lee-이수경', 'Agent · Realtor'),
          array('Julie Park', 'julie-park-박주연', 'Agent · Realtor'),
          array('Angela Yoon', 'angela-yoon-엔젤라-윤', 'Agent · Realtor'),
          array('Jin Suh', '서동진-jin-suh', 'Agent · Realtor'),
          array('Emma Lee', '엠마-리-emma-lee', 'Agent · Realtor'),
          array('Kenny Jung', '케니정-kenny-jung', 'Agent · Realtor'),
          array('Aiden Choi', 'aiden-choi-에이든최', 'Realtor'),
      );
      foreach ($agents as $agent) :
      ?>
        <a class="site-page-card" href="<?php echo $local_url($agent[1]); ?>"><h2><?php echo esc_html($agent[0]); ?></h2><p><?php echo esc_html($agent[2]); ?></p></a>
      <?php endforeach; ?>
    </div>
  <?php elseif ('seminars' === $kind) : ?>
    <div class="site-page-grid">
      <?php foreach ($archive_pages as $seminar_slug => $seminar) : ?>
        <?php if ('seminar' !== $seminar[2]) continue; ?>
        <a class="site-page-card" href="<?php echo $local_url($seminar_slug); ?>">
          <h2><?php echo esc_html($seminar[0]); ?></h2>
          <p><?php echo esc_html($seminar[1]); ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  <?php elseif ('news' === $kind) : ?>
    <div class="site-page-grid">
      <?php
      $news_page = max(1, absint(get_query_var('paged')));
      $articles = new WP_Query(array(
          'post_type' => 'post',
          'post_status' => 'publish',
          'posts_per_page' => 12,
          'paged' => $news_page,
      ));
      if ($articles->have_posts()) :
          while ($articles->have_posts()) :
              $articles->the_post();
      ?>
        <a class="site-page-card" href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) the_post_thumbnail('medium'); ?>
          <h2><?php the_title(); ?></h2>
          <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
        </a>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
      ?>
        <p class="site-page-note">No articles have been imported yet. Import the original archive before launch; no replacement AI-written posts are included.</p>
      <?php endif; ?>
    </div>
    <?php if ($articles->max_num_pages > 1) : ?>
      <nav class="site-page-pagination" aria-label="<?php esc_attr_e('Article pages', 'dwell-washington'); ?>">
        <?php
        echo wp_kses_post(paginate_links(array(
            'base' => esc_url_raw(add_query_arg(array('site_page' => 'news', 'paged' => '%#%'), home_url('/'))),
            'format' => '',
            'current' => $news_page,
            'total' => $articles->max_num_pages,
            'type' => 'list',
        )));
        ?>
      </nav>
    <?php endif; ?>
  <?php elseif ('profile' === $kind) : ?>
    <section class="site-page-panel">
      <h2><?php echo esc_html($agent_profile[0]); ?></h2>
      <p><?php echo esc_html($agent_profile[1]); ?></p>
      <p class="site-page-note">This local profile preserves the name and role listed on the source homepage. Add the agent’s approved biography, credentials, and contact details before launch.</p>
      <div class="site-page-actions"><a class="btn" href="<?php echo $local_url('our-agents'); ?>">Meet the team</a><a class="btn primary" href="<?php echo $local_url('contact'); ?>">Contact the team →</a></div>
    </section>
  <?php elseif ('seminar' === $kind) : ?>
    <section class="site-page-panel">
      <h2><?php echo esc_html($title); ?></h2>
      <p><?php echo esc_html($description); ?></p>
      <p class="site-page-note">This page keeps the existing seminar title and summary. Add the original event details or recording before launch.</p>
    </section>
  <?php else : ?>
    <section class="site-page-panel">
      <p><?php echo esc_html($description); ?></p>
      <p class="site-page-note">This local article page keeps the title and excerpt already shown on the homepage. Import the complete approved source article before launch; this rebuild does not fabricate replacement editorial content.</p>
      <div class="site-page-actions"><a class="btn" href="<?php echo $local_url('news'); ?>">Browse articles</a><a class="btn primary" href="<?php echo $local_url('contact'); ?>">Contact the team →</a></div>
    </section>
  <?php endif; ?>
  <div class="site-page-actions"><a class="btn" href="<?php echo esc_url(home_url('/')); ?>">Back to homepage</a></div>
</main>
