<?php
/**
 * Fallback template — GeneratePress가 처리하지 못한 경우 사용
 */
get_header();
?>
<div class="container" style="padding-block:3rem;">
  <?php if ( have_posts() ) : ?>
    <div class="post-grid">
      <?php while ( have_posts() ) : the_post(); ?>
        <article class="post-card">
          <div class="post-card__body">
            <h2 class="post-card__title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
            <p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
            <p class="post-card__meta"><?php echo get_the_date( 'Y.m.d' ); ?></p>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  <?php else : ?>
    <p>콘텐츠가 없습니다.</p>
  <?php endif; ?>
</div>
<?php get_footer(); ?>
