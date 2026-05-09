<?php
/**
 * Template: 인사이트 아카이브 (링크드인 짧은 글 목록)
 */
get_header();
?>

<section class="hero" style="padding-block:3rem 2.5rem;">
  <div class="container">
    <p class="hero__eyebrow">인사이트</p>
    <h1 class="hero__title">짧은 생각, 깊은 통찰</h1>
    <p class="hero__subtitle">링크드인에 발행한 글들을 한 곳에서 읽어보세요.</p>
  </div>
</section>

<div class="container" style="padding-block:3rem;">

  <?php if ( have_posts() ) : ?>
    <div class="insight-grid">
      <?php while ( have_posts() ) : the_post(); ?>
        <article class="insight-card" itemscope itemtype="https://schema.org/SocialMediaPosting">
          <p class="insight-card__text" itemprop="text">
            <a href="<?php the_permalink(); ?>" itemprop="url" style="color:inherit;">
              <?php echo esc_html( wp_trim_words( get_the_content(), 50 ) ); ?>
            </a>
          </p>
          <p class="insight-card__meta">
            <time itemprop="datePublished" datetime="<?php echo get_the_date( 'c' ); ?>">
              <?php echo get_the_date( 'Y.m.d' ); ?>
            </time>
            <?php
            $domains = get_the_terms( get_the_ID(), 'domain' );
            if ( $domains && ! is_wp_error( $domains ) ) :
            ?>
              · <?php echo esc_html( $domains[0]->name ); ?>
            <?php endif; ?>
          </p>
        </article>
      <?php endwhile; ?>
    </div>

    <div style="margin-top:2.5rem;">
      <?php the_posts_pagination( [ 'prev_text' => '← 이전', 'next_text' => '다음 →' ] ); ?>
    </div>

  <?php else : ?>
    <p>인사이트가 아직 없습니다.</p>
  <?php endif; ?>

</div>

<?php get_footer(); ?>
