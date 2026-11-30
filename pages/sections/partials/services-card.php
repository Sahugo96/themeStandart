<?php

defined('ABSPATH') || exit;

/**
 * Карточка услуги для секции «Услуги» (pages/sections/services-slider.php и AJAX-фильтр).
 */

$args = isset($args) && is_array($args) ? $args : [];

$card_class   = trim((string) ($args['class'] ?? '')) ?: 'splide__slide';
$more_text    = trim((string) ($args['more_text'] ?? '')) ?: 'Подробнее';
$consult_text = trim((string) ($args['consult_text'] ?? '')) ?: 'Консультация';
$price_prefix = trim((string) ($args['price_prefix'] ?? '')) ?: 'от';

$service_id = get_the_ID();
$card       = theme_get_service_card_data($service_id);
$term       = function_exists('theme_get_primary_term') ? theme_get_primary_term($service_id, 'service_cat') : null;
$tag        = $term instanceof WP_Term ? (string) $term->name : '';
$link       = (string) get_permalink($service_id);

// Есть ли что-то в the_content() этой записи.
$has_content  = false;
$service_post = get_post($service_id);
if ($service_post instanceof WP_Post) {
    global $post;
    $__saved_post = $post;
    $post = $service_post;
    setup_postdata($post);

    ob_start();
    the_content();
    $__rendered = ob_get_clean();

    wp_reset_postdata();
    $post = $__saved_post;

    $has_content = trim($__rendered) !== '';
}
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

    <?php if ($card['price'] !== '') : ?>
      <p class="services__card-price"><?= esc_html($price_prefix); ?> <span><?= esc_html($card['price']); ?></span></p>
    <?php endif; ?>

    <div class="services__card-actions">
      <?php if ($has_content) : ?>
        <a class="services__card-btn services__card-btn--more" href="<?= esc_url($link); ?>"><?= esc_html($more_text); ?></a>
      <?php endif; ?>
      <a class="services__card-btn services__card-btn--consult" href="<?= esc_url($card['consult_url']); ?>"><?= esc_html($consult_text); ?></a>
    </div>
  </div>
</article>