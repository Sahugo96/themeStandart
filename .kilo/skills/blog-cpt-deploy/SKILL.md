---
name: blog-cpt-deploy
description: Развёртывание всего, что связано с типом записи «Статья» (CPT blog, таксономия blog_cat, архив/рубрики, слайдеры/плитка, карточки со статистикой, блоки тела статьи, FAQ статьи, комментарии, AJAX, дефолты блоков) в пустом WordPress-проекте по архитектуре темы themeStandart.
---

# Развёртывание типа записи «Статья» в пустом проекте

Каноническая реализация — тема **themeStandart** (RelocateWorld.local). Переносится весь комплекс
ниже, в указанном порядке. Пути относительно корня темы. Требует базы из скилла
`service-cpt-deploy` (общие хелперы: merge/kses/дефолты/ACF-фолбэк, страницы дефолтов, термин-меты).

## 0. Константы и предпосылки (общие с service-cpt-deploy)

- `theme_section_merge_defaults()`, `theme_section_text_html()`, `tolstenko_get_block_defaults()`,
  `tolstenko_merge_block_defaults_data()`, `tolstenko_kses_html()`, `theme_get_field()` (ACF-фолбэк)
- Блог-специфичные хелперы:
  - `theme_get_blog_card_text($post_id)` — текст карточки (мета `blog_card_text`)
  - `theme_get_blog_reading_minutes($post_id)` — время чтения (мета `blog_reading_time`, фолбэк — плагин)
  - `theme_get_post_views_count($post_id)` — просмотры (Post Views Counter: `pvc_get_post_views`,
    фолбэк — парсинг шорткода `[post-views]`)
  - `theme_get_card_placeholder_image_html($size, $title)` — заглушка изображения
  - `tolstenko_get_card_placeholder_image_html()` + карточные классы `blog-card__stats single-blog__stats`

## 1. CPT «blog» + таксономия «blog_cat» — `inc/admin-menu/cpt.php`

```php
register_post_type('blog', [
    'labels' => ['name' => 'Статьи', 'singular_name' => 'Статья'],
    'public' => true, 'show_in_rest' => true, 'has_archive' => true,
    'supports' => ['title', 'editor', 'thumbnail'],
    'rewrite' => ['slug' => 'blog'],
    'menu_icon' => 'dashicons-welcome-write-blog', 'menu_position' => -4,
]);

// Рубрики статей — регистрировать с guard'ом:
if ( ! taxonomy_exists( 'blog_cat' ) ) {
    register_taxonomy('blog_cat', ['blog'], [
        'hierarchical' => true, 'public' => true, 'show_in_rest' => true,
        'show_admin_column' => true, 'rewrite' => ['slug' => 'blog'],
    ]);
}
```

## 2. ЧПУ — `inc/rewrite/blog-rewrite.php`

Зеркально service-rewrite.php (см. скилл service-cpt-deploy, раздел 2):
авто-rewrite таксономии отключается, resolver в `request` (терм или запись), ручные
`add_rewrite_rule()` для `/blog/page/N/` и каждого терма на каждом языке Polylang,
фильтр `term_link` → `/blog/<slug>/`, flush после правок терм-ов.
Дополнение: `primary-term-permalinks.php` — основная рубрика blog_cat в URL статьи
(метабокс «Основная категория»: `'blog' => 'blog_cat'` в `theme_get_primary_term_taxonomies()`).

## 3. Метабоксы записи

- **«Карточка статьи»** — `inc/blog-metabox.php`: `blog_card_text` (textarea, 1–2 предложения),
  `blog_reading_time` (number, пусто = считает плагин Reading Time WP).
  Хук `save_post_blog` + nonce + autosave + `edit_post`; пусто → delete_meta.
- **«Основная категория»** — `inc/primary-term-metabox.php` (`'blog' => 'blog_cat'`).
- **Настройки статьи** — `inc/blog/metabox.php` (`tolstenko_blog_article_save_metabox`)
- **FAQ статьи** — `inc/blog/faq-metabox.php`: репитер «вопрос → ответ», ответ — wp_editor
  через `tolstenko_faq_answer_editor($content, $idx)` (уникальный id редактора на вопрос)
- **Записи для слайдеров** — `inc/blog/sliders-metabox.php` (выбор статей/услуг/кейсов/отзывов)
- **Авторы блога** — `inc/blog/authors-admin.php` (свой экран + nonce)

## 4. Плагины: авто-вывод выключить — `inc/blog-plugins-display.php`

- **wp-ulike**: на `wp` (приоритет 20) `remove_filter('the_content'/'the_excerpt',
  'wp_ulike_put_posts', 15)` — **на всём сайте, не только на singular!** Плагин дополняет
  `the_content()` кнопкой при `in_the_loop() && is_main_query()` → в основном цикле архивов
  ломает проверку контента карточек (см. ловушки). Приоритет remove — точный (15).
- **Post Views Counter**: фильтр `pvc_display_views_count` → false на singular blog/документах
  (тема рисует просмотры сама). Счётчик: `pvc_get_post_views($id)`.
- **Reading Time WP**: авто-вывод отключить, время брать из меты/плагина.

## 5. Блоки Gutenberg

**Лендинг/архив** (`blocks/<slug>/`, категория `tolstenko-blog`):

| Блок | Назначение |
|------|-----------|
| `blog-archive` | Контейнер архива блога |
| `blog-section` | «Секция статей» — слайдер с фильтром (AJAX) + выбор статей |
| `blog-tiles` | «Плитка статей» — архив/рубрики: все статьи + пагинация; **onlyOn `archive-blog.php`** |
| `blog-slider` | Слайдер статей |
| `blog-related` | «Похожие статьи» — только внутри `post_type=blog` (проверка в allowed_block_types) |
| `blog-more` | Кнопка «Перейти в блог» (text + url) |
| `comments-cta` | «Это ещё не конец» — между FAQ и «Похожими статьями» (титул/текст/кнопка → #comments) |
| `single-blog` | Цельная страница статьи (флаг `single_blog_is_block`) |

**Тело статьи**: `blog-content` (InnerBlocks) + вставные: `blog-large-img`, `blog-video`,
`blog-blockquote`, `blog-warning`, `blog-pros-cons` (pros/cons списки), `blog-definition`,
`blog-seo` (CTA-хвост). Дефолты этих блоков — schema-only (`tolstenko_block_defaults_schema_only_keys()`),
редактируются на отдельной странице: `inc/blog/allowed-blocks.php`
(`tolstenko_blog_content_defaults_schema()` — **при сохранении общих дефолтов эти ключи
сохраняются заново из prev-опции, не затираются**).

**Служебные**: `hidden-block` (SEO-блок: InnerBlocks core paragraph/heading/list/quote/html),
`field-template` (эталон всех типов полей).

Каждый блок — block.json (`"render": "file:./template.php"`) + template.php
(`set_query_var('{slug}_data', ...)` → `get_template_part('pages/sections/...')`) +
**клиентская регистрация** в `assets/js/blocks.js` (blog-section, hidden-block…) или через
конфиг `inc/blocks/editor-config.php` → `assets/js/section-blocks.js` (blog-tiles, comments-cta).
Плейсхолдеры — `themeBlockDefaults.blogSection` и т.д. (`inc/blocks/editor-assets.php`).

## 6. Ограничения в редакторе — `inc/blocks/registration.php`

- В `blog`/документе — только `tolstenko_get_blog_content_inner_blocks()` (тело статьи)
- `blog-related` — только в `post_type=blog`
- `blog-tiles` — onlyOn `archive-blog.php` (сервер + живой JS `editor-template-blocks.js`)
- Блоки тела статьи (`tolstenko_get_blog_content_block_names()`) исключены из остальных страниц

## 7. Секции и карточки

- **`pages/sections/blog-section.php`** — слайдер статей: шапка + Splide + AJAX-фильтр
- **`pages/sections/blog-tiles.php`** — архив/рубрика: основной `$wp_query` (или свой WP_Query),
  активная рубрика, пагинация (12/страница), `rewind_posts()`/`wp_reset_postdata()`;
  legacy-фолбэк шапки из таба «Статьи» (`tolstenko_blog_tiles_legacy_defaults`) пока таб не сохранён
- **`pages/sections/blog-related.php`**, `blog-more.php`, `comments-cta.php`
- **`pages/blog/`** — вёрстка архива (hero, grid); **`pages/single-blog/`** — вёрстка статьи
  (hero, article, блоки тела, faq, related services, comments)
- **Карточки** (`pages/sections/partials/`): `blog-card.php`, `blog-section-card.php`,
  `blog-card-slide.php`, `blog-card-section.php`, `blog-search-card.php` (для страницы поиска:
  основная рубрика `theme_get_primary_term` + картинка + заголовок + `blog_card_text` + статистика).
  Статистика карточки — блок `blog-card__stats single-blog__stats` (время чтения, просмотры).

## 8. AJAX

`inc/ajax/blog-section.php`, `inc/ajax/blog-page.php` — подгрузка HTML карточек (фильтр рубрик,
пагинация «Ещё»). JS: `assets/js/modules/blogSectionFilter.js`, `blogSectionSplideInit.js`
(destroy → replace → remount, инстанс в `el.splide`).

## 9. Дефолты блоков (админка)

Группа `post_sliders`: `blog_section` («Слайдер статей»), `blog_section_filters` («Статьи»),
`blog_tiles` («Плитка статей»). Группа `landing`: `blog_more`, `comments_cta`.
Schema-only: 7 блоков тела статьи (отдельная страница настроек — `inc/blog/allowed-blocks.php`).
Структура папок schema/panel/save — как в service-cpt-deploy (раздел 8); в `panel.php` плитки —
legacy-мерж шапки. Репитеры: JS-ключ в `admin/block-defaults.js` или `<template data-repeater-template>`.

## 10. Комментарии — `inc/blog/`

- `comment-mail.php` — уведомления о комментариях
- `comment-queue.php` — очередь модерации: отдельный CPT (`TOLSTENKO_BLOG_COMMENT_QUEUE_PT`),
  свой `save_post_<PT>` с nonce/autosave/caps, формы на фронте — CF7 или нативная форма

## 11. Шаблоны

- `archive-blog.php` — page template «Archive blog»: один шаблон для архива `blog` и рубрик
  `blog_cat` (`is_post_type_archive('blog') || is_tax('blog_cat')`) → `theme_output_blog_page_blocks()`
- `taxonomy-blog_cat.php` — рубрики блога (тоже `theme_output_blog_page_blocks()`)
- `single-blog.php` — статья (layout из `pages/single-blog/`)
- `page-blog.php` — статичная страница блога, если нужна

## 12. SCSS

- `assets/scss/pages/blog/` — архив; `pages/single-blog/` — статья (`_article.scss`: стили
  `.redactor` в контенте, изображения, цитаты); `pages/front/sections/_blog-section.scss`
- Модули: `_redactor.scss` (типографика контента: списки ul/ol, таблицы `.compare-table`),
  `modules/stats` (`.blog-card__stats single-blog__stats`), `_filter.scss` (табы-фильтры)

## 13. Подводные камни (проверено на практике)

1. **wp-ulike и `the_content()`** — см. раздел 4: без site-wide remove пустые записи на архивах
   кажутся «с контентом» → у карточек появляются лишние ссылки (has_content).
2. **Проверка контента карточки**: `get_the_ID()` → int; `instanceof WP_Post` на нём всегда false.
   Сначала `get_post($id)`, потом `setup_postdata` + `ob_start/the_content/ob_get_clean` +
   `wp_reset_postdata` + восстановление глобального `$post`.
3. **Сохранение общих дефолтов не должно затирать дефолты тела статьи** — переносить ключи
   `tolstenko_blog_content_defaults_schema()` из prev-опции (уже в `save.php` дефолтов).
4. Репитер в админке без JS-обработчика ключа и без `<template>` — кнопка молча ничего не делает.
5. `blog-tiles` берёт шапку из `blog_section_filters`, пока сам таб не сохранён (legacy-мерж) —
   не «сломалось», это фолбэк.
6. Мета-ключ `blog_card_text` совпадает со старым ACF-полем — значения с мигрированной базы
   подхватываются без конвертации.
7. `blog-related` и блоки тела — жёстко ограничивать в allowed_block_types, иначе редактор
   замусоривается.

## 14. Чек-лист проверки после развёртывания

1. `php -l` всем PHP; `node --check` blocks.js / section-blocks.js
2. CLI: `get_registered('my-theme/blog-section')` и `'my-theme/blog-tiles'` — YES;
   `render_block([...blog-tiles...])` — HTML с плиткой
3. HTTP: `/blog/` (архив), `/blog/<term>/` (рубрика), single blog, страница с блоком
   «Секция статей» — 200, без Fatal
4. Карточки: метка основной рубрики, время чтения, просмотры; пустая карточка без лишних ссылок
5. AJAX: фильтр и «Ещё» подгружают карточки; FAQ статьи редактируется с wp_editor
6. Комментарий: форма отправляется, попадает в очередь модерации, письмо уходит
7. В редакторе статьи — только блоки тела; на архиве статей — «Плитка статей», без неё — нет
