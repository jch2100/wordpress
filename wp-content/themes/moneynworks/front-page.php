<?php
/**
 * Template: 홈페이지 (강사 브랜딩)
 * AIEO: Organization + Person + Course Schema는 functions.php에서 자동 출력
 */
get_header();
$instructor_name  = get_theme_mod( 'mnw_instructor_name', '강사명' );
$instructor_title = get_theme_mod( 'mnw_instructor_title', 'AI 교육 강사' );
$instructor_bio   = get_theme_mod( 'mnw_instructor_bio', '' );
$instructor_photo = get_theme_mod( 'mnw_instructor_photo', '' );
?>

<!-- ══ HERO ══════════════════════════════════════════════════ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="container">
    <p class="hero__eyebrow">생성형AI · 스마트워크 · 영업 · 재무설계</p>
    <h1 class="hero__title" id="hero-title"><?php echo esc_html( $instructor_name ); ?> 강사</h1>
    <p class="hero__subtitle"><?php echo esc_html( $instructor_bio ); ?></p>
    <div class="hero__cta-wrap">
      <a href="<?php echo esc_url( home_url( '/programs/' ) ); ?>" class="btn btn--primary">교육 과정 보기</a>
      <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn--outline">강사 소개</a>
    </div>
  </div>
</section>

<!-- ══ TRUST BAR ══════════════════════════════════════════════ -->
<div class="trust-bar">
  <div class="container">
    <p class="trust-bar__label">강의 기업 · 기관</p>
    <div class="trust-bar__logos" id="trust-logos">
      <?php
      // 외모 > 사용자 정의하기 > 강사 정보에서 로고 관리 (또는 ACF 반복 필드)
      $logos = get_theme_mod( 'mnw_trust_logos', '' );
      echo wp_kses_post( $logos );
      ?>
    </div>
  </div>
</div>

<!-- ══ 교육 과정 4개 ══════════════════════════════════════════ -->
<section class="section" aria-labelledby="programs-title">
  <div class="container">
    <div class="section-heading">
      <p class="section-heading__eyebrow">교육 과정</p>
      <h2 class="section-heading__title" id="programs-title">AI가 바꾸는 일의 방식, 함께 준비합니다</h2>
      <p class="section-heading__desc">기업 맞춤형 강의 · 워크숍 · 코칭으로 구성됩니다</p>
    </div>

    <div class="programs-grid">

      <?php
      $programs = [
        [
          'icon'  => '🤖',
          'title' => '생성형AI 교육',
          'desc'  => 'ChatGPT·Claude 실무 활용부터 임원 AI 리터러시까지. 도입 단계에 맞는 맞춤 커리큘럼.',
          'slug'  => 'generative-ai',
        ],
        [
          'icon'  => '💼',
          'title' => '스마트워크',
          'desc'  => '업무 자동화·협업 툴·시간 관리 체계로 조직 생산성을 체계적으로 높입니다.',
          'slug'  => 'smart-work',
        ],
        [
          'icon'  => '📈',
          'title' => '영업 교육',
          'desc'  => 'AI 도구를 활용한 고객 발굴·제안·클로징 프로세스 혁신 교육.',
          'slug'  => 'sales',
        ],
        [
          'icon'  => '💰',
          'title' => '재무설계',
          'desc'  => '직장인 자산 관리, 연금·세금 최적화, 재무 목표 달성 로드맵 설계.',
          'slug'  => 'financial-planning',
        ],
      ];

      foreach ( $programs as $p ) :
        $url = home_url( '/programs/' . $p['slug'] . '/' );
      ?>
      <article class="program-card" itemscope itemtype="https://schema.org/Course">
        <div class="program-card__icon" aria-hidden="true"><?php echo $p['icon']; ?></div>
        <h3 class="program-card__title" itemprop="name">
          <a href="<?php echo esc_url( $url ); ?>" itemprop="url"><?php echo esc_html( $p['title'] ); ?></a>
        </h3>
        <p class="program-card__desc" itemprop="description"><?php echo esc_html( $p['desc'] ); ?></p>
        <a href="<?php echo esc_url( $url ); ?>" class="program-card__link">자세히 보기 →</a>
      </article>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- ══ 최근 블로그 글 ══════════════════════════════════════════ -->
<section class="section section--alt" aria-labelledby="blog-title">
  <div class="container">
    <div class="section-heading">
      <p class="section-heading__eyebrow">블로그</p>
      <h2 class="section-heading__title" id="blog-title">최신 인사이트</h2>
    </div>

    <?php
    $recent_posts = get_posts( [
      'numberposts' => 6,
      'post_status' => 'publish',
    ] );
    ?>

    <div class="post-grid">
      <?php foreach ( $recent_posts as $p ) :
        setup_postdata( $p );
        $cats = get_the_category( $p->ID );
        $cat_name = $cats ? $cats[0]->name : '';
      ?>
      <article class="post-card">
        <?php if ( has_post_thumbnail( $p ) ) : ?>
          <a href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true">
            <?php echo get_the_post_thumbnail( $p, 'medium_large', [ 'class' => 'post-card__img', 'alt' => esc_attr( get_the_title( $p ) ) ] ); ?>
          </a>
        <?php endif; ?>
        <div class="post-card__body">
          <?php if ( $cat_name ) : ?>
            <p class="post-card__cat"><?php echo esc_html( $cat_name ); ?></p>
          <?php endif; ?>
          <h3 class="post-card__title">
            <a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a>
          </h3>
          <p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $p ), 25 ) ); ?></p>
          <p class="post-card__meta"><?php echo esc_html( get_the_date( 'Y.m.d', $p ) ); ?></p>
        </div>
      </article>
      <?php endforeach; wp_reset_postdata(); ?>
    </div>

    <div style="text-align:center;margin-top:2rem;">
      <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" class="btn btn--blue">블로그 전체 보기</a>
    </div>
  </div>
</section>

<!-- ══ 강사 소개 요약 ══════════════════════════════════════════ -->
<section class="section" aria-labelledby="about-title">
  <div class="container content-wrap">
    <div class="section-heading">
      <p class="section-heading__eyebrow">강사 소개</p>
      <h2 class="section-heading__title" id="about-title"><?php echo esc_html( $instructor_name ); ?></h2>
    </div>

    <div class="author-bio" itemscope itemtype="https://schema.org/Person">
      <?php if ( $instructor_photo ) : ?>
        <img src="<?php echo esc_url( $instructor_photo ); ?>"
             alt="<?php echo esc_attr( $instructor_name ); ?> 프로필 사진"
             class="author-bio__avatar"
             width="80" height="80"
             itemprop="image">
      <?php endif; ?>
      <div>
        <p class="author-bio__name" itemprop="name"><?php echo esc_html( $instructor_name ); ?></p>
        <p class="author-bio__title" itemprop="jobTitle"><?php echo esc_html( $instructor_title ); ?></p>
        <p class="author-bio__desc" itemprop="description"><?php echo esc_html( $instructor_bio ); ?></p>
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn--blue" style="margin-top:.75rem;font-size:.875rem;">전체 프로필 →</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
