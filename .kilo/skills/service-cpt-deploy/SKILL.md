---
name: service-cpt-deploy
description: Развёртывание всего, что связано с типом записи «Услуга» (CPT service, таксономия service_cat, слайдеры/плитка, карточки, AJAX, терм-меты рубрик, дефолты блоков) в пустом WordPress-проекте по архитектуре темы themeStandart.
---

# Развёртывание типа записи «Услуга» в пустом проекте

Каноническая реализация — тема **themeStandart** (RelocateWorld.local). В пустом проекте переносится
весь комплекс ниже, в указанном порядке. Пути указаны относительно корня темы.

## 0. Константы и предпосылки

Перед началом убедись/создай:

- `THEME_SERVICES_SLIDER_TAXONOMY = 'service_cat'`, `THEME_SERVICES_SLIDER_MAX_POSTS`,
  `THEME_SERVICE_ARCHIVE_PER_PAGE` (30) — константы темы (в themeStandart: `inc/consts.php`)
- Хелперы, от которых зависит всё остальное:
  - `theme_section_merge_defaults(array $defaults, array $overrides)` — «непустое перекрывает,
    пустое не затирает» (`inc/blocks/front-sections.php`)
  - `theme_section_text_html($value)` — HTML или plain-text с переносами → абзацы
  - `tolstenko_get_block_defaults($block)` / `tolstenko_merge_block_defaults_data($base, $saved)` —
    чтение дефолтов: схема + сохранённые опции (пустое сохранённое не затирает непустую схему;
    списки заменяются целиком; вложенные словари — рекурсивно) (`inc/block-defaults/api.php`)
  - `tolstenko_kses_html()` — белый список HTML для полей (span, br, mark, small…)
- Полифил ACF: `theme_get_field()` с `function_exists('get_field')` → null (`inc/acf-fallback.php`).
  **Важно**: не объявлять глобальные get_field — сломает активацию ACF.

## 1. CPT «service» + таксономия «service_cat» — `inc/admin-menu/cpt.php`

```php
register_post_type('service', [
    'labels' => ['name' => 'Услуги', 'singular_name' => 'Услуга'],
    'public' => true, 'show_in_rest' => true, 'has_archive' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
    'rewrite' => ['slug' => 'service'],
    'menu_icon' => 'dashicons-screenoptions', 'menu_position' => -3,
]);

register_taxonomy('service_cat', ['service'], [
    'labels' => [...'Рубрики услуг'],
    'hierarchical' => true, 'public' => true, 'show_in_rest' => true,
    'show_admin_column' => true,
    'rewrite' => ['slug' => 'service'], // отключается в rewrite-файле
]);
```

## 2. ЧПУ — `inc/rewrite/service-rewrite.php`

Проблема, которую решает: слаги таксономии и записей CPT конфликтуют (`/service/<slug>/`).

1. `register_taxonomy_args` → `rewrite = false` для service_cat
2. Фильтр `request`: если slug не термин — попробовать как запись service (resolver)
3. `init` (приоритет 20): вручную `add_rewrite_rule()` для архива `/service/page/N/` и для
   **каждого терма на каждом языке Polylang** (префиксы языков, `&lang=`), страница + пагинация
4. Фильтр `term_link` (приоритет 1) → `home_url('/service/<slug>/')`
5. После создания/редактирования терма — `flush_rewrite_rules()` (хук на created_/edited_service_cat)

Сопутствующее: `inc/rewrite/primary-term-permalinks.php` — основная рубрика в URL записи.

## 3. Метабоксы записи

- **«Карточка услуги (слайдер Услуги)»** — `inc/service-metabox.php`:
  поля `service_card_title`, `service_card_text`, `service_card_price`, `service_card_consult_url`;
  хелпер `theme_get_service_card_data($post_id)` с фолбэками (title → заголовок записи,
  consult_url → `#modal`); sanitize_link: `#`-якорь как есть, иначе `esc_url_raw`;
  пусто → delete_post_meta. Хук `save_post_service` + nonce + DOING_AUTOSAVE + edit_post.
- **«Основная категория»** — `inc/primary-term-metabox.php`:
  `theme_get_primary_term_taxonomies(): ['service' => 'service_cat']`;
  `theme_get_primary_term($post_id, $tax)`: мета `primary_service_cat` → Yoast primary → первая рубрика;
  при сохранении добавляет выбранную рубрику к записи. Этой же функцией статям blog
  добавляется `'blog' => 'blog_cat'`.

## 4. Блоки Gutenberg (`blocks/<slug>/block.json` + `template.php`)

Namespace `my-theme/*`. Регистрация — автосканирование папок `register_block_type($dir, ['category' => ...])`
+ карта категорий inserter (`inc/blocks/registration.php`): услуги → `tolstenko-services`.

| Блок | Назначение |
|------|-----------|
| `services-hero` | Hero страницы услуг |
| `services-list` | Список услуг |
| `services-calc` | Калькулятор услуг |
| `service-section` | «Плитка услуг» — только на шаблоне `archive-service.php` |
| `services-slider` | «Слайдер услуг» — фильтр по рубрикам (AJAX) + выбор услуг |
| `services-slider-simple` | Слайдер без фильтра |
| `services-terms-slider` | «Слайдер рубрик услуг» — карточки рубрик, только subtitle/title/text |

Каждый блок:
1. `block.json`: `apiVersion: 3`, `"render": "file:./template.php"`, атрибуты строк/массивов
2. `template.php`: собирает данные (атрибуты + `tolstenko_get_block_defaults()`),
   **`set_query_var('{slug}_data', theme_sc_merge_term_data('{slug}', $data))`** →
   `get_template_part('pages/sections/<slug>')`
3. **Клиентская регистрация обязательна** — без неё блок не появится в редакторе:
   `assets/js/blocks.js` (или `section-blocks.js` для простых секций через
   `theme_get_section_blocks_editor_config()` в `inc/blocks/editor-config.php`) —
   функция `edit` с контролами (`controls.textField/textareaField/postsField/blockHint`),
   `save: () => null`; плейсхолдеры — из `themeBlockDefaults` (`inc/blocks/editor-assets.php`)

## 5. Ограничение блоков в редакторе — `inc/blocks/registration.php`

`allowed_block_types_all` → `theme_allowed_block_types()`:
- список = все `my-theme/*` + core (paragraph, heading, list, list-item, quote, html, block, pattern)
- блог-блоки — только в `blog`/документе; контакты — только на `page-contacts.php`
- **шаблонные правила** (+ живое обновление `assets/js/editor-template-blocks.js` через
  `wp.data.subscribe` при смене шаблона, правила в `themeTemplateBlocks.rules`):
  - `service-section` — onlyOn `archive-service.php`
  - `services-terms-slider` — exceptOn `archive-service.php`
  - (аналогично blog-tiles — onlyOn `archive-blog.php`)

## 6. Секции фронта (`pages/sections/`)

- **`services-slider.php`** — шапка (badge/title/text) + табы-фильтр рубрик (`.filter--tabs.filter--dark`)
  + Splide-слайдер: `data-module="./libs/splide.min.js,./modules/servicesSliderInit.js"`,
  `data-css=".../splide-core.min.css"`, стрелки `.splide__arrows` (prev/next с SVG),
  пагинация `.splide__pagination`; `theme_enqueue_services_slider_section_assets()`
- **`services-tiles.php`** — архив/рубрика: основной запрос `$wp_query` (или свой WP_Query),
  активная рубрика в табах-ссылках, пагинация `theme_render_service_pagination()`,
  `THEME_SERVICE_ARCHIVE_PER_PAGE` на страницу, `rewind_posts()`/`wp_reset_postdata()`
- **`service-section.php` / `-simple` / `-related`** — варианты плитки/слайдера
- **Партиалы карточек**:
  - `partials/services-card.php` — карточка слайдера/плитки; **проверка контента записи**:
    `$service_post = get_post(get_the_ID()); if ($service_post instanceof WP_Post)` →
    `setup_postdata` → `ob_start(); the_content();` → `$has_content = trim(...) !== ''` →
    есть контент: изображение/заголовок — ссылки `<a>` + кнопка «Подробнее»; нет: `<div>`/`<span>`
    и без «Подробнее» («Консультация» — всегда)
  - `partials/service-card.php` — карточка секций service-section* (светлая, та же логика has_content)
  - `partials/services-term-card.php` — карточка рубрики (разметка 1в1, данные из терм-меты)

## 7. AJAX-подгрузка карточек

- `inc/ajax/services-slider.php`, `inc/ajax/service-section.php` — эндпоинты: принимают
  `category` (slug рубрики), возвращают HTML карточек; JS-модули
  `assets/js/modules/servicesSliderFilter.js`, `serviceSectionFilter.js` — при фильтре
  уничтожают Splide-инстанс (`el.splide.destroy()`), заменяют карточки, реинициализируют.
- Инициализация слайдера `servicesSliderInit.js`: `arrows: true`, на `breakpoints: 991.9`
  `arrows: false, perPage: 1`; инстанс сохраняется в элементе (`el.splide`) для фильтра.

## 8. Дефолты блоков (админка «Дефолты блоков → Слайдера записей»)

`inc/block-defaults/sections/<ключ>/`: `schema.php` (return array) + `panel.php` (HTML таба,
классы `.tolstenko-df-panel[data-panel][data-group="post_sliders"]`, поля
`tolstenko_block_defaults[<ключ>][поле]`, репитеры `data-repeater-list`/`data-add-item` +
JS-обработчик ключа в `assets/js/admin/block-defaults.js` ИЛИ
`<template data-repeater-template>`) + `save.php` (санитизация).

Ключи: `service_section_filters` (Слайдер услуг), `services_tiles` (Плитка услуг),
`services_terms_slider` (Слайдер рубрик услуг: только subtitle/title/text).
Зарегистрировать в `inc/block-defaults/sections.php` → группа `post_sliders`.
Языковая вариация хранится целиком с меткой FULL (inc/settings-i18n.php); ID записей — общие
для языков с подстановкой переводов (`theme_settings_post_id_keys`).

## 9. Терм-меты рубрик service_cat — `inc/service-category-blocks-fields.php`

Контент блоков страницы-хаба per-term:
- Хук `service_cat_edit_form_fields` — отдельная строка «Карточка рубрики» (изображение/текст/
  цена/ссылка консультации) + блок «Блоки страницы рубрики» с **табами только тех блоков,
  что реально есть на странице «Услуги»** (парсинг `parse_blocks(post_content)` страницы
  с шаблоном archive-service.php через `theme_get_service_page_block_slugs()`); названия
  табов — из `WP_Block_Type_Registry::get_registered('my-theme/<slug>')->title`
- Хук `edited_service_cat` — nonce + `manage_categories` + санитизация (`tolstenko_kses_html`,
  int для медиа; пустое → не сохраняется; всё пусто → delete_term_meta)
- Мета `_tolstenko_sc_blocks[<slug>][<поле>]` — контент блоков; `_tolstenko_service_cat_card` —
  карточка рубрики
- Фронт: `theme_sc_merge_term_data($slug, $data)` — читает `get_query_var('tolstenko_service_category_term')`
  (терм кладётся в `taxonomy-service_cat.php` **до** рендера блоков) + `get_term_meta`;
  непустое перекрывает. Приоритет: **терм-мета > атрибуты блока > дефолты**
- `taxonomy-service_cat.php` (шаблон терма) рендерит блоки страницы «Услуги»:
  `theme_output_service_page_blocks()` (см. `archive-service.php`, `inc/blocks/pages.php`)

## 10. Шаблоны

- `archive-service.php` — page template «Archive service»: хлебные крошки + блоки страницы
  услуг (один шаблон и для архива, и для рубрик)
- `single-service.php` — страница услуги
- `page-services.php` — статичная страница услуг (ACF-поля), если нужна

## 11. SCSS

`assets/scss/pages/front/sections/_services-slider.scss` (импорт в `style.scss`):
`.services` (+`--slider`/`--tiles`), карточка `.services__card` (image/tag/body/price/actions),
**стрелки `.splide__arrow`** (белые круги vw(48px), граница, тень, hover — акцент;
`&__slider { position: relative }`), пагинация, фильтр (модуль `_filter.scss`), стили
`.blog-search-card` при необходимости. Стили таблиц сравнения — `_redactor.scss .compare-table`.

## 12. Подводные камни (проверено на практике)

1. **wp-ulike ломает проверку has_content на архивах/хабах**: плагин вешает `wp_ulike_put_posts`
   на `the_content` (приоритет 15) с условием `in_the_loop() && is_main_query()` — в основном
   цикле (архив, термы) он ДОПОЛНЯЕТ пустой контент кнопкой лайка → пустая запись кажется
   «с контентом». Фикс: в `inc/blog-plugins-display.php` на `wp` (приоритет 20)
   `remove_filter('the_content'/'the_excerpt', 'wp_ulike_put_posts', 15)` на всём сайте —
   приоритет в remove_filter должен ТОЧНО совпадать.
2. `get_the_ID()` возвращает int — проверка `instanceof WP_Post` на нём всегда false;
   сначала `get_post($id)`.
3. Репитер в админке без JS-обработчика ключа и без `<template>` — кнопка молча ничего не делает.
4. Пустой список в атрибутах блока не очищает дефолтный список (только заменяет непустым).
5. Polylang: термы и записи поязычные; rewrite-правила генерируются для всех языков;
   после правок — flush.
6. Медиа-библиотека в админке терма: `wp_enqueue_media()` на `admin_enqueue_scripts` для
   `term.php` + taxonomy=service_cat.

## 13. Чек-лист проверки после развёртывания

1. `php -l` по всем файлам; `node --check` для blocks.js
2. CLI: `WP_Block_Type_Registry::get_instance()->get_registered('my-theme/services-slider')` — YES
3. CLI: `render_block([...services-slider...])` — HTML со слайдером и карточками
4. HTTP: `/service/` (архив), `/service/<term>/` (рубрика, карточки рубрик), single service,
   страница с блоком «Слайдер услуг» — 200, без Fatal
5. Пустая услуга на архиве — `<div class="services__card-image">` без ссылки; с контентом — `<a>`
6. AJAX-фильтр слайдера возвращает карточки выбранной рубрики
7. Табы в рубрике терма соответствуют блокам страницы «Услуги»; сохранение терм-меты
   перекрывает контент на фронте
