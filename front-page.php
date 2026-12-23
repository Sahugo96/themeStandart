<?php

/**
 * Template Name: Main page
 */

get_header();
?>

<main class="main">
    <?php get_template_part('inc/page-h1-output'); ?>
    <?php
    if (is_front_page()) {
        theme_output_front_page_blocks();
    } else {
        while (have_posts()) {
            the_post();
            the_content();
        }
    }
    
    ?>

</main>

<?php get_footer(); ?>
