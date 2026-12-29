<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$out['services_terms_slider'] = array(
	'subtitle'       => tolstenko_kses_html( $raw['services_terms_slider']['subtitle'] ?? '' ),
	'title'          => tolstenko_kses_html( $raw['services_terms_slider']['title'] ?? '' ),
	'text'           => tolstenko_kses_html( $raw['services_terms_slider']['text'] ?? '' ),
	'posts_per_page' => isset( $raw['services_terms_slider']['posts_per_page'] ) ? (int) $raw['services_terms_slider']['posts_per_page'] : 6,
);
