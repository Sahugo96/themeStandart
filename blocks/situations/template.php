<?php

defined('ABSPATH') || exit;

set_query_var('situations_data', theme_sc_merge_term_data('situations', [
    'badge' => isset($attributes['badge']) ? $attributes['badge'] : '',
    'title' => isset($attributes['title']) ? $attributes['title'] : '',
    'items' => isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : [],
]));

get_template_part('pages/sections/situations');
set_query_var('situations_data', []);
