<?php
/**
 * Шаблон архива категории услуг (service_cat).
 *
 * Читает терм-мета _tolstenko_sc_<блок> через get_term_meta()
 * и подставляет в атрибуты блоков через get_query_var('{блок}_data'),
 * чтобы секции front-page.php могли использовать терм-мета как переопределение дефолтов.
 */

get_header();

$term = get_queried_object();
if ( ! $term || $term->taxonomy !== 'service_cat' ) {
    get_footer();
    return;
}

$term_id = (int) $term->term_id;

// Блоки, доступные для настройки на уровне категории услуг.
$tolstenko_service_cat_blocks = array(
    'main_hero'      => 'Главный баннер',
    'hero_stats'     => 'Цифры под hero',
    'situations'     => 'Ситуации',
    'goals'          => 'С какой целью нужен ВНЖ',
    'flagship'       => 'Флагманские программы',
    'programs'       => 'Сравнение программ',
    'compare'        => 'Сравнение',
    'result'         => 'Результат',
    'why_us'         => 'Почему именно мы',
    'cases'          => 'Кейсы',
    'quiz'           => 'Квиз',
    'documents'      => 'Документы',
    'team'           => 'Команда',
    'reviews'        => 'Отзывы',
    'seo_section'    => 'SEO-наполнение',
    'faq'            => 'FAQ',
    'consult'        => 'Начните с бесплатной консультации',
);

// Для каждого блока читаем терм-мета и кладём в query var,
// чтобы секции страницы могли прочитать через get_query_var('{блок}_data').
foreach ( $tolstenko_service_cat_blocks as $block_key => $block_label ) {
    $data = function_exists( 'tolstenko_sc_block_data' ) ? tolstenko_sc_block_data( $block_key, $term_id ) : array();
    if ( ! empty( $data ) ) {
        set_query_var( $block_key . '_data', $data );
    }
}
?>

<main class="main">
    <div class="page-content">
        <?php
        theme_render_breadcrumb();
        theme_render_front_section('main-hero');
        theme_render_front_section('hero-stats');
        theme_render_front_section('situations');
        theme_render_front_section('services-slider');
        theme_render_front_section('quiz');
        theme_render_front_section('banks');
        theme_render_front_section('flagship');
        theme_render_front_section('programs');
        theme_render_front_section('process');
        theme_render_front_section('about');
        theme_render_front_section('result');
        theme_render_front_section('compare');
        theme_render_front_section('why-us');
        theme_render_front_section('infra');
        theme_render_front_section('documents');
        theme_render_front_section('cost');
        theme_render_front_section('cases');
        theme_render_front_section('team');
        theme_render_front_section('reviews-section');
        theme_render_front_section('blog-section');
        theme_render_front_section('seo-section');
        theme_render_front_section('faq');
        theme_render_front_section('blog-more');
        theme_render_front_section('consult');
        ?>
    </div>
</main>

<?php get_footer(); ?>
