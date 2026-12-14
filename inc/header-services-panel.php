<?php
/**
 * Выпадающая панель «Услуги» в шапке (#header-services-panel).
 *
 * Источник данных (по образцу tolstenko.marketing):
 * 1) Назначенное WP-меню в области header_services («Услуги — мегаменю в шапке»):
 *    корень — вкладки слева; уровень 1 — группа/заголовок; уровень 2 — ссылки услуг.
 *    Если у корневого пункта таксономии service_cat нет дочерних пунктов меню,
 *    группы и услуги подтягиваются автоматически из этой рубрики.
 * 2) Фолбэк — таксономия service_cat и опубликованные записи CPT service.
 */

defined('ABSPATH') || exit;

/**
 * WP при первом заходе на «Меню» прячет метабоксы CPT/таксономий, кроме базовых.
 * Показываем «Услуги» и «Категории услуг» сразу, без ручного включения в «Настройки экрана».
 *
 * @param string[]  $hidden Список скрытых метабоксов.
 * @param WP_Screen $screen Текущий экран админки.
 * @return string[]
 */
function tolstenko_nav_menus_unhide_service_boxes($hidden, $screen)
{
    if (!$screen || $screen->id !== 'nav-menus' || !is_array($hidden)) {
        return $hidden;
    }

    $keep_visible = ['add-post-type-service', 'add-service_cat'];

    return array_values(array_diff($hidden, $keep_visible));
}
add_filter('hidden_meta_boxes', 'tolstenko_nav_menus_unhide_service_boxes', 10, 2);

/**
 * На экране «Меню» блок выбора записей «Услуги» вставляется сразу под «Категории услуг».
 */
function tolstenko_nav_menus_move_service_box_under_service_categories(): void
{
    $pto = get_post_type_object('service');
    if (!$pto instanceof WP_Post_Type || empty($pto->show_in_nav_menus)) {
        return;
    }
    ?>
    <script>
    jQuery(function ($) {
        var serviceBox = $('#add-post-type-service');
        var categoryBox = $('#add-service_cat');
        if (serviceBox.length && categoryBox.length) {
            serviceBox.insertAfter(categoryBox);
        }
    });
    </script>
    <?php
}
add_action('admin_footer-nav-menus.php', 'tolstenko_nav_menus_move_service_box_under_service_categories');

/**
 * Услуги (CPT service) без рубрики service_cat.
 *
 * @return WP_Post[]
 */
function tolstenko_get_uncategorized_service_posts(): array
{
    $q = new WP_Query([
        'post_type'              => 'service',
        'post_status'            => 'publish',
        'posts_per_page'         => 200,
        'orderby'                => ['menu_order' => 'ASC', 'title' => 'ASC'],
        'no_found_rows'          => true,
        'update_post_term_cache' => true,
        'suppress_filters'       => false,
        'tax_query'              => [
            [
                'taxonomy' => 'service_cat',
                'operator' => 'NOT EXISTS',
            ],
        ],
    ]);
    $posts = $q->posts;
    wp_reset_postdata();

    return is_array($posts) ? $posts : [];
}

/**
 * Опубликованные услуги конкретной рубрики service_cat.
 *
 * @param WP_Term $term             Рубрика service_cat.
 * @param bool    $include_children Включать дочерние рубрики.
 * @return WP_Post[]
 */
function tolstenko_get_service_posts_for_header_nav_term(WP_Term $term, bool $include_children = true): array
{
    $posts = get_posts([
        'post_type'              => 'service',
        'post_status'            => 'publish',
        'posts_per_page'         => 200,
        'orderby'                => ['menu_order' => 'ASC', 'title' => 'ASC'],
        'no_found_rows'          => true,
        'update_post_term_cache' => false,
        'suppress_filters'       => false,
        'tax_query'              => [
            [
                'taxonomy'         => 'service_cat',
                'field'            => 'term_id',
                'terms'            => (int) $term->term_id,
                'include_children' => $include_children,
            ],
        ],
    ]);

    return is_array($posts) ? $posts : [];
}

/**
 * Раскладывает HTML групп по колонкам (.header-services__columns):
 * 1 группа — одна колонка; 2+ группы — равномерно на две колонки.
 *
 * @param string[] $groups_html Массив HTML-фрагментов .header-services__group.
 * @return string
 */
function tolstenko_render_header_services_groups_columns(array $groups_html): string
{
    $groups = array_values(array_filter($groups_html, static function ($html): bool {
        return is_string($html) && $html !== '';
    }));

    if (empty($groups)) {
        return '<div class="header-services__columns"><div class="header-services__column"></div></div>';
    }

    if (count($groups) === 1) {
        return '<div class="header-services__columns"><div class="header-services__column">' . $groups[0] . '</div></div>';
    }

    $half = (int) ceil(count($groups) / 2);
    $columns = [
        array_slice($groups, 0, $half),
        array_slice($groups, $half),
    ];

    $out = '<div class="header-services__columns">';
    foreach ($columns as $col_groups) {
        if (empty($col_groups)) {
            continue;
        }
        $out .= '<div class="header-services__column">' . implode('', $col_groups) . '</div>';
    }
    $out .= '</div>';

    return $out;
}

/**
 * Рендерит одну группу ссылок (.header-services__group).
 *
 * @param string $title     Заголовок группы.
 * @param string $title_url URL заголовка (если пусто или '#' — выводится div).
 * @param string $links_html HTML элементов li.header-services__item.
 * @return string
 */
function tolstenko_render_header_services_group_html(string $title, string $title_url, string $links_html): string
{
    $title = trim($title);
    $title_url = trim($title_url);

    if ($title === '' && $links_html === '') {
        return '';
    }

    $html = '<div class="header-services__group">';
    if ($title !== '') {
        if ($title_url !== '' && $title_url !== '#') {
            $html .= '<a class="header-services__group-title line-caps-bold-13-15" href="' . esc_url($title_url) . '">' . esc_html($title) . '</a>';
        } else {
            $html .= '<div class="header-services__group-title line-caps-bold-13-15">' . esc_html($title) . '</div>';
        }
    }
    if ($links_html !== '') {
        $html .= '<ul class="header-services__links">' . $links_html . '</ul>';
    }
    $html .= '</div>';

    return $html;
}

/**
 * Строит список HTML-групп для терма service_cat (дочерние рубрики или услуги самого терма).
 *
 * @param WP_Term $term Рубрика service_cat.
 * @return string[]
 */
function tolstenko_render_header_services_term_groups_html(WP_Term $term): array
{
    $children = get_terms([
        'taxonomy'   => 'service_cat',
        'hide_empty' => true,
        'parent'     => (int) $term->term_id,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);
    if (is_wp_error($children) || !is_array($children)) {
        $children = [];
    }

    $subterms = !empty($children) ? $children : [$term];
    $groups_html = [];

    foreach ($subterms as $sub_term) {
        if (!$sub_term instanceof WP_Term) {
            continue;
        }
        $services = tolstenko_get_service_posts_for_header_nav_term($sub_term, true);
        if (empty($services)) {
            continue;
        }

        $links = '';
        foreach ($services as $post) {
            if (!$post instanceof WP_Post) {
                continue;
            }
            $links .= '<li class="header-services__item"><a class="header-services__link line-13-15" href="' . esc_url((string) get_permalink($post)) . '"><span class="header-services__service-title">' . esc_html((string) get_the_title($post)) . '</span></a></li>';
        }

        $term_link = get_term_link($sub_term, 'service_cat');
        $term_url = is_wp_error($term_link) ? '' : (string) $term_link;

        $group = tolstenko_render_header_services_group_html((string) $sub_term->name, $term_url, $links);
        if ($group !== '') {
            $groups_html[] = $group;
        }
    }

    if (empty($groups_html)) {
        $term_link = get_term_link($term, 'service_cat');
        $term_url = is_wp_error($term_link) ? '' : (string) $term_link;
        $group = tolstenko_render_header_services_group_html((string) $term->name, $term_url, '');
        if ($group !== '') {
            $groups_html[] = $group;
        }
    }

    return $groups_html;
}

/**
 * Обёртка панели услуг (#header-services-panel).
 *
 * @param string $tabs_html   HTML кнопок вкладок.
 * @param string $panels_html HTML панелей вкладок.
 * @return string
 */
function tolstenko_wrap_header_services_panel_html(string $tabs_html, string $panels_html): string
{
    $cd = function_exists('tolstenko_get_contact_data') ? tolstenko_get_contact_data() : [];

    $cta_title = trim((string) ($cd['header_services_right_title'] ?? ''));
    $cta_text  = trim((string) ($cd['header_services_right_text'] ?? ''));
    $cta_btn   = $cd['header_services_right_link'] ?? null;

    if ($cta_title === '') {
        $cta_title = __('Помочь с выбором?', 'tolstenko-theme');
    }

    if ($cta_text === '') {
        $cta_text = __('Оставьте заявку — подберём услугу под ваши задачи.', 'tolstenko-theme');
    }

    if (!is_array($cta_btn) || empty($cta_btn['url'])) {
        $cta_btn = [
            'url'    => '#modal',
            'title'  => __('Связаться с нами', 'tolstenko-theme'),
            'target' => '',
        ];
    } else {
        $cta_btn = [
            'url'    => (string) $cta_btn['url'],
            'title'  => trim((string) ($cta_btn['title'] ?? '')) ?: __('Связаться с нами', 'tolstenko-theme'),
            'target' => (string) ($cta_btn['target'] ?? ''),
        ];
    }

    ob_start();
    ?>
    <div class="header-services container" id="header-services-panel" hidden>
        <div class="header-services__inner br-30">
            <div class="header-services__tabs" role="tablist" aria-label="<?php esc_attr_e('Рубрики услуг', 'tolstenko-theme'); ?>">
                <?php echo $tabs_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <div class="header-services__content">
                <?php echo $panels_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <div class="header-services__cta">
                <div class="header-services__cta-title line-caps-bold-16-15"><?php echo esc_html($cta_title); ?></div>
                <p class="header-services__cta-text paragraph-15-25"><?php echo esc_html($cta_text); ?></p>
                <a
                    class="header-services__cta-btn default-btn line-caps-bold-13-15"
                    href="<?php echo esc_url($cta_btn['url']); ?>"
                    <?php echo $cta_btn['target'] !== '' ? ' target="' . esc_attr($cta_btn['target']) . '"' : ''; ?>
                >
                    <span><?php echo esc_html($cta_btn['title']); ?></span>
                    <svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M6 14L14 6M14 6H8M14 6V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
    <?php
    return (string) ob_get_clean();
}

/**
 * Колонки мегаменю «Услуги» из назначенного меню (область header_services).
 * Структура: корень — вкладки слева; уровень 1 — группа (заголовок/ссылка); уровень 2 — ссылки услуг.
 *
 * @return string Пустая строка, если меню не назначено или без пунктов.
 */
function tolstenko_get_header_services_wp_menu_columns_html(): string
{
    $locations = get_nav_menu_locations();
    if (empty($locations['header_services'])) {
        return '';
    }

    $menu_id = (int) $locations['header_services'];
    $all = wp_get_nav_menu_items($menu_id);
    if (empty($all) || !is_array($all)) {
        return '';
    }

    $by_parent = [];
    foreach ($all as $item) {
        if (!isset($item->ID)) {
            continue;
        }
        $p = (int) $item->menu_item_parent;
        if (!isset($by_parent[$p])) {
            $by_parent[$p] = [];
        }
        $by_parent[$p][] = $item;
    }

    foreach ($by_parent as &$group) {
        usort($group, static function ($a, $b): int {
            return (int) $a->menu_order - (int) $b->menu_order;
        });
    }
    unset($group);

    if (empty($by_parent[0])) {
        return '';
    }

    $nav_args_base = (object) [
        'theme_location' => 'header_services',
    ];

    $tabs = '';
    $panels = '';
    $cat_index = 0;

    foreach ($by_parent[0] as $root_item) {
        $rtitle = apply_filters('the_title', $root_item->title, $root_item->ID);
        $rtitle = apply_filters('nav_menu_item_title', $rtitle, $root_item, $nav_args_base, 0);
        $rtitle = wptexturize((string) $rtitle);

        $tabs .= sprintf(
            '<button class="header-services__tab line-caps-bold-13-15%s" type="button" role="tab" aria-selected="%s" aria-controls="header-services-tabpanel-%d" data-tab-index="%d">%s</button>',
            $cat_index === 0 ? ' is-active' : '',
            $cat_index === 0 ? 'true' : 'false',
            $cat_index,
            $cat_index,
            esc_html($rtitle)
        );

        $children = $by_parent[(int) $root_item->ID] ?? [];
        $groups_html = [];

        if (!empty($children)) {
            foreach ($children as $sub_item) {
                $sub_children = $by_parent[(int) $sub_item->ID] ?? [];
                $stitle = apply_filters('the_title', $sub_item->title, $sub_item->ID);
                $stitle = apply_filters('nav_menu_item_title', $stitle, $sub_item, $nav_args_base, 1);
                $stitle = wptexturize((string) $stitle);
                $surl = !empty($sub_item->url) ? (string) $sub_item->url : '';

                $links = '';
                foreach ($sub_children as $link_item) {
                    $lhref = !empty($link_item->url) ? (string) $link_item->url : '#';
                    $ltitle = apply_filters('the_title', $link_item->title, $link_item->ID);
                    $ltitle = apply_filters('nav_menu_item_title', $ltitle, $link_item, $nav_args_base, 2);
                    $ltitle = wptexturize((string) $ltitle);
                    $links .= '<li class="header-services__item"><a class="header-services__link line-13-15" href="' . esc_url($lhref) . '"><span class="header-services__service-title">' . esc_html($ltitle) . '</span></a></li>';
                }

                $group_html = tolstenko_render_header_services_group_html($stitle, $surl, $links);
                if ($group_html !== '') {
                    $groups_html[] = $group_html;
                }
            }
        } elseif (($root_item->type ?? '') === 'taxonomy' && ($root_item->object ?? '') === 'service_cat' && !empty($root_item->object_id)) {
            $term = get_term((int) $root_item->object_id, 'service_cat');
            if ($term instanceof WP_Term) {
                $groups_html = tolstenko_render_header_services_term_groups_html($term);
            }
        }

        $panels .= sprintf(
            '<div class="header-services__panel%s" id="header-services-tabpanel-%d" role="tabpanel" data-tab-index="%d"%s>%s</div>',
            $cat_index === 0 ? ' is-active' : '',
            $cat_index,
            $cat_index,
            $cat_index === 0 ? '' : ' hidden',
            tolstenko_render_header_services_groups_columns($groups_html)
        );
        $cat_index++;
    }

    if ($tabs === '') {
        return '';
    }

    return tolstenko_wrap_header_services_panel_html($tabs, $panels);
}

/**
 * Данные для выпадающего меню «Услуги» из таксономии service_cat (фолбэк, если меню не назначено).
 * Слева — категории (родители). В середине — подкатегории (или сама рубрика) и ссылки на услуги.
 *
 * @return array<int, array{term: WP_Term|null, uncategorized?: bool, subcategories: array<int, array{term: WP_Term|null, services: WP_Post[]}>}>
 */
function tolstenko_get_header_services_menu_data(): array
{
    $categories = get_terms([
        'taxonomy'   => 'service_cat',
        'hide_empty' => true,
        'parent'     => 0,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);
    if (is_wp_error($categories) || empty($categories)) {
        $categories = [];
    }

    $out = [];
    foreach ($categories as $cat) {
        if (!$cat instanceof WP_Term) {
            continue;
        }
        $children = get_terms([
            'taxonomy'   => 'service_cat',
            'hide_empty' => true,
            'parent'     => (int) $cat->term_id,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ]);
        if (is_wp_error($children) || !is_array($children)) {
            $children = [];
        }

        $subcategories = [];
        if (!empty($children)) {
            foreach ($children as $child) {
                if (!$child instanceof WP_Term) {
                    continue;
                }
                $services = tolstenko_get_service_posts_for_header_nav_term($child, true);
                if (!empty($services)) {
                    $subcategories[] = ['term' => $child, 'services' => $services];
                }
            }
        } else {
            $services = tolstenko_get_service_posts_for_header_nav_term($cat, true);
            if (!empty($services)) {
                $subcategories[] = ['term' => $cat, 'services' => $services];
            }
        }

        if (!empty($subcategories)) {
            $out[] = ['term' => $cat, 'subcategories' => $subcategories];
        }
    }

    if (empty($out)) {
        $all = get_posts([
            'post_type'        => 'service',
            'post_status'      => 'publish',
            'posts_per_page'   => 50,
            'orderby'          => ['menu_order' => 'ASC', 'title' => 'ASC'],
            'no_found_rows'    => true,
            'suppress_filters' => false,
        ]);
        if (!empty($all)) {
            $out[] = [
                'term'          => null,
                'subcategories' => [['term' => null, 'services' => $all]],
            ];
        }
    } else {
        $uncat = tolstenko_get_uncategorized_service_posts();
        if (!empty($uncat)) {
            $out[] = [
                'term'          => null,
                'uncategorized' => true,
                'subcategories' => [
                    [
                        'term'     => null,
                        'services' => $uncat,
                    ],
                ],
            ];
        }
    }

    return $out;
}

/**
 * Колонки мегаменю по данным таксономии service_cat, если в админке не задано меню header_services.
 *
 * @return string
 */
function tolstenko_get_header_services_fallback_columns_html(): string
{
    $header_services = tolstenko_get_header_services_menu_data();
    if (empty($header_services)) {
        return '';
    }

    $tabs = '';
    $panels = '';
    $cat_index = 0;

    foreach ($header_services as $item) {
        $term = $item['term'] ?? null;
        $label = $term instanceof WP_Term ? (string) $term->name : __('Услуги', 'tolstenko-theme');

        $tabs .= sprintf(
            '<button class="header-services__tab line-caps-bold-13-15%s" type="button" role="tab" aria-selected="%s" aria-controls="header-services-tabpanel-%d" data-tab-index="%d">%s</button>',
            $cat_index === 0 ? ' is-active' : '',
            $cat_index === 0 ? 'true' : 'false',
            $cat_index,
            $cat_index,
            esc_html($label)
        );

        $groups_html = [];
        foreach (($item['subcategories'] ?? []) as $sub) {
            $sub_term = $sub['term'] ?? null;
            $services = $sub['services'] ?? [];
            if (empty($services)) {
                continue;
            }

            $title = $sub_term instanceof WP_Term ? (string) $sub_term->name : __('Услуги', 'tolstenko-theme');
            $title_url = '';
            if ($sub_term instanceof WP_Term) {
                $link = get_term_link($sub_term, 'service_cat');
                if (!is_wp_error($link)) {
                    $title_url = (string) $link;
                }
            }

            $links = '';
            foreach ($services as $post) {
                if (!$post instanceof WP_Post) {
                    continue;
                }
                $links .= '<li class="header-services__item"><a class="header-services__link line-13-15" href="' . esc_url((string) get_permalink($post)) . '"><span class="header-services__service-title">' . esc_html((string) get_the_title($post)) . '</span></a></li>';
            }

            $group_html = tolstenko_render_header_services_group_html($title, $title_url, $links);
            if ($group_html !== '') {
                $groups_html[] = $group_html;
            }
        }

        $panels .= sprintf(
            '<div class="header-services__panel%s" id="header-services-tabpanel-%d" role="tabpanel" data-tab-index="%d"%s>%s</div>',
            $cat_index === 0 ? ' is-active' : '',
            $cat_index,
            $cat_index,
            $cat_index === 0 ? '' : ' hidden',
            tolstenko_render_header_services_groups_columns($groups_html)
        );
        $cat_index++;
    }

    if ($tabs === '') {
        return '';
    }

    return tolstenko_wrap_header_services_panel_html($tabs, $panels);
}

/**
 * Итоговый HTML панели «Услуги»: сначала WP-меню header_services, иначе таксономия service_cat.
 *
 * @return string
 */
function tolstenko_get_header_services_columns_html(): string
{
    $wp = tolstenko_get_header_services_wp_menu_columns_html();
    if ($wp !== '') {
        return $wp;
    }

    return tolstenko_get_header_services_fallback_columns_html();
}
