<?php

/**
 * Template Name: Services page
 */

get_header(); ?>

<main class="main">

  <?php get_template_part('inc/page-h1-output'); ?>
  <?php
  theme_render_breadcrumb();
  get_template_part('pages/services/sections/hero');
  get_template_part('pages/services/sections/services');
  get_template_part('pages/services/sections/calc');
  ?>

</main>

<?php get_footer(); ?>