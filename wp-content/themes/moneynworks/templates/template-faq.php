<?php
/**
 * Template Name: FAQ 허브 페이지
 * FAQPage Schema는 functions.php에서 _mnw_faqs 메타 기반으로 자동 출력
 *
 * 커스텀 필드:
 *   _mnw_faqs : [ {q, a, domain?}, ... ]
 *   각 항목에 domain 필드 추가 시 분야별 그룹핑 가능
 */
get_header();

$faqs = get_post_meta( get_the_ID(), '_mnw_faqs', true );
$groups = [];

if ( is_array( $faqs ) ) {
    foreach ( $faqs as $faq ) {
        $domain = ! empty( $faq['domain'] ) ? $faq['domain'] : '일반';
        $groups[ $domain ][] = $faq;
    }
}
?>

<section class="hero" style="padding-block:3rem 2.5rem;">
  <div class="container">
    <p class="hero__eyebrow">FAQ</p>
    <h1 class="hero__title">자주 묻는 질문</h1>
    <p class="hero__subtitle">교육 문의부터 수강 방법까지 한 번에 확인하세요.</p>
  </div>
</section>

<div class="container" style="padding-block:3rem;">
  <div class="content-wrap">

    <?php the_content(); ?>

    <?php if ( ! empty( $groups ) ) : ?>

      <?php
      $domain_labels = [
        '생성형AI'   => '🤖 생성형AI 교육',
        '스마트워크' => '💼 스마트워크',
        '영업'       => '📈 영업 교육',
        '재무설계'   => '💰 재무설계',
        '일반'       => '📋 일반 문의',
      ];
      ?>

      <?php foreach ( $groups as $domain => $items ) : ?>
        <section style="margin-bottom:2.5rem;" aria-labelledby="faq-<?php echo esc_attr( sanitize_title( $domain ) ); ?>">
          <h2 id="faq-<?php echo esc_attr( sanitize_title( $domain ) ); ?>"
              style="font-size:1.2rem;margin-bottom:1rem;padding-bottom:.5rem;border-bottom:2px solid var(--color-primary);">
            <?php echo esc_html( $domain_labels[ $domain ] ?? $domain ); ?>
          </h2>
          <ul class="faq-list">
            <?php foreach ( $items as $faq ) :
              if ( empty( $faq['q'] ) ) continue;
            ?>
              <li class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                <details>
                  <summary itemprop="name"><?php echo esc_html( $faq['q'] ); ?></summary>
                  <div class="faq-item__answer"
                       itemprop="acceptedAnswer" itemscope itemtype="https://schema.org/Answer">
                    <div itemprop="text"><?php echo wp_kses_post( $faq['a'] ); ?></div>
                  </div>
                </details>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>

    <?php else : ?>
      <p>FAQ가 준비 중입니다.</p>
    <?php endif; ?>

    <!-- CTA -->
    <div class="post-cta" style="margin-top:2.5rem;">
      <h2 class="post-cta__title" style="font-size:1.1rem;">찾으시는 답변이 없으신가요?</h2>
      <p class="post-cta__desc">직접 문의해 주시면 빠르게 답변 드립니다.</p>
      <a href="mailto:<?php echo antispambot( get_theme_mod( 'mnw_contact_email', get_option( 'admin_email' ) ) ); ?>"
         class="btn btn--primary">이메일 문의</a>
    </div>

  </div>
</div>

<?php get_footer(); ?>
