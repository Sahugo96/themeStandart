<?php
// Глобальные переменные
require_once(dirname(__FILE__) . '/inc/consts.php');
// Фолбэк ACF (если плагин ACF не активен — не даём сайту упасть)
require_once(dirname(__FILE__) . '/inc/acf-fallback.php');
// Мета-поля члена команды (CPT teammate) без ACF
require_once(dirname(__FILE__) . '/inc/teammate-meta-boxes.php');
// «Команда»: выборки и выбор члена команды с учётом языка Polylang
require_once(dirname(__FILE__) . '/inc/teammate.php');
//Подключение стиоей и скриптов
require_once(dirname(__FILE__) . '/inc/enqueue.php');
//Базовые настройки
require_once(dirname(__FILE__) . '/inc/base.php');
// Панель «Услуги» в шапке (#header-services-panel)
require_once get_template_directory() . '/inc/header-services-panel.php';
//svg-fix
require_once(dirname(__FILE__) . '/inc/svg-fix.php');

// Очистка HTML-контента (kses-хелперы)
require_once(dirname(__FILE__) . '/inc/kses.php');

define('OPTION_ID', 63);

//Атрибуты изображений
require_once(dirname(__FILE__) . '/inc/get/Image.php');
//Атрибуты
require_once(dirname(__FILE__) . '/inc/get/Get.php');

//Отключаем автовывод Reading Time WP
require_once __DIR__ . '/inc/reading-time-acf.php';

// Отключаем автовывод просмотров и лайков в конце статьи блога
require_once __DIR__ . '/inc/blog-plugins-display.php';


require_once get_template_directory() . '/inc/admin-menu/cpt.php';
require_once get_template_directory() . '/inc/settings-i18n.php';
// Язык для архивов, AJAX/REST и правил URL (Polylang)
require_once get_template_directory() . '/inc/lang-helpers.php';
require_once get_template_directory() . '/inc/seo-section.php';
// Страница контактов: секции «Контакты», «Карты», «Реквизиты»
require_once get_template_directory() . '/inc/contacts.php';
// «Страница документа»: страница как статья + секция «Это ещё не конец»
require_once get_template_directory() . '/inc/document-page.php';
require_once get_template_directory() . '/inc/block-defaults-admin.php';
require_once get_template_directory() . '/inc/contact-data-admin.php';
require_once get_template_directory() . '/inc/case-metabox.php';
require_once get_template_directory() . '/inc/case-section.php';
require_once get_template_directory() . '/inc/review-metabox.php';
require_once get_template_directory() . '/inc/blog-metabox.php';
require_once get_template_directory() . '/inc/service-metabox.php';
require_once get_template_directory() . '/inc/page-h1-meta.php';
require_once get_template_directory() . '/inc/seo-empty-services.php';
require_once get_template_directory() . '/inc/primary-term-metabox.php';
// Рубрики услуг: поля блоков страницы-хаба (табы в редакторе терма + терм-мета)
require_once get_template_directory() . '/inc/service-category-blocks-fields.php';
require_once get_template_directory() . '/inc/blog/allowed-blocks.php';
// Статьи: хелперы, авторы, группы мета-полей, блоки тела, комментарии с модерацией
require_once get_template_directory() . '/inc/blog/helpers.php';
require_once get_template_directory() . '/inc/blog/authors-admin.php';
require_once get_template_directory() . '/inc/blog/metabox.php';
require_once get_template_directory() . '/inc/blog/faq-metabox.php';
require_once get_template_directory() . '/inc/blog/sliders-metabox.php';
require_once get_template_directory() . '/inc/blog/content-blocks.php';
require_once get_template_directory() . '/inc/blog/comment-mail.php';
require_once get_template_directory() . '/inc/blog/comment-queue.php';
require_once get_template_directory() . '/inc/blog/grid.php';
require_once get_template_directory() . '/inc/blog/blog-section.php';




require_once __DIR__ . '/inc/rewrite/primary-term-permalinks.php';
require_once __DIR__ . '/inc/rewrite/blog-rewrite.php';
require_once __DIR__ . '/inc/rewrite/service-rewrite.php';
require_once __DIR__ . '/inc/cf7/custom-elements.php';
require_once __DIR__ . '/inc/cf7/quiz-answers.php';

require_once __DIR__ . '/inc/ajax/blog-section.php';
require_once __DIR__ . '/inc/ajax/service-section.php';
require_once __DIR__ . '/inc/ajax/case-section.php';
require_once __DIR__ . '/inc/ajax/services-slider.php';

require_once __DIR__ . '/inc/ajax/blog-page.php';

require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/search.php';
