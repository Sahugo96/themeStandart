<?php
/**
 * Выпадающая панель «Услуги» (#header-services-panel, данные из WP-меню header_services / таксономии service_cat).
 */
defined('ABSPATH') || exit;

if (!function_exists('tolstenko_get_header_services_columns_html')) {
    return;
}

$html = tolstenko_get_header_services_columns_html();
if ($html === '') {
    return;
}

echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_* in helpers.
