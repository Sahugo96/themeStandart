<?php

defined('ABSPATH') || exit;

/**
 * Секция «Слайдер рубрик услуг» (services services--slider services--terms) —
 * 1в1 со «Слайдером услуг» (pages/sections/services-slider.php), только вместо
 * услуг — карточки рубрик service_cat. Фильтра и выбора услуг нет: в блоке
 * задаются только подзаголовок, заголовок (HTML) и текст под заголовком.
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
    'subtitle' => $admin['subtitle'] ?? '',
    'title'    => $admin['title'] ?? '',
    'text'     => $admin['text'] ?? '',
];

$overrides = get_query_var('services_terms_slider_data');
$overrides = is_array($overrides) ? $overrides : [];

$data = theme_section_merge_defaults($defaults, $overrides);

$terms = get_terms([
    'taxonomy'   => THEME_SERVICES_SLIDER_TAXONOMY,
    'hide_empty' => false,
]);
$terms = ($terms && !is_wp_error($terms)) ? $terms : [];

if (empty($terms)) {
    return;
}

theme_enqueue_services_slider_section_assets();

$section_id = 'services_terms_slider_' . wp_unique_id();
?>
<section class="services services--slider services--terms section">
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

      <div class="splide__arrows splide__arrows--ltr">
        <button class="splide__arrow splide__arrow--prev" type="button" aria-label="Предыдущий слайд">
          <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15.8332 10H4.99987M9.16654 5L4.7558 9.41074C4.43036 9.73618 4.43036 10.2638 4.7558 10.5893L9.16654 15" stroke-width="2" stroke-linecap="round" />
          </svg>
        </button>
        <button class="splide__arrow splide__arrow--next" type="button" aria-label="Следующий слайд">
          <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15.8332 10H4.99987M9.16654 5L4.7558 9.41074C4.43036 9.73618 4.43036 10.2638 4.7558 10.5893L9.16654 15" stroke-width="2" stroke-linecap="round" />
          </svg>
        </button>
      </div>

      <div class="splide__pagination"></div>
    </div>
  </div>
</section>
