<?php

defined('ABSPATH') || exit;

set_query_var('documents_data', theme_sc_merge_term_data('documents', [
    'subtitle' => isset($attributes['subtitle']) ? $attributes['subtitle'] : '',
    'title'    => isset($attributes['title']) ? $attributes['title'] : '',
    'items'    => isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : [],
]));

get_template_part('pages/sections/documents');
set_query_var('documents_data', []);
