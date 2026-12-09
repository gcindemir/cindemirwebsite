<?php
/**
 * Plugin Name: Cindemir Uncategorized Archives
 * Description: 301 uncategorized-* category archives to the articles hub. Does not delete or recategorize posts.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_UNCAT_HOME = 'https://cindemir.av.tr';

/**
 * Articles hub per language prefix (empty = TR).
 *
 * @return array<string, string>
 */
function cindemir_uncat_hubs(): array {
	return array(
		''   => '/makaleler/',
		'en' => '/en/articles/',
		'ru' => '/ru/articles-ru/',
		'zh' => '/zh/articles-zh/',
	);
}

/**
 * True when the path is an uncategorized-* category archive (including
 * pagination and a child term under that parent).
 */
function cindemir_uncat_is_archive_path( string $path ): bool {
	$key = cindemir_uncat_path_key( $path );
	return (bool) preg_match(
		'#^/(?:(?:en|ru|zh)/)?category/uncategorized(?:-[a-z]+)*(?:/[^/]+)*(?:/page/\d+)?$#',
		$key
	);
}

function cindemir_uncat_hub_for_path( string $path ): string {
	$key  = cindemir_uncat_path_key( $path );
	$lang = '';
	if ( preg_match( '#^/(en|ru|zh)/#', $key, $m ) ) {
		$lang = $m[1];
	}
	$hubs = cindemir_uncat_hubs();
	return $hubs[ $lang ] ?? $hubs[''];
}

function cindemir_uncat_is_uncategorized_slug( string $slug ): bool {
	return str_starts_with( $slug, 'uncategorized' );
}

function cindemir_uncat_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_uncat_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = untrailingslashit( $path );
	}
	return $path;
}

function cindemir_uncat_home(): string {
	if ( function_exists( 'home_url' ) ) {
		$home = home_url();
		if ( is_string( $home ) && $home !== '' ) {
			return untrailingslashit( $home );
		}
	}
	return CINDEMIR_UNCAT_HOME;
}

function cindemir_uncat_is_privileged(): bool {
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

add_action( 'template_redirect', 'cindemir_uncat_do_redirects', 0 );
function cindemir_uncat_do_redirects(): void {
	if ( cindemir_uncat_is_privileged() ) {
		return;
	}

	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
	if ( $method !== 'GET' && $method !== 'HEAD' ) {
		return;
	}

	$path = cindemir_uncat_request_path();
	if ( ! cindemir_uncat_is_archive_path( $path ) ) {
		return;
	}

	$dest  = cindemir_uncat_home() . cindemir_uncat_hub_for_path( $path );
	$query = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_QUERY );
	if ( is_string( $query ) && $query !== '' ) {
		$dest .= '?' . $query;
	}

	wp_safe_redirect( $dest, 301 );
	exit;
}

add_filter( 'wpseo_sitemap_entry', 'cindemir_uncat_sitemap_entry', 11, 3 );
function cindemir_uncat_sitemap_entry( $url, $type, $object ) {
	if ( $type === 'term' && is_object( $object ) && ! empty( $object->slug ) ) {
		if ( cindemir_uncat_is_uncategorized_slug( (string) $object->slug ) ) {
			return false;
		}
	}
	if ( is_array( $url ) && ! empty( $url['loc'] ) && is_string( $url['loc'] ) ) {
		$path = wp_parse_url( $url['loc'], PHP_URL_PATH );
		if ( is_string( $path ) && cindemir_uncat_is_archive_path( $path ) ) {
			return false;
		}
	}
	return $url;
}

add_filter( 'wp_robots', 'cindemir_uncat_robots' );
function cindemir_uncat_robots( $robots ) {
	if ( ! is_array( $robots ) ) {
		return $robots;
	}
	if ( cindemir_uncat_is_archive_path( cindemir_uncat_request_path() ) ) {
		$robots['noindex']  = true;
		$robots['follow']   = true;
		$robots['nofollow'] = false;
		return $robots;
	}
	if ( function_exists( 'is_category' ) && is_category() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->slug ) && cindemir_uncat_is_uncategorized_slug( (string) $term->slug ) ) {
			$robots['noindex']  = true;
			$robots['follow']   = true;
			$robots['nofollow'] = false;
		}
	}
	return $robots;
}

add_filter( 'wpseo_canonical', 'cindemir_uncat_canonical' );
add_filter( 'wpseo_opengraph_url', 'cindemir_uncat_canonical' );
function cindemir_uncat_canonical( $canonical ) {
	$path = cindemir_uncat_request_path();
	if ( ! cindemir_uncat_is_archive_path( $path ) ) {
		return $canonical;
	}
	return cindemir_uncat_home() . cindemir_uncat_hub_for_path( $path );
}
