<?php
/**
 * Template Name: 교육 과정 페이지 (필라 페이지)
 * Course Schema는 functions.php에서 자동 출력
 *
 * 커스텀 필드 (RankMath Custom Fields 또는 ACF):
 *   _mnw_course_level      : 수강 수준 (예: 입문, 중급, 임원)
 *   _mnw_course_duration   : 교육 시간 (예: 4시간, 2일)
 *   _mnw_course_target     : 수강 대상 (여러 줄 텍스트)
 *   _mnw_course_curriculum : 커리큘럼 (여러 줄 — 줄바꿈으로 구분)
 *   _mnw_faqs              : FAQ 배열 [{q, a}, ...]
 *   _mnw_outcomes          : 수강 후 성과 (여러 줄)
 *   _mnw_stat_number       : 통계 숫자 (예: 98%)
 *   _mnw_stat_label        : 통계 설명 (예: 수강생 만족도)
 */
get_header();

$level      = get_post_meta( get_the_ID(), '_mnw_course_level', true );
$duration   = get_post_meta( get_the_ID(), '_mnw_course_duration', true );
$target     = get_post_meta( get_the_ID(), '_mnw_course_target', true );
$curriculum = get_post_meta( get_the_ID(), '_mnw_course_curriculum', true );
$outcomes   = get_post_meta( get_the_ID(), '_mnw_outcomes', true );
$stat_num   = get_post_meta( get_the_ID(), '_mnw_stat_number', true );
$stat_lbl   = get_post_meta( get_the_ID(), '_mnw_stat_label', true );
$faqs       = get_post_meta( get_the_ID(), '_mnw_faqs', true );
?>

<!-- ══ 페이지 히어로 ══════════════════════════════════════════ -->
<section class="hero" aria-labelledby="program-title" style="padding-block:4rem 3rem;">
  <div class="container">
    <nav aria-label="브레드크럼" style="font-size:.85rem;opacity:.7;margin-bottom:1rem;">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#fff;">홈</a> /
      <a href="<?php echo esc_url( home_url( '/programs/' ) ); ?>" style="color:#fff;">교육 과정</a> /
      <span aria-current="page"><?php the_title(); ?></span>
    </nav>

    <?php if ( $level ) : ?>
      <p class="hero__eyebrow"><?php echo esc_html( $level ); ?></p>
    <?php endif; ?>

    <h1 class="hero__title" id="program-title" itemprop="name"><?php the_title(); ?></h1>

    <?php if ( has_excerpt() ) : ?>
      <p class="hero__subtitle" itemprop="description"><?php echo esc_html( get_the_excerpt() ); ?></p>
    <?php endif; ?>

    <div class="hero__cta-wrap">
      <a href="#curriculum" class="btn btn--primary">커리큘럼 보기</a>
      <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn--outline">문의하기</a>
    </div>

    <?php if ( $duration ) : ?>
      <p style="margin-top:1.5rem;font-size:.9rem;opacity:.8;">⏱ 교육 시간: <?php echo esc_html( $duration ); ?></p>
    <?php endif; ?>
  </div>
</section>

<div class="container" style="padding-block:3rem 4rem;">
  <div class="content-wrap">

    <!-- ── 한 줄 요약 (BLUF) ── -->
    <?php if ( has_excerpt() ) : ?>
      <div class="bluf-box">
        <p class="bluf-box__label">핵심 요약</p>
        <p class="bluf-box__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
      </div>
    <?php endif; ?>

    <!-- ── 통계 강조 ── -->
    <?php if ( $stat_num && $stat_lbl ) : ?>
      <div class="stat-callout">
        <span class="stat-callout__number"><?php echo esc_html( $stat_num ); ?></span>
        <span class="stat-callout__label"><?php echo esc_html( $stat_lbl ); ?></span>
      </div>
    <?php endif; ?>

    <!-- ── 본문 (교육 필요 이유 등) ── -->
    <div class="entry-content" itemprop="description">
      <?php the_content(); ?>
    </div>

    <!-- ── 수강 대상 ── -->
    <?php if ( $target ) : ?>
      <section style="margin-top:2.5rem;" aria-labelledby="target-title">
        <h2 id="target-title">수강 대상</h2>
        <ul style="padding-left:1.25rem;line-height:2;">
          <?php foreach ( explode( "\n", $target ) as $line ) :
            $line = trim( $line );
            if ( $line ) :
          ?>
            <li><?php echo esc_html( $line ); ?></li>
          <?php endif; endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <!-- ── 커리큘럼 ── -->
    <?php if ( $curriculum ) : ?>
      <section id="curriculum" style="margin-top:2.5rem;" aria-labelledby="curriculum-title">
        <h2 id="curriculum-title">교육 커리큘럼</h2>
        <ol style="padding-left:1.25rem;line-height:2.2;">
          <?php foreach ( explode( "\n", $curriculum ) as $idx => $line ) :
            $line = trim( $line );
            if ( $line ) :
          ?>
            <li><?php echo esc_html( $line ); ?></li>
          <?php endif; endforeach; ?>
        </ol>
      </section>
    <?php endif; ?>

    <!-- ── 수강 후 성과 ── -->
    <?php if ( $outcomes ) : ?>
      <section style="margin-top:2.5rem;" aria-labelledby="outcomes-title">
        <h2 id="outcomes-title">수강 후 달라지는 것</h2>
        <ul style="padding-left:1.25rem;line-height:2;">
          <?php foreach ( explode( "\n", $outcomes ) as $line ) :
            $line = trim( $line );
            if ( $line ) :
          ?>
            <li><?php echo esc_html( $line ); ?></li>
          <?php endif; endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <!-- ── 강사 소개 ── -->
    <section style="margin-top:2.5rem;" aria-labelledby="instructor-title">
      <h2 id="instructor-title">강사 소개</h2>
      <div class="author-bio" itemscope itemtype="https://schema.org/Person">
        <?php $photo = get_theme_mod( 'mnw_instructor_photo', '' ); ?>
        <?php if ( $photo ) : ?>
          <img src="<?php echo esc_url( $photo ); ?>"
               alt="<?php echo esc_attr( get_theme_mod( 'mnw_instructor_name', '' ) ); ?>"
               class="author-bio__avatar" width="80" height="80" itemprop="image">
        <?php endif; ?>
        <div>
          <p class="author-bio__name" itemprop="name"><?php echo esc_html( get_theme_mod( 'mnw_instructor_name', '' ) ); ?></p>
          <p class="author-bio__title" itemprop="jobTitle"><?php echo esc_html( get_theme_mod( 'mnw_instructor_title', '' ) ); ?></p>
          <p class="author-bio__desc" itemprop="description"><?php echo esc_html( get_theme_mod( 'mnw_instructor_bio', '' ) ); ?></p>
          <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" style="font-size:.875rem;font-weight:600;color:var(--color-primary);">전체 프로필 보기 →</a>
        </div>
      </div>
    </section>

    <!-- ── FAQ ── -->
    <?php if ( is_array( $faqs ) && ! empty( $faqs ) ) : ?>
      <section style="margin-top:3rem;" aria-labelledby="faq-title">
        <h2 id="faq-title">자주 묻는 질문</h2>
        <ul class="faq-list">
          <?php foreach ( $faqs as $faq ) :
            if ( empty( $faq['q'] ) ) continue;
          ?>
            <li class="faq-item">
              <details>
                <summary><?php echo esc_html( $faq['q'] ); ?></summary>
                <div class="faq-item__answer"><?php echo wp_kses_post( $faq['a'] ); ?></div>
              </details>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <!-- ── 문의 CTA ── -->
    <div class="post-cta" style="margin-top:3rem;" id="contact">
      <h2 class="post-cta__title" style="font-size:1.25rem;">교육 문의 · 커리큘럼 협의</h2>
      <p class="post-cta__desc">기업 규모·목표·대상에 맞게 커리큘럼을 조정해 드립니다.</p>
      <a href="mailto:<?php echo antispambot( get_theme_mod( 'mnw_contact_email', get_option( 'admin_email' ) ) ); ?>"
         class="btn btn--primary">이메일로 문의하기</a>
    </div>

    <!-- 관련 블로그 글 -->
    <?php
    $cats = get_the_category();
    if ( $cats ) :
      $related = get_posts( [
        'category'       => $cats[0]->term_id,
        'numberposts'    => 3,
        'post__not_in'   => [ get_the_ID() ],
        'post_status'    => 'publish',
      ] );
    endif;
    if ( ! empty( $related ) ) :
    ?>
      <section style="margin-top:3rem;" aria-labelledby="related-title">
        <h2 id="related-title" style="font-size:1.25rem;">관련 블로그 글</h2>
        <div class="post-grid" style="margin-top:1rem;">
          <?php foreach ( $related as $rp ) : ?>
            <article class="post-card">
              <div class="post-card__body">
                <h3 class="post-card__title" style="font-size:.95rem;">
                  <a href="<?php echo esc_url( get_permalink( $rp ) ); ?>"><?php echo esc_html( get_the_title( $rp ) ); ?></a>
                </h3>
                <p class="post-card__meta"><?php echo esc_html( get_the_date( 'Y.m.d', $rp ) ); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

  </div><!-- .content-wrap -->
</div><!-- .container -->

<?php get_footer(); ?>
