<?php

/**
 * Описание рубрики услуг (хабовая страница service_cat) в контейнере контента статьи.
 * Выводится над секцией «FAQ» из стандартного поля «Описание» терма service_cat,
 * а также переиспользуется для текстового содержимого шаблона page-text.php.
 *
 * @var array $args {
 *   @type string  $description_html Отформатированный HTML описания.
 *   @type WP_Term $term             Текущий терм рубрики услуг.
 *   @type string  $extra_class      Дополнительный CSS-класс для секции.
 * }
 */

defined('ABSPATH') || exit;

$description_html = isset($args['description_html']) ? (string) $args['description_html'] : '';
$extra_class      = isset($args['extra_class']) ? trim((string) $args['extra_class']) : '';

if ($description_html === '' && function_exists('theme_sc_get_hub_description_html')) {
    $term             = isset($args['term']) && $args['term'] instanceof WP_Term ? $args['term'] : null;
    $description_html = theme_sc_get_hub_description_html($term);
}

$has_text  = trim(wp_strip_all_tags($description_html, true)) !== '';
$has_media = (bool) preg_match('/<(?:img|iframe|video|figure|svg)\b/i', $description_html);

if (!$has_text && !$has_media) {
    return;
}

$section_classes = implode(' ', array_filter(['single-blog', 'single-blog--hub-description', $extra_class, 'section']));
?>

<section class="<?= esc_attr($section_classes); ?>">
  <div class="container">
    <div class="single-blog__content-blocks">
      <div class="single-blog__content-contents redactor">
        <?= $description_html; ?>
      </div>
    </div>
  </div>
</section>
