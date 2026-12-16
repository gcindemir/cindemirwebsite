<?php
/**
 * Plugin Name: Cindemir Service Landings
 * Description: Seven TR/EN/RU service landing pages, homepage service links, and duplicate-post 301/noindex cleanup.
 * Version: 1.0.1
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

define( 'CINDEMIR_SVC_DIR', __DIR__ . '/cindemir-service-landings' );
define( 'CINDEMIR_SVC_SEED', '1.0.0' );

require_once CINDEMIR_SVC_DIR . '/data.php';
require_once CINDEMIR_SVC_DIR . '/html.php';
require_once CINDEMIR_SVC_DIR . '/content-tr.php';
require_once CINDEMIR_SVC_DIR . '/content-en.php';
require_once CINDEMIR_SVC_DIR . '/content-ru.php';

function cindemir_svc_content( string $key, string $lang ): array {
	$fn = 'cindemir_svc_content_' . $lang;
	if ( ! function_exists( $fn ) ) {
		$fn = 'cindemir_svc_content_tr';
	}
	return $fn( $key );
}

function cindemir_svc_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_svc_match_page( ?string $path = null ): ?array {
	$path = $path ?? cindemir_svc_request_path();
	$map  = cindemir_svc_pages_by_path();
	if ( isset( $map[ $path ] ) ) {
		return $map[ $path ];
	}
	$key = cindemir_svc_unslash_path( $path );
	return $map[ $key ] ?? null;
}

function cindemir_svc_is_privileged(): bool {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return true;
	}
	if ( is_user_logged_in() ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	return str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' );
}

function cindemir_svc_home(): string {
	$home = get_option( 'home' );
	if ( is_string( $home ) && $home !== '' ) {
		return untrailingslashit( $home );
	}
	return 'https://cindemir.av.tr';
}

add_action( 'init', 'cindemir_svc_ensure_pages', 20 );
function cindemir_svc_ensure_pages(): void {
	if ( defined( 'WP_INSTALLING' ) && WP_INSTALLING ) {
		return;
	}
	if ( function_exists( 'wp_installing' ) && wp_installing() ) {
		return;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return;
	}
	if ( get_option( 'cindemir_svc_seed_ver' ) === CINDEMIR_SVC_SEED ) {
		return;
	}
	if ( get_transient( 'cindemir_svc_seeding' ) ) {
		return;
	}
	set_transient( 'cindemir_svc_seeding', 1, 120 );

	$by_key = array();
	foreach ( cindemir_svc_catalog() as $key => $langs ) {
		foreach ( $langs as $lang => $page ) {
			$id = cindemir_svc_find_or_insert( $key, $lang, $page );
			if ( $id > 0 ) {
				$by_key[ $key ][ $lang ] = $id;
			}
		}
	}

	foreach ( $by_key as $ids ) {
		cindemir_svc_wpml_link( $ids );
	}

	update_option( 'cindemir_svc_seed_ver', CINDEMIR_SVC_SEED, false );
	delete_transient( 'cindemir_svc_seeding' );
}

function cindemir_svc_find_or_insert( string $key, string $lang, array $page ): int {
	$existing = get_posts(
		array(
			'post_type'              => 'page',
			'name'                   => $page['slug'],
			'post_status'            => 'any',
			'posts_per_page'         => 1,
			'suppress_filters'       => false,
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		)
	);
	if ( $existing ) {
		$id = (int) $existing[0]->ID;
		if ( get_post_meta( $id, '_cindemir_service_key', true ) !== $key ) {
			update_post_meta( $id, '_cindemir_service_key', $key );
			update_post_meta( $id, '_cindemir_service_lang', $lang );
		}
		return $id;
	}

	$body    = cindemir_svc_content( $key, $lang );
	$content = cindemir_svc_render_body( array_merge( $page, array( 'key' => $key, 'lang' => $lang ) ), $body, false );

	$previous_lang = apply_filters( 'wpml_current_language', null );
	if ( has_action( 'wpml_switch_language' ) ) {
		do_action( 'wpml_switch_language', $lang );
	}

	$id = cindemir_svc_insert_page_without_menu(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $page['title'],
			'post_name'      => $page['slug'],
			'post_content'   => $content,
			'post_excerpt'   => $page['meta'],
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		)
	);
	if ( has_action( 'wpml_switch_language' ) ) {
		$restore = is_string( $previous_lang ) && $previous_lang !== '' ? $previous_lang : 'tr';
		do_action( 'wpml_switch_language', $restore );
	}

	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	$id = (int) $id;
	update_post_meta( $id, '_cindemir_service_key', $key );
	update_post_meta( $id, '_cindemir_service_lang', $lang );
	update_post_meta( $id, '_yoast_wpseo_title', $page['seo_title'] );
	update_post_meta( $id, '_yoast_wpseo_metadesc', $page['meta'] );
	update_post_meta( $id, '_yoast_wpseo_content_score', 'good' );

	return $id;
}

/**
 * @param array<string, int> $ids lang => post ID
 */
function cindemir_svc_wpml_link( array $ids ): void {
	if ( ! has_action( 'wpml_set_element_language_details' ) ) {
		return;
	}
	if ( empty( $ids['tr'] ) ) {
		return;
	}

	do_action(
		'wpml_set_element_language_details',
		array(
			'element_id'           => $ids['tr'],
			'element_type'         => 'post_page',
			'language_code'        => 'tr',
			'source_language_code' => null,
		)
	);

	$trid = apply_filters( 'wpml_element_trid', null, $ids['tr'], 'post_page' );
	if ( ! $trid ) {
		return;
	}

	foreach ( array( 'en', 'ru' ) as $lang ) {
		if ( empty( $ids[ $lang ] ) ) {
			continue;
		}
		do_action(
			'wpml_set_element_language_details',
			array(
				'element_id'           => $ids[ $lang ],
				'element_type'         => 'post_page',
				'trid'                 => $trid,
				'language_code'        => $lang,
				'source_language_code' => 'tr',
			)
		);
	}
}

add_filter( 'the_content', 'cindemir_svc_filter_content', 9999 );
function cindemir_svc_filter_content( $content ) {
	if ( ! is_singular( 'page' ) ) {
		return $content;
	}
	$post_id = get_the_ID();
	$key     = get_post_meta( $post_id, '_cindemir_service_key', true );
	$lang    = get_post_meta( $post_id, '_cindemir_service_lang', true );
	if ( ! is_string( $key ) || $key === '' ) {
		$page = cindemir_svc_match_page();
		if ( ! $page ) {
			return $content;
		}
		$key  = $page['key'];
		$lang = $page['lang'];
	}
	$page = cindemir_svc_catalog()[ $key ][ $lang ] ?? null;
	if ( ! $page ) {
		return $content;
	}
	$page['key']  = $key;
	$page['lang'] = $lang;
	return cindemir_svc_render_body( $page, cindemir_svc_content( $key, $lang ), false );
}

add_action( 'wp_head', 'cindemir_svc_head', 5 );
function cindemir_svc_head(): void {
	$page = cindemir_svc_current_page();
	if ( ! $page ) {
		return;
	}
	echo '<style id="cindemir-svc-css">' . cindemir_svc_css() . '</style>' . "\n";

	$body = cindemir_svc_content( $page['key'], $page['lang'] );
	echo cindemir_svc_schema( $page, $body );

	$hreflang = array(
		'tr' => 'tr',
		'en' => 'en',
		'ru' => 'ru',
	);
	$home     = cindemir_svc_home();
	$group    = cindemir_svc_catalog()[ $page['key'] ];
	foreach ( $group as $lang => $row ) {
		$code = $hreflang[ $lang ] ?? $lang;
		echo '<link rel="alternate" hreflang="' . esc_attr( $code ) . '" href="' . esc_url( $home . $row['path'] ) . '" />' . "\n";
	}
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $home . $group['tr']['path'] ) . '" />' . "\n";
}

function cindemir_svc_current_page(): ?array {
	$matched = cindemir_svc_match_page();
	if ( $matched ) {
		return $matched;
	}
	if ( ! is_singular( 'page' ) ) {
		return null;
	}
	$key  = get_post_meta( get_the_ID(), '_cindemir_service_key', true );
	$lang = get_post_meta( get_the_ID(), '_cindemir_service_lang', true );
	if ( ! is_string( $key ) || $key === '' || ! is_string( $lang ) ) {
		return null;
	}
	$page = cindemir_svc_catalog()[ $key ][ $lang ] ?? null;
	if ( ! $page ) {
		return null;
	}
	$page['key']  = $key;
	$page['lang'] = $lang;
	return $page;
}

add_filter( 'pre_get_document_title', 'cindemir_svc_document_title', 20 );
add_filter( 'wpseo_title', 'cindemir_svc_seo_title' );
add_filter( 'wpseo_metadesc', 'cindemir_svc_seo_desc' );
add_filter( 'wpseo_canonical', 'cindemir_svc_seo_canonical' );
add_filter( 'wpseo_opengraph_title', 'cindemir_svc_seo_title' );
add_filter( 'wpseo_opengraph_desc', 'cindemir_svc_seo_desc' );
add_filter( 'wpseo_opengraph_url', 'cindemir_svc_seo_canonical' );

function cindemir_svc_document_title( $title ) {
	$page = cindemir_svc_current_page();
	if ( ! $page ) {
		return $title;
	}
	return $page['seo_title'];
}

function cindemir_svc_seo_title( $title ) {
	$page = cindemir_svc_current_page();
	return $page ? $page['seo_title'] : $title;
}

function cindemir_svc_seo_desc( $desc ) {
	$page = cindemir_svc_current_page();
	return $page ? $page['meta'] : $desc;
}

function cindemir_svc_seo_canonical( $url ) {
	$page = cindemir_svc_current_page();
	if ( $page ) {
		return cindemir_svc_home() . $page['path'];
	}
	$canon = cindemir_svc_duplicate_canonical();
	return $canon ? cindemir_svc_home() . $canon : $url;
}

add_action( 'template_redirect', 'cindemir_svc_do_redirects', 0 );
function cindemir_svc_do_redirects(): void {
	if ( cindemir_svc_is_privileged() ) {
		return;
	}
	$path = cindemir_svc_unslash_path( cindemir_svc_request_path() );
	$map  = cindemir_svc_redirects();
	if ( ! isset( $map[ $path ] ) ) {
		return;
	}
	$dest = cindemir_svc_home() . $map[ $path ];
	$query = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_QUERY );
	if ( is_string( $query ) && $query !== '' ) {
		$dest .= '?' . $query;
	}
	wp_safe_redirect( $dest, 301 );
	exit;
}

add_filter( 'request', 'cindemir_svc_pretty_alias_query' );
function cindemir_svc_pretty_alias_query( $vars ) {
	$path    = cindemir_svc_unslash_path( cindemir_svc_request_path() );
	$aliases = cindemir_svc_pretty_aliases();
	if ( ! isset( $aliases[ $path ] ) ) {
		return $vars;
	}
	if ( ! is_array( $vars ) ) {
		$vars = array();
	}
	$vars['name']      = $aliases[ $path ];
	$vars['post_type'] = 'post';
	unset( $vars['error'], $vars['pagename'], $vars['page'] );
	return $vars;
}

add_action( 'template_redirect', 'cindemir_svc_virtual_fallback', 1 );
function cindemir_svc_virtual_fallback(): void {
	$page = cindemir_svc_match_page();
	if ( ! $page ) {
		return;
	}
	if ( is_singular( 'page' ) && ! is_404() ) {
		return;
	}

	status_header( 200 );
	global $wp_query;
	if ( $wp_query instanceof WP_Query ) {
		$wp_query->is_404      = false;
		$wp_query->is_page     = true;
		$wp_query->is_singular = true;
		$wp_query->is_home     = false;
	}

	add_filter(
		'body_class',
		static function ( $classes ) {
			$classes[] = 'cindemir-svc-page';
			$classes[] = 'page';
			return $classes;
		}
	);

	$body = cindemir_svc_content( $page['key'], $page['lang'] );
	$html = cindemir_svc_render_body( $page, $body );

	if ( function_exists( 'get_header' ) ) {
		get_header();
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		get_footer();
		exit;
	}

	echo '<!DOCTYPE html><html lang="' . esc_attr( $page['lang'] ) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
	echo '<title>' . esc_html( $page['seo_title'] ) . '</title>';
	echo '<meta name="description" content="' . esc_attr( $page['meta'] ) . '">';
	echo '<link rel="canonical" href="' . esc_url( cindemir_svc_home() . $page['path'] ) . '">';
	echo '<style>' . cindemir_svc_css() . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo cindemir_svc_schema( $page, $body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</head><body class="cindemir-svc-page">';
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</body></html>';
	exit;
}

add_action( 'template_redirect', 'cindemir_svc_buffer_start', 3 );
function cindemir_svc_buffer_start(): void {
	if ( cindemir_svc_is_privileged() || is_feed() || is_robots() ) {
		return;
	}
	ob_start( 'cindemir_svc_buffer_html' );
}

function cindemir_svc_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}

	$path = cindemir_svc_unslash_path( cindemir_svc_request_path() );
	$lang = 'tr';
	if ( str_starts_with( $path, '/en' ) ) {
		$lang = 'en';
	} elseif ( str_starts_with( $path, '/ru' ) ) {
		$lang = 'ru';
	}

	$links = cindemir_svc_homepage_links()[ $lang ] ?? array();
	if ( str_contains( $html, 'cdm-pa-wrap' ) ) {
		$html = cindemir_svc_linkify_html( $html, $links );
	}

	$hubs = array(
		'/hizmetlerimiz'     => 'tr',
		'/en/services'       => 'en',
		'/ru/services-ru'    => 'ru',
	);
	if ( isset( $hubs[ $path ] ) ) {
		$hub_lang = $hubs[ $path ];
		$html     = cindemir_svc_hub_inject( $html, $hub_lang );
		$headings = cindemir_svc_hub_heading_links()[ $hub_lang ] ?? array();
		$html     = cindemir_svc_linkify_html( $html, $headings );
	}

	return $html;
}

function cindemir_svc_duplicate_canonical(): ?string {
	$slug = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post && ! empty( $post->post_name ) ) {
			$slug = (string) $post->post_name;
		}
	}
	$map = cindemir_svc_noindex_canonical();
	return $map[ $slug ] ?? null;
}

add_filter( 'wp_robots', 'cindemir_svc_robots' );
function cindemir_svc_robots( $robots ) {
	if ( ! is_array( $robots ) ) {
		return $robots;
	}
	if ( cindemir_svc_duplicate_canonical() ) {
		$robots['noindex']  = true;
		$robots['follow']   = true;
		$robots['nofollow'] = false;
	}
	return $robots;
}

add_filter( 'wpseo_robots', 'cindemir_svc_yoast_robots' );
function cindemir_svc_yoast_robots( $robots ) {
	if ( ! cindemir_svc_duplicate_canonical() ) {
		return $robots;
	}
	return 'noindex, follow';
}

add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'cindemir_svc_sitemap_exclude' );
function cindemir_svc_sitemap_exclude( $ids ) {
	if ( ! is_array( $ids ) ) {
		$ids = array();
	}
	$slugs = array_keys( cindemir_svc_noindex_canonical() );
	if ( $slugs === array() ) {
		return $ids;
	}
	$found = get_posts(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => 100,
			'post_name__in'          => $slugs,
			'fields'                 => 'ids',
			'suppress_filters'       => false,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	if ( is_array( $found ) ) {
		$ids = array_merge( $ids, array_map( 'intval', $found ) );
	}
	return array_values( array_unique( $ids ) );
}

add_filter( 'wpseo_sitemap_page_content', 'cindemir_svc_sitemap_pages' );
function cindemir_svc_sitemap_pages( $content ) {
	$home = cindemir_svc_home();
	$now  = gmdate( 'c' );
	foreach ( cindemir_svc_catalog() as $langs ) {
		foreach ( $langs as $page ) {
			$loc      = $home . $page['path'];
			$safe     = function_exists( 'esc_xml' ) ? esc_xml( $loc ) : htmlspecialchars( $loc, ENT_XML1, 'UTF-8' );
			$content .= "<url>\n<loc>{$safe}</loc>\n<lastmod>{$now}</lastmod>\n</url>\n";
		}
	}
	return $content;
}

add_action( 'wp_head', 'cindemir_svc_front_css', 4 );
function cindemir_svc_front_css(): void {
	$path = cindemir_svc_unslash_path( cindemir_svc_request_path() );
	$need = $path === '' || $path === '/' || $path === '/en' || $path === '/ru'
		|| $path === '/hizmetlerimiz' || $path === '/en/services' || $path === '/ru/services-ru'
		|| (bool) cindemir_svc_match_page();
	if ( ! $need ) {
		return;
	}
	echo '<style id="cindemir-svc-front">';
	echo '.cdm-pa-wrap a,.cindemir-svc-hubnav a{color:#1a4f8b}';
	echo '.cindemir-svc-hubnav{display:flex;flex-wrap:wrap;gap:.5rem .85rem;margin:1rem 0 1.4rem;padding:0;list-style:none}';
	echo '.cindemir-svc-hubnav a{display:inline-block;padding:.35rem .7rem;background:#f4f6f8;border-radius:999px;text-decoration:none;font-size:.92rem}';
	echo '</style>' . "\n";
}

/**
 * Publish landing pages without WordPress "automatically add new pages" menus.
 *
 * @param array<string, mixed> $postarr
 * @return int|WP_Error
 */
function cindemir_svc_insert_page_without_menu( array $postarr ) {
	$saved = get_option( 'nav_menu_options' );
	if ( is_array( $saved ) && ! empty( $saved['auto_add'] ) ) {
		$opts             = $saved;
		$opts['auto_add'] = array();
		update_option( 'nav_menu_options', $opts );
	}
	if ( function_exists( '_wp_auto_add_pages_to_menu' ) ) {
		remove_action( 'transition_post_status', '_wp_auto_add_pages_to_menu', 10 );
	}

	$id = wp_insert_post( $postarr, true );

	if ( function_exists( '_wp_auto_add_pages_to_menu' ) ) {
		add_action( 'transition_post_status', '_wp_auto_add_pages_to_menu', 10, 3 );
	}
	if ( is_array( $saved ) ) {
		update_option( 'nav_menu_options', $saved );
	}

	return $id;
}

function cindemir_svc_menu_item_is_landing( $item ): bool {
	if ( ! is_object( $item ) ) {
		return false;
	}
	if ( isset( $item->object ) && $item->object === 'page' && ! empty( $item->object_id ) ) {
		$key = get_post_meta( (int) $item->object_id, '_cindemir_service_key', true );
		if ( is_string( $key ) && $key !== '' ) {
			return true;
		}
	}
	$url = isset( $item->url ) ? (string) $item->url : '';
	if ( $url === '' ) {
		return false;
	}
	$path = wp_parse_url( $url, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return false;
	}
	return (bool) cindemir_svc_match_page( $path );
}

add_filter( 'wp_nav_menu_objects', 'cindemir_svc_filter_nav_objects', 20, 2 );
function cindemir_svc_filter_nav_objects( $items, $args ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	if ( ! is_array( $items ) ) {
		return $items;
	}
	$kept = array();
	foreach ( $items as $item ) {
		if ( cindemir_svc_menu_item_is_landing( $item ) ) {
			continue;
		}
		$kept[] = $item;
	}
	return $kept;
}

add_action( 'init', 'cindemir_svc_purge_header_menu_items', 30 );
function cindemir_svc_purge_header_menu_items(): void {
	if ( get_option( 'cindemir_svc_menu_purged' ) === '1.0.1' ) {
		return;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return;
	}
	if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
		return;
	}
	if ( get_transient( 'cindemir_svc_menu_purging' ) ) {
		return;
	}
	set_transient( 'cindemir_svc_menu_purging', 1, 120 );

	$removed = 0;
	$menus   = wp_get_nav_menus();
	if ( is_array( $menus ) ) {
		foreach ( $menus as $menu ) {
			$slug = isset( $menu->slug ) ? (string) $menu->slug : '';
			$name = isset( $menu->name ) ? (string) $menu->name : '';
			$is_primary = str_contains( $slug, 'primary' ) || str_contains( strtolower( $name ), 'primary' );
			if ( ! $is_primary ) {
				continue;
			}
			$items = wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) );
			if ( ! is_array( $items ) ) {
				continue;
			}
			foreach ( $items as $item ) {
				if ( ! cindemir_svc_menu_item_is_landing( $item ) ) {
					continue;
				}
				wp_delete_post( (int) $item->ID, true );
				$removed++;
			}
		}
	}

	update_option( 'cindemir_svc_menu_purged', '1.0.1', false );
	delete_transient( 'cindemir_svc_menu_purging' );
}
