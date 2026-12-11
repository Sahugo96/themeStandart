<?php

defined('ABSPATH') || exit;

set_query_var('team_data', theme_sc_merge_term_data('team', [
    'badge' => isset($attributes['badge']) ? $attributes['badge'] : '',
    'title' => isset($attributes['title']) ? $attributes['title'] : '',
    'text'  => isset($attributes['text']) ? $attributes['text'] : '',
]));

get_template_part('pages/sections/team');
set_query_var('team_data', []);
