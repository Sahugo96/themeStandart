<?php

defined('ABSPATH') || exit;

$page_id  = (int) get_queried_object_id();
$front_id = (int) get_option('page_on_front');

/* ---------------------------------------------------------------------
 * 1. Страницы — плоский выборкой, группируем по родителям (дерево).
 * ------------------------------------------------------------------- */

$pages = get_pages([
  'post_type'    => 'page',
  'post_status'  => 'publish',
  'sort_column'  => 'menu_order, post_title',
  'hierarchical' => 0,
  'exclude'      => [$page_id], // саму карту сайта не выводим
]);

// Только текущий язык (Polylang фильтрует get_posts, но get_pages — не всегда).
if (function_exists('pll_current_language') && function_exists('pll_get_post_language')) {
  $lang = pll_current_language();
  if ($lang) {
    $pages = array_filter($pages, static fn($p) => pll_get_post_language($p->ID) === $lang);
  }
}

$pages_by_parent = [];
$included_ids    = wp_list_pluck($pages, 'ID');

foreach ($pages as $p) {
  $parent = (int) $p->post_parent;
  // Сироты (родитель скрыт/удалён) поднимаются в корень, чтобы не потеряться.
  if ($parent && !in_array($parent, $included_ids, true)) {
    $parent = 0;
  }
  $pages_by_parent[$parent][] = $p;
}

// Рекурсивный вывод дерева страниц.
$render_pages_tree = static function (int $parent_id) use (&$render_pages_tree, &$pages_by_parent): void {
  if (empty($pages_by_parent[$parent_id])) {
    return;
  }
  echo '<ul class="sitemap__list">';
  foreach ($pages_by_parent[$parent_id] as $p) {
    printf(
      '<li class="sitemap__item"><a href="%s">%s</a>',
      esc_url(get_permalink($p->ID)),
      esc_html(get_the_title($p->ID))
    );
    $render_pages_tree((int) $p->ID);
    echo '</li>';
  }
  echo '</ul>';
};

// Плоский список записей.
$render_items_list = static function (array $items): void {
  if (!$items) {
    return;
  }
  echo '<ul class="sitemap__list">';
  foreach ($items as $item) {
    printf(
      '<li class="sitemap__item"><a href="%s">%s</a></li>',
      esc_url(get_permalink($item->ID)),
      esc_html(get_the_title($item->ID))
    );
  }
  echo '</ul>';
};

/* ---------------------------------------------------------------------
 * 2. Публичные CPT — автоматически, включая те, что появятся позже.
 * ------------------------------------------------------------------- */

// Типы, которые не выводим совсем (группа + записи): отзывы, команда.
$exclude_types = ['review', 'teammate'];

// Типы «только архив»: без записей и рубрик. Если архива у типа нет
// (has_archive = false) — группа скрывается целиком. Сейчас это кейсы.
$archive_only_types = ['case'];

$post_types = get_post_types(['public' => true, '_builtin' => false], 'objects');
unset($post_types['attachment']);

/**
 * Фильтр списка типов записей на карте сайта.
 * Пример: add_filter('theme_sitemap_post_types', fn($pts) => array_diff_key($pts, ['review' => 1]));
 */
$post_types = apply_filters('theme_sitemap_post_types', $post_types);

// Локальные исключения применяются после фильтра.
$post_types = array_diff_key($post_types, array_flip($exclude_types));
?>

<section class="sitemap section single-blog">
  <div class="container">
    <div class="sitemap__top section-top">
      <span class="sitemap__badge section-subtitle">Навигация</span>
      <h1 class="sitemap__title section-title">
        <?= esc_html(get_the_title($page_id) ?: 'Карта сайта'); ?>
      </h1>
    </div>

    <div class="redactor">
      <?php
      // Необязательный вступительный текст из редактора страницы.
      if (have_posts()) {
        while (have_posts()) {
          the_post();
          if (trim(get_the_content()) !== '') {
            the_content();
          }
        }
        wp_reset_postdata();
      }
      ?>

      <!-- Страницы -->
      <h2 class="sitemap__group-title">Страницы</h2>
      <?php if (!$front_id) : // главная — не статическая страница ?>
        <ul class="sitemap__list">
          <li class="sitemap__item"><a href="<?= esc_url(home_url('/')); ?>">Главная</a></li>
        </ul>
      <?php endif; ?>
      <?php $render_pages_tree(0); ?>

      <?php
      // Типы записей: услуги, статьи и т.д. Рубрики не выводятся — плоские списки.
      foreach ($post_types as $pto) :
        $archive_only = in_array($pto->name, $archive_only_types, true);
        $archive_link = get_post_type_archive_link($pto->name);

        // «Только архив», но архива нет — показывать нечего.
        if ($archive_only && !$archive_link) {
          continue;
        }

        $items = $archive_only ? [] : get_posts([
          'post_type'     => $pto->name,
          'post_status'   => 'publish',
          'numberposts'   => -1,
          'orderby'       => 'title',
          'order'         => 'ASC',
          'no_found_rows' => true,
        ]);

        if (!$archive_only && !$items) {
          continue; // пустой тип — группу не выводим
        }
        ?>
        <h2 class="sitemap__group-title"><?= esc_html($pto->labels->name); ?></h2>

        <?php if ($archive_link) : ?>
          <p class="sitemap__archive">
            <a href="<?= esc_url($archive_link); ?>">
              <?= esc_html($pto->labels->all_items ?: $pto->labels->name); ?>
            </a>
          </p>
        <?php endif; ?>

        <?php
        if (!$archive_only) {
          $render_items_list($items);
        }
        ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>