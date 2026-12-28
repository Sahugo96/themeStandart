<?php

defined('ABSPATH') || exit;

/**
 * Секция «Похожие кейсы» (case-section) для single-case.
 *
 * Разметка как blog-section: первая карточка крупно, остальные — в .splide__track (слайдер).
 * Карточки — pages/sections/partials/case-search-card.php.
 *
 * Дефолты — из админки: tolstenko_get_block_defaults('case_section_filters')
 * (таб «Дефолты блоков → Слайдера записей → Кейсы»).
 * Атрибуты / данные «Похожих кейсов» на кейсе имеют приоритет.
 */

$admin = function_exists('tolstenko_get_block_defaults') ? tolstenko_get_block_defaults('case_section_filters') : [];

$defaults = [
    'badge'          => $admin['badge'] ?? '',
    'title'          => $admin['title'] ?? '',
    'text'           => $admin['text'] ?? '',
    'ids'            => is_array($admin['ids'] ?? null) ? $admin['ids'] : [],
    'posts_per_page' => (int) ($admin['posts_per_page'] ?? 4),
    'btn_text'       => $admin['btn_text'] ?? '',
    'show_filter'    => !empty($admin['show_filter']),
];

$overrides = get_query_var('case_section_data');
$overrides = is_array($overrides) ? $overrides : [];

$data = theme_section_merge_defaults($defaults, $overrides);

$badge          = trim((string) $data['badge']);
$title          = trim((string) $data['title']);
$text           = trim((string) $data['text']);
$post_ids       = array_slice(tolstenko_sanitize_ids($data['ids']), 0, 4);
$posts_per_page = max(1, min(4, (int) $data['posts_per_page']));
$btn_text       = trim((string) $data['btn_text']);

$section_id = 'case_' . wp_unique_id();
$taxonomy   = 'case_cat';
$post_type  = 'case';

$categories_with_posts = !empty($data['show_filter']) && !$post_ids ? theme_get_case_section_terms() : [];

$items_html = theme_render_case_section_items([
    'posts_per_page' => $posts_per_page,
    'post_ids'       => $post_ids,
    'btn_text'       => $btn_text,
]);

if ($title === '' && $text === '' && $items_html === '') {
    return;
}
?>
<section
    class="case-section section"
    data-tolstenko-filter
    data-section-id="<?= esc_attr($section_id); ?>"
    data-taxonomy="<?= esc_attr($taxonomy); ?>"
    data-post-type="<?= esc_attr($post_type); ?>"
    data-posts-per-page="<?= esc_attr((string) $posts_per_page); ?>"
    data-card="case_slider"
    data-post-ids="<?= esc_attr(implode(',', $post_ids)); ?>"
    data-btn-text="<?= esc_attr($btn_text); ?>"
    data-lang="<?= esc_attr(theme_current_lang()); ?>"
>
	<div class="container">
		<div class="case-section__top section-top">
			<?php if ($badge !== '') : ?>
				<span class="case-section__badge section-subtitle"><?= wp_kses_post($badge); ?></span>
			<?php endif; ?>
			<?php if ($title !== '') : ?>
				<h2 class="case-section__title section-title h2"><?= tolstenko_kses_html($title); ?></h2>
			<?php endif; ?>
			<?php if ($text !== '') : ?>
				<p class="case-section__text paragraph-15-15"><?= tolstenko_kses_html($text); ?></p>
			<?php endif; ?>
		</div>

		<?php if (!empty($categories_with_posts)) : ?>
			<div class="case-section__filter filter filter--slider load-on-vissible--js" data-module="./modules/blogSectionFilter.js">
				<div class="filter__form swiper">
					<div class="swiper-wrapper">
							<label class="filter__radio swiper-slide">
								<input
									type="radio"
									name="<?= esc_attr($section_id); ?>_category"
									value=""
									data-section-id="<?= esc_attr($section_id); ?>"
									class="tolstenko-filter-radio"
									checked
								>
								<span class="filter__label">Все кейсы</span>
							</label>
						<?php foreach ($categories_with_posts as $cat) : ?>
								<label class="filter__radio swiper-slide">
									<input
										type="radio"
										name="<?= esc_attr($section_id); ?>_category"
										value="<?= esc_attr($cat->slug); ?>"
										data-section-id="<?= esc_attr($section_id); ?>"
										class="tolstenko-filter-radio"
									>
									<span class="filter__label"><?= esc_html($cat->name); ?></span>
								</label>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if ($items_html !== '') : ?>
			<div
				class="fade-in-container case-section__splide splide load-on-vissible--js"
				id="<?= esc_attr($section_id); ?>-container"
				aria-label="Кейсы"
				data-module="./libs/splide.min.js,./modules/caseSectionSplideInit.js"
				data-css="<?= THEME_PATH; ?>/assets/css/libs/splide-core.min.css"
			>
				<?= $items_html; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
