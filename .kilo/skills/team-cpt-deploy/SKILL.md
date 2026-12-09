---
name: team-cpt-deploy
description: Развёртывание всего, что связано с типом записи «Команда» (CPT teammate без таксономий, мета-поля члена команды с медиазагрузчиком и репитером ссылок, секция «Команда» со Splide, блок my-theme/team, дефолты блока, карточка в FAQ, авторы статей, синхронизация Polylang) в пустом WordPress-проекте по архитектуре темы themeStandart.
---

# Развёртывание типа записи «Команда» в пустом проекте

Каноническая реализация — тема **themeStandart** (RelocateWorld.local). Переносится весь комплекс
ниже, в указанном порядке. Пути относительно корня темы. Требует базы из скилла
`service-cpt-deploy` (общие хелперы: merge/kses/дефолты/ACF-фолбэк, страницы дефолтов,
`theme_sc_merge_term_data`) и хелперов контактов (картинки/иконки, раздел 9).

## 0. Константы и предпосылки (общие с service-cpt-deploy)

- `theme_section_merge_defaults()`, `theme_section_text_html()`, `tolstenko_get_block_defaults()`,
  `tolstenko_kses_html()`, `theme_get_field()` (ACF-фолбэк), `theme_current_lang()`
- Хелперы контактов (используются карточкой команды и FAQ):
  - `tolstenko_contact_get_image_attrs($attachment_id)` → `['url','srcset','sizes','alt']`
  - `tolstenko_contact_get_inline_svg($icon_id)` — инлайн-SVG иконки ссылки
  - `tolstenko_contact_resolve_icon_url($icon_id)` — URL-фолбэк, если SVG не отдался
- Блок-специфичный хелпер — `inc/teammate.php` (см. раздел 2).

## 1. CPT «teammate» — `inc/admin-menu/cpt.php`

Таксономий у «Команды» **нет**. Особенности относительно service/blog:

```php
add_action('init', 'register_teammate_cpt');
function register_teammate_cpt() {
    register_post_type('teammate', [
        'labels' => ['name' => 'Команда', 'singular_name' => 'Член команды',
            'add_new' => 'Добавить', 'add_new_item' => 'Добавить члена команды',
            'edit_item' => 'Редактировать', 'all_items' => 'Все члены команды'],
        'public' => true,
        'publicly_queryable' => true,   // свои страницы /teammate/<slug>/ есть (Polylang связывает переводы)
        'exclude_from_search' => true,  // но ссылок на них тема нигде не ставит
        'show_in_nav_menus' => false,   // нет в меню, поиске и карте сайта
        'menu_icon' => 'dashicons-groups', 'menu_position' => -4,
        'supports' => ['title'],        // только заголовок; всё остальное — мета-поля
        'show_in_rest' => true,
        'has_archive' => false,
        'rewrite' => ['slug' => 'teammate', 'with_front' => false],
    ]);
}

// Страниц «Команды» нет в карте сайта WordPress.
add_filter('wp_sitemaps_post_types', function ($post_types) {
    unset($post_types['teammate']);
    return $post_types;
});

// Убрать метабокс slug со всех кастомных типов (в т.ч. teammate).
add_action('admin_init', function () {
    remove_meta_box('slugdiv', 'teammate', 'normal');
});
```

После включения/отключения CPT — разовый `flush_rewrite_rules()` по флагу-опции (как
`theme_review_cpt_rewrite`).

## 2. Хелперы выборки и Polylang — `inc/teammate.php`

Отдельный файл (require в functions.php рядом с метабоксами). Полный состав:

- `theme_teammate_is_translated(): bool` — включён ли перевод типа в
  «Языки → Настройки → Типы записей и таксономии». Пока выключен — всё работает на одном языке.
- `theme_teammate_query(array $args = [], ?string $lang = null): array` — get_posts
  (`post_type teammate`, publish, `-1`, `orderby => ['menu_order'=>'ASC','date'=>'ASC']`,
  `no_found_rows`). **Критично**: при включённом переводе явно ставить
  `$args['lang'] = $lang ?? theme_current_lang()` и `$args['suppress_filters'] = false` —
  в AJAX, REST (превью блока) и админке Polylang иначе берёт язык из cookie/фильтра админки.
- `theme_teammate_id_for_lang(int $id, ?string $lang = null): int` — перевод записи, если есть;
  перевода нет, а запись на другом языке — `0` (вызывающий берёт фолбэк).
- `theme_teammate_first_id(?string $lang = null): int` — первый по порядку.
- `theme_teammate_resolve(int $teammate_id): int` — выбранный на текущем языке, иначе первый.
- `theme_teammate_name(int $teammate_id): string` — мета `teammate_name`, иначе заголовок записи.
- `theme_teammate_choices(string $lang = ''): array` — `ID => имя` для селектов админки.
- `theme_teammate_default_lang(): string` — язык **общих настроек** (`theme_settings_default_lang`,
  фолбэк `pll_default_language`), НЕ язык по умолчанию Polylang — им выбирают списки в табах,
  где выбор общий для языков.
- `pll_translate_post_meta` → `theme_teammate_translate_author_meta` — при создании перевода
  статьи мета `blog_author_id` (автор) заменяется ID перевода члена команды.

Синхронизация полей между переводами члена команды — `pll_copy_post_metas` в `cpt.php`:

```php
add_filter('pll_copy_post_metas', function ($metas, $sync, $from, $to, $lang) {
    if (get_post_type($from) !== 'teammate') { return $metas; }
    $shared = ['teammate_image_id', 'teammate_btn_url', 'teammate_links']; // фото, ссылки, соцсети
    $texts  = ['teammate_name', 'teammate_description', 'teammate_list', 'teammate_btn_text'];
    // $sync=false (создание перевода): копировать и тексты как черновик;
    // $sync=true (сохранение): переносить только общие поля.
    return array_values(array_unique(array_merge((array) $metas, $sync ? $shared : array_merge($shared, $texts))));
}, 10, 5);
```

## 3. Метабокс члена команды — `inc/teammate-meta-boxes.php` + `inc/js/teammate-meta.js`

Один метабокс «Данные члена команды» (normal) на `post_type=teammate`, поля:

| Мета | Поле | Санитизация |
|------|------|-------------|
| `teammate_name` | Имя (text) | `sanitize_text_field` |
| `teammate_image_id` | Фото (медиазагрузчик, hidden + превью + Выбрать/Удалить) | `(int)` |
| `teammate_list` | Список тегов — по одному в строке (textarea) | `sanitize_textarea_field` |
| `teammate_description` | Описание (textarea) | `sanitize_textarea_field` |
| `teammate_btn_text` / `teammate_btn_url` | Текст/ссылка кнопки | `sanitize_text_field` |
| `teammate_links` | Репитер ссылок: `icon_id` (SVG из медиабиблиотеки) + `title` + `link` | массив, см. ниже |

Требования к реализации:

- **Медиазагрузчик** — `admin_enqueue_scripts` только на `post.php`/`post-new.php` с
  `post_type=teammate`: `wp_enqueue_media()` + свой скрипт с зависимостями
  `['jquery','media-models','media-views','media-editor']`.
- **JS `inc/js/teammate-meta.js`** (jQuery): два `wp.media`-фрейма (фото; иконка с
  `library: {type:'image'}`), репитер ссылок — кнопка «Добавить ссылку» берёт HTML из
  `<div id="teammate-links-template" style="display:none">` с плейсхолдером `__INDEX__` и делает
  `$template.replace(/__INDEX__/g, index)` (классический шаблонный репитер, как в админке темы).
- **Сохранение** — `save_post_teammate`: `DOING_AUTOSAVE` + nonce `teammeta_nonce`
  (action `teammeta_save`) + `current_user_can('edit_post')`. Строка репитера сохраняется,
  если хотя бы одно из полей непустое (`icon_id || title || link`), иначе выбрасывается.
- На фронте пустые строки ссылок дополнительно фильтруются (строка без `link` — `continue`).

## 4. Блок Gutenberg `my-theme/team` — `blocks/team/`

- **block.json**: `apiVersion: 3`, `title: "Команда"`, `category: "tolstenko-general"`,
  `icon: "groups"`, `supports: {html:false, align:[wide,full], multiple:false}`,
  атрибуты-строки `badge` / `title` / `text` (дефолты `""`), `"render": "file:./template.php"`.
- **template.php** — по общей схеме блоков:

```php
set_query_var('team_data', theme_sc_merge_term_data('team', [
    'badge' => isset($attributes['badge']) ? $attributes['badge'] : '',
    'title' => isset($attributes['title']) ? $attributes['title'] : '',
    'text'  => isset($attributes['text']) ? $attributes['text'] : '',
]));
get_template_part('pages/sections/team');
```

  `theme_sc_merge_term_data('team', …)` даёт per-term перекрытие контента на страницах-хабах
  (терм-меты рубрик, см. service-cpt-deploy раздел 9 — файл общий, слаг блока просто добавляется).
- **Клиентская регистрация** — через конфиг секций (`inc/blocks/editor-config.php` →
  `assets/js/section-blocks.js`, не hand-written edit в blocks.js):

```php
[
    'name' => 'my-theme/team', 'title' => 'Команда', 'color' => '#2271b1',
    'hint' => 'Карточки — из записей «Команда» (CPT teammate). Заголовок/текст: если пусто — из админки',
    'defaultsKey' => 'team',
    'fields' => [
        ['attr' => 'badge', 'label' => 'Надзаголовок (бейдж)', 'type' => 'text'],
        ['attr' => 'title', 'label' => 'Заголовок (HTML, акцент — <span>)', 'type' => 'text'],
        ['attr' => 'text',  'label' => 'Текст', 'type' => 'textarea'],
    ],
],
```

  Плейсхолдеры контролов — из `themeBlockDefaults` (`inc/blocks/editor-assets.php`, ключ `team`).

## 5. Секция фронта — `pages/sections/team.php`

Данные: `tolstenko_get_block_defaults('team')` (схема дефолтов) + `get_query_var('team_data')`
+ `theme_section_merge_defaults()` — «непустое перекрывает, пустое не затирает». **Маппинг**:
блок и таб дефолтов хранят надзаголовок как `badge`, шаблон — как `subtitle` (swap в шаблоне).

- Если членов команды нет **и** заголовок пуст — секция не выводится (`return`).
- Шапка: `.team__top.section-top` — badge (`.section-subtitle`), title (`.section-title`,
  HTML c `<span>`), text (`.section-text`, `theme_section_text_html`).
- Слайдер: `.team__splide.splide.load-on-vissible--js` + `id="team-container"`,
  `data-module="./libs/splide.min.js,./modules/teamSplideInit.js"`,
  `data-css="<?= THEME_PATH; ?>/assets/css/libs/splide-core.min.css"`. **Без стрелок** —
  только `.splide__bottom > .splide__pagination`.
- Карточка `.team__item.br-30.fade-in-element.splide__slide`:
  - head: фото (`teammate_image_id` → `tolstenko_contact_get_image_attrs`, srcset, alt=имя)
    + имя `theme_teammate_name()` + теги — строки `teammate_list` (split по переносам, filter trim);
  - описание — `nl2br(esc_html())`, класс `reg-par-14-20`;
  - низ (если есть): кнопка `.default-btn` (href `btn_url` или `#modal`) + ссылки
    `.team__item-link` (target `_blank` rel `noopener noreferrer`, инлайн-SVG через
    `tolstenko_contact_get_inline_svg`, фолбэк `<img>` через `tolstenko_contact_resolve_icon_url`,
    подпись `.team__item-link-title`).

## 6. Splide-инициализация — `assets/js/modules/teamSplideInit.js`

```js
new Splide(".team__splide", {
  perPage: 3, perMove: 1, gap: "20px",
  arrows: false, pagination: true, updateOnMove: true,
  breakpoints: { "991.9": { perPage: 1, perMove: 1, gap: "20px" } },
}).mount();
```

Фильтра/AJAX у секции нет — destroy/reinit не нужен.

## 7. Дефолты блока (админка «Дефолты блоков → Секции лендинга»)

`inc/block-defaults/sections/team/`: `schema.php` (badge/title/text) + `panel.php`
(`.tolstenko-df-panel[data-panel="team"][data-group="landing"]`, поля
`tolstenko_block_defaults[team][…]`, репитеров нет) + `save.php` (`tolstenko_kses_html`).
Ключ `team` → таб «Команда» в группе `landing` в `inc/block-defaults/sections.php`.
Языковая вариация — по общей схеме настроек (FULL/пост-ключи), здесь post-ID ключей нет.

## 8. Карточка члена команды в FAQ

- **Дефолты** — таб `faq` (`inc/block-defaults/sections/faq/`): в schema/save добавить
  `teammate_id` (int, `0` = первый по порядку); в `panel.php` — селект
  `tolstenko_block_defaults[faq][teammate_id]` со списком
  `theme_teammate_choices(theme_teammate_default_lang())` (выбор общий для языков:
  список основного языка, на фронте выводится перевод) и подписью «Сначала добавьте записи
  в разделе „Команда"», если список пуст.
- **Фронт** — `pages/sections/faq.php`: `theme_teammate_resolve($teammate_id)` → карточка
  `.faq__teammate.br-20` (аватар, имя, теги из `teammate_list`, телефон/Telegram — из таба).
- В редакторе FAQ-блок (`assets/js/blocks.js`) teammate_id **не имеет** — карточка
  настраивается только в админке (дефолты).

## 9. Авторы статей — это члены команды

Отдельных авторов нет: `inc/blog/authors-admin.php`.

- Константа `TOLSTENKO_BLOG_DEFAULT_AUTHOR_OPTION = 'tolstenko_blog_default_teammate'` —
  автор статей по умолчанию.
- `tolstenko_blog_teammate_to_person($teammate_id)` → массив «персоны»:
  `photo` = `teammate_image_id`, `name` = `theme_teammate_name()`, подпись = **первая строка**
  `teammate_list`, `description` = `teammate_description`; ID прогоняется через
  `theme_teammate_id_for_lang` (перевод/язык).
- Автор по умолчанию: `tolstenko_get_blog_default_author_id()` → `theme_teammate_resolve(опция)`.
- Метабокс статьи (см. blog-cpt-deploy раздел 3): селект автора — записи `teammate`
  (`get_post_type($author) === 'teammate'`), мета `blog_author_id`.
- Экран «Авторы блога» в админке: список персон из `theme_teammate_choices()`, ссылка
  «Добавить члена команды» (`post-new.php?post_type=teammate`), выбор дефолтного автора;
  если команды нет — заглушка с призывом добавить.
- **Общие для языков ID**: `teammate_id`, `blog_author_id`, `post_id(s)` входят в
  `theme_settings_post_id_keys()` (`inc/settings-i18n.php`) — хранятся в опции основного языка
  и не переводятся; миграция дефолтного автора — `theme_settings_ru_post_id()`.

## 10. Список для блоков редактора — `inc/blocks/editor-assets.php`

`theme_get_teammates_for_block_editor(): array<int,array{id,label}>` — оборачивает
`theme_teammate_choices(theme_get_editor_post_lang() ?? theme_teammate_default_lang())`
(члены команды — на языке **редактируемой страницы**). Кладётся в карту постов под ключом
`'teammate'` (`theme_get_posts_for_block_editor` даёт `blog`, `case`; teammate — отдельным
ключом) — используется полями типа `posts` в редакторе блоков.

## 11. SCSS

- `assets/scss/pages/front/sections/_team.scss` + импорт в `style.scss`:
  `.team` (`&__top` по центру, max-width 650px на десктопе; `&__item` — тёмная карточка
  `var(--dark-bg-plank-color)`, `br-30`, column-flex; `&__item-img/img`, `&__item-name`,
  `&__item-tags/-tag`, `&__item-text`, `&__item-btn`, `&__item-links/-link/-link-title`).
- Стили карточки в FAQ — в `_faq.scss` (`.faq__teammate`, `__teammate-head/-avatar/-info/-name/-tags/-tag`).
- Модули `.splide__pagination`, `.section-top/-subtitle/-title/-text`, `.default-btn`,
  `.br-20/.br-30`, `reg-par-14-20`, `load-on-vissible--js`, `fade-in-element` — общие, уже есть.

## 12. Подводные камни (проверено на практике)

1. **`theme_teammate_query` без явного `lang` + `suppress_filters=false`** — в AJAX/REST/админке
   Polylang подставляет язык из cookie или фильтра админки → карточки «не того языка» или пусто.
2. **`teammate_id`/`blog_author_id` — общие для языков**: их нельзя хранить поязычно;
   резолв перевода — только через `theme_teammate_resolve()`/`theme_teammate_id_for_lang()`.
3. Репитер ссылок метабокса — шаблон `#teammate-links-template` с `__INDEX__` и
   `replace(/__INDEX__/g, index)`; без шаблона/замены кнопка «Добавить» молча ничего не делает
   (та же ловушка, что у репитеров дефолтов).
4. Пустая строка репитера сохраняется, только если хоть одно поле непустое; на фронте строки
   без `link` выбрасываются.
5. Кнопка карточки без `teammate_btn_url` → `#modal` (якорь модалки консультации).
6. Секция скрывается только при **одновременном** отсутствии членов команды и заголовка —
   дефолтный заголовок из таба «Команда» держит секцию видимой даже без записей (тогда шапка
   без слайдера).
7. `supports => ['title']` — контента записи нет, `the_content()` для teammate не использовать;
   всё через меты.
8. Страницы `/teammate/<slug>/` существуют (publicly_queryable), но тема нигде не ставит на них
   ссылок и исключает их из поиска/карты сайта — не «сломалось», это намеренно (нужны Polylang
   для связи переводов).
9. `menu_position -4` совпадает у blog/review/teammate — WordPress разрулит, конфликтов нет.

## 13. Чек-лист проверки после развёртывания

1. `php -l` по всем PHP; `node --check` для `teammate-meta.js` и `teamSplideInit.js`
2. CLI: `get_registered('my-theme/team')` — YES; `render_block(['my-theme/team',…])` — HTML
   секции со слайдером
3. HTTP: страница с блоком «Команда» — 200, без Fatal; `/teammate/<slug>/` открывается,
   но нигде не линкуется
4. Метабокс: фото через медиазагрузчик, «Добавить ссылку» добавляет строку, строки
   сохраняются/чистятся, slugdiv скрыт
5. Секция: карточки на языке страницы; без записей и заголовка — секция скрыта
6. FAQ: карточка выбранного члена команды (или первого по порядку); на другом языке — перевод
7. Статья: автор — член команды, дефолтный автор подставляется; при создании перевода статьи
   `blog_author_id` указывает на перевод члена команды
8. Polylang: при создании перевода члена команды копируются и общие поля, и тексты (черновик);
   при пересохранении — только общие (фото, ссылки)
