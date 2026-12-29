<?php

defined('ABSPATH') || exit;

/**
 * Страница услуги заполняется как главная: секции-блоки с дефолтами из
 * «Дефолтов блоков», порядок и состав меняются в редакторе.
 */
function theme_get_service_single_block_template(): array
{
    return [
        ['my-theme/breadcrumbs'],
        ['my-theme/main-hero'],
        ['my-theme/hero-stats'],
        ['my-theme/situations'],
        ['my-theme/goals'],
        ['my-theme/flagship'],
        ['my-theme/programs'],
        ['my-theme/compare'],
        ['my-theme/result'],
        ['my-theme/why-us'],
        ['my-theme/cases'],
        ['my-theme/quiz'],
        ['my-theme/documents'],
        ['my-theme/team'],
        ['my-theme/reviews-section'],
        ['my-theme/seo-section'],
        ['my-theme/faq'],
        ['my-theme/consult'],
    ];
}

/**
 * Редактор статьи заполняет только тело статьи (.single-blog__content-blocks):
 * текст и блоки «Статья: …». Шапка, сайдбар, FAQ, слайдеры и комментарии
 * собирает single-blog.php по мета-полям статьи.
 */
function theme_get_blog_single_block_template(): array
{
    return [
        ['core/paragraph'],
    ];
}

/**
 * Редактор кейса заполняет только тело кейса (.single-blog__content-blocks):
 * текст и блоки «Статья: …». Шапка, сайдбар, FAQ, слайдеры и комментарии
 * собирает single-case.php по мета-полям кейса (те же, что у статьи).
 */
function theme_get_case_single_block_template(): array
{
    return [
        ['core/paragraph'],
    ];
}

function theme_get_reviews_page_block_template(): array
{
    return [
        ['my-theme/breadcrumbs'],
        ['my-theme/main-hero'],
        ['my-theme/reviews-tiles'],
        ['my-theme/quiz'],
        ['my-theme/consult'],
    ];
}

function theme_is_reviews_page(WP_Post $post): bool
{
    return $post->post_type === 'page' && get_page_template_slug($post) === 'page-reviews.php';
}


/**
 * Текстовая страница (шаблон «Text page», page-text.php).
 */
function theme_get_text_page_block_template(): array
{
    return [
        ['my-theme/breadcrumbs'],
        ['my-theme/main-hero'],
        ['core/paragraph'],
        ['my-theme/consult'],
    ];
}

function theme_is_text_page(WP_Post $post): bool
{
    return $post->post_type === 'page' && get_page_template_slug($post) === 'page-text.php';
}

/**
 * Выводит блок текста шаблона page-text.php в том же контейнере,
 * что и «Описание» в хабах архива услуг (service-hub-description.php).
 */
function theme_render_text_page_section(string $html): void
{
    if (function_exists('wptexturize')) {
        $html = (string) wptexturize($html);
    }

    if (function_exists('do_shortcode')) {
        $html = (string) do_shortcode($html);
    }

    if (function_exists('wp_filter_content_tags')) {
        $html = (string) wp_filter_content_tags($html);
    }

    $html = trim($html);
    if ($html === '') {
        return;
    }

    $has_text  = trim(wp_strip_all_tags($html, true)) !== '';
    $has_media = (bool) preg_match('/<(?:img|iframe|video|figure|svg)\b/i', $html);

    if (!$has_text && !$has_media) {
        return;
    }

    get_template_part(
        'pages/sections/service-hub-description',
        null,
        [
            'description_html' => $html,
            'extra_class'      => 'single-blog--text-page',
        ]
    );
}

/**
 * Рендерит содержимое текстовой страницы (page-text.php):
 * полноширинные секции-блоки темы (my-theme/*) выводит напрямую,
 * а идущие подряд текстовые блоки или обычный HTML оборачивает
 * в общую карточку описания хаба (pages/sections/service-hub-description.php).
 */
function theme_render_text_page_content(?WP_Post $post = null): void
{
    $post = $post instanceof WP_Post ? $post : get_post();
    if (!$post instanceof WP_Post) {
        return;
    }

    $raw = (string) $post->post_content;
    if (trim($raw) === '') {
        return;
    }

    $has_blocks = function_exists('has_blocks') && function_exists('parse_blocks') && has_blocks($raw);

    if (!$has_blocks) {
        $html = $raw;
        if (function_exists('wpautop')) {
            $html = (string) wpautop($html);
        }
        if (function_exists('shortcode_unautop')) {
            $html = (string) shortcode_unautop($html);
        }
        theme_render_text_page_section($html);
        return;
    }

    $blocks      = parse_blocks($raw);
    $body_blocks = function_exists('tolstenko_get_blog_content_block_names')
        ? tolstenko_get_blog_content_block_names()
        : [];
    $prefix      = defined('THEME_BLOCKS_NAMESPACE') ? THEME_BLOCKS_NAMESPACE . '/' : 'my-theme/';
    $text_buffer = '';

    $flush_text = static function () use (&$text_buffer): void {
        if ($text_buffer !== '') {
            theme_render_text_page_section($text_buffer);
            $text_buffer = '';
        }
    };

    foreach ($blocks as $block) {
        $name = isset($block['blockName']) && is_string($block['blockName']) ? $block['blockName'] : '';

        // Пустой промежуток между блоками.
        if ($name === '') {
            if (trim((string) ($block['innerHTML'] ?? '')) === '') {
                continue;
            }
            $chunk = function_exists('render_block') ? (string) render_block($block) : (string) ($block['innerHTML'] ?? '');
            if (function_exists('wpautop')) {
                $chunk = (string) wpautop($chunk);
            }
            if (function_exists('shortcode_unautop')) {
                $chunk = (string) shortcode_unautop($chunk);
            }
            $text_buffer .= $chunk;
            continue;
        }

        // Полноширинный секционный блок темы (кроме блоков тела статьи my-theme/blog-*).
        if (strpos($name, $prefix) === 0 && !in_array($name, $body_blocks, true)) {
            $flush_text();
            $chunk = function_exists('render_block') ? (string) render_block($block) : '';
            if (function_exists('do_shortcode')) {
                $chunk = (string) do_shortcode($chunk);
            }
            echo $chunk;
            continue;
        }

        $chunk = function_exists('render_block') ? (string) render_block($block) : '';

        // Синхронизируемый паттерн может содержать как полноширинные секции, так и обычный текст.
        if ($name === 'core/block' && preg_match('/^\s*<(?:section|nav)\b/i', $chunk)) {
            $flush_text();
            if (function_exists('do_shortcode')) {
                $chunk = (string) do_shortcode($chunk);
            }
            echo $chunk;
            continue;
        }

        $text_buffer .= $chunk;
    }

    $flush_text();
}

/**
 * Страница контактов (шаблон «Contacts page», page-contacts.php).
 */
function theme_get_contacts_page_block_template(): array
{
    return [
        ['my-theme/breadcrumbs'],
        ['my-theme/contacts'],
        ['my-theme/contacts-maps'],
        ['my-theme/contacts-details'],
    ];
}

function theme_is_contacts_page(WP_Post $post): bool
{
    return $post->post_type === 'page' && get_page_template_slug($post) === 'page-contacts.php';
}

function theme_get_service_archive_block_template(): array
{
    return [
        ['my-theme/service-section'],
        ['my-theme/documents'],
        ['my-theme/reviews-section'],
        ['my-theme/blog-section'],
        ['my-theme/faq'],
    ];
}

function theme_is_service_archive_page(WP_Post $post): bool
{
    return $post->post_type === 'page' && get_page_template_slug($post) === 'archive-service.php';
}

function theme_get_blog_archive_block_template(): array
{
    return [
        ['my-theme/breadcrumbs'],
        ['my-theme/main-hero'],
        ['my-theme/blog-tiles'],
    ];
}

function theme_is_blog_archive_page(WP_Post $post): bool
{
    return $post->post_type === 'page' && get_page_template_slug($post) === 'archive-blog.php';
}

function theme_get_front_page_block_template(): array
{
    return [
        ['my-theme/result'],
        ['my-theme/compare'],
        ['my-theme/why-us'],
        ['my-theme/infra'],
        ['my-theme/about'],
        ['my-theme/consult'],
        ['my-theme/hero-stats'],
        ['my-theme/situations'],
        ['my-theme/process'],
        ['my-theme/cost'],
        ['my-theme/blog-more'],
        ['my-theme/documents'],
        ['my-theme/team'],
        ['my-theme/cases'],
        ['my-theme/programs'],
        ['my-theme/banks'],
        ['my-theme/flagship'],
        ['my-theme/quiz'],
        ['my-theme/blog-section'],
        ['my-theme/service-section'],
        ['my-theme/faq'],
        ['my-theme/reviews-section'],
    ];
}

function theme_is_front_page(WP_Post $post): bool
{
    if ($post->post_type !== 'page') {
        return false;
    }

    $front_page_id = (int) get_option('page_on_front');

    if ($front_page_id && $post->ID === $front_page_id) {
        return true;
    }

    return get_page_template_slug($post) === 'front-page.php';
}

function theme_filter_service_post_type_args(array $args, string $post_type): array
{
    if ($post_type !== 'service') {
        return $args;
    }

    $args['template'] = theme_get_service_single_block_template();
    $args['template_lock'] = false;

    return $args;
}
add_filter('register_post_type_args', 'theme_filter_service_post_type_args', 10, 2);

function theme_filter_blog_post_type_args(array $args, string $post_type): array
{
    if ($post_type !== 'blog') {
        return $args;
    }

    $args['template'] = theme_get_blog_single_block_template();
    $args['template_lock'] = false;

    return $args;
}
add_filter('register_post_type_args', 'theme_filter_blog_post_type_args', 10, 2);

function theme_filter_case_post_type_args(array $args, string $post_type): array
{
    if ($post_type !== 'case') {
        return $args;
    }

    $args['template'] = theme_get_case_single_block_template();
    $args['template_lock'] = false;

    return $args;
}
add_filter('register_post_type_args', 'theme_filter_case_post_type_args', 10, 2);

function theme_filter_page_block_editor_settings(array $settings, $context): array
{
    $post = $context->post ?? null;

    if (!$post instanceof WP_Post || $post->post_type !== 'page' || trim($post->post_content) !== '') {
        return $settings;
    }

    if (theme_is_service_archive_page($post)) {
        $settings['template'] = theme_get_service_archive_block_template();
        $settings['templateLock'] = false;
    } elseif (theme_is_blog_archive_page($post)) {
        $settings['template'] = theme_get_blog_archive_block_template();
        $settings['templateLock'] = false;
    } elseif (theme_is_front_page($post)) {
        $settings['template'] = theme_get_front_page_block_template();
        $settings['templateLock'] = false;
    } elseif (theme_is_reviews_page($post)) {
        $settings['template'] = theme_get_reviews_page_block_template();
        $settings['templateLock'] = false;
    } elseif (theme_is_text_page($post)) {
        $settings['template'] = theme_get_text_page_block_template();
        $settings['templateLock'] = false;
    } elseif (theme_is_contacts_page($post)) {
        $settings['template'] = theme_get_contacts_page_block_template();
        $settings['templateLock'] = false;
    }

    return $settings;
}
add_filter('block_editor_settings_all', 'theme_filter_page_block_editor_settings', 10, 2);



