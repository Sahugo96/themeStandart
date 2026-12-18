<?php

/**
 * Template Name: Main page
 */

get_header();
?>

<main class="main">
    <?php
    if (is_front_page()) {
        theme_output_front_page_blocks();
    } else {
        while (have_posts()) {
            the_post();
            the_content();
        }
    }

    // Hardcoded-секции вынесены в блоки (my-theme/*) с дефолтами.
    // Если на странице есть соответствующий Gutenberg-блок — выводится он,
    // иначе подставляются дефолты секции.

    
    
//     theme_render_front_section('main-hero'); // +
//     theme_render_front_section('hero-stats'); // +
//     theme_render_front_section('situations'); // +
//     theme_render_front_section('services-slider');
//     theme_render_front_section('quiz');
//     theme_render_front_section('banks'); // +
//     theme_render_front_section('flagship'); // +
//     theme_render_front_section('programs'); // +

//     theme_render_front_section('process'); // +
//     theme_render_front_section('about'); // +
//     theme_render_front_section('result'); // +
    
//     theme_render_front_section('compare');
//     theme_render_front_section('why-us'); // +
//     theme_render_front_section('infra'); // +
//     theme_render_front_section('documents'); // +
//     theme_render_front_section('cost'); // +
//     theme_render_front_section('cases'); // +

    
    
//     theme_render_front_section('team'); // +
//     theme_render_front_section('reviews-section');
//     // «ВНЖ в Европе» теперь таблица внутри «Флагманских программ»; отдельный блок europe
//     // остаётся для других страниц.
//     theme_render_front_section('blog-section');
//     theme_render_front_section('seo-section');
//     theme_render_front_section('faq');
//     theme_render_front_section('blog-more');
//     theme_render_front_section('consult');
    
    ?>

</main>

<?php get_footer(); ?>
