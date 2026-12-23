<?php get_header(); ?>
<main class="main">
<?php get_template_part('inc/page-h1-output'); ?>
<?php
theme_render_breadcrumb();
the_content();
?>
</main>
<?php get_footer(); ?>
