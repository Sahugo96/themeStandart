<?php

defined('ABSPATH') || exit;

/**
 * Блок «Слайдер рубрик услуг» (my-theme/services-terms-slider) — 1в1 со «Слайдером услуг»,
 * только вместо выбора услуг — карточки рубрик service_cat (данные — из терм-меты рубрики).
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
