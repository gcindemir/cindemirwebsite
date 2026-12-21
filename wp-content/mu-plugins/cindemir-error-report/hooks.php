<?php
/**
 * WordPress hooks for the verified error-report items.
 */

defined( 'ABSPATH' ) || exit;

function cindemir_er_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_er_is_privileged(): bool {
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

add_filter( 'pings_open', '__return_false', 99 );
add_filter( 'pre_option_default_ping_status', 'cindemir_er_ping_closed' );
add_filter( 'pre_option_default_pingback_flag', 'cindemir_er_pingback_flag_off' );
function cindemir_er_ping_closed() {
	return 'closed';
}
function cindemir_er_pingback_flag_off() {
	return '';
}

add_filter( 'xmlrpc_methods', 'cindemir_er_drop_ping_methods', 99 );
function cindemir_er_drop_ping_methods( $methods ) {
	if ( ! is_array( $methods ) ) {
		return array();
	}
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'], $methods['system.multicall'] );
	return $methods;
}

add_filter( 'wp_headers', 'cindemir_er_remove_pingback_header', 99 );
function cindemir_er_remove_pingback_header( $headers ) {
	if ( is_array( $headers ) ) {
		unset( $headers['X-Pingback'] );
	}
	return $headers;
}

add_filter( 'pre_comment_approved', 'cindemir_er_reject_pings', 99, 2 );
function cindemir_er_reject_pings( $approved, $commentdata ) {
	$type = '';
	if ( is_array( $commentdata ) && ! empty( $commentdata['comment_type'] ) ) {
		$type = (string) $commentdata['comment_type'];
	}
	if ( in_array( $type, array( 'pingback', 'trackback' ), true ) ) {
		return 'trash';
	}
	return $approved;
}

add_action( 'init', 'cindemir_er_purge_pings', 30 );
function cindemir_er_purge_pings(): void {
	if ( get_option( 'cindemir_er_pings_purged' ) === '1' ) {
		return;
	}
	if ( ! function_exists( 'get_comments' ) || ! function_exists( 'wp_delete_comment' ) ) {
		return;
	}

	$comments = get_comments(
		array(
			'type'    => 'pings',
			'status'  => 'any',
			'number'  => 500,
			'orderby' => 'comment_ID',
			'order'   => 'DESC',
		)
	);
	if ( is_array( $comments ) ) {
		foreach ( $comments as $comment ) {
			if ( isset( $comment->comment_ID ) ) {
				wp_delete_comment( (int) $comment->comment_ID, true );
			}
		}
	}

	$needles = array( 'iphone duo 5g', '123-hd', 'bxnndjmjss.com', '123-hd.net' );
	foreach ( $needles as $needle ) {
		$found = get_comments(
			array(
				'search' => $needle,
				'status' => 'any',
				'number' => 100,
			)
		);
		if ( ! is_array( $found ) ) {
			continue;
		}
		foreach ( $found as $comment ) {
			if ( isset( $comment->comment_ID ) ) {
				wp_delete_comment( (int) $comment->comment_ID, true );
			}
		}
	}

	update_option( 'cindemir_er_pings_purged', '1', false );
}

add_action( 'init', 'cindemir_er_clear_yoast_sitemap_cache', 40 );
function cindemir_er_clear_yoast_sitemap_cache(): void {
	if ( get_option( 'cindemir_er_sitemap_cleared' ) === '1' ) {
		return;
	}
	if ( class_exists( 'WPSEO_Sitemaps_Cache' ) && method_exists( 'WPSEO_Sitemaps_Cache', 'clear' ) ) {
		WPSEO_Sitemaps_Cache::clear();
	}
	update_option( 'cindemir_er_sitemap_cleared', '1', false );
}

add_action( 'init', 'cindemir_er_hide_readme', 0 );
function cindemir_er_hide_readme(): void {
	$path = cindemir_er_request_path();
	if ( preg_match( '#/readme\.html$#i', $path ) ) {
		status_header( 404 );
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'Not found.';
		exit;
	}

	if ( get_option( 'cindemir_er_readme_hidden' ) === '1' ) {
		return;
	}
	if ( ! defined( 'ABSPATH' ) ) {
		return;
	}
	$file = ABSPATH . 'readme.html';
	if ( is_file( $file ) && is_writable( $file ) && is_writable( ABSPATH ) ) {
		@rename( $file, ABSPATH . 'readme.html.disabled' );
		update_option( 'cindemir_er_readme_hidden', '1', false );
	}
}

add_filter( 'wpseo_title', 'cindemir_er_wpseo_title', 20 );
add_filter( 'wpseo_opengraph_title', 'cindemir_er_wpseo_title', 20 );
add_filter( 'pre_get_document_title', 'cindemir_er_wpseo_title', 20 );
function cindemir_er_wpseo_title( $title ) {
	$override = cindemir_er_title_overrides( cindemir_er_request_path() );
	return ! empty( $override['title'] ) ? $override['title'] : $title;
}

add_filter( 'wpseo_metadesc', 'cindemir_er_wpseo_desc', 20 );
add_filter( 'wpseo_opengraph_desc', 'cindemir_er_wpseo_desc', 20 );
function cindemir_er_wpseo_desc( $desc ) {
	$override = cindemir_er_title_overrides( cindemir_er_request_path() );
	return ! empty( $override['desc'] ) ? $override['desc'] : $desc;
}

add_filter( 'the_title', 'cindemir_er_the_title', 20, 2 );
function cindemir_er_the_title( $title, $post_id = 0 ) {
	if ( ! is_string( $title ) ) {
		return $title;
	}
	if ( $title === 'Foreigners and International Protection in Turkey 1' ) {
		return 'Foreigners and International Protection in Turkey';
	}
	return $title;
}

add_filter( 'ninja_forms_localize_field_settings', 'cindemir_er_nf_field', 20, 2 );
add_filter( 'ninja_forms_localize_field', 'cindemir_er_nf_localize_field', 20 );
function cindemir_er_nf_field( $settings, $field = null ) {
	if ( ! is_array( $settings ) || empty( $settings['label'] ) || ! is_string( $settings['label'] ) ) {
		return $settings;
	}
	$map = array(
		'Name'    => 'Ad Soyad',
		'Email'   => 'E-posta',
		'Message' => 'Mesaj',
		'Submit'  => 'Gönder',
	);
	if ( isset( $map[ $settings['label'] ] ) ) {
		$settings['label'] = $map[ $settings['label'] ];
	}
	return $settings;
}
function cindemir_er_nf_localize_field( $field ) {
	if ( is_array( $field ) && isset( $field['settings'] ) && is_array( $field['settings'] ) ) {
		$field['settings'] = cindemir_er_nf_field( $field['settings'] );
	}
	return $field;
}

add_filter( 'wpseo_sitemap_entry', 'cindemir_er_sitemap_entry', 20, 3 );
function cindemir_er_sitemap_entry( $url, $type, $object ) {
	if ( ! is_array( $url ) || empty( $url['loc'] ) || ! is_string( $url['loc'] ) ) {
		return $url;
	}

	$path = wp_parse_url( $url['loc'], PHP_URL_PATH );
	if ( ! is_string( $path ) ) {
		return $url;
	}
	$key = cindemir_er_path_key( $path );

	$drop = array(
		'/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2',
		'/en/foreigners-and-international-protection-in-turkey-2',
		'/zh/首页',
	);
	if ( in_array( $key, $drop, true ) ) {
		return false;
	}

	return $url;
}

add_action( 'wp', 'cindemir_er_buffer_start', -5 );
add_action( 'template_redirect', 'cindemir_er_buffer_start', 4 );
function cindemir_er_buffer_start(): void {
	if ( cindemir_er_is_privileged() ) {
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
	ob_start( 'cindemir_er_buffer_html' );
}

add_filter( 'rocket_buffer', 'cindemir_er_buffer_html', 99 );
add_filter( 'rocket_buffer', 'cindemir_er_rocket_tck', PHP_INT_MAX );
function cindemir_er_rocket_tck( $html ) {
	if ( ! is_string( $html ) || $html === '' ) {
		return $html;
	}
	return cindemir_er_strip_baro_tck( $html );
}

function cindemir_er_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	return cindemir_er_transform_html( $html, cindemir_er_request_path() );
}

add_filter( 'clean_url', 'cindemir_er_clean_baro_url', 99 );
function cindemir_er_clean_baro_url( $url ) {
	if ( ! is_string( $url ) || $url === '' ) {
		return $url;
	}
	if ( stripos( $url, 'baronet.istanbulbarosu.org.tr' ) === false && stripos( $url, 'tck=' ) === false ) {
		return $url;
	}
	return cindemir_er_strip_baro_tck( $url );
}

add_action( 'shutdown', 'cindemir_er_shutdown_tck_buffer', 2 );
add_action( 'shutdown', 'cindemir_er_shutdown_tck_buffer', 999 );
function cindemir_er_shutdown_tck_buffer(): void {
	if ( cindemir_er_is_privileged() ) {
		return;
	}
	ob_start(
		static function ( $html ) {
			if ( ! is_string( $html ) || $html === '' ) {
				return $html;
			}
			return cindemir_er_strip_baro_tck( $html );
		}
	);
}
