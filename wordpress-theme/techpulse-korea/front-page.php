<?php
if (isset($_GET['site_page'])) {
    get_header();
    get_template_part('template-parts/site-page');
    get_footer();
    return;
}
get_header();
?>
<main id="top">
    <section class="hero wrap">
      <div class="eyebrow">本期导读 / 华府生活</div>
      <div class="hero-grid">
        <article class="lead"><div class="lead-bg"></div><div class="lead-copy">
          <div class="eyebrow">Latest from TechPulse Korea</div><h2>How Trees Can Affect<br>a Property</h2>
          <p>The benefits, risks, and costs buyers often miss. Read the original article from The Schneider Team.</p>
          <div class="lead-meta"><span class="avatar">DW</span><span>Published November 30, 2026 · TechPulse Korea</span></div>
          <a class="btn" href="https://techpulsekorea.com/how-trees-can-affect-a-property-the-benefits-risks-and-costs-buyers-often-miss/" target="_blank" rel="noopener">Read the article →</a>
        </div></article>
        <aside class="side">
          <div class="section-label">RECENT ARTICLES</div>
          <article class="side-story"><span class="tag">BUYING</span><h3><a href="https://techpulsekorea.com/should-you-make-a-backup-offer-on-a-house-how-backup-offers-actually-work/" target="_blank" rel="noopener">Should You Make A Backup Offer?</a></h3><p>How backup offers actually work when a home is already under contract.</p><div class="meta">TechPulse Korea · Nov 23, 2026</div></article>
          <article class="side-story"><span class="tag">HOMEOWNERSHIP</span><h3><a href="https://techpulsekorea.com/buying-a-home-with-a-shared-driveway-what-to-know-before-you-commit/" target="_blank" rel="noopener">Buying A Home With A Shared Driveway</a></h3><p>Understand access, use, ownership, and maintenance responsibilities.</p><div class="meta">TechPulse Korea · Nov 16, 2026</div></article>
          <article class="side-story"><span class="tag">BUYING</span><h3><a href="https://techpulsekorea.com/buying-a-home-with-a-retaining-wall-warning-signs-and-questions-to-ask/" target="_blank" rel="noopener">Buying A Home With A Retaining Wall</a></h3><p>Warning signs and questions to ask before making an offer.</p><div class="meta">TechPulse Korea · Nov 9, 2026</div></article>
        </aside>
      </div>
    </section>
    <section class="section" id="past"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">数字期刊</div><h2>翻开最新一期</h2></div><p>选择封面即可预览期刊。</p></div>
      <div class="issue-shell" tabindex="0" aria-label="数字期刊轮播。使用左右方向键切换期刊。">
        <div class="issue-top"><p><strong>往期与最新期刊</strong> · 封面自动轮播，可暂停或选择</p><div class="issue-controls"><button class="auto-toggle" id="autoplay" aria-pressed="true">Ⅱ 暂停</button><button class="arrow" id="prev" aria-label="上一期刊">‹</button><button class="arrow" id="next" aria-label="下一期刊">›</button></div></div>
        <div class="issue-progress" aria-hidden="true"><span id="issue-progress-bar"></span></div>
        <div class="issues" id="issues" role="region" aria-roledescription="carousel" aria-label="数字期刊封面"></div>
        <div class="dots" id="dots" aria-label="选择期刊"></div>
        <p class="sr-only" id="issue-live" aria-live="polite"></p>
      </div>
    </div></section>
    <section class="section" id="seminars"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">부동산 세미나</div><h2>슈나이더팀 부동산 세미나</h2></div><p>과거 강의와 새집 투어 일정입니다.</p></div>
      <div class="info-grid">
        <a class="info-card" href="https://techpulsekorea.com/%ec%a7%91%ec%9e%a5%eb%a7%8c-%eb%b3%b4%ec%a1%b0%ea%b8%88%ea%b3%bc-%ea%b4%80%eb%a6%ac-1%ec%9b%944%ec%9d%bc-5%ec%9d%bc-2023%eb%85%84/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2022/12/top.png" alt="집장만 보조금과 관리 세미나"><div class="info-card-body"><span class="tag">2023 · 시즌 2</span><h3>집장만 보조금과 관리</h3><p>정부 보조금, 지붕 교체, 태양열 전지, 에어컨 교체 정보를 안내합니다.</p></div></a>
        <a class="info-card" href="https://techpulsekorea.com/%ec%a7%91%ec%9e%a5%eb%a7%8c-%eb%b3%b4%ec%a1%b0%ea%b8%88%ea%b3%bc-%ea%b4%80%eb%a6%ac-1%ec%9b%944%ec%9d%bc-5%ec%9d%bc-2023%eb%85%84-copy/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2023/02/Flyer-seminar2023-1-1-11.png" alt="내집에 관한 상식 세미나"><div class="info-card-body"><span class="tag">2023 · 시즌 3</span><h3>내집에 관한 상식</h3><p>나무 관리, 집 유지, 데크, 사이딩 등 주택 관리 핵심 주제를 다룹니다.</p></div></a>
        <a class="info-card" href="https://techpulsekorea.com/%ec%a7%91%ec%9e%a5%eb%a7%8c-%eb%b3%b4%ec%a1%b0%ea%b8%88%ea%b3%bc-%ea%b4%80%eb%a6%ac-1%ec%9b%944%ec%9d%bc-5%ec%9d%bc-2023%eb%85%84-copy-copy/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2023/02/Flyer-seminar2023-4-1-111-1.png" alt="새집 Tour 세미나"><div class="info-card-body"><span class="tag">2023 · 시즌 4</span><h3>새집 Tour</h3><p>버지니아와 메릴랜드의 신축 주택을 한자리에서 투어합니다.</p></div></a>
      </div>
    </div></section>
    <section class="section" id="home-info"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">부동산 생생 정보</div><h2>구매와 시장 정보</h2></div><p>실제 라이브 기사로 연결됩니다.</p></div>
      <div class="info-grid">
        <a class="info-card" href="https://techpulsekorea.com/pros-and-cons-of-buying-a-home-near-a-school-2/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/11/Pros-and-cons-of-buying-a-home-near-a-school-1.jpg" alt="학교 인근 주택의 장단점"><div class="info-card-body"><h3>Buying near a school: pros and cons</h3><p>주택 외에 주변 환경을 고려하여 현명한 선택을 합니다.</p></div></a>
        <a class="info-card" href="https://techpulsekorea.com/is-it-always-a-good-idea-to-make-a-20-down-payment-for-a-new-home/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/12/GetMedia-2021-12-28T221458803.jpeg" alt="20퍼센트 계약금"><div class="info-card-body"><h3>Is 20% down always the best idea?</h3><p>구매자의 재정 상황과 자금 계획에 맞는 계약금 전략을 확인합니다.</p></div></a>
        <a class="info-card" href="https://techpulsekorea.com/do-you-have-problematic-neighbors-here-are-your-options-2/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/11/Do-you-have-problematic-neighbors-Here-are-your-options.jpg" alt="문제 이웃"><div class="info-card-body"><h3>How to handle problematic neighbors</h3><p>이사 후 발생할 수 있는 이웃 문제와 해결 옵션을 안내합니다.</p></div></a>
      </div>
    </div></section>
    <section class="section" id="home-care"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">내집관리</div><h2>내집은 내가 지킨다</h2></div><p>주택 유지보수 실전 정보.</p></div>
      <div class="info-grid">
        <a class="info-card" href="https://techpulsekorea.com/how-to-stage-a-bathroom-to-sell/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2022/02/How-To-Stage-A-Bathroom-To-Sell.jpg" alt="화장실 스테이징"><div class="info-card-body"><h3>집 잘팔리게 하는 화장실</h3><p>욕실을 세련되고 깔끔하게 구성해 매매 경쟁력을 높입니다.</p></div></a>
        <a class="info-card" href="https://techpulsekorea.com/radon-%eb%9d%bc%eb%8f%88-%ea%b0%80%ec%8a%a4%ec%97%90-%eb%8c%80%ed%95%b4-%ec%95%8c%ec%95%84-%eb%b3%b8%eb%8b%a4/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2022/05/34t3y3y.png" alt="라돈 가스"><div class="info-card-body"><h3>Radon 라돈 가스에 대해 알아본다</h3><p>무색 무취 방사성 라돈의 위험과 집 내부 유입 가능성을 설명합니다.</p></div></a>
        <a class="info-card" href="https://techpulsekorea.com/%ec%a7%80%ed%95%98%ec%8b%a4-%ec%8a%b5%ea%b8%b0-%ec%a0%9c%ea%b1%b0-%ed%8c%81/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2022/09/etht5jh-1.jpeg" alt="지하실 습기"><div class="info-card-body"><h3>지하실 습기 제거 팁</h3><p>차가운 수도관 결로와 습기 제어에 필요한 기본 점검 방법을 안내합니다.</p></div></a>
      </div>
    </div></section>
    <section class="section" id="areas"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">华府都会区</div><h2>服务区域与社区</h2></div><p>查看维吉尼亚、马里兰与华盛顿特区。</p></div>
      <div class="area-grid">
        <a class="area-card" href="<?php echo esc_url(techpulse_page_url('virginia', 'areas')); ?>"><strong>Virginia</strong><span>Fairfax · Loudoun · Prince William · Arlington · Stafford · Spotsylvania · Fauquier</span></a>
        <a class="area-card" href="<?php echo esc_url(techpulse_page_url('maryland', 'areas')); ?>"><strong>Maryland</strong><span>Howard · Montgomery · Anne Arundel · Prince George's · Baltimore · Frederick</span></a>
        <a class="area-card" href="<?php echo esc_url(techpulse_page_url('washington-d-c', 'areas')); ?>"><strong>Washington D.C.</strong><span>District of Columbia and surrounding metropolitan communities</span></a>
        <a class="area-card" href="<?php echo esc_url(techpulse_page_url('our-areas', 'areas')); ?>"><strong>Featured Areas</strong><span>McLean · Bethesda · Potomac · Reston · Ashburn · Vienna · Rockville</span></a>
      </div>
    </div></section>
    <section class="section" id="team"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">The Schneider Team</div><h2>本地中文置业团队</h2></div><p><a href="<?php echo esc_url(techpulse_page_url('our-agents', 'team')); ?>">查看全部成员 →</a></p></div>
      <div class="team-grid">
        <a class="team-card" href="https://techpulsekorea.com/k-kyung-ho-soung/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/01/K-New1-240x240.png" alt="“K” Kyung Ho Soung"><strong>“K” Kyung Ho Soung</strong><span>President · CEO · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/juliet-lee-%ec%a5%b4%eb%a6%ac%ec%97%a3%eb%a6%ac/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2023/02/324439556-695564245499879-2140341853232236408-n-240x240.jpg" alt="Juliet Lee"><strong>Juliet Lee · 쥴리엣리</strong><span>Team Leader · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/sam-kang-%ea%b0%95%ec%83%81%ea%b5%ac/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/11/Business-Card-sk-1-240x240.jpg" alt="Sam Kang"><strong>Sam Kang · 강상구</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/sarah-lee-%ec%9d%b4%ec%88%98%ea%b2%bd/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2023/01/sarah-1-240x240.jpg" alt="Sarah Lee"><strong>Sarah Lee · 이수경</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/julie-park-%eb%b0%95%ec%a3%bc%ec%97%b0/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/01/julie2-e1605144585121-240x240.jpg" alt="Julie Park"><strong>Julie Park · 박주연</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/angela-yoon-%ec%97%94%ec%a0%a4%eb%9d%bc-%ec%9c%a4/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/01/Angela-3-240x240.jpg" alt="Angela Yoon"><strong>Angela Yoon · 엔젤라 윤</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/%ec%84%9c%eb%8f%99%ec%a7%84-jin-suh/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/03/JIN-3-1-240x240.jpg" alt="Jin Suh"><strong>서동진 Jin Suh</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/%ec%97%a0%eb%a7%88-%eb%a6%ac-emma-lee/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2021/03/emma-2-240x240.png" alt="Emma Lee"><strong>엠마 리 Emma Lee</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/%ec%bc%80%eb%8b%88%ec%a0%95-kenny-jung/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/mu-plugins/agentfire-shared-library/classes/agentfire/plugin/team-members/image/thumb-default-2x-240x240.png" alt="Kenny Jung"><strong>케니정 Kenny Jung</strong><span>Agent · Realtor</span></a>
        <a class="team-card" href="https://techpulsekorea.com/aiden-choi-%ec%97%90%ec%9d%b4%eb%93%a0%ec%b5%9c/" target="_blank" rel="noopener"><img src="https://techpulsekorea.com/wp-content/uploads/techpulse-import/uploads/sites/2256/2023/02/A7R07451-111-12-240x240.jpg" alt="Aiden Choi"><strong>Aiden Choi · 에이든최</strong><span>Realtor</span></a>
      </div>
      <div class="office-map">
        <div class="map-caption"><div><strong>Realty One Group Capital</strong><span>7925 Jones Branch Dr #3100 / #4275 · McLean, VA 22102</span></div><a class="btn primary" href="https://www.google.com/maps/search/?api=1&amp;query=7925+Jones+Branch+Dr%2C+McLean%2C+VA+22102" target="_blank" rel="noopener">Open directions ↗</a></div>
        <div class="office-map-canvas" id="office-map" role="application" aria-label="Interactive map to Realty One Group Capital in McLean, Virginia"><p class="map-status" id="office-map-status" role="status" hidden>Map tiles are unavailable. Use the Open directions link above.</p></div>
      </div>
      <div class="stats-grid">
        <div class="stat-card"><strong>12</strong><span>Years in business</span></div>
        <div class="stat-card"><strong>11</strong><span>Agents</span></div>
        <div class="stat-card"><strong>40M+</strong><span>Million sq. ft. under management</span></div>
        <div class="stat-card"><strong>$40M+</strong><span>Total asset value</span></div>
      </div>
    </div></section>
    <section class="section" id="property-tools"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">Property services</div><h2>매물 찾기와 주택 서비스</h2></div><p>라이브 도구로 바로 이동합니다.</p></div>
      <div class="tool-grid">
        <a class="tool-card" href="<?php echo esc_url(techpulse_page_url('properties', 'recent-listings')); ?>"><div class="eyebrow">Property Search</div><h3>주택 매물 검색</h3><p>조건에 맞는 판매·임대 매물을 검색합니다.</p></a>
        <a class="tool-card" href="<?php echo esc_url(techpulse_page_url('perfect-home-finder', 'property-tools')); ?>"><div class="eyebrow">Perfect Home Finder</div><h3>맞춤 매물 찾기</h3><p>예산, 지역, 침실 수와 요구사항을 전문가에게 전달합니다.</p></a>
        <a class="tool-card" href="<?php echo esc_url(techpulse_page_url('whats-my-home-worth', 'property-tools')); ?>"><div class="eyebrow">Home Valuation</div><h3>우리집 시세 확인</h3><p>주소와 정보를 제출하면 맞춤 가치를 안내받을 수 있습니다.</p></a>
        <a class="tool-card" href="<?php echo esc_url(techpulse_page_url('mortgage-calculator', 'property-tools')); ?>"><div class="eyebrow">Mortgage Calculator</div><h3>모기지 계산기</h3><p>월 납입금, 금리, 계약금과 대출 기간을 계산합니다.</p></a>
      </div>
      <div class="property-types" style="margin-top:14px">
        <a class="property-type" href="<?php echo esc_url(techpulse_page_url('residential', 'property-tools')); ?>"><div class="eyebrow">Residential</div><h3>주거용 매물</h3><p>단독주택, 타운홈, 콘도 및 아파트를 확인합니다.</p></a>
        <a class="property-type" href="<?php echo esc_url(techpulse_page_url('commercial-for-sale', 'property-tools')); ?>"><div class="eyebrow">Commercial</div><h3>상업용 매물</h3><p>상업 건물과 투자용 부동산을 확인합니다.</p></a>
        <a class="property-type" href="<?php echo esc_url(techpulse_page_url('business', 'property-tools')); ?>"><div class="eyebrow">Small Business</div><h3>사업체 매물</h3><p>레스토랑, 소매점 및 소규모 사업체 매물을 확인합니다.</p></a>
      </div>
    </div></section>
    <section class="section" id="recent-listings"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">Recent properties</div><h2>최근 등록 매물</h2></div><p><a href="<?php echo esc_url(techpulse_page_url('recent-properties', 'recent-listings')); ?>">모든 매물 보기 →</a></p></div>
      <div class="sidebar-card"><p>Listing prices and availability change frequently. Open the live listings page for current properties rather than relying on outdated preview data.</p><a class="btn primary" href="<?php echo esc_url(techpulse_page_url('recent-properties', 'recent-listings')); ?>">View current listings →</a></div>
    </div></section>
    <section class="section" id="subscribe"><div class="wrap latest-grid">
      <div><div class="heading"><div><div class="eyebrow">近期报道</div><h2>置业资讯</h2></div></div>
        <div class="filters" aria-label="资讯筛选"><button class="filter active" data-filter="全部" aria-pressed="true">全部资讯</button><button class="filter" data-filter="购房" aria-pressed="false">购房</button><button class="filter" data-filter="市场" aria-pressed="false">市场</button><button class="filter" data-filter="社区" aria-pressed="false">社区</button></div>
        <div class="articles" id="articles"></div>
      </div>
      <aside><div class="sidebar-card"><div class="eyebrow">读者服务</div><h3>您的置业问题，我们来解答。</h3><p>预约中文置业咨询，获取社区、贷款与购房流程建议。</p><a class="btn" href="#contact">立即咨询 →</a></div>
      <form class="newsletter" id="newsletter" novalidate><div class="eyebrow">每周资讯</div><h3>好资讯，送到邮箱。</h3><p>每周精选华府购房与生活信息。</p><label class="sr-only" for="newsletter-email">电子邮箱</label><input class="field" id="newsletter-email" type="email" placeholder="请输入电子邮箱" required aria-describedby="newsletter-status"><button class="btn red" type="submit">订阅资讯 →</button><p id="newsletter-status" role="status" aria-live="polite"></p></form></aside>
    </div></section>
    <section class="section" id="services"><div class="wrap">
      <div class="heading"><div><div class="eyebrow">读者与企业服务</div><h2>注册、订阅与资料递交</h2></div><p>前端预览：邮件通知、文件存储与正式订阅尚未启用。</p></div>
      <div class="service-grid">
        <article class="service-card">
          <div class="eyebrow">企业 / 个人注册</div>
          <h3>注册华府安家读者资料</h3>
          <p>填写公司与个人信息，并可选择上传相关文件。正式上线后，文件将安全保存并通过管理员通知发送。</p>
          <form id="company-registration" novalidate>
            <div class="form-grid">
              <div><label class="form-label" for="company-name">公司名称（可选）</label><input id="company-name" name="company" type="text" placeholder="公司名称"></div>
              <div><label class="form-label" for="person-name">姓名</label><input id="person-name" name="person" type="text" placeholder="您的姓名" required></div>
              <div><label class="form-label" for="registration-email">电子邮箱</label><input id="registration-email" name="email" type="email" placeholder="name@example.com" required></div>
              <div><label class="form-label" for="registration-phone">联系电话（可选）</label><input id="registration-phone" name="phone" type="tel" placeholder="电话"></div>
              <div class="full"><label class="form-label" for="registration-file">上传文件（可选）</label><input id="registration-file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></div>
            </div>
            <button class="btn primary" type="submit">提交注册资料 →</button>
            <p class="form-status" id="registration-status" role="status" aria-live="polite"></p>
          </form>
        </article>
        <article class="service-card">
          <div class="eyebrow">数字期刊订阅</div>
          <h3>订阅纸本 / 数字期刊</h3>
          <p>登记订阅信息，以便正式上线后接收最新期刊、电子版更新及读者服务通知。</p>
          <form id="paper-subscription" novalidate>
            <div class="form-grid">
              <div><label class="form-label" for="paper-company">公司名称（可选）</label><input id="paper-company" name="company" type="text" placeholder="公司名称"></div>
              <div><label class="form-label" for="paper-person">个人姓名</label><input id="paper-person" name="person" type="text" placeholder="您的姓名" required></div>
              <div><label class="form-label" for="paper-email">电子邮箱</label><input id="paper-email" name="email" type="email" placeholder="name@example.com" required></div>
              <div><label class="form-label" for="paper-format">订阅形式</label><select id="paper-format" name="format"><option>数字期刊</option><option>纸本期刊</option><option>数字 + 纸本</option></select></div>
            </div>
            <button class="btn red" type="submit">提交订阅登记 →</button>
            <p class="form-status" id="subscription-status" role="status" aria-live="polite"></p>
          </form>
        </article>
      </div>
    </div></section>
    <section class="section" id="contact"><div class="wrap"><div class="register">
      <div><div class="eyebrow">咨询联系 · The Schneider Team</div><h2>让专业顾问陪您找到理想之所。</h2><p>Realty One Group Capital · 7925 Jones Branch Dr #4275 / #3100<br>McLean, VA 22102<br>703-928-5990 Direct · 703-241-1500 HQ · k@dwellwashington.com</p></div>
      <div class="register-actions"><a class="btn primary" href="mailto:k@dwellwashington.com">发送邮件</a><a class="btn" href="tel:7039285990">703-928-5990</a></div>
    </div>
    </div></section>
</main>
<?php get_footer(); ?>
