<?php
/**
 * Plugin Name: Cindemir Duplicate -2 Redirects
 * Description: 301 WordPress -2 duplicate posts to the stronger URL. Batch 1 only (not numeric slugs, not uncategorized).
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_DUP2_HOME = 'https://cindemir.av.tr';

/**
 * 301 map: request path without trailing slash => destination path (with trailing slash).
 *
 * Inventory (2026-12-09, live sitemap + REST):
 * - foreigners-and-international-protection-in-turkey-2: skipped — already in PR #8, same keep URL.
 * - olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2: not redirected — different article
 *   (5-gram Jaccard ~0.005), both compensation posts. PR #8 would 301 this; do not copy.
 * - RU …-sudov vs …-sudov-2: Germany vs Austria, not a copy. Keep both.
 * - Already-canonical -2 (anonim şirket, promissory notes, EU AI Act, ZH hotel posts,
 *   hukuki mütalaa TR): non-2 already 301s here. Keep -2.
 * - /3210-2/ and /en/2433-2/: later numeric-slug batch.
 *
 * @return array<string, string>
 */
function cindemir_dup2_redirects(): array {
	return array(
		// EN short slug is a WPML language mix (live 301s /en/… to the RU post).
		// Keep /en/nominee-director-in-turkey-2/ (English post ID 3161).
		'/en/nominee-director-in-turkey' => '/en/nominee-director-in-turkey-2/',
	);
}

function cindemir_dup2_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_dup2_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = untrailingslashit( $path );
	}
	return $path;
}

function cindemir_dup2_home(): string {
	if ( function_exists( 'home_url' ) ) {
		$home = home_url();
		if ( is_string( $home ) && $home !== '' ) {
			return untrailingslashit( $home );
		}
	}
	return CINDEMIR_DUP2_HOME;
}

function cindemir_dup2_is_privileged(): bool {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return true;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return true;
	}
	if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
		return true;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST && function_exists( 'is_user_logged_in' ) && is_user_logged_in() ) {
		return true;
	}
	if ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' ) ) {
		return true;
	}
	return false;
}

/**
 * Fire on init (before WPML) and template_redirect so /en/nominee-director-in-turkey
 * is not sent to the Russian post.
 */
add_action( 'init', 'cindemir_dup2_do_redirects', 0 );
add_action( 'template_redirect', 'cindemir_dup2_do_redirects', 0 );
function cindemir_dup2_do_redirects(): void {
	static $done = false;
	if ( $done || cindemir_dup2_is_privileged() ) {
		return;
	}

	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
	if ( $method !== 'GET' && $method !== 'HEAD' ) {
		return;
	}

	$key = cindemir_dup2_path_key( cindemir_dup2_request_path() );
	$map = cindemir_dup2_redirects();
	if ( ! isset( $map[ $key ] ) ) {
		return;
	}

	$done = true;
	$dest = cindemir_dup2_home() . $map[ $key ];
	$query = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_QUERY );
	if ( is_string( $query ) && $query !== '' ) {
		$dest .= '?' . $query;
	}

	wp_safe_redirect( $dest, 301 );
	exit;
}

add_filter( 'wpseo_sitemap_entry', 'cindemir_dup2_sitemap_entry', 11, 3 );
function cindemir_dup2_sitemap_entry( $url, $type, $object ) {
	if ( ! is_array( $url ) || empty( $url['loc'] ) || ! is_string( $url['loc'] ) ) {
		return $url;
	}
	$path = wp_parse_url( $url['loc'], PHP_URL_PATH );
	if ( ! is_string( $path ) ) {
		return $url;
	}
	$key = cindemir_dup2_path_key( $path );
	if ( isset( cindemir_dup2_redirects()[ $key ] ) ) {
		return false;
	}
	return $url;
}

add_filter( 'wp_robots', 'cindemir_dup2_robots' );
function cindemir_dup2_robots( $robots ) {
	if ( ! is_array( $robots ) ) {
		return $robots;
	}
	$key = cindemir_dup2_path_key( cindemir_dup2_request_path() );
	if ( isset( cindemir_dup2_redirects()[ $key ] ) ) {
		$robots['noindex']  = true;
		$robots['follow']   = true;
		$robots['nofollow'] = false;
	}
	return $robots;
}

add_filter( 'wpseo_canonical', 'cindemir_dup2_canonical' );
add_filter( 'wpseo_opengraph_url', 'cindemir_dup2_canonical' );
function cindemir_dup2_canonical( $canonical ) {
	$key = cindemir_dup2_path_key( cindemir_dup2_request_path() );
	$map = cindemir_dup2_redirects();
	if ( ! isset( $map[ $key ] ) ) {
		return $canonical;
	}
	return cindemir_dup2_home() . $map[ $key ];
}
