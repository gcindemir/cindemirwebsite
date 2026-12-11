<?php
/**
 * Plugin Name: Cindemir Numeric Slug Redirects
 * Description: 301 WordPress numeric post slugs to meaningful URLs without deleting the posts. Batch 2 only (not uncategorized).
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_NUMSLUG_HOME = 'https://cindemir.av.tr';

/**
 * Numeric request path (no trailing slash) => pretty path (with trailing slash).
 *
 * Live sitemap + REST (9 Dec 2026): only two numeric post slugs exist.
 * PR #8 already maps the same two keep URLs inside the landings plugin; this
 * dedicated plugin uses the same targets so both PRs are idempotent. Do not
 * copy #8's trafik/foreigners 301s or tenfiz noindex.
 *
 * @return array<string, string>
 */
function cindemir_numslug_redirects(): array {
	return array(
		'/3210-2'    => '/escrow-ve-oyun-hesabi-transferi/',
		'/en/2433-2' => '/en/liaison-office-establishment-in-turkey/',
		'/2433-2'    => '/en/liaison-office-establishment-in-turkey/',
	);
}

/**
 * Pretty path (no trailing slash) => existing post_name, so the 301 target 200s
 * without a WP-admin slug change.
 *
 * @return array<string, string>
 */
function cindemir_numslug_aliases(): array {
	return array(
		'/escrow-ve-oyun-hesabi-transferi'            => '3210-2',
		'/en/liaison-office-establishment-in-turkey' => '2433-2',
	);
}

function cindemir_numslug_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_numslug_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = untrailingslashit( $path );
	}
	return $path;
}

function cindemir_numslug_home(): string {
	if ( function_exists( 'home_url' ) ) {
		$home = home_url();
		if ( is_string( $home ) && $home !== '' ) {
			return untrailingslashit( $home );
		}
	}
	return CINDEMIR_NUMSLUG_HOME;
}

function cindemir_numslug_is_privileged(): bool {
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

add_action( 'template_redirect', 'cindemir_numslug_do_redirects', 0 );
function cindemir_numslug_do_redirects(): void {
	if ( cindemir_numslug_is_privileged() ) {
		return;
	}

	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
	if ( $method !== 'GET' && $method !== 'HEAD' ) {
		return;
	}

	$key = cindemir_numslug_path_key( cindemir_numslug_request_path() );
	$map = cindemir_numslug_redirects();
	if ( ! isset( $map[ $key ] ) ) {
		return;
	}

	$dest  = cindemir_numslug_home() . $map[ $key ];
	$query = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_QUERY );
	if ( is_string( $query ) && $query !== '' ) {
		$dest .= '?' . $query;
	}

	wp_safe_redirect( $dest, 301 );
	exit;
}

add_filter( 'request', 'cindemir_numslug_alias_query' );
function cindemir_numslug_alias_query( $vars ) {
	$key     = cindemir_numslug_path_key( cindemir_numslug_request_path() );
	$aliases = cindemir_numslug_aliases();
	if ( ! isset( $aliases[ $key ] ) ) {
		return $vars;
	}
	if ( ! is_array( $vars ) ) {
		$vars = array();
	}
	$vars['name']      = $aliases[ $key ];
	$vars['post_type'] = 'post';
	unset( $vars['error'], $vars['pagename'], $vars['page'] );
	return $vars;
}

add_filter( 'redirect_canonical', 'cindemir_numslug_stop_pretty_canonical', 1, 2 );
function cindemir_numslug_stop_pretty_canonical( $redirect_url, $requested_url ) {
	$path = (string) wp_parse_url( (string) $requested_url, PHP_URL_PATH );
	$key  = cindemir_numslug_path_key( $path );
	if ( isset( cindemir_numslug_aliases()[ $key ] ) ) {
		return false;
	}
	return $redirect_url;
}

add_filter( 'post_link', 'cindemir_numslug_pretty_permalink', 10, 2 );
add_filter( 'post_type_link', 'cindemir_numslug_pretty_permalink', 10, 2 );
function cindemir_numslug_pretty_permalink( $permalink, $post ) {
	if ( ! is_object( $post ) || empty( $post->post_name ) ) {
		return $permalink;
	}
	$pretty = array_search( (string) $post->post_name, cindemir_numslug_aliases(), true );
	if ( $pretty === false ) {
		return $permalink;
	}
	return cindemir_numslug_home() . $pretty . '/';
}

add_filter( 'wpseo_sitemap_entry', 'cindemir_numslug_sitemap_entry', 11, 3 );
function cindemir_numslug_sitemap_entry( $url, $type, $object ) {
	if ( ! is_array( $url ) || empty( $url['loc'] ) || ! is_string( $url['loc'] ) ) {
		return $url;
	}
	$path = wp_parse_url( $url['loc'], PHP_URL_PATH );
	if ( ! is_string( $path ) ) {
		return $url;
	}
	$key = cindemir_numslug_path_key( $path );
	$map = cindemir_numslug_redirects();
	if ( isset( $map[ $key ] ) ) {
		$url['loc'] = cindemir_numslug_home() . $map[ $key ];
	}
	return $url;
}

add_filter( 'wpseo_canonical', 'cindemir_numslug_canonical' );
add_filter( 'wpseo_opengraph_url', 'cindemir_numslug_canonical' );
function cindemir_numslug_canonical( $canonical ) {
	$key = cindemir_numslug_path_key( cindemir_numslug_request_path() );
	$map = cindemir_numslug_redirects();
	if ( isset( $map[ $key ] ) ) {
		return cindemir_numslug_home() . $map[ $key ];
	}
	if ( isset( cindemir_numslug_aliases()[ $key ] ) ) {
		return cindemir_numslug_home() . $key . '/';
	}
	return $canonical;
}

add_filter( 'wp_robots', 'cindemir_numslug_robots' );
function cindemir_numslug_robots( $robots ) {
	if ( ! is_array( $robots ) ) {
		return $robots;
	}
	$key = cindemir_numslug_path_key( cindemir_numslug_request_path() );
	if ( isset( cindemir_numslug_redirects()[ $key ] ) ) {
		$robots['noindex']  = true;
		$robots['follow']   = true;
		$robots['nofollow'] = false;
	}
	return $robots;
}
