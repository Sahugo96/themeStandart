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
  ?>
</main>

<?php get_footer(); ?>
