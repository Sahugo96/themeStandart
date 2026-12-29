<?php

defined('ABSPATH') || exit;

set_query_var('hero_stats_data', theme_sc_merge_term_data('hero-stats', [
    'items' => isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : [],
]));

get_template_part('pages/sections/hero-stats');
set_query_var('hero_stats_data', []);
