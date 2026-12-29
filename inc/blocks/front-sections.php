<?php

defined('ABSPATH') || exit;

function theme_render_breadcrumb(): void
{
    static $rendered = false;

    if ($rendered) {
        return;
    }

    $rendered = true;
    get_template_part('modules/breadcrumb/breadcrumb');
}

/**
 * Возвращает архив типа записи (post_type, url, text) для страницы таксономии:
 * берёт query_var('post_type'), а если он пустой (как на service_cat и blog_cat),
 * определяет тип записи из определения таксономии (object_type).
 *
 * @param mixed $term Объект терма (обычно get_queried_object()).
 * @return array{post_type: string, url: string, text: string}
 */
function theme_breadcrumb_tax_archive($term): array
{
    $empty = ['post_type' => '', 'url' => '', 'text' => ''];

    $post_type = get_query_var('post_type');
    if (is_array($post_type)) {
        $post_type = reset($post_type);
    }
    $post_type = is_string($post_type) ? trim($post_type) : '';
    if ($post_type === 'any') {
        $post_type = '';
    }

    $candidates = [];
    if ($post_type !== '') {
        $candidates[] = $post_type;
    } elseif (is_object($term) && !empty($term->taxonomy)) {
        $tax_obj = get_taxonomy((string) $term->taxonomy);
        if ($tax_obj && !empty($tax_obj->object_type) && is_array($tax_obj->object_type)) {
            foreach ($tax_obj->object_type as $pt) {
                if (is_string($pt) && $pt !== '') {
                    $candidates[] = $pt;
                }
            }
        }
    }

    foreach ($candidates as $candidate) {
        $archive_link = get_post_type_archive_link($candidate);
        if (!$archive_link) {
            continue;
        }
        $post_type_obj = get_post_type_object($candidate);
        $archive_name = ($post_type_obj && isset($post_type_obj->labels->name))
            ? (string) $post_type_obj->labels->name
            : '';
        if ($archive_name === '') {
            continue;
        }

        return [
            'post_type' => $candidate,
            'url'       => (string) $archive_link,
            'text'      => $archive_name,
        ];
    }

    return $empty;
}

/**
 * Добавляет ссылку на архив типа записи (например /service/ и /blog/)
 * в хлебные крошки Yoast SEO (HTML и JSON-LD BreadcrumbList) на страницах таксономий.
 *
 * @param array $links Элементы крошек Yoast.
 * @return array
 */
function theme_wpseo_tax_breadcrumb_links($links)
{
    if (!is_array($links) || empty($links) || !is_tax()) {
        return $links;
    }

    $archive = theme_breadcrumb_tax_archive(get_queried_object());
    if ($archive['url'] === '' || $archive['text'] === '') {
        return $links;
    }

    $archive_url_norm = untrailingslashit($archive['url']);
    foreach ($links as $link) {
        if (!is_array($link)) {
            continue;
        }
        if (isset($link['ptarchive']) && $link['ptarchive'] === $archive['post_type']) {
            return $links;
        }
        if (!empty($link['url']) && untrailingslashit((string) $link['url']) === $archive_url_norm) {
            return $links;
        }
    }

    $insert_at = 0;
    if (count($links) >= 2) {
        $insert_at = 1;
    } elseif (!empty($links[0]['url'])) {
        $home_url = function_exists('theme_lang_home_url') ? theme_lang_home_url() : home_url('/');
        if (untrailingslashit((string) $links[0]['url']) === untrailingslashit((string) $home_url)) {
            $insert_at = 1;
        }
    }

    array_splice($links, $insert_at, 0, [[
        'url'  => $archive['url'],
        'text' => $archive['text'],
    ]]);

    return $links;
}
add_filter('wpseo_breadcrumb_links', 'theme_wpseo_tax_breadcrumb_links');

/**
 * Мержит дефолты секции с данными из блока.
 * Заполненные значения перекрывают дефолт; пустые строки/массивы — нет.
 *
 * @param array $defaults  Дефолтные данные секции.
 * @param array $overrides Данные из атрибутов блока.
 * @return array
 */
/**
 * Текст секции для вывода как HTML.
 *
 * Значение из редактора/дефолтов может быть как готовым HTML (<p>, <em>…),
 * так и plain-text с переносами строк (старые значения из textarea).
 * Во втором случае переносы превращаются в настоящие абзацы.
 *
 * @param mixed $value Значение поля.
 * @return string
 */
function theme_section_text_html($value): string
{
    $value = (string) $value;

    if (trim($value) === '') {
        return '';
    }

    if (preg_match('/<(p|div|ul|ol|h[1-6]|blockquote|table|figure)\b/i', $value)) {
        return $value;
    }

    return function_exists('wpautop') ? wpautop($value) : nl2br(esc_html($value));
}

function theme_section_merge_defaults(array $defaults, array $overrides): array
{
    foreach ($overrides as $key => $value) {
        if (is_array($value)) {
            if (!empty($value)) {
                $defaults[$key] = $value;
            }

            continue;
        }

        if ($value !== '' && $value !== null) {
            $defaults[$key] = $value;
        }
    }

    return $defaults;
}

/**
 * Выводит секцию фронта.
 *
 * Если на текущей странице есть соответствующий Gutenberg-блок (my-theme/<slug>),
 * он уже выведен через the_content — тогда ничего не делаем.
 * Иначе подставляются дефолты секции (pages/sections/<slug>.php).
 */
function theme_render_front_section(string $slug): void
{
    $block_name = 'my-theme/' . $slug;

    $post_id = is_front_page() ? theme_get_front_page_id() : (int) get_queried_object_id();
    $post = $post_id ? get_post($post_id) : null;

    if ($post instanceof WP_Post && has_block($block_name, $post)) {
        return;
    }

    get_template_part('pages/sections/' . $slug);
}

