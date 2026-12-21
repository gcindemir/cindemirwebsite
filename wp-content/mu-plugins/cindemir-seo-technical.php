<?php
/**
 * Plugin Name: Cindemir Technical SEO
 * Description: Canonical language homepages, schema cleanup, robots, REST hardening, ads.txt, favicon, RSS, and security headers for cindemir.av.tr.
 * Version: 1.1.4
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_SEO_HOME = 'https://cindemir.av.tr';

/**
 * Front-page slugs WPML/Yoast currently expose instead of language roots.
 *
 * @return array<string, string> decoded path without trailing slash => language root
 */
function cindemir_seo_home_path_map(): array {
	return array(
		'/en/home-2'        => '/en/',
		'/ru/homepage-ru'   => '/ru/',
		'/zh/首页'           => '/zh/',
	);
}

function cindemir_seo_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_seo_site_home(): string {
	$home = get_option( 'home' );
	if ( is_string( $home ) && $home !== '' ) {
		return untrailingslashit( $home );
	}
	return CINDEMIR_SEO_HOME;
}

function cindemir_seo_absolute( string $path ): string {
	if ( $path !== '' && $path[0] !== '/' ) {
		$path = '/' . $path;
	}
	return cindemir_seo_site_home() . $path;
}

function cindemir_seo_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = untrailingslashit( $path );
	}
	return $path;
}

/**
 * Rewrite ugly language-homepage permalinks to /en/, /ru/, /zh/.
 */
function cindemir_seo_rewrite_home_url( $url ) {
	if ( ! is_string( $url ) || $url === '' ) {
		return $url;
	}

	$parts = wp_parse_url( $url );
	if ( ! is_array( $parts ) || empty( $parts['path'] ) ) {
		return $url;
	}

	$key = cindemir_seo_path_key( (string) $parts['path'] );
	$map = cindemir_seo_home_path_map();
	if ( ! isset( $map[ $key ] ) ) {
		return $url;
	}

	$parts['path'] = $map[ $key ];
	return cindemir_seo_build_url( $parts );
}

/**
 * @param array<string, mixed> $parts
 */
function cindemir_seo_build_url( array $parts ): string {
	$scheme = isset( $parts['scheme'] ) ? $parts['scheme'] . '://' : '';
	$host   = $parts['host'] ?? '';
	$port   = isset( $parts['port'] ) ? ':' . $parts['port'] : '';
	$user   = $parts['user'] ?? '';
	$pass   = isset( $parts['pass'] ) ? ':' . $parts['pass'] : '';
	$auth   = $user !== '' ? $user . $pass . '@' : '';
	$path   = $parts['path'] ?? '';
	$query  = isset( $parts['query'] ) ? '?' . $parts['query'] : '';
	$frag   = isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '';
	return $scheme . $auth . $host . $port . $path . $query . $frag;
}

function cindemir_seo_language_root_target( string $path ): ?string {
	$key = cindemir_seo_path_key( $path );
	$map = cindemir_seo_home_path_map();
	if ( isset( $map[ $key ] ) ) {
		return $map[ $key ];
	}
	if ( preg_match( '#^/(en|ru|zh)$#', $key, $m ) ) {
		return '/' . $m[1] . '/';
	}
	return null;
}

function cindemir_seo_path_language( string $path ): ?string {
	if ( preg_match( '#^/(en|ru|zh)(/|$)#', $path, $m ) ) {
		return $m[1];
	}
	return null;
}

function cindemir_seo_is_front_request(): bool {
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return true;
	}
	$path = cindemir_seo_request_path();
	$key  = cindemir_seo_path_key( $path );
	if ( $key === '/' || isset( cindemir_seo_home_path_map()[ $key ] ) ) {
		return true;
	}
	return (bool) preg_match( '#^/(en|ru|zh)/?$#', $path );
}

function cindemir_seo_services_url(): string {
	$lang = defined( 'ICL_LANGUAGE_CODE' ) ? ICL_LANGUAGE_CODE : 'tr';
	$map  = array(
		'tr' => '/hizmetlerimiz/',
		'en' => '/en/services/',
		'ru' => '/ru/services-ru/',
		'zh' => '/zh/services-zn/',
	);
	$path = $map[ $lang ] ?? $map['tr'];
	return cindemir_seo_absolute( $path );
}

function cindemir_seo_is_privileged_request(): bool {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return true;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST && is_user_logged_in() ) {
		return true;
	}
	if ( is_user_logged_in() ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' ) ) {
		return true;
	}
	return false;
}

add_action( 'init', 'cindemir_seo_early_static_responses', 0 );
function cindemir_seo_early_static_responses(): void {
	$path = cindemir_seo_request_path();

	if ( $path === '/ads.txt' ) {
		status_header( 404 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		header( 'Cache-Control: public, max-age=86400' );
		echo "# This site does not sell advertising inventory.\n";
		exit;
	}

	if ( isset( $_GET['author'] ) && ! is_admin() ) {
		wp_safe_redirect( cindemir_seo_absolute( '/' ), 301 );
		exit;
	}
}

add_action( 'init', 'cindemir_seo_replace_favicon_handler', 1 );
function cindemir_seo_replace_favicon_handler(): void {
	remove_action( 'do_faviconico', 'do_favicon' );
	add_action( 'do_faviconico', 'cindemir_seo_serve_favicon' );
}

function cindemir_seo_serve_favicon(): void {
	$icon_id = (int) get_option( 'site_icon' );
	if ( $icon_id > 0 ) {
		$file = get_attached_file( $icon_id );
		if ( is_string( $file ) && $file !== '' && is_readable( $file ) ) {
			$type = function_exists( 'mime_content_type' ) ? mime_content_type( $file ) : 'image/png';
			if ( ! is_string( $type ) || $type === '' ) {
				$type = 'image/png';
			}
			status_header( 200 );
			header( 'Content-Type: ' . $type );
			header( 'Cache-Control: public, max-age=31536000, immutable' );
			header( 'Content-Length: ' . (string) filesize( $file ) );
			readfile( $file );
			exit;
		}

		$meta = wp_get_attachment_metadata( $icon_id );
		if ( is_array( $meta ) && ! empty( $meta['sizes']['32']['file'] ) ) {
			$base = trailingslashit( dirname( (string) get_attached_file( $icon_id ) ) );
			$file = $base . $meta['sizes']['32']['file'];
			if ( is_readable( $file ) ) {
				$type = function_exists( 'mime_content_type' ) ? (string) mime_content_type( $file ) : 'image/png';
				status_header( 200 );
				header( 'Content-Type: ' . $type );
				header( 'Cache-Control: public, max-age=31536000, immutable' );
				header( 'Content-Length: ' . (string) filesize( $file ) );
				readfile( $file );
				exit;
			}
		}
	}

	$known = WP_CONTENT_DIR . '/uploads/2020/01/cropped-logoicon-1-1-150x150.webp';
	if ( is_readable( $known ) ) {
		status_header( 200 );
		header( 'Content-Type: image/webp' );
		header( 'Cache-Control: public, max-age=31536000, immutable' );
		header( 'Content-Length: ' . (string) filesize( $known ) );
		readfile( $known );
		exit;
	}
}

add_action( 'template_redirect', 'cindemir_seo_language_home_redirects', 0 );
function cindemir_seo_language_home_redirects(): void {
	if ( cindemir_seo_is_privileged_request() ) {
		return;
	}

	$path   = cindemir_seo_request_path();
	$key    = cindemir_seo_path_key( $path );
	if ( preg_match( '#^/(en|ru|zh)$#', $key ) ) {
		return;
	}

	$target = cindemir_seo_language_root_target( $path );
	if ( $target === null || $path === $target ) {
		return;
	}

	$query = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_QUERY );
	$dest  = cindemir_seo_absolute( $target );
	if ( is_string( $query ) && $query !== '' ) {
		$dest .= '?' . $query;
	}

	wp_safe_redirect( $dest, 301 );
	exit;
}

add_action( 'template_redirect', 'cindemir_seo_language_prefix_mismatch', 0 );
function cindemir_seo_language_prefix_mismatch(): void {
	if ( cindemir_seo_is_privileged_request() || ! is_singular() ) {
		return;
	}

	$path   = cindemir_seo_request_path();
	$prefix = cindemir_seo_path_language( $path );
	if ( $prefix === null ) {
		return;
	}

	$fallbacks = array(
		'/en/nominee-director-in-turkey' => '/en/nominee-director-in-turkey-2/',
	);
	$key = cindemir_seo_path_key( $path );
	if ( isset( $fallbacks[ $key ] ) ) {
		wp_safe_redirect( cindemir_seo_absolute( $fallbacks[ $key ] ), 301 );
		exit;
	}

	if ( ! defined( 'ICL_LANGUAGE_CODE' ) ) {
		return;
	}

	if ( ICL_LANGUAGE_CODE === $prefix ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( $post_id < 1 ) {
		return;
	}

	$type       = get_post_type( $post_id );
	$translated = apply_filters( 'wpml_object_id', $post_id, $type, false, $prefix );
	if ( ! $translated || (int) $translated === (int) $post_id ) {
		return;
	}

	$dest = get_permalink( (int) $translated );
	$dest = apply_filters( 'wpml_permalink', $dest, $prefix, true );
	if ( ! is_string( $dest ) || $dest === '' ) {
		return;
	}

	$dest = cindemir_seo_rewrite_home_url( $dest );
	wp_safe_redirect( $dest, 301 );
	exit;
}

add_filter( 'redirect_canonical', 'cindemir_seo_stop_language_root_canonical', 0, 2 );
function cindemir_seo_stop_language_root_canonical( $redirect_url, $requested_url ) {
	$candidates = array( (string) $requested_url );
	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$candidates[] = (string) $_SERVER['REQUEST_URI'];
	}
	foreach ( $candidates as $candidate ) {
		$path = (string) wp_parse_url( $candidate, PHP_URL_PATH );
		if ( $path === '' ) {
			$path = $candidate;
		}
		$path = rawurldecode( $path );
		if ( preg_match( '#^/(en|ru|zh)/?$#', $path ) ) {
			return false;
		}
	}

	$req_key = cindemir_seo_path_key( cindemir_seo_request_path() );
	if ( preg_match( '#^/(en|ru|zh)$#', $req_key ) ) {
		$dest_path = rawurldecode( (string) wp_parse_url( (string) $redirect_url, PHP_URL_PATH ) );
		$dest_key  = cindemir_seo_path_key( $dest_path );
		if ( isset( cindemir_seo_home_path_map()[ $dest_key ] ) ) {
			return false;
		}
	}

	return $redirect_url;
}

/**
 * WPML/Polylang 301s /zh/ → 首页 then exits even if Location is cancelled,
 * which produced a 0-byte 301. Keep /zh/ as 200. Do not include the template
 * on wp/-1 — that skipped Elementor and the theme <header>.
 *
 * @param string|false $location
 * @return string|false
 */
function cindemir_seo_block_ugly_home_redirect( $location, $status = 302 ) {
	if ( ! is_string( $location ) || $location === '' ) {
		return $location;
	}
	if ( cindemir_seo_is_privileged_request() ) {
		return $location;
	}

	$req_key = cindemir_seo_path_key( cindemir_seo_request_path() );
	if ( $req_key === '/zh' ) {
		return false;
	}
	if ( ! preg_match( '#^/(en|ru)$#', $req_key ) ) {
		return $location;
	}

	$dest_path = wp_parse_url( $location, PHP_URL_PATH );
	if ( ! is_string( $dest_path ) || $dest_path === '' ) {
		return $location;
	}

	$dest_key = cindemir_seo_path_key( $dest_path );
	$map      = cindemir_seo_home_path_map();
	if ( isset( $map[ $dest_key ] ) && rtrim( $map[ $dest_key ], '/' ) === $req_key ) {
		return false;
	}

	return $location;
}
add_filter( 'wp_redirect', 'cindemir_seo_block_ugly_home_redirect', 0, 2 );

function cindemir_seo_zh_page_id(): int {
	static $cached = null;
	if ( $cached !== null ) {
		return $cached;
	}
	$cached = 0;

	$front = (int) get_option( 'page_on_front' );
	if ( $front > 0 ) {
		$translated = apply_filters( 'wpml_object_id', $front, 'page', false, 'zh' );
		if ( is_numeric( $translated ) && (int) $translated > 0 ) {
			$name = (string) get_post_field( 'post_name', (int) $translated );
			if ( $name === '首页' || rawurldecode( $name ) === '首页' || (int) $translated !== $front ) {
				$cached = (int) $translated;
				return $cached;
			}
		}
	}

	$found = get_posts(
		array(
			'post_type'              => 'page',
			'name'                   => '首页',
			'post_status'            => 'publish',
			'numberposts'            => 1,
			'suppress_filters'       => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	if ( is_array( $found ) && isset( $found[0]->ID ) ) {
		$cached = (int) $found[0]->ID;
	}

	return $cached;
}

function cindemir_seo_zh_force_200(): void {
	if ( headers_sent() ) {
		return;
	}
	header_remove( 'Location' );
	status_header( 200 );
	header( 'Content-Type: text/html; charset=UTF-8' );
}

function cindemir_seo_zh_is_home_request(): bool {
	return cindemir_seo_path_key( cindemir_seo_request_path() ) === '/zh';
}

/**
 * @param mixed $fn
 */
function cindemir_seo_callback_label( $fn ): string {
	if ( is_string( $fn ) ) {
		return $fn;
	}
	if ( is_array( $fn ) && isset( $fn[0], $fn[1] ) ) {
		$obj = $fn[0];
		$cls = is_object( $obj ) ? get_class( $obj ) : (string) $obj;
		return $cls . '::' . (string) $fn[1];
	}
	return '';
}

function cindemir_seo_zh_disable_language_redirects(): void {
	if ( ! cindemir_seo_zh_is_home_request() || cindemir_seo_is_privileged_request() ) {
		return;
	}

	add_filter( 'wpml_is_redirected', '__return_false', PHP_INT_MAX );
	add_filter( 'pll_check_canonical_url', '__return_empty_string', PHP_INT_MAX );
	add_filter( 'redirect_canonical', '__return_false', 0 );

	global $wp_filter;
	if ( ! isset( $wp_filter['template_redirect'] ) || ! is_object( $wp_filter['template_redirect'] ) ) {
		return;
	}
	if ( empty( $wp_filter['template_redirect']->callbacks ) || ! is_array( $wp_filter['template_redirect']->callbacks ) ) {
		return;
	}

	foreach ( $wp_filter['template_redirect']->callbacks as $priority => $callbacks ) {
		if ( ! is_array( $callbacks ) ) {
			continue;
		}
		foreach ( $callbacks as $cb ) {
			if ( ! is_array( $cb ) || ! isset( $cb['function'] ) ) {
				continue;
			}
			$fn    = $cb['function'];
			$label = cindemir_seo_callback_label( $fn );
			if ( $label === '' ) {
				continue;
			}
			if ( ! preg_match( '/(wpml|sitepress|icl_|pll_|polylang)/i', $label ) ) {
				continue;
			}
			if ( ! preg_match( '/(redirect|canonical)/i', $label ) ) {
				continue;
			}
			remove_action( 'template_redirect', $fn, (int) $priority );
		}
	}
}

function cindemir_seo_zh_prepare_query(): void {
	static $done = false;
	if ( $done || cindemir_seo_is_privileged_request() || ! cindemir_seo_zh_is_home_request() ) {
		return;
	}
	$done = true;

	$id = cindemir_seo_zh_page_id();
	if ( $id > 0 ) {
		if ( has_action( 'wpml_switch_language' ) ) {
			do_action( 'wpml_switch_language', 'zh' );
		}

		$current = function_exists( 'get_queried_object_id' ) ? (int) get_queried_object_id() : 0;
		if ( $current !== $id ) {
			global $wp_query, $wp_the_query, $post;
			$query = new WP_Query(
				array(
					'page_id'            => $id,
					'post_status'        => 'publish',
					'suppress_filters'   => false,
					'no_found_rows'      => true,
				)
			);
			if ( $query->have_posts() ) {
				$wp_query                 = $query;
				$wp_the_query             = $query;
				$post                     = $query->post;
				$query->is_page           = true;
				$query->is_singular       = true;
				$query->is_front_page     = true;
				$query->is_home           = false;
				$query->is_404            = false;
				$query->queried_object    = $post;
				$query->queried_object_id = $id;
				setup_postdata( $post );
			}
		}
	}

	cindemir_seo_zh_force_200();
	cindemir_seo_zh_disable_language_redirects();
}

/**
 * Include after Elementor Frontend::init (template_redirect/10) so the theme
 * header and #menu-primary-zn exist. Still exit 200 so a leftover language
 * canonical cannot 301+exit to a 0-byte body.
 */
function cindemir_seo_zh_render_after_elementor(): void {
	static $done = false;
	if ( $done || cindemir_seo_is_privileged_request() || ! cindemir_seo_zh_is_home_request() ) {
		return;
	}
	$done = true;
	cindemir_seo_zh_force_200();

	$template = function_exists( 'get_page_template' ) ? get_page_template() : '';
	if ( ( ! is_string( $template ) || $template === '' || ! is_readable( $template ) ) && function_exists( 'get_index_template' ) ) {
		$template = get_index_template();
	}
	if ( function_exists( 'apply_filters' ) ) {
		$filtered = apply_filters( 'template_include', $template );
		if ( is_string( $filtered ) && $filtered !== '' ) {
			$template = $filtered;
		}
	}
	if ( is_string( $template ) && $template !== '' && is_readable( $template ) ) {
		include $template;
		exit;
	}

	if ( function_exists( 'get_header' ) ) {
		get_header();
		if ( function_exists( 'have_posts' ) && have_posts() ) {
			while ( have_posts() ) {
				the_post();
				the_content();
			}
		}
		get_footer();
		exit;
	}
}
add_action( 'wp', 'cindemir_seo_zh_prepare_query', -1 );
add_action( 'template_redirect', 'cindemir_seo_zh_disable_language_redirects', -100 );
add_action( 'template_redirect', 'cindemir_seo_zh_render_after_elementor', 12 );

add_filter( 'wpml_is_redirected', 'cindemir_seo_wpml_keep_language_root', 1 );
function cindemir_seo_wpml_keep_language_root( $redirected ) {
	$key = cindemir_seo_path_key( cindemir_seo_request_path() );
	if ( preg_match( '#^/(en|ru|zh)$#', $key ) ) {
		return false;
	}
	return $redirected;
}

add_filter( 'pll_check_canonical_url', 'cindemir_seo_pll_keep_language_root', 1 );
function cindemir_seo_pll_keep_language_root( $url ) {
	$key = cindemir_seo_path_key( cindemir_seo_request_path() );
	if ( preg_match( '#^/(en|ru|zh)$#', $key ) ) {
		return '';
	}
	return $url;
}

add_filter( 'request', 'cindemir_seo_language_root_request', 1 );
function cindemir_seo_language_root_request( $vars ) {
	if ( ! is_array( $vars ) ) {
		return $vars;
	}

	$key = cindemir_seo_path_key( cindemir_seo_request_path() );
	if ( $key !== '/zh' ) {
		return $vars;
	}

	$zh_page = 0;
	$front   = (int) get_option( 'page_on_front' );
	if ( $front > 0 ) {
		$translated = apply_filters( 'wpml_object_id', $front, 'page', false, 'zh' );
		if ( is_numeric( $translated ) ) {
			$zh_page = (int) $translated;
		}
	}

	if ( $zh_page > 0 ) {
		$vars['page_id'] = $zh_page;
		unset( $vars['pagename'], $vars['name'], $vars['error'] );
		return $vars;
	}

	$vars['pagename'] = '首页';
	unset( $vars['error'] );
	return $vars;
}

add_filter( 'wpseo_canonical', 'cindemir_seo_rewrite_home_url' );
add_filter( 'wpseo_opengraph_url', 'cindemir_seo_rewrite_home_url' );
add_filter( 'page_link', 'cindemir_seo_rewrite_home_url' );
add_filter( 'post_type_link', 'cindemir_seo_rewrite_home_url' );
add_filter( 'wpml_home_url', 'cindemir_seo_rewrite_home_url' );
add_filter( 'wpml_alternate_hreflang', 'cindemir_seo_rewrite_home_url' );
add_filter( 'wpml_hreflangs', 'cindemir_seo_rewrite_hreflang_map' );
function cindemir_seo_rewrite_hreflang_map( $hreflangs ) {
	if ( ! is_array( $hreflangs ) ) {
		return $hreflangs;
	}
	foreach ( $hreflangs as $code => $url ) {
		if ( is_string( $url ) ) {
			$hreflangs[ $code ] = cindemir_seo_rewrite_home_url( $url );
		}
	}
	return $hreflangs;
}

add_filter( 'wpseo_sitemap_entry', 'cindemir_seo_sitemap_entry', 10, 3 );
function cindemir_seo_sitemap_entry( $url, $type, $object ) {
	if ( is_array( $url ) && ! empty( $url['loc'] ) && is_string( $url['loc'] ) ) {
		$url['loc'] = cindemir_seo_rewrite_home_url( $url['loc'] );
	}

	if ( $type === 'term' && is_object( $object ) && ! empty( $object->slug ) ) {
		$slug = (string) $object->slug;
		if ( str_starts_with( $slug, 'uncategorized' ) ) {
			return false;
		}
	}

	return $url;
}

add_filter( 'rocket_cache_reject_uri', 'cindemir_seo_rocket_skip_ugly_homes' );
function cindemir_seo_rocket_skip_ugly_homes( $uris ) {
	if ( ! is_array( $uris ) ) {
		$uris = array();
	}
	$uris[] = '/en/home-2(.*)';
	$uris[] = '/ru/homepage-ru(.*)';
	$uris[] = '/zh/%e9%a6%96%e9%a1%b5(.*)';
	$uris[] = '/zh/首页(.*)';
	return $uris;
}

add_action( 'wp_head', 'cindemir_seo_post_hreflang', 20 );
function cindemir_seo_post_hreflang(): void {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$langs = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 1 ) );
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return;
	}

	$hreflang_map = array(
		'tr' => 'tr',
		'en' => 'en',
		'ru' => 'ru',
		'zh' => 'zh-CN',
	);

	foreach ( $langs as $code => $info ) {
		$href = is_array( $info ) && ! empty( $info['url'] ) ? (string) $info['url'] : '';
		if ( $href === '' ) {
			continue;
		}
		$href     = cindemir_seo_rewrite_home_url( $href );
		$hreflang = $hreflang_map[ $code ] ?? $code;
		echo '<link rel="alternate" href="' . esc_url( $href ) . '" hreflang="' . esc_attr( $hreflang ) . '" />' . "\n";
	}

	if ( isset( $langs['tr']['url'] ) ) {
		echo '<link rel="alternate" href="' . esc_url( cindemir_seo_rewrite_home_url( (string) $langs['tr']['url'] ) ) . '" hreflang="x-default" />' . "\n";
	}
}

add_filter( 'wp_robots', 'cindemir_seo_robots_meta' );
function cindemir_seo_robots_meta( $robots ) {
	if ( ! is_array( $robots ) ) {
		return $robots;
	}
	if ( is_search() || is_author() ) {
		$robots['noindex']  = true;
		$robots['follow']   = true;
		$robots['nofollow'] = false;
	}
	if ( is_category() ) {
		$term = get_queried_object();
		if ( $term && ! empty( $term->slug ) && str_starts_with( (string) $term->slug, 'uncategorized' ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
	}
	return $robots;
}

add_action( 'template_redirect', 'cindemir_seo_author_redirect', 1 );
function cindemir_seo_author_redirect(): void {
	if ( is_author() ) {
		wp_safe_redirect( cindemir_seo_absolute( '/' ), 301 );
		exit;
	}
}

add_filter( 'wpseo_schema_organization', '__return_false' );

add_action( 'template_redirect', 'cindemir_seo_buffer_start', 2 );
function cindemir_seo_buffer_start(): void {
	if ( cindemir_seo_is_privileged_request() ) {
		return;
	}
	if ( is_feed() || is_robots() ) {
		return;
	}
	ob_start( 'cindemir_seo_buffer_html' );
}

function cindemir_seo_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}

	$home_pairs = array(
		'https://cindemir.av.tr/en/home-2/'          => 'https://cindemir.av.tr/en/',
		'https://cindemir.av.tr/en/home-2'           => 'https://cindemir.av.tr/en/',
		'https://cindemir.av.tr/ru/homepage-ru/'     => 'https://cindemir.av.tr/ru/',
		'https://cindemir.av.tr/ru/homepage-ru'      => 'https://cindemir.av.tr/ru/',
		'https://cindemir.av.tr/zh/首页/'             => 'https://cindemir.av.tr/zh/',
		'https://cindemir.av.tr/zh/首页'              => 'https://cindemir.av.tr/zh/',
		'https://cindemir.av.tr/zh/%e9%a6%96%e9%a1%b5/' => 'https://cindemir.av.tr/zh/',
		'https://cindemir.av.tr/zh/%e9%a6%96%e9%a1%b5'  => 'https://cindemir.av.tr/zh/',
		'https://cindemir.av.tr/zh/%E9%A6%96%E9%A1%B5/' => 'https://cindemir.av.tr/zh/',
		'https://cindemir.av.tr/zh/%E9%A6%96%E9%A1%B5'  => 'https://cindemir.av.tr/zh/',
		'/zh/首页/'                                     => '/zh/',
		'/zh/首页'                                      => '/zh/',
		'/zh/%e9%a6%96%e9%a1%b5/'                       => '/zh/',
		'/zh/%e9%a6%96%e9%a1%b5'                        => '/zh/',
		'/zh/%E9%A6%96%E9%A1%B5/'                       => '/zh/',
		'/zh/%E9%A6%96%E9%A1%B5'                        => '/zh/',
	);
	$html = str_replace( array_keys( $home_pairs ), array_values( $home_pairs ), $html );

	$services = cindemir_seo_services_url();
	$replaced = preg_replace(
		'~"url"\s*:\s*"https://cindemir\.av\.tr/#[^"]+"~',
		'"url":"' . $services . '"',
		$html
	);
	if ( is_string( $replaced ) ) {
		$html = $replaced;
	}

	if ( is_string( $html ) && str_contains( $html, '#lawoffice' ) ) {
		$html = cindemir_seo_strip_duplicate_org_schema( $html );
	}

	return is_string( $html ) ? $html : '';
}

function cindemir_seo_is_duplicate_org_graph( array $data ): bool {
	$graph = $data['@graph'] ?? array( $data );
	if ( ! is_array( $graph ) || $graph === array() ) {
		return false;
	}
	foreach ( $graph as $node ) {
		if ( ! is_array( $node ) ) {
			return false;
		}
		$type = $node['@type'] ?? '';
		$id   = $node['@id'] ?? '';
		if ( $type !== 'Organization' || ! is_string( $id ) || ! str_ends_with( $id, '#Organization' ) ) {
			return false;
		}
	}
	return true;
}

function cindemir_seo_strip_duplicate_org_schema( string $html ): string {
	$offset = 0;
	$out    = '';
	$length = strlen( $html );

	while ( $offset < $length ) {
		$pos = stripos( $html, '<script', $offset );
		if ( $pos === false ) {
			$out .= substr( $html, $offset );
			break;
		}

		$out     .= substr( $html, $offset, $pos - $offset );
		$end_open = strpos( $html, '>', $pos );
		if ( $end_open === false ) {
			$out .= substr( $html, $pos );
			break;
		}

		$close = stripos( $html, '</script>', $end_open + 1 );
		if ( $close === false ) {
			$out .= substr( $html, $pos );
			break;
		}

		$open_tag = substr( $html, $pos, $end_open - $pos + 1 );
		$inner    = substr( $html, $end_open + 1, $close - ( $end_open + 1 ) );
		$full     = substr( $html, $pos, ( $close + 9 ) - $pos );
		$drop     = false;

		if ( stripos( $open_tag, 'application/ld+json' ) !== false ) {
			$data = json_decode( trim( $inner ), true );
			$drop = is_array( $data ) && cindemir_seo_is_duplicate_org_graph( $data );
		}

		if ( ! $drop ) {
			$out .= $full;
		}

		$offset = $close + 9;
	}

	return $out;
}

add_filter( 'robots_txt', 'cindemir_seo_robots_txt', 999, 2 );
function cindemir_seo_robots_txt( $output, $public ): string {
	$extra  = "User-agent: *\n";
	$extra .= "Disallow: /wp-admin/\n";
	$extra .= "Allow: /wp-admin/admin-ajax.php\n";
	$extra .= "Disallow: /wp-json/\n";
	$extra .= "Disallow: /xmlrpc.php\n";
	$extra .= "Disallow: /?s=\n";
	$extra .= "Disallow: /search/\n\n";
	return $extra . (string) $output;
}

add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );

add_filter( 'rest_index', 'cindemir_seo_slim_rest_index' );
function cindemir_seo_slim_rest_index( $response ) {
	if ( is_user_logged_in() ) {
		return $response;
	}
	if ( $response instanceof WP_REST_Response ) {
		$data = $response->get_data();
		if ( is_array( $data ) ) {
			$data['namespaces'] = array( 'oembed/1.0', 'wp/v2' );
			$data['routes']     = array();
			unset( $data['authentication'] );
			$response->set_data( $data );
		}
	}
	return $response;
}

add_filter( 'rest_endpoints', 'cindemir_seo_lock_rest_endpoints' );
function cindemir_seo_lock_rest_endpoints( $endpoints ) {
	if ( ! is_array( $endpoints ) || is_user_logged_in() ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}

	return $endpoints;
}

add_filter( 'rest_authentication_errors', 'cindemir_seo_rest_auth' );
function cindemir_seo_rest_auth( $result ) {
	if ( $result !== true && ! empty( $result ) ) {
		return $result;
	}
	if ( is_user_logged_in() ) {
		return $result;
	}

	$route = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	$blocked = array(
		'/wp-json/ai1wm/',
		'/wp-json/backwpup/',
		'/wp-json/string-locator/',
		'/wp-json/simple-history/',
		'/wp-json/redirection/',
		'/wp-json/elementor-mcp',
		'/wp-json/elementor-ai/',
		'/wp-json/wp-mail-smtp/',
		'/wp-json/imageseo/',
		'/wp-json/wp-site-health/',
		'/wp-json/wp-rocket/',
		'/wp-json/jetpack-protect/',
		'/wp-json/my-jetpack/',
	);

	foreach ( $blocked as $prefix ) {
		if ( str_contains( $route, $prefix ) ) {
			return new WP_Error(
				'rest_forbidden',
				'REST API namespace is not available.',
				array( 'status' => 401 )
			);
		}
	}

	return $result;
}

add_filter( 'pre_option_posts_per_rss', 'cindemir_seo_posts_per_rss' );
function cindemir_seo_posts_per_rss() {
	return 10;
}

add_filter( 'pre_option_rss_use_excerpt', 'cindemir_seo_rss_excerpt' );
function cindemir_seo_rss_excerpt() {
	return '1';
}

add_action( 'send_headers', 'cindemir_seo_zh_send_200', 0 );
function cindemir_seo_zh_send_200(): void {
	if ( cindemir_seo_is_privileged_request() ) {
		return;
	}
	if ( cindemir_seo_path_key( cindemir_seo_request_path() ) !== '/zh' ) {
		return;
	}
	cindemir_seo_zh_force_200();
}

add_action( 'send_headers', 'cindemir_seo_security_and_cache_headers' );
function cindemir_seo_security_and_cache_headers(): void {
	if ( headers_sent() ) {
		return;
	}

	header_remove( 'X-Powered-By' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );

	if ( cindemir_seo_is_privileged_request() ) {
		return;
	}

	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Strict-Transport-Security: max-age=15552000' );

	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
	if ( $method === 'GET' && ! is_404() ) {
		header( 'Cache-Control: public, max-age=600, s-maxage=3600' );
	}
}
