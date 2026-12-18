<?php

defined( 'ABSPATH' ) || exit;

function rw_is_empty_service( $post ) {
	$post = get_post( $post );
	if ( ! $post instanceof WP_Post || $post->post_type !== 'service' ) {
		return false;
	}
	if ( function_exists( 'theme_service_post_has_content' ) ) {
		return ! theme_service_post_has_content( $post );
	}
	return trim( (string) $post->post_content ) === '';
}

// noindex, follow для пустых услуг
add_filter( 'wpseo_robots', function ( $robots ) {
	if ( is_singular( 'service' ) && rw_is_empty_service( get_queried_object_id() ) ) {
		return 'noindex, follow';
	}
	return $robots;
} );

// убрать пустые услуги из sitemap Yoast
add_filter( 'wpseo_sitemap_entry', function ( $url, $type, $post ) {
	if ( $type === 'post' && rw_is_empty_service( $post ) ) {
		return false;
	}
	return $url;
}, 10, 3 );
