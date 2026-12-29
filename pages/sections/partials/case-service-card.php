<?php

defined('ABSPATH') || exit;

/**
 * Карточка кейса для секции «Похожие кейсы» (pages/sections/case-section.php).
 * Разметка 1в1 с services-card.php: изображение + заголовок + описание + цена + действия.
 */

$args = isset($args) && is_array($args) ? $args : [];

$card_class   = trim((string) ($args['class'] ?? '')) ?: 'splide__slide';
$more_text    = trim((string) ($args['more_text'] ?? '')) ?: 'Подробнее';
$consult_text = trim((string) ($args['consult_text'] ?? '')) ?: 'Консультация';
$default_price_prefix = trim((string) ($args['price_prefix'] ?? '')) ?: 'от';

$case_id   = get_the_ID();
$card      = theme_get_case_card_data($case_id);
$price_prefix = !empty($card['has_price_prefix'])
    ? trim((string) ($card['price_prefix'] ?? ''))
    : ($card['price'] !== '' ? $default_price_prefix : '');
$taxonomy          = trim((string) ($args['taxonomy'] ?? '')) ?: 'case_cat';
$selected_category = trim((string) ($args['selected_category'] ?? ''));
$term              = null;
if ($selected_category !== '') {
    $terms = get_the_terms($case_id, $taxonomy);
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
    $term = theme_get_primary_term($case_id, $taxonomy);
}
$tag        = $term instanceof WP_Term ? (string) $term->name : '';
$link       = (string) get_permalink($case_id);

// Проверяем наличие контента без рендера the_content() (без рекурсии и порчи глобального $post).
$has_content = function_exists('theme_case_post_has_content')
    ? theme_case_post_has_content($case_id)
    : (trim((string) get_post_field('post_content', $case_id)) !== '');
?>
<article class="case__card <?= esc_attr($card_class); ?>">

  <?php if ($has_content) : ?>
    <a class="case__card-image" href="<?= esc_url($link); ?>" tabindex="-1" aria-hidden="true">
  <?php else : ?>
    <div class="case__card-image">
  <?php endif; ?>

    <?php if (has_post_thumbnail($case_id)) : ?>
      <?= get_the_post_thumbnail($case_id, 'medium_large', ['loading' => 'lazy']); ?>
    <?php endif; ?>

    <?php if ($tag !== '') : ?>
      <span class="case__card-tag"><?= esc_html($tag); ?></span>
    <?php endif; ?>

  <?php if ($has_content) : ?>
    </a>
  <?php else : ?>
    </div>
  <?php endif; ?>

  <div class="case__card-body">
    <div class="case__card-title">
      <?php if ($has_content) : ?>
        <a href="<?= esc_url($link); ?>"><?= esc_html($card['title']); ?></a>
      <?php else : ?>
        <?= esc_html($card['title']); ?>
      <?php endif; ?>
    </div>

    <?php if ($card['text'] !== '') : ?>
      <p class="case__card-text"><?= esc_html($card['text']); ?></p>
    <?php endif; ?>

    <?php if ($card['price'] !== '' || $price_prefix !== '') : ?>
      <p class="case__card-price<?= $price_prefix === '' ? ' case__card-price--no-prefix' : ''; ?>"><?php if ($price_prefix !== '') : ?><?= esc_html($price_prefix); ?><?php endif; ?><?php if ($card['price'] !== '') : ?><?= $price_prefix !== '' ? ' ' : ''; ?><span><?= esc_html($card['price']); ?></span><?php endif; ?></p>
    <?php endif; ?>

    <div class="case__card-actions">
      <?php if ($has_content) : ?>
        <a class="case__card-btn case__card-btn--more" href="<?= esc_url($link); ?>"><?= esc_html($more_text); ?></a>
      <?php endif; ?>
      <a class="case__card-btn case__card-btn--consult" href="<?= esc_url($card['consult_url']); ?>"><?= esc_html($consult_text); ?></a>
    </div>
  </div>
</article>
