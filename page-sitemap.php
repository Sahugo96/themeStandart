<?php

/**
 * Template Name: Карта сайта (Sitemap)
 *
 * Тонкий шаблон: крошки + секция pages/sections/sitemap.php.
 * Страница создаётся в админке со slug «sitemap.html» и этим шаблоном.
 */

defined('ABSPATH') || exit;

get_header();
?>

<main class="main">
  <?php get_template_part('inc/page-h1-output'); ?>
  <?php theme_render_breadcrumb(); ?>

  <?php get_template_part('pages/sections/sitemap'); ?>
</main>

<?php get_footer(); ?>