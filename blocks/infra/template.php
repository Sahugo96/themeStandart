<?php

defined('ABSPATH') || exit;

set_query_var('infra_data', theme_sc_merge_term_data('infra', [
    'subtitle'     => isset($attributes['subtitle']) ? $attributes['subtitle'] : '',
    'title'        => isset($attributes['title']) ? $attributes['title'] : '',
    'text'         => isset($attributes['text']) ? $attributes['text'] : '',
    'btn_text'     => isset($attributes['btn_text']) ? $attributes['btn_text'] : '',
    'items'        => isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : [],
]));

get_template_part('pages/sections/infra');
set_query_var('infra_data', []);
