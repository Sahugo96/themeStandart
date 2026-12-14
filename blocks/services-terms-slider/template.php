<?php

defined('ABSPATH') || exit;

/**
 * Блок «Слайдер рубрик услуг» (my-theme/services-terms-slider) — 1в1 со «Слайдером услуг»,
 * на «Все решения» выводятся карточки рубрик service_cat (из терм-меты), по клику на рубрику в фильтре — её услуги.
 * В блоке задаются только подзаголовок, заголовок (HTML) и текст под заголовком.
 */

$attributes = isset($attributes) && is_array($attributes) ? $attributes : [];

set_query_var('services_terms_slider_data', [
    'subtitle' => isset($attributes['subtitle']) ? (string) $attributes['subtitle'] : '',
    'title'    => isset($attributes['title']) ? (string) $attributes['title'] : '',
    'text'     => isset($attributes['text']) ? (string) $attributes['text'] : '',
]);

get_template_part('pages/sections/services-cats-slider');
set_query_var('services_terms_slider_data', []);
