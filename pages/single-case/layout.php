<?php

defined('ABSPATH') || exit;

/**
 * Макет кейса (single-case.php):
 * шапка + контент кейса → «Бесплатная консультация» → «Похожие кейсы».
 * Больше ничего не выводится.
 *
 * @var array $args { comments_cta: bool — не используется для кейсов }
 */

$args = isset($args) && is_array($args) ? $args : [];

get_template_part('pages/single-blog/sections/single-blog', null, [
    'body_html' => tolstenko_get_blog_body_html(get_the_ID()),
]);

// «Бесплатная консультация» — блок my-theme/consult.
get_template_part('pages/sections/consult');

// «Похожие кейсы» — секция case-section с мета-полями case_related_*.
$related = tolstenko_get_case_related_overrides();
if ($related !== null) {
    set_query_var('case_section_data', [
        'title' => $related['title'] !== '' ? $related['title'] : 'Похожие кейсы',
        'ids'   => $related['postIds'],
    ]);
    get_template_part('pages/sections/case-section');
    set_query_var('case_section_data', []);
}
