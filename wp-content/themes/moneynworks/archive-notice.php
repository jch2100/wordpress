<?php
/**
 * Template: 학습자 게시판 (비밀번호 보호 공지 목록)
 */
get_header();
?>

<section class="hero" style="padding-block:3rem 2.5rem;">
  <div class="container">
    <p class="hero__eyebrow">학습자 전용</p>
    <h1 class="hero__title">학습자 게시판</h1>
    <p class="hero__subtitle">수강생을 위한 공지사항·자료를 확인하세요. 각 게시물은 개별 비밀번호로 보호됩니다.</p>
  </div>
</section>

<div class="container" style="padding-block:3rem;">
  <div class="content-wrap">

    <?php if ( have_posts() ) : ?>
      <ul class="notice-list">
        <?php while ( have_posts() ) : the_post(); ?>
          <li class="notice-item">
            <span class="notice-item__badge">공지</span>
            <span class="notice-item__title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </span>
            <time class="notice-item__date" datetime="<?php echo get_the_date( 'c' ); ?>">
              <?php echo get_the_date( 'Y.m.d' ); ?>
            </time>
          </li>
        <?php endwhile; ?>
      </ul>

      <div style="margin-top:2rem;">
        <?php the_posts_pagination( [ 'prev_text' => '← 이전', 'next_text' => '다음 →' ] ); ?>
      </div>

    <?php else : ?>
      <p>게시물이 없습니다.</p>
    <?php endif; ?>

  </div>
</div>

<?php get_footer(); ?>
