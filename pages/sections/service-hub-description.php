<?php

/**
 * Описание рубрики услуг (хабовая страница service_cat) в контейнере контента статьи.
 * Выводится над секцией «FAQ» из стандартного поля «Описание» терма service_cat,
 * а также переиспользуется для текстового содержимого шаблона page-text.php.
 *
 * На хабах свёрнуто по высоте с затемнением снизу и кнопкой «Читать полностью» / «Свернуть»
 * (логика как у pages/sections/seo-section.php). На шаблоне page-text.php текст выводится
 * сразу раскрытым без обрезки и кнопки.
 *
 * @var array $args {
 *   @type string  $description_html Отформатированный HTML описания.
 *   @type WP_Term $term             Текущий терм рубрики услуг.
 *   @type string  $extra_class      Дополнительный CSS-класс для секции.
 *   @type bool    $collapsible      Сворачивать по высоте с кнопкой «Читать полностью».
 *   @type string  $more_text        Текст кнопки раскрытия.
 *   @type string  $less_text        Текст кнопки сворачивания.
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

$queried_post = function_exists('get_queried_object') ? get_queried_object() : null;
$is_text_page = $extra_class === 'single-blog--text-page'
    || ($queried_post instanceof WP_Post && function_exists('theme_is_text_page') && theme_is_text_page($queried_post));
$collapsible  = array_key_exists('collapsible', $args) ? (bool) $args['collapsible'] : !$is_text_page;

$more_text = isset($args['more_text']) && trim((string) $args['more_text']) !== ''
    ? trim((string) $args['more_text'])
    : __('Читать полностью', 'tolstenko-theme');
$less_text = isset($args['less_text']) && trim((string) $args['less_text']) !== ''
    ? trim((string) $args['less_text'])
    : __('Свернуть', 'tolstenko-theme');

$body_id = $collapsible ? 'hub-desc-body-' . (function_exists('wp_unique_id') ? wp_unique_id() : uniqid()) : '';

$section_classes = implode(' ', array_filter(['single-blog', 'single-blog--hub-description', $extra_class, 'section']));
?>

<section class="<?= esc_attr($section_classes); ?>">
  <div class="container">
    <div class="single-blog__content-blocks">
      <?php if ($collapsible) : ?>
        <div class="single-blog__hub-wrap load-on-vissible--js"
          data-module="./modules/hubDescription.js"
          data-hub-desc-wrap>
          <div class="single-blog__content-contents redactor" id="<?= esc_attr($body_id); ?>" data-hub-desc-body>
            <?= $description_html; ?>
          </div>
          <button type="button" class="seo-section__more single-blog__hub-more" data-hub-desc-more aria-expanded="false" aria-controls="<?= esc_attr($body_id); ?>">
            <span class="seo-section__more-text"><?= esc_html($more_text); ?></span>
            <span class="seo-section__more-text-hidden" hidden><?= esc_html($less_text); ?></span>
            <svg viewBox="0 0 15 15" fill="none" aria-hidden="true"><path d="M11.25 6.25L7.94194 9.55806C7.69786 9.80214 7.30214 9.80214 7.05806 9.55806L3.75 6.25" stroke-linecap="round"/></svg>
          </button>
        </div>
      <?php else : ?>
        <div class="single-blog__content-contents redactor">
          <?= $description_html; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
