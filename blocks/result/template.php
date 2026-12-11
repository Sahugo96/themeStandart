<?php

defined('ABSPATH') || exit;

set_query_var('result_data', theme_sc_merge_term_data('result', [
    'subtitle' => isset($attributes['subtitle']) ? $attributes['subtitle'] : '',
    'title'    => isset($attributes['title']) ? $attributes['title'] : '',
    'items'    => isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : [],
]));

get_template_part('pages/sections/result');
set_query_var('result_data', []);
