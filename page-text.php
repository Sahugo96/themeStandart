<?php

/**
 * Template Name: Text page
 *
 * Текстовая страница: секции-блоки темы выводятся на всю ширину, а обычный текст
 * и текстовые блоки редактора — в контейнере описания хаба
 * (pages/sections/service-hub-description.php). Набор блоков новой страницы —
 * theme_get_text_page_block_template() (inc/blocks/page-templates.php).
 */

get_header();
?>

<main class="main">
  <?php
  get_template_part('inc/page-h1-output');

  // Крошки — блоком «Хлебные крошки» в шаблоне страницы; если блока нет — здесь, в начале.
  if (!has_block('my-theme/breadcrumbs', get_queried_object_id())) {
      theme_render_breadcrumb();
  }

  while (have_posts()) {
      the_post();
      if (function_exists('theme_render_text_page_content')) {
          theme_render_text_page_content();
      } else {
          the_content();
      }
  }
  ?>
</main>

<?php get_footer(); ?>
