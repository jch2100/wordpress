<?php
/**
 * Money N Works — functions.php
 * GeneratePress child theme for moneynworks.com
 * AIEO/GEO optimized WordPress setup
 */

defined( 'ABSPATH' ) || exit;

/* ============================================================
   1. Theme Setup & GeneratePress Child
   ============================================================ */

add_action( 'wp_enqueue_scripts', 'mnw_enqueue_assets' );
function mnw_enqueue_assets() {
    // Parent theme CSS
    wp_enqueue_style(
        'generatepress',
        get_template_directory_uri() . '/style.css'
    );
    // Child theme CSS
    wp_enqueue_style(
        'moneynworks',
        get_stylesheet_uri(),
        [ 'generatepress' ],
        wp_get_theme()->get( 'Version' )
    );
    // Pretendard (Korean font — loaded from CDN, falls back to system font)
    wp_enqueue_style(
        'pretendard',
        'https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css',
        [],
        null
    );
    wp_enqueue_script(
        'moneynworks-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        [],
        wp_get_theme()->get( 'Version' ),
        true
    );
}

add_action( 'after_setup_theme', 'mnw_theme_support' );
function mnw_theme_support() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
    add_theme_support( 'custom-logo' );

    register_nav_menus( [
        'primary' => '주 메뉴',
        'footer'  => '푸터 메뉴',
    ] );
}

/* ============================================================
   2. Custom Post Types — Insight & Notice
   ============================================================ */

add_action( 'init', 'mnw_register_post_types' );
function mnw_register_post_types() {

    // ── Insight (링크드인 짧은 글) ──
    register_post_type( 'insight', [
        'labels' => [
            'name'               => '인사이트',
            'singular_name'      => '인사이트',
            'add_new_item'       => '인사이트 추가',
            'edit_item'          => '인사이트 편집',
            'new_item'           => '새 인사이트',
            'view_item'          => '인사이트 보기',
            'search_items'       => '인사이트 검색',
            'not_found'          => '인사이트가 없습니다',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => [ 'slug' => 'insights' ],
        'supports'     => [ 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ],
        'menu_icon'    => 'dashicons-format-quote',
        'show_in_rest' => true,
    ] );

    // ── Notice (학습자 게시판) ──
    register_post_type( 'notice', [
        'labels' => [
            'name'               => '학습자 게시판',
            'singular_name'      => '공지',
            'add_new_item'       => '공지 추가',
            'edit_item'          => '공지 편집',
            'new_item'           => '새 공지',
            'view_item'          => '공지 보기',
            'search_items'       => '공지 검색',
            'not_found'          => '공지가 없습니다',
        ],
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => [ 'slug' => 'notice' ],
        'supports'     => [ 'title', 'editor', 'page-attributes', 'custom-fields' ],
        'menu_icon'    => 'dashicons-megaphone',
        'show_in_rest' => true,
    ] );
}

/* ============================================================
   3. Custom Taxonomies — Program Category
   ============================================================ */

add_action( 'init', 'mnw_register_taxonomies' );
function mnw_register_taxonomies() {

    // Blog & Insight 공용 분야 태그
    $domains = [
        'slug'  => 'domain',
        'label' => '분야',
        'types' => [ 'post', 'insight' ],
    ];

    register_taxonomy( $domains['slug'], $domains['types'], [
        'labels' => [
            'name'          => $domains['label'],
            'singular_name' => $domains['label'],
            'add_new_item'  => '분야 추가',
            'edit_item'     => '분야 편집',
        ],
        'hierarchical' => true,
        'rewrite'      => [ 'slug' => 'domain' ],
        'show_in_rest' => true,
    ] );
}

/* ============================================================
   4. Schema Markup (JSON-LD)
   GEO 최적화: Organization + Person + Course + Article + FAQPage
   ============================================================ */

add_action( 'wp_head', 'mnw_output_schema', 5 );
function mnw_output_schema() {
    $schemas = mnw_get_schemas();
    foreach ( $schemas as $schema ) {
        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) . '</script>' . "\n";
    }
}

function mnw_get_schemas(): array {
    $schemas = [];

    // Site-wide: Organization + WebSite
    if ( is_front_page() || is_home() ) {
        $schemas[] = mnw_schema_organization();
        $schemas[] = mnw_schema_website();
        $schemas[] = mnw_schema_person();
    }

    // About page
    if ( is_page( 'about' ) ) {
        $schemas[] = mnw_schema_person( true );
    }

    // Single program pages under /programs/
    if ( is_page() ) {
        $post = get_post();
        if ( $post && has_term( '', 'domain', $post ) ) {
            $schemas[] = mnw_schema_course( $post );
        }
        // Detect program pages by slug pattern
        if ( $post && str_starts_with( $post->post_name, '' ) ) {
            $parent = get_post( $post->post_parent );
            if ( $parent && $parent->post_name === 'programs' ) {
                $schemas[] = mnw_schema_course( $post );
            }
        }
    }

    // Single blog post
    if ( is_single() && get_post_type() === 'post' ) {
        $schemas[] = mnw_schema_blog_post( get_post() );
    }

    // Single insight
    if ( is_single() && get_post_type() === 'insight' ) {
        $schemas[] = mnw_schema_article( get_post(), 'SocialMediaPosting' );
    }

    // FAQ page
    if ( is_page( 'faq' ) ) {
        $schemas[] = mnw_schema_faq_page();
    }

    // Breadcrumbs on all non-front pages
    if ( ! is_front_page() ) {
        $schemas[] = mnw_schema_breadcrumb();
    }

    return array_filter( $schemas );
}

/* ── Organization ── */
function mnw_schema_organization(): array {
    return [
        '@context' => 'https://schema.org',
        '@type'    => 'EducationalOrganization',
        '@id'      => home_url( '/#organization' ),
        'name'     => get_bloginfo( 'name' ),
        'url'      => home_url( '/' ),
        'logo'     => [
            '@type' => 'ImageObject',
            'url'   => home_url( '/wp-content/themes/moneynworks/assets/images/logo.png' ),
        ],
        'description' => get_bloginfo( 'description' ),
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressCountry'  => 'KR',
        ],
        'knowsAbout' => [
            '생성형AI 기업 교육',
            '임원 AI 리터러시',
            '스마트워크',
            '영업 교육',
            '재무설계',
        ],
    ];
}

/* ── WebSite (enables Sitelinks Search Box) ── */
function mnw_schema_website(): array {
    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        '@id'             => home_url( '/#website' ),
        'url'             => home_url( '/' ),
        'name'            => get_bloginfo( 'name' ),
        'inLanguage'      => 'ko-KR',
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => [
                '@type'       => 'EntryPoint',
                'urlTemplate' => home_url( '/?s={search_term_string}' ),
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];
}

/* ── Person (강사) ── */
function mnw_schema_person( bool $detailed = false ): array {
    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'Person',
        '@id'        => home_url( '/about/#person' ),
        'name'       => get_theme_mod( 'mnw_instructor_name', '' ),
        'jobTitle'   => get_theme_mod( 'mnw_instructor_title', 'AI 교육 강사' ),
        'url'        => home_url( '/about/' ),
        'sameAs'     => array_filter( [
            get_theme_mod( 'mnw_linkedin_url', '' ),
            get_theme_mod( 'mnw_naver_blog_url', '' ),
            get_theme_mod( 'mnw_youtube_url', '' ),
        ] ),
        'worksFor'   => [ '@id' => home_url( '/#organization' ) ],
        'knowsAbout' => [ '생성형AI', '스마트워크', '영업', '재무설계' ],
    ];

    if ( $detailed ) {
        $schema['description'] = get_theme_mod( 'mnw_instructor_bio', '' );
        $schema['image']       = [
            '@type' => 'ImageObject',
            'url'   => get_theme_mod( 'mnw_instructor_photo', '' ),
        ];
    }

    return $schema;
}

/* ── Course (교육 과정 페이지) ── */
function mnw_schema_course( WP_Post $post ): array {
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'Course',
        'name'        => get_the_title( $post ),
        'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
        'url'         => get_permalink( $post ),
        'provider'    => [ '@id' => home_url( '/#organization' ) ],
        'instructor'  => [ '@id' => home_url( '/about/#person' ) ],
        'inLanguage'  => 'ko-KR',
        'educationalLevel' => get_post_meta( $post->ID, '_mnw_course_level', true ) ?: '전문가',
        'hasCourseInstance' => [
            '@type'          => 'CourseInstance',
            'courseMode'     => 'onsite',
            'inLanguage'     => 'ko-KR',
            'offers'         => [
                '@type'         => 'Offer',
                'priceCurrency' => 'KRW',
                'availability'  => 'https://schema.org/InStock',
            ],
        ],
    ];
}

/* ── BlogPosting ── */
function mnw_schema_blog_post( WP_Post $post ): array {
    $author_name = get_theme_mod( 'mnw_instructor_name', get_bloginfo( 'name' ) );
    return [
        '@context'         => 'https://schema.org',
        '@type'            => 'BlogPosting',
        'headline'         => get_the_title( $post ),
        'description'      => wp_strip_all_tags( get_the_excerpt( $post ) ),
        'url'              => get_permalink( $post ),
        'datePublished'    => get_the_date( 'c', $post ),
        'dateModified'     => get_the_modified_date( 'c', $post ),
        'author'           => [ '@id' => home_url( '/about/#person' ) ],
        'publisher'        => [ '@id' => home_url( '/#organization' ) ],
        'inLanguage'       => 'ko-KR',
        'image'            => has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'large' ) : null,
        'mainEntityOfPage' => get_permalink( $post ),
        'keywords'         => implode( ', ', wp_get_post_tags( $post->ID, [ 'fields' => 'names' ] ) ),
    ];
}

/* ── Article (Insight) ── */
function mnw_schema_article( WP_Post $post, string $type = 'Article' ): array {
    return [
        '@context'      => 'https://schema.org',
        '@type'         => $type,
        'headline'      => get_the_title( $post ),
        'text'          => wp_strip_all_tags( get_the_content( null, false, $post ) ),
        'url'           => get_permalink( $post ),
        'datePublished' => get_the_date( 'c', $post ),
        'dateModified'  => get_the_modified_date( 'c', $post ),
        'author'        => [ '@id' => home_url( '/about/#person' ) ],
        'publisher'     => [ '@id' => home_url( '/#organization' ) ],
        'inLanguage'    => 'ko-KR',
    ];
}

/* ── FAQPage (FAQ 허브 + 블로그 글 하단 FAQ) ── */
function mnw_schema_faq_page(): array {
    $faqs = get_posts( [
        'post_type'      => 'page',
        'post_parent'    => get_queried_object_id(),
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
    ] );

    // FAQ 데이터를 ACF 또는 커스텀 필드에서 가져옴
    $items = [];
    $faq_meta = get_post_meta( get_queried_object_id(), '_mnw_faqs', true );
    if ( is_array( $faq_meta ) ) {
        foreach ( $faq_meta as $faq ) {
            if ( ! empty( $faq['q'] ) && ! empty( $faq['a'] ) ) {
                $items[] = [
                    '@type'          => 'Question',
                    'name'           => sanitize_text_field( $faq['q'] ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_kses_post( $faq['a'] ),
                    ],
                ];
            }
        }
    }

    if ( empty( $items ) ) {
        return [];
    }

    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $items,
    ];
}

/* ── BreadcrumbList ── */
function mnw_schema_breadcrumb(): array {
    $items    = [];
    $position = 1;

    $items[] = [
        '@type'    => 'ListItem',
        'position' => $position++,
        'item'     => [ '@id' => home_url( '/' ), 'name' => '홈' ],
    ];

    if ( is_single() || is_page() ) {
        if ( $cat = get_the_category() ) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $position++,
                'item'     => [ '@id' => get_category_link( $cat[0]->term_id ), 'name' => $cat[0]->name ],
            ];
        }
        $items[] = [
            '@type'    => 'ListItem',
            'position' => $position,
            'item'     => [ '@id' => get_permalink(), 'name' => get_the_title() ],
        ];
    }

    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

/* ============================================================
   5. Inline FAQ Schema for Blog Posts (from custom field)
   ============================================================ */

add_action( 'wp_footer', 'mnw_inline_post_faq_schema' );
function mnw_inline_post_faq_schema() {
    if ( ! is_single() ) {
        return;
    }
    $faqs = get_post_meta( get_the_ID(), '_mnw_faqs', true );
    if ( ! is_array( $faqs ) || empty( $faqs ) ) {
        return;
    }

    $items = [];
    foreach ( $faqs as $faq ) {
        if ( ! empty( $faq['q'] ) && ! empty( $faq['a'] ) ) {
            $items[] = [
                '@type'          => 'Question',
                'name'           => sanitize_text_field( $faq['q'] ),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => wp_kses_post( $faq['a'] ),
                ],
            ];
        }
    }

    if ( $items ) {
        $schema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $items,
        ];
        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>';
    }
}

/* ============================================================
   6. llms.txt Dynamic Generation
   AI 크롤러가 사이트 구조를 즉시 파악할 수 있도록
   ============================================================ */

add_action( 'init', 'mnw_register_llms_txt_rewrite' );
function mnw_register_llms_txt_rewrite() {
    add_rewrite_rule( '^llms\\.txt$', 'index.php?mnw_llms_txt=1', 'top' );
    add_rewrite_tag( '%mnw_llms_txt%', '([0-9]+)' );
}

add_action( 'template_redirect', 'mnw_serve_llms_txt' );
function mnw_serve_llms_txt() {
    if ( ! get_query_var( 'mnw_llms_txt' ) ) {
        return;
    }

    header( 'Content-Type: text/plain; charset=UTF-8' );
    header( 'Cache-Control: public, max-age=3600' );

    $site_name = get_bloginfo( 'name' );
    $site_url  = home_url( '/' );
    $instructor = get_theme_mod( 'mnw_instructor_name', '' );
    $bio        = get_theme_mod( 'mnw_instructor_bio', '' );

    echo "# {$site_name}\n\n";
    echo "> {$bio}\n\n";
    echo "강사: {$instructor}\n";
    echo "사이트: {$site_url}\n\n";
    echo "## 교육 과정\n\n";

    // 교육 과정 페이지 목록
    $programs = get_pages( [ 'parent' => get_page_by_path( 'programs' )->ID ?? 0 ] );
    foreach ( $programs as $p ) {
        echo "- [{$p->post_title}](" . get_permalink( $p ) . ")\n";
    }

    echo "\n## 최근 블로그 글\n\n";
    $posts = get_posts( [ 'numberposts' => 10, 'post_status' => 'publish' ] );
    foreach ( $posts as $p ) {
        echo "- [{$p->post_title}](" . get_permalink( $p ) . ")\n";
    }

    echo "\n## 인사이트\n\n";
    $insights = get_posts( [ 'post_type' => 'insight', 'numberposts' => 10, 'post_status' => 'publish' ] );
    foreach ( $insights as $p ) {
        echo "- [{$p->post_title}](" . get_permalink( $p ) . ")\n";
    }

    echo "\n## 자주 묻는 질문\n\n";
    echo "- [FAQ](" . home_url( '/faq/' ) . ")\n";

    exit;
}

/* ============================================================
   7. robots.txt 동적 생성 (AI 크롤러 허용)
   ============================================================ */

add_filter( 'robots_txt', 'mnw_robots_txt', 10, 2 );
function mnw_robots_txt( string $output, bool $public ): string {
    if ( ! $public ) {
        return $output;
    }

    $ai_bots = <<<ROBOTS

# ── AI Search Crawlers (AIEO/GEO) ──
User-agent: OAI-SearchBot
Allow: /

User-agent: GPTBot
Allow: /

User-agent: PerplexityBot
Allow: /

User-agent: ClaudeBot
Allow: /

User-agent: anthropic-ai
Allow: /

User-agent: Applebot-Extended
Allow: /

User-agent: Bingbot
Allow: /

# Sitemap
Sitemap: {$GLOBALS['wp_rewrite']->get_search_permastruct()}
ROBOTS;

    // Sitemap 라인을 RankMath/Yoast URL로 교체
    $sitemap_line = 'Sitemap: ' . home_url( '/sitemap_index.xml' );
    $ai_bots = preg_replace( '/Sitemap: .*/', $sitemap_line, $ai_bots );

    return $output . $ai_bots;
}

/* ============================================================
   8. Customizer — 강사 정보 설정
   ============================================================ */

add_action( 'customize_register', 'mnw_customizer_settings' );
function mnw_customizer_settings( WP_Customize_Manager $wp_customize ) {
    $wp_customize->add_section( 'mnw_instructor', [
        'title'    => '강사 정보',
        'priority' => 30,
    ] );

    $fields = [
        'mnw_instructor_name'  => [ '강사 이름', 'text' ],
        'mnw_instructor_title' => [ '직함 (예: AI 교육 강사)', 'text' ],
        'mnw_instructor_bio'   => [ '강사 소개 (1-2줄)', 'textarea' ],
        'mnw_instructor_photo' => [ '프로필 사진 URL', 'url' ],
        'mnw_linkedin_url'     => [ '링크드인 URL', 'url' ],
        'mnw_naver_blog_url'   => [ '네이버 블로그 URL', 'url' ],
        'mnw_youtube_url'      => [ '유튜브 URL', 'url' ],
    ];

    foreach ( $fields as $id => [ $label, $type ] ) {
        $wp_customize->add_setting( $id, [ 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $id, [
            'label'   => $label,
            'section' => 'mnw_instructor',
            'type'    => $type,
        ] );
    }
}

/* ============================================================
   9. GEO — Reading Time & Last Updated Meta
   AI 검색은 freshness를 중요하게 봄
   ============================================================ */

add_filter( 'the_content', 'mnw_prepend_post_meta_bar' );
function mnw_prepend_post_meta_bar( string $content ): string {
    if ( ! is_single() || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }

    $words        = str_word_count( wp_strip_all_tags( $content ) );
    $reading_time = max( 1, (int) ceil( $words / 250 ) );
    $updated      = get_the_modified_date( 'Y년 n월 j일' );

    $bar = sprintf(
        '<div class="post-meta-bar" style="display:flex;gap:1.5rem;font-size:.85rem;color:#6b7280;margin-bottom:1.5rem;padding-bottom:1rem;border-bottom:1px solid #e5e7eb;">'
        . '<span>🕐 읽는 시간 약 %d분</span>'
        . '<span>📅 최종 업데이트: %s</span>'
        . '</div>',
        $reading_time,
        esc_html( $updated )
    );

    return $bar . $content;
}

/* ============================================================
   10. Flush rewrite rules on activation
   ============================================================ */

register_activation_hook( __FILE__, 'mnw_flush_rewrites' );
function mnw_flush_rewrites() {
    mnw_register_post_types();
    mnw_register_llms_txt_rewrite();
    flush_rewrite_rules();
}
