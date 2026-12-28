<?php

defined('ABSPATH') || exit;

/**
 * Подгруппы блоков в inserter (как в аудите блоков).
 *
 * @return array<int, array{slug: string, title: string}>
 */
function theme_get_block_inserter_categories(): array
{
    return [
        [
            'slug'  => 'tolstenko-general',
            'title' => 'TM: Главная / общие секции',
        ],
        [
            'slug'  => 'tolstenko-blog',
            'title' => 'TM: Блог',
        ],
        [
            'slug'  => 'tolstenko-services',
            'title' => 'TM: Услуги / кейсы',
        ],
        [
            'slug'  => 'tolstenko-reviews',
            'title' => 'TM: Отзывы',
        ],
    ];
}

/**
 * slug папки блока → категория inserter.
 *
 * @return array<string, string>
 */
function theme_get_block_category_map(): array
{
    return [
        // Главная / общие секции
        'breadcrumbs'            => 'tolstenko-general',
        'main-hero'              => 'tolstenko-general',
        'result'                 => 'tolstenko-general',
        'compare'                => 'tolstenko-general',
        'why-us'                 => 'tolstenko-general',
        'goals'                  => 'tolstenko-general',
        'infra'                  => 'tolstenko-general',
        'about'                  => 'tolstenko-general',
        'consult'                => 'tolstenko-general',
        'hero-stats'             => 'tolstenko-general',
        'situations'             => 'tolstenko-general',
        'process'                => 'tolstenko-general',
        'cost'                   => 'tolstenko-general',
        'blog-more'              => 'tolstenko-general',
        'documents'           => 'tolstenko-general',
        'team'                  => 'tolstenko-general',
        'cases'                 => 'tolstenko-general',
        'programs'              => 'tolstenko-general',
        'banks'                 => 'tolstenko-general',
        'flagship'              => 'tolstenko-general',
        'europe'                => 'tolstenko-general',
        'quiz'                  => 'tolstenko-general',
        'faq'                    => 'tolstenko-general',
        'field-template'         => 'tolstenko-general',
        'hidden-block'           => 'tolstenko-general',
        'seo-section'            => 'tolstenko-general',

        // Блог
        'blog-archive'           => 'tolstenko-blog',
        'blog-section'           => 'tolstenko-blog',
        'blog-slider'            => 'tolstenko-blog',
        'blog-content'           => 'tolstenko-blog',
        'single-blog'            => 'tolstenko-blog',
        'blog-related'           => 'tolstenko-blog',
        'blog-grid'              => 'tolstenko-blog',
        'blog-tiles'             => 'tolstenko-blog',
        'blog-large-img'         => 'tolstenko-blog',
        'blog-video'             => 'tolstenko-blog',
        'blog-blockquote'        => 'tolstenko-blog',
        'blog-warning'           => 'tolstenko-blog',
        'blog-seo'               => 'tolstenko-blog',
        'blog-pros-cons'         => 'tolstenko-blog',
        'blog-definition'        => 'tolstenko-blog',

        // Услуги / кейсы
        'services-hero'          => 'tolstenko-services',
        'services-list'          => 'tolstenko-services',
        'services-calc'          => 'tolstenko-services',
        'service-section'        => 'tolstenko-services',
        'services-slider'        => 'tolstenko-services',
        'services-slider-simple' => 'tolstenko-services',
        'services-terms-slider'  => 'tolstenko-services',


        // Отзывы
        'reviews-section'        => 'tolstenko-reviews',
        'reviews-tiles'          => 'tolstenko-reviews',
        'contacts'               => 'tolstenko-general',
        'comments-cta'           => 'tolstenko-general',
        'contacts-maps'          => 'tolstenko-general',
        'contacts-details'       => 'tolstenko-general',
        'reviews-slider'         => 'tolstenko-reviews',
    ];
}

function theme_get_block_category_for_slug(string $slug): string
{
    $map = theme_get_block_category_map();

    return $map[$slug] ?? THEME_BLOCKS_CATEGORY;
}

function theme_get_block_category_for_name(string $block_name): string
{
    $prefix = THEME_BLOCKS_NAMESPACE . '/';

    if (strpos($block_name, $prefix) === 0) {
        return theme_get_block_category_for_slug(substr($block_name, strlen($prefix)));
    }

    return THEME_BLOCKS_CATEGORY;
}

/**
 * Добавляет category в конфиг редактора (section-blocks.js).
 *
 * @param array<int, array<string, mixed>> $blocks
 * @return array<int, array<string, mixed>>
 */
function theme_attach_block_categories_to_editor_config(array $blocks): array
{
    foreach ($blocks as $index => $block) {
        $blocks[$index]['category'] = theme_get_block_category_for_name((string) ($block['name'] ?? ''));
    }

    return $blocks;
}

add_filter('block_categories_all', function (array $categories): array {
    return array_merge(theme_get_block_inserter_categories(), $categories);
});

function theme_register_blocks(): void
{
    $blocks_dir = get_template_directory() . '/blocks';

    foreach (glob($blocks_dir . '/*', GLOB_ONLYDIR) ?: [] as $block_dir) {
        if (!is_readable($block_dir . '/block.json')) {
            continue;
        }

        $slug = basename($block_dir);

        register_block_type($block_dir, [
            'category' => theme_get_block_category_for_slug($slug),
        ]);
    }
}
add_action('init', 'theme_register_blocks');

/**
 * В редакторе оставляем только кастомные блоки темы (my-theme/*).
 */
function theme_allowed_block_types($allowed_block_types, $editor_context)
{
    $allowed = [];

    foreach (WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block) {
        if (strpos($name, THEME_BLOCKS_NAMESPACE . '/') === 0) {
            $allowed[] = $name;
        }
    }

    // Нужны для InnerBlocks в «Скрытый блок» (SEO-редактор).
    $allowed = array_merge($allowed, [
        'core/paragraph',
        'core/heading',
        'core/list',
        'core/list-item',
        'core/quote',
        'core/html',
        // Паттерны: без core/block в меню «⋮» нет пункта «Создать паттерн»
        // и сохранённые паттерны нельзя вставить; core/pattern — вставка из библиотеки паттернов.
        'core/block',
        'core/pattern',
    ]);

    // В статье редактируется только тело: текст и блоки «Статья: …».
    $post = isset($editor_context->post) ? $editor_context->post : null;

    // Так же — на странице документа (шаблон «Страница документа», inc/document-page.php).
    // И в кейсе (CPT case): тело заполняется теми же блоками, что и у статьи.
    if ($post instanceof WP_Post && (in_array($post->post_type, array('blog', 'case'), true) || (function_exists('theme_is_document_page') && theme_is_document_page($post)))) {
        return tolstenko_get_blog_content_inner_blocks();
    }

    // Блоки тела статьи на других страницах не нужны (кроме case — у него те же блоки, что у blog).
    if (!($post instanceof WP_Post && $post->post_type === 'case')) {
        $allowed = array_diff($allowed, tolstenko_get_blog_content_block_names());
    }

    // На текстовой странице (page-text.php) разрешаем дополнительные текстовые блоки
    // (изображения, таблицы, разделители) для оформления контента как в описании хаба.
    if ($post instanceof WP_Post && function_exists('theme_is_text_page') && theme_is_text_page($post)) {
        $allowed = array_merge($allowed, [
            'core/image',
            'core/table',
            'core/separator',
        ]);
    }

    // Блоки страницы контактов — только на странице с шаблоном «Contacts page».
    // При смене шаблона в редакторе список обновляет assets/js/editor-contacts-blocks.js.
    $is_contacts_page = $post instanceof WP_Post && function_exists('theme_is_contacts_page') && theme_is_contacts_page($post);
    if (!$is_contacts_page && function_exists('theme_contacts_block_names')) {
        $allowed = array_diff($allowed, theme_contacts_block_names());
    }

    // Блоки, привязанные к шаблонам страниц-архивов (живое обновление —
    // assets/js/editor-template-blocks.js).
    $is_service_archive = $post instanceof WP_Post && $post->post_type === 'page' && get_page_template_slug($post) === 'archive-service.php';
    $is_blog_archive    = $post instanceof WP_Post && $post->post_type === 'page' && get_page_template_slug($post) === 'archive-blog.php';

    // «Слайдер рубрик услуг» не нужен на архиве услуг: карточки рубрик
    // редактируются на страницах самих рубрик.
    if ($is_service_archive) {
        $allowed = array_diff($allowed, ['my-theme/services-terms-slider']);
    }

    // «Плитка услуг» и «Плитка статей» — только на своих архивах.
    if (!$is_service_archive) {
        $allowed = array_diff($allowed, ['my-theme/service-section']);
    }
    if (!$is_blog_archive) {
        $allowed = array_diff($allowed, ['my-theme/blog-tiles']);
    }

    return array_values(array_unique($allowed));
}
add_filter('allowed_block_types_all', 'theme_allowed_block_types', 10, 2);

/**
 * Глубина вложенности внутри блоков темы (my-theme/* с InnerBlocks).
 * Внутренние блоки рендерятся раньше родителя, поэтому счётчик поднимаем
 * в render_block_data родителя и опускаем в его render_block.
 */
function theme_nested_blocks_depth(int $delta = 0): int
{
    static $depth = 0;

    $depth = max(0, $depth + $delta);

    return $depth;
}

add_filter('render_block_data', function (array $parsed_block): array {
    $name = $parsed_block['blockName'] ?? '';

    if (is_string($name) && strpos($name, THEME_BLOCKS_NAMESPACE . '/') === 0 && !empty($parsed_block['innerBlocks'])) {
        theme_nested_blocks_depth(1);
        $parsed_block['themeHasInner'] = true;
    }

    return $parsed_block;
});

add_filter('render_block', function (string $block_content, array $block): string {
    if (!empty($block['themeHasInner'])) {
        theme_nested_blocks_depth(-1);
    }

    return $block_content;
}, 5, 2);

/**
 * Обычный текст редактора (не my-theme/*) на статьях и акциях
 * оборачиваем в .container, чтобы не ломать сетку между секциями.
 */
function theme_wrap_non_theme_blocks_in_container(string $block_content, array $block): string
{
    if (is_admin() || trim($block_content) === '' || theme_nested_blocks_depth() > 0) {
        return $block_content;
    }

    if (!is_singular(['blog'])) {
        return $block_content;
    }

    $name = $block['blockName'] ?? null;

    if (is_string($name) && strpos($name, THEME_BLOCKS_NAMESPACE . '/') === 0) {
        return $block_content;
    }

    $has_media = (bool) preg_match('/<(?:img|iframe|video|figure|svg)\b/i', $block_content);

    if (!$has_media && trim(wp_strip_all_tags($block_content)) === '') {
        return $block_content;
    }

    return '<div class="container"><div class="redactor">' . $block_content . '</div></div>';
}
add_filter('render_block', 'theme_wrap_non_theme_blocks_in_container', 10, 2);

