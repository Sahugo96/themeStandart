<?php

defined('ABSPATH') || exit;

set_query_var('blog_more_data', theme_sc_merge_term_data('blog-more', [
    'text' => isset($attributes['text']) ? $attributes['text'] : '',
    'url' => isset($attributes['url']) ? $attributes['url'] : '',
]));

get_template_part('pages/sections/blog-more');
set_query_var('blog_more_data', []);
