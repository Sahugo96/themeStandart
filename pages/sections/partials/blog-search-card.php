<?php

defined('ABSPATH') || exit;

/**
 * Карточка статьи для поиска (используется в search.php для типа 'blog').
 * По структуре повторяет services-card: категория + изображение + заголовок + описание + статистика.
 */

$post_id = get_the_ID();
$link    = get_permalink($post_id);

// Основная категория (primary term) или первая из рубрик.
$term = function_exists('theme_get_primary_term') ? theme_get_primary_term($post_id, 'blog_cat') : null;
$tag  = $term instanceof WP_Term ? (string) $term->name : '';

// Краткое описание для карточки.
$card_text = theme_get_blog_card_text($post_id);

// Проверяем наличие миниатюры.
$has_thumb = has_post_thumbnail($post_id);

$card_class = 'blog-search-card splide__slide';
?>
<article class="<?= esc_attr($card_class); ?>">
  <a class="blog-search-card__image" href="<?= esc_url($link); ?>">
    <?php if ($has_thumb) : ?>
      <?= get_the_post_thumbnail($post_id, 'medium_large', ['loading' => 'lazy']); ?>
    <?php endif; ?>

    <?php if ($tag !== '') : ?>
      <span class="blog-search-card__tag"><?= esc_html($tag); ?></span>
    <?php endif; ?>
  </a>

  <div class="blog-search-card__body">
    <h3 class="blog-search-card__title">
      <a href="<?= esc_url($link); ?>"><?= esc_html(get_the_title($post_id)); ?></a>
    </h3>

    <?php if ($card_text !== '') : ?>
      <p class="blog-search-card__text"><?= esc_html($card_text); ?></p>
    <?php endif; ?>

    <div class="blog-search-card__stats blog-card__stats single-blog__stats">
      <?php get_template_part('modules/stats/stats', null, ['show_likes' => false, 'show_views' => true]); ?>
    </div>
  </div>
</article>