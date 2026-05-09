<?php
/**
 * Template: 단일 블로그 글 (AIEO 최적화)
 * - BLUF 요약 박스 (첫 단락이 직접 답변)
 * - 읽기 시간 + 최종 업데이트 (freshness 신호)
 * - 인라인 FAQ Schema는 functions.php에서 자동 출력
 * - 관련 교육 과정 내부 링크 CTA
 */
get_header();
?>

<div class="container" style="padding-block:3rem;">
  <div class="content-wrap">

    <?php while ( have_posts() ) : the_post(); ?>

      <!-- 브레드크럼 -->
      <nav aria-label="브레드크럼" style="font-size:.85rem;color:#6b7280;margin-bottom:1.5rem;">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">홈</a> /
        <?php
        $cats = get_the_category();
        if ( $cats ) :
        ?>
          <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a> /
        <?php endif; ?>
        <span aria-current="page"><?php the_title(); ?></span>
      </nav>

      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> itemscope itemtype="https://schema.org/BlogPosting">

        <!-- 카테고리 -->
        <?php if ( $cats ) : ?>
          <p class="post-card__cat" style="margin-bottom:.5rem;"><?php echo esc_html( $cats[0]->name ); ?></p>
        <?php endif; ?>

        <!-- 제목 -->
        <h1 class="entry-title" itemprop="headline" style="font-size:clamp(1.5rem,4vw,2.25rem);margin-bottom:1rem;"><?php the_title(); ?></h1>

        <!-- 메타 (최종 업데이트, 읽기 시간 — functions.php content filter로도 출력) -->
        <div style="display:flex;gap:1rem;flex-wrap:wrap;font-size:.85rem;color:#6b7280;margin-bottom:1.5rem;" itemprop="dateModified" content="<?php echo get_the_modified_date( 'c' ); ?>">
          <span>작성: <time itemprop="datePublished" datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date( 'Y.m.d' ); ?></time></span>
          <span>수정: <?php echo get_the_modified_date( 'Y.m.d' ); ?></span>
          <span itemprop="author" itemscope itemtype="https://schema.org/Person">
            <span itemprop="name"><?php echo esc_html( get_theme_mod( 'mnw_instructor_name', '' ) ); ?></span>
          </span>
        </div>

        <!-- 썸네일 -->
        <?php if ( has_post_thumbnail() ) : ?>
          <figure style="margin-bottom:2rem;">
            <?php the_post_thumbnail( 'large', [
              'itemprop' => 'image',
              'style'    => 'border-radius:12px;width:100%;',
              'alt'      => esc_attr( get_the_title() ),
            ] ); ?>
          </figure>
        <?php endif; ?>

        <!-- 본문 -->
        <div class="entry-content" itemprop="articleBody">
          <?php the_content(); ?>
        </div>

        <!-- 태그 -->
        <?php
        $tags = get_the_tags();
        if ( $tags ) :
        ?>
          <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid #e5e7eb;display:flex;gap:.5rem;flex-wrap:wrap;">
            <?php foreach ( $tags as $tag ) : ?>
              <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
                 style="background:#eff6ff;color:#1a56db;font-size:.8rem;padding:.25rem .7rem;border-radius:99px;font-weight:600;">
                #<?php echo esc_html( $tag->name ); ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- FAQ 섹션 (포스트 커스텀 필드 _mnw_faqs에서 렌더링) -->
        <?php
        $faqs = get_post_meta( get_the_ID(), '_mnw_faqs', true );
        if ( is_array( $faqs ) && ! empty( $faqs ) ) :
        ?>
          <section style="margin-top:3rem;" aria-labelledby="faq-section-title">
            <h2 id="faq-section-title" style="font-size:1.375rem;margin-bottom:1.25rem;">자주 묻는 질문</h2>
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

        <!-- 관련 교육 과정 CTA -->
        <?php
        $related_program = get_post_meta( get_the_ID(), '_mnw_related_program', true );
        $related_url     = $related_program ? home_url( '/programs/' . $related_program . '/' ) : home_url( '/programs/' );
        $related_label   = $related_program ? '관련 교육 과정 보기' : '전체 교육 과정 보기';
        ?>
        <div class="post-cta" style="margin-top:3rem;">
          <h3 class="post-cta__title">이 내용을 실무에 바로 적용하고 싶다면?</h3>
          <p class="post-cta__desc">강의·워크숍·코칭 형태로 진행됩니다. 기업 맞춤 커리큘럼으로 구성해 드립니다.</p>
          <a href="<?php echo esc_url( $related_url ); ?>" class="btn btn--primary"><?php echo esc_html( $related_label ); ?></a>
        </div>

        <!-- 강사 바이오 -->
        <div class="author-bio" style="margin-top:3rem;">
          <?php $photo = get_theme_mod( 'mnw_instructor_photo', '' ); ?>
          <?php if ( $photo ) : ?>
            <img src="<?php echo esc_url( $photo ); ?>"
                 alt="<?php echo esc_attr( get_theme_mod( 'mnw_instructor_name', '' ) ); ?>"
                 class="author-bio__avatar" width="80" height="80">
          <?php endif; ?>
          <div>
            <p class="author-bio__name"><?php echo esc_html( get_theme_mod( 'mnw_instructor_name', '' ) ); ?></p>
            <p class="author-bio__title"><?php echo esc_html( get_theme_mod( 'mnw_instructor_title', '' ) ); ?></p>
            <p class="author-bio__desc"><?php echo esc_html( get_theme_mod( 'mnw_instructor_bio', '' ) ); ?></p>
          </div>
        </div>

      </article>

    <?php endwhile; ?>

  </div><!-- .content-wrap -->
</div><!-- .container -->

<?php get_footer(); ?>
