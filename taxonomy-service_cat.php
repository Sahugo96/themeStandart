<?php

/**
 * Taxonomy archive: service_cat
 */

get_header();
?>

<main class="main">
  <?php
  // Текущая рубрика — блоки читают её терм-мету через theme_sc_merge_term_data().
  $sc_term = get_queried_object();
  if ( $sc_term instanceof WP_Term ) {
      set_query_var( 'tolstenko_service_category_term', $sc_term );
  }

  theme_render_breadcrumb();
  theme_output_service_page_blocks();

  // Фолбэк: если на странице «Услуги» нет блока my-theme/faq, всё равно выводим описание хаба.
  if ( function_exists( 'theme_render_service_hub_description' ) ) {
      theme_render_service_hub_description( $sc_term instanceof WP_Term ? $sc_term : null );
  }

  set_query_var( 'tolstenko_service_category_term', null );
  ?>
</main>

<?php get_footer(); ?>
