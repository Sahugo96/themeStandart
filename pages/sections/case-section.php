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



$section_query = new WP_Query(theme_get_cases_query_args([
	// 'category'       => $active_category,
	'taxonomy'       => $taxonomy,
	'post_type'      => $post_type,
	'posts_per_page' => $posts_per_page,
	'post_ids'       => $post_ids,
	'btn_text'       => $btn_text,
]));
// $items_html = theme_render_case_section_items([
// 	'posts_per_page' => $posts_per_page,
// 	'post_ids'       => $post_ids,
// 	'btn_text'       => $btn_text,
// ]);

if ($title === '' && $text === '') {
	return;
}
if (!$section_query->have_posts() && trim((string) $data['title']) === '') {
	return;
}
?>


<section
	class="cases section load-on-vissible--js"
	data-tolstenko-filter
	data-section-id="<?= esc_attr($section_id); ?>"
	data-taxonomy="<?= esc_attr($taxonomy); ?>"
	data-post-type="<?= esc_attr($post_type); ?>"
	data-posts-per-page="<?= esc_attr((string) $posts_per_page); ?>"
	data-card="case_slider"
	data-post-ids="<?= esc_attr(implode(',', $post_ids)); ?>"
	data-btn-text="<?= esc_attr($btn_text); ?>"
	data-lang="<?= esc_attr(theme_current_lang()); ?>">
	<div class="cases__inner br-30">
		<div class="cases__top section-top">
			<?php if ($badge !== '') : ?>
				<span class="cases__badge section-subtitle">
					<?= wp_kses_post($badge); ?>
				</span>
			<?php endif; ?>

			<?php if ($title !== '') : ?>
				<h2 class="cases__title section-title">
					<?= tolstenko_kses_html($title); ?>
				</h2>
			<?php endif; ?>

			<?php if ($text !== '') : ?>
				<p class="cases__text paragraph-15-15">
					<?= tolstenko_kses_html($text); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if (!empty($categories_with_posts)) : ?>
			<div class="cases__filter filter filter--tabs load-on-vissible--js"
                 data-module="./modules/blogSectionFilter.js">
                <div class="filter__form">
                    <button
                        class="filter__link active"
                        type="button"
                        data-filter=""
                        data-section-id="<?= esc_attr($section_id); ?>"
                    >
                        <span class="filter__label">Все кейсы</span>
                    </button>

                    <?php foreach ($categories_with_posts as $cat) : ?>
                        <button
                            class="filter__link"
                            type="button"
                            data-filter="<?= esc_attr($cat->slug); ?>"
                            data-section-id="<?= esc_attr($section_id); ?>"
                        >
                            <span class="filter__label">
                                <?= esc_html($cat->name); ?>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
		<?php endif; ?>

		<div
			class="fade-in-container cases__splide splide load-on-vissible--js"
			id="<?= esc_attr($section_id); ?>-container"
			aria-label="<?= esc_attr(wp_strip_all_tags($title)); ?>"
			data-module="./libs/splide.min.js,./modules/casesSplideInit.js"
			data-css="<?= THEME_PATH; ?>/assets/css/libs/splide-core.min.css">
			<div class="splide__track">
				<div class="cases__splide-list splide__list">
					<?php while ($section_query->have_posts()) : $section_query->the_post(); ?>
						<?php get_template_part('pages/sections/partials/case-card'); ?>
					<?php endwhile; ?>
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

			<div class="splide__bottom">
				<div class="splide__pagination"></div>
			</div>
		</div>
	</div>
</section>