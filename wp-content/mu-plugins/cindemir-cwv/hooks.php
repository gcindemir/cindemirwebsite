<?php
/**
 * WordPress hooks for Core Web Vitals LCP.
 */

defined( 'ABSPATH' ) || exit;

function cindemir_cwv_is_privileged(): bool {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return true;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return true;
	}
	if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
		return true;
	}
	if ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	return str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' );
}

add_action( 'wp', 'cindemir_cwv_buffer_start', -4 );
add_action( 'template_redirect', 'cindemir_cwv_buffer_start', 5 );
function cindemir_cwv_buffer_start(): void {
	if ( cindemir_cwv_is_privileged() ) {
		return;
	}
	if ( function_exists( 'is_feed' ) && is_feed() ) {
		return;
	}
	if ( function_exists( 'is_robots' ) && is_robots() ) {
		return;
	}
	static $started = false;
	if ( $started ) {
		return;
	}
	$started = true;
	ob_start( 'cindemir_cwv_buffer_html' );
}

function cindemir_cwv_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	return cindemir_cwv_transform_html( $html );
}

add_filter( 'rocket_buffer', 'cindemir_cwv_buffer_html', 100 );

add_filter( 'style_loader_tag', 'cindemir_cwv_style_loader_tag', 20, 4 );
/**
 * @param string $html
 * @param string $handle
 * @param string $href
 * @param string $media
 */
function cindemir_cwv_style_loader_tag( $html, $handle = '', $href = '', $media = 'all' ) {
	if ( ! is_string( $html ) || $html === '' || ! is_string( $href ) ) {
		return $html;
	}
	if ( cindemir_cwv_is_privileged() ) {
		return $html;
	}
	if ( ! cindemir_cwv_should_async_href( $href ) ) {
		return $html;
	}
	return cindemir_cwv_async_css( $html );
}
