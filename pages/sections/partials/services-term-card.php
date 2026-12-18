<?php

defined('ABSPATH') || exit;

/**
 * Карточка рубрики услуг для «Слайдера рубрик услуг».
 * Разметка — 1в1 с services-card.php; данные — из терм-меты рубрики
 * (вкладка «Карточка рубрики» в редакторе рубрики услуг).
 *
 * @var array $args {
 *   @type WP_Term $term Рубрика услуг.
 * }
 */

$args = isset($args) && is_array($args) ? $args : [];

$term = $args['term'] ?? null;
if (!$term instanceof WP_Term) {
    return;
}

$card = function_exists('theme_get_service_term_card_data') ? theme_get_service_term_card_data($term) : [];
if (empty($card)) {
    return;
}

$card_class   = trim((string) ($args['class'] ?? '')) ?: 'splide__slide';
$more_text    = trim((string) ($args['more_text'] ?? '')) ?: 'Подробнее';
$consult_text = trim((string) ($args['consult_text'] ?? '')) ?: 'Консультация';
$default_price_prefix = trim((string) ($args['price_prefix'] ?? '')) ?: 'от';
$price_prefix         = !empty($card['has_price_prefix'])
    ? trim((string) ($card['price_prefix'] ?? ''))
    : ($card['price'] !== '' ? $default_price_prefix : '');

$img_id  = (int) $card['image_id'];
$img_url = $img_id ? wp_get_attachment_image_url($img_id, 'medium_large') : '';
?>
<article class="services__card <?= esc_attr($card_class); ?>">

  <a class="services__card-image" href="<?= esc_url($card['link']); ?>" tabindex="-1" aria-hidden="true">
    <?php if ($img_url !== '') : ?>
      <img src="<?= esc_url($img_url); ?>" alt="<?= esc_attr($card['title']); ?>" loading="lazy">
    <?php endif; ?>
  </a>

  <div class="services__card-body">
    <div class="services__card-title">
      <a href="<?= esc_url($card['link']); ?>"><?= esc_html($card['title']); ?></a>
    </div>

    <?php if ($card['text'] !== '') : ?>
      <p class="services__card-text"><?= esc_html($card['text']); ?></p>
    <?php endif; ?>

    <?php if ($card['price'] !== '' || $price_prefix !== '') : ?>
      <p class="services__card-price<?= $price_prefix === '' ? ' services__card-price--no-prefix' : ''; ?>"><?php if ($price_prefix !== '') : ?><?= esc_html($price_prefix); ?><?php endif; ?><?php if ($card['price'] !== '') : ?><?= $price_prefix !== '' ? ' ' : ''; ?><span><?= esc_html($card['price']); ?></span><?php endif; ?></p>
    <?php endif; ?>

    <div class="services__card-actions">
      <a class="services__card-btn services__card-btn--more" href="<?= esc_url($card['link']); ?>"><?= esc_html($more_text); ?></a>
      <a class="services__card-btn services__card-btn--consult" href="<?= esc_url($card['consult_url']); ?>"><?= esc_html($consult_text); ?></a>
    </div>
  </div>
</article>
