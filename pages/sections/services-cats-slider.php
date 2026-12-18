<?php

defined('ABSPATH') || exit;

/**
 * Секция «Слайдер рубрик услуг» (services services--slider services--terms) —
 * 1в1 со «Слайдером услуг» (pages/sections/services-slider.php): на табе
 * «Все решения» выводятся карточки рубрик service_cat, при выборе рубрики в
 * фильтре — AJAX-подгрузка услуг этой рубрики (inc/ajax/services-slider.php,
 * assets/js/modules/servicesSliderFilter.js).
 *
 * Дефолты — из админки: tolstenko_get_block_defaults('services_terms_slider')
 * (таб «Дефолты блоков → Слайдера записей → Слайдер рубрик услуг»).
 * Атрибуты блока my-theme/services-terms-slider имеют приоритет.
 *
 * Данные карточки рубрики — на странице редактирования рубрики (вкладка
 * «Карточка рубрики»): изображение, текст, стоимость, ссылка «Консультация».
 */

$admin = function_exists('tolstenko_get_block_defaults') ? tolstenko_get_block_defaults('services_terms_slider') : [];

$defaults = [
    'subtitle'       => $admin['subtitle'] ?? '',
    'title'          => $admin['title'] ?? '',
    'text'           => $admin['text'] ?? '',
    'posts_per_page' => (int) ($admin['posts_per_page'] ?? 6),
];

$overrides = get_query_var('services_terms_slider_data');
$overrides = is_array($overrides) ? $overrides : [];

$data = theme_section_merge_defaults($defaults, $overrides);

$posts_per_page = (int) $data['posts_per_page'];
$posts_per_page = $posts_per_page > 0 ? $posts_per_page : THEME_SERVICES_SLIDER_MAX_POSTS;

$terms = get_terms([
    'taxonomy'   => THEME_SERVICES_SLIDER_TAXONOMY,
    'hide_empty' => false,
]);
$terms = ($terms && !is_wp_error($terms)) ? $terms : [];

if (empty($terms)) {
    return;
}

// Табы фильтра — рубрики service_cat, в которых есть опубликованные услуги (как в «Слайдере услуг»).
$categories = get_terms([
    'taxonomy'   => THEME_SERVICES_SLIDER_TAXONOMY,
    'hide_empty' => true,
]);
$categories = ($categories && !is_wp_error($categories)) ? $categories : [];

theme_enqueue_services_slider_section_assets();

$section_id = 'services_terms_slider_' . wp_unique_id();
?>
<section class="services services--slider services--terms section"
  data-mode="terms"
  data-posts-per-page="<?= esc_attr($posts_per_page); ?>">
  <div class="container">
    <div class="services__top section-top">
      <?php if (trim((string) $data['subtitle']) !== '') : ?>
        <span class="services__badge section-subtitle"><?= wp_kses_post($data['subtitle']); ?></span>
      <?php endif; ?>

      <?php if (trim((string) $data['title']) !== '') : ?>
        <h2 class="services__title section-title"><?= wp_kses_post($data['title']); ?></h2>
      <?php endif; ?>

      <?php if (trim((string) $data['text']) !== '') : ?>
        <div class="services__text section-text"><?= theme_section_text_html(wp_kses_post($data['text'])); ?></div>
      <?php endif; ?>
    </div>

    <?php if (!empty($categories)) : ?>
      <div class="services__filter filter filter--tabs filter--dark">
        <div class="filter__form">
          <button class="filter__link active" type="button" data-filter="">
            <span class="filter__label">Все решения</span>
          </button>

          <?php foreach ($categories as $cat) : ?>
            <button class="filter__link" type="button" data-filter="<?= esc_attr($cat->slug); ?>">
              <span class="filter__label"><?= esc_html($cat->name); ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="services__slider splide load-on-vissible--js"
      aria-label="<?= esc_attr(wp_strip_all_tags((string) $data['title'])); ?>"
      data-module="./libs/splide.min.js,./modules/servicesSliderInit.js"
      data-css="<?= THEME_PATH; ?>/assets/css/libs/splide-core.min.css"
      id="<?= esc_attr($section_id); ?>-container">
      <div class="splide__track">
        <div class="services__list splide__list">
          <?php foreach ($terms as $term) : ?>
            <?php get_template_part('pages/sections/partials/services-term-card', null, ['term' => $term]); ?>
          <?php endforeach; ?>
        </div>
      </div>

      <?php theme_render_services_slider_arrows(); ?>

      <div class="splide__pagination"></div>
    </div>
  </div>
</section>
