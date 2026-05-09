<?php
/**
 * Template: 단일 공지 (비밀번호 보호)
 * WordPress 기본 post_password_required() 활용
 */
get_header();
?>

<div class="container" style="padding-block:3rem;">
  <div class="content-wrap">

    <?php while ( have_posts() ) : the_post(); ?>

      <nav aria-label="브레드크럼" style="font-size:.85rem;color:#6b7280;margin-bottom:1.5rem;">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">홈</a> /
        <a href="<?php echo esc_url( get_post_type_archive_link( 'notice' ) ); ?>">학습자 게시판</a> /
        <span aria-current="page"><?php the_title(); ?></span>
      </nav>

      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <h1 style="font-size:1.75rem;margin-bottom:.75rem;"><?php the_title(); ?></h1>

        <p style="font-size:.85rem;color:#6b7280;margin-bottom:2rem;">
          <?php echo get_the_date( 'Y년 n월 j일' ); ?>
        </p>

        <?php if ( post_password_required() ) : ?>
          <!-- 비밀번호 폼 — WordPress 기본 제공 -->
          <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:2rem;max-width:420px;">
            <p style="font-weight:600;margin-bottom:1rem;">🔒 이 게시물은 비밀번호로 보호되어 있습니다.</p>
            <?php echo get_the_password_form(); ?>
          </div>

        <?php else : ?>
          <div class="entry-content">
            <?php the_content(); ?>
          </div>
        <?php endif; ?>

      </article>

    <?php endwhile; ?>

    <div style="margin-top:2.5rem;">
      <a href="<?php echo esc_url( get_post_type_archive_link( 'notice' ) ); ?>"
         style="font-size:.9rem;color:var(--color-primary);font-weight:600;">← 게시판 목록으로</a>
    </div>

  </div>
</div>

<?php get_footer(); ?>
