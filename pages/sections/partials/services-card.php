<?php

defined('ABSPATH') || exit;

/**
 * Карточка услуги для секции «Услуги» (pages/sections/services-slider.php и AJAX-фильтр).
 */

$args = isset($args) && is_array($args) ? $args : [];

$card_class   = trim((string) ($args['class'] ?? '')) ?: 'splide__slide';
$more_text    = trim((string) ($args['more_text'] ?? '')) ?: 'Подробнее';
$consult_text = trim((string) ($args['consult_text'] ?? '')) ?: 'Консультация';
$default_price_prefix = trim((string) ($args['price_prefix'] ?? '')) ?: 'от';

$service_id   = get_the_ID();
$card         = theme_get_service_card_data($service_id);
$price_prefix = !empty($card['has_price_prefix'])
    ? trim((string) ($card['price_prefix'] ?? ''))
    : ($card['price'] !== '' ? $default_price_prefix : '');
$taxonomy          = trim((string) ($args['taxonomy'] ?? '')) ?: 'service_cat';
$selected_category = trim((string) ($args['selected_category'] ?? ''));
$term              = null;
if ($selected_category !== '') {
    $terms = get_the_terms($service_id, $taxonomy);
    if ($terms && !is_wp_error($terms)) {
        foreach ($terms as $candidate) {
            if ($candidate instanceof WP_Term && $candidate->slug === $selected_category) {
                $term = $candidate;
                break;
            }
        }
    }
}
if (!$term instanceof WP_Term && function_exists('theme_get_primary_term')) {
    $term = theme_get_primary_term($service_id, $taxonomy);
}
$tag        = $term instanceof WP_Term ? (string) $term->name : '';
$link       = (string) get_permalink($service_id);

// Проверяем наличие контента без рендера the_content() (без рекурсии и порчи глобального $post).
$has_content = function_exists('theme_service_post_has_content')
    ? theme_service_post_has_content($service_id)
    : (trim((string) get_post_field('post_content', $service_id)) !== '');
?>
<article class="services__card <?= esc_attr($card_class); ?>">

  <?php if ($has_content) : ?>
    <a class="services__card-image" href="<?= esc_url($link); ?>" tabindex="-1" aria-hidden="true">
  <?php else : ?>
    <div class="services__card-image">
  <?php endif; ?>

    <?php if (has_post_thumbnail($service_id)) : ?>
      <?= get_the_post_thumbnail($service_id, 'medium_large', ['loading' => 'lazy']); ?>
    <?php endif; ?>

    <?php if ($tag !== '') : ?>
      <span class="services__card-tag"><?= esc_html($tag); ?></span>
    <?php endif; ?>

  <?php if ($has_content) : ?>
    </a>
  <?php else : ?>
    </div>
  <?php endif; ?>

  <div class="services__card-body">
    <div class="services__card-title">
      <?php if ($has_content) : ?>
        <a href="<?= esc_url($link); ?>"><?= esc_html($card['title']); ?></a>
      <?php else : ?>
        <?= esc_html($card['title']); ?>
      <?php endif; ?>
    </div>

    <?php if ($card['text'] !== '') : ?>
      <p class="services__card-text"><?= esc_html($card['text']); ?></p>
    <?php endif; ?>

    <?php if ($card['price'] !== '' || $price_prefix !== '') : ?>
      <p class="services__card-price<?= $price_prefix === '' ? ' services__card-price--no-prefix' : ''; ?>"><?php if ($price_prefix !== '') : ?><?= esc_html($price_prefix); ?><?php endif; ?><?php if ($card['price'] !== '') : ?><?= $price_prefix !== '' ? ' ' : ''; ?><span><?= esc_html($card['price']); ?></span><?php endif; ?></p>
    <?php endif; ?>

    <div class="services__card-actions">
      <?php if ($has_content) : ?>
        <a class="services__card-btn services__card-btn--more" href="<?= esc_url($link); ?>"><?= esc_html($more_text); ?></a>
      <?php endif; ?>
      <a class="services__card-btn services__card-btn--consult" href="<?= esc_url($card['consult_url']); ?>"><?= esc_html($consult_text); ?></a>
    </div>
  </div>
</article>