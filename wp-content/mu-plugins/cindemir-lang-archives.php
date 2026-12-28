<?php
/**
 * Plugin Name: Cindemir Language Archives
 * Description: Keep article hubs, Display Posts lists, and related/recent widgets on the current language. Does not recategorize posts or change permalinks.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Article hub path (no trailing slash) => language.
 *
 * @return array<string, string>
 */
function cindemir_lang_hubs(): array {
	return array(
		'/makaleler'      => 'tr',
		'/en/articles'    => 'en',
		'/ru/articles-ru' => 'ru',
		'/zh/articles-zh' => 'zh',
	);
}

/**
 * @return 'tr'|'en'|'ru'|'zh'
 */
function cindemir_lang_current(): string {
	if ( defined( 'ICL_LANGUAGE_CODE' ) && is_string( ICL_LANGUAGE_CODE ) && ICL_LANGUAGE_CODE !== '' ) {
		$code = strtolower( substr( ICL_LANGUAGE_CODE, 0, 2 ) );
		if ( in_array( $code, array( 'tr', 'en', 'ru', 'zh' ), true ) ) {
			return $code;
		}
	}
	if ( function_exists( 'pll_current_language' ) ) {
		$pll = pll_current_language();
		if ( is_string( $pll ) && $pll !== '' ) {
			$code = strtolower( substr( $pll, 0, 2 ) );
			if ( in_array( $code, array( 'tr', 'en', 'ru', 'zh' ), true ) ) {
				return $code;
			}
		}
	}
	$wpml = apply_filters( 'wpml_current_language', null );
	if ( is_string( $wpml ) && $wpml !== '' ) {
		$code = strtolower( substr( $wpml, 0, 2 ) );
		if ( in_array( $code, array( 'tr', 'en', 'ru', 'zh' ), true ) ) {
			return $code;
		}
	}
	$path = cindemir_lang_request_path();
	$hub  = cindemir_lang_hub_for_path( $path );
	if ( is_string( $hub ) ) {
		return $hub;
	}
	$from_path = cindemir_lang_from_path( $path );
	return $from_path ?? 'tr';
}

function cindemir_lang_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_lang_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = untrailingslashit( $path );
	}
	if ( preg_match( '#/page/\d+$#', $path ) ) {
		$path = (string) preg_replace( '#/page/\d+$#', '', $path );
		if ( $path === '' ) {
			$path = '/';
		}
	}
	return $path;
}

function cindemir_lang_hub_for_path( string $path ): ?string {
	$key  = cindemir_lang_path_key( $path );
	$hubs = cindemir_lang_hubs();
	return $hubs[ $key ] ?? null;
}

/**
 * Language prefix on a permalink path. Null when the path is TR-root
 * (including English/Russian posts that were saved as Polylang TR).
 */
function cindemir_lang_from_path( string $path ): ?string {
	$path = '/' . ltrim( rawurldecode( $path ), '/' );
	if ( preg_match( '#^/(en|ru|zh)(/|$)#', $path, $m ) ) {
		return $m[1];
	}
	return null;
}

/**
 * Detect language from a title. Script first, then words. "Türkiye" in an
 * otherwise English title does not make the post Turkish.
 *
 * @return 'tr'|'en'|'ru'|'zh'|null
 */
function cindemir_lang_from_text( string $text ): ?string {
	$text = trim( html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	if ( $text === '' ) {
		return null;
	}

	if ( preg_match( '/\p{Han}/u', $text ) ) {
		return 'zh';
	}
	if ( preg_match( '/\p{Cyrillic}/u', $text ) ) {
		return 'ru';
	}

	$stripped = preg_replace(
		'/\b(t[uü]rkiye|turkiye|istanbul|cindemir|mica)\b/iu',
		' ',
		$text
	);
	$stripped = is_string( $stripped ) ? $stripped : $text;

	if ( preg_match( '/[ğĞıİöÖşŞüÜçÇâîûÂÎÛ]/u', $stripped ) ) {
		return 'tr';
	}

	$lower = mb_strtolower( $stripped, 'UTF-8' );
	$tr_hits = preg_match_all(
		'/\b(ve|ile|için|icin|hukuk|hukuki|tazminat|dava|davası|davasi|sözleşme|sozlesme|nedir|nasıl|nasil|kapsamında|kapsamina|kapsamına|yükümlülük|yukumluluk|ihraç|ihrac|tanıma|tanima|tenfiz|mahkeme|yargıtay|yargitay|kaza|kazası|kazasi|tokenler|tokenlerin|kripto|varlık|varlik)\b/u',
		$lower
	);
	$en_hits = preg_match_all(
		'/\b(the|and|under|with|from|legal|crypto|token|tokens|law|compensation|duties|issuance|redemption|nature|property|rights|does|cover|problems|classification|whether|decentralised|decentralized|hybrid|asset-referenced|e-money)\b/u',
		$lower
	);
	$tr_hits = is_int( $tr_hits ) ? $tr_hits : 0;
	$en_hits = is_int( $en_hits ) ? $en_hits : 0;

	if ( $tr_hits > $en_hits ) {
		return 'tr';
	}
	if ( $en_hits > 0 ) {
		return 'en';
	}
	if ( preg_match( '/[A-Za-z]/', $text ) ) {
		return 'en';
	}
	return null;
}

/**
 * @param object|int $post
 */
function cindemir_lang_detect_post( $post ): string {
	$title = '';
	$path  = '';
	$id    = 0;

	if ( is_object( $post ) ) {
		$title = isset( $post->post_title ) ? (string) $post->post_title : '';
		$id    = isset( $post->ID ) ? (int) $post->ID : 0;
		if ( function_exists( 'get_permalink' ) && $id > 0 ) {
			$link = get_permalink( $id );
			if ( is_string( $link ) && $link !== '' ) {
				$parsed = wp_parse_url( $link, PHP_URL_PATH );
				$path   = is_string( $parsed ) ? $parsed : '';
			}
		}
		if ( $path === '' && ! empty( $post->post_name ) ) {
			$path = '/' . ltrim( (string) $post->post_name, '/' );
		}
	}

	$from_text = cindemir_lang_from_text( $title );
	if ( is_string( $from_text ) ) {
		return $from_text;
	}

	$from_path = cindemir_lang_from_path( $path );
	if ( is_string( $from_path ) ) {
		return $from_path;
	}

	if ( $id > 0 && function_exists( 'pll_get_post_language' ) ) {
		$pll = pll_get_post_language( $id );
		if ( is_string( $pll ) ) {
			$code = strtolower( substr( $pll, 0, 2 ) );
			if ( in_array( $code, array( 'tr', 'en', 'ru', 'zh' ), true ) ) {
				return $code;
			}
		}
	}

	return 'tr';
}

function cindemir_lang_is_privileged(): bool {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return true;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return true;
	}
	if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
		return true;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' ) ) {
		return true;
	}
	return false;
}

/**
 * @param mixed $query
 */
function cindemir_lang_is_listing_query( $query ): bool {
	if ( ! is_object( $query ) || ! method_exists( $query, 'get' ) ) {
		return false;
	}
	if ( cindemir_lang_is_privileged() ) {
		return false;
	}
	if ( $query->get( 'cindemir_lang_skip' ) ) {
		return false;
	}
	if ( $query->get( 'p' ) || $query->get( 'page_id' ) || $query->get( 'pagename' ) ) {
		return false;
	}
	if ( $query->get( 'name' ) && ! $query->get( 'post_type' ) ) {
		return false;
	}
	$pt = $query->get( 'post_type' );
	if ( $pt === 'page' || $pt === 'attachment' || $pt === 'revision' || $pt === 'nav_menu_item' ) {
		return false;
	}
	if ( is_array( $pt ) && $pt !== array() && ! in_array( 'post', $pt, true ) ) {
		return false;
	}
	if ( is_string( $pt ) && $pt !== '' && $pt !== 'post' && $pt !== 'any' ) {
		return false;
	}
	if ( isset( $query->is_singular ) && $query->is_singular && empty( $query->is_home ) && empty( $query->is_archive ) && empty( $query->is_search ) ) {
		return false;
	}
	return true;
}

/**
 * Strip list items whose title/URL language does not match $want.
 */
function cindemir_lang_filter_list_html( string $html, string $want ): string {
	return (string) preg_replace_callback(
		'#<li\b[^>]*>\s*<a\b[^>]*href=(["\'])([^"\']+)\1[^>]*>(.*?)</a>\s*</li>#is',
		static function ( array $m ) use ( $want ): string {
			$href  = $m[2];
			$title = trim( html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			$path  = wp_parse_url( $href, PHP_URL_PATH );
			$path  = is_string( $path ) ? $path : '';
			$detected = cindemir_lang_from_text( $title );
			if ( $detected === null ) {
				$detected = cindemir_lang_from_path( $path ) ?? 'tr';
			}
			return $detected === $want ? $m[0] : '';
		},
		$html
	);
}

/**
 * @param array<int, mixed> $posts
 * @return array<int, mixed>
 */
function cindemir_lang_keep_matching_posts( array $posts, string $want ): array {
	$kept = array();
	foreach ( $posts as $post ) {
		if ( ! is_object( $post ) ) {
			$kept[] = $post;
			continue;
		}
		$type = isset( $post->post_type ) ? (string) $post->post_type : 'post';
		if ( $type !== 'post' ) {
			$kept[] = $post;
			continue;
		}
		if ( cindemir_lang_detect_post( $post ) === $want ) {
			$kept[] = $post;
		}
	}
	return $kept;
}

add_action( 'pre_get_posts', 'cindemir_lang_pre_get_posts', 99 );
function cindemir_lang_pre_get_posts( $query ): void {
	if ( ! cindemir_lang_is_listing_query( $query ) ) {
		return;
	}
	if ( ! $query->get( 'lang' ) && function_exists( 'pll_languages_list' ) ) {
		$query->set( 'lang', cindemir_lang_current() );
	}
}

add_filter( 'the_posts', 'cindemir_lang_the_posts', 20, 2 );
function cindemir_lang_the_posts( $posts, $query ) {
	if ( ! is_array( $posts ) || ! cindemir_lang_is_listing_query( $query ) ) {
		return $posts;
	}

	$want = cindemir_lang_current();
	$kept = cindemir_lang_keep_matching_posts( $posts, $want );

	$ppp = (int) $query->get( 'posts_per_page' );
	if ( $ppp < 1 ) {
		return $kept;
	}

	$need = $ppp - count( $kept );
	if ( $need > 0 && ! $query->get( 'cindemir_lang_filling' ) && function_exists( 'get_posts' ) ) {
		$exclude = array();
		foreach ( $posts as $post ) {
			if ( is_object( $post ) && isset( $post->ID ) ) {
				$exclude[] = (int) $post->ID;
			}
		}
		$fill_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => min( 80, $need * 5 ),
			'post__not_in'        => $exclude,
			'ignore_sticky_posts' => true,
			'suppress_filters'    => false,
			'cindemir_lang_filling' => 1,
			'no_found_rows'       => true,
		);
		if ( function_exists( 'pll_languages_list' ) ) {
			$fill_args['lang'] = $want;
		}
		$more = get_posts( $fill_args );
		if ( is_array( $more ) ) {
			$kept = array_merge( $kept, cindemir_lang_keep_matching_posts( $more, $want ) );
		}
	}

	if ( count( $kept ) > $ppp ) {
		$kept = array_slice( $kept, 0, $ppp );
	}

	if ( is_object( $query ) ) {
		$query->post_count = count( $kept );
	}

	return $kept;
}

add_filter( 'display_posts_shortcode_args', 'cindemir_lang_dps_args' );
function cindemir_lang_dps_args( $args ) {
	if ( ! is_array( $args ) ) {
		return $args;
	}
	$args['lang'] = cindemir_lang_current();
	return $args;
}

add_filter( 'display_posts_shortcode_output', 'cindemir_lang_dps_output', 10, 4 );
function cindemir_lang_dps_output( $output, $atts = null, $inner = null, $post = null ) {
	if ( ! is_string( $output ) || $output === '' ) {
		return $output;
	}
	if ( is_object( $post ) && cindemir_lang_detect_post( $post ) !== cindemir_lang_current() ) {
		return '';
	}
	return $output;
}

add_filter( 'widget_posts_args', 'cindemir_lang_widget_posts_args' );
function cindemir_lang_widget_posts_args( $args ) {
	if ( ! is_array( $args ) ) {
		return $args;
	}
	$args['lang']              = cindemir_lang_current();
	$args['suppress_filters']  = false;
	return $args;
}

add_filter( 'widget_display_callback', 'cindemir_lang_widget_display', 10, 3 );
function cindemir_lang_widget_display( $instance, $widget, $args ) {
	if ( ! is_array( $instance ) || ! is_object( $widget ) ) {
		return $instance;
	}
	$base = isset( $widget->id_base ) ? (string) $widget->id_base : '';
	$looks_like_posts = $base === 'recent-posts'
		|| str_contains( $base, 'related' )
		|| str_contains( $base, 'cdm' );
	if ( ! $looks_like_posts ) {
		return $instance;
	}
	if ( ! method_exists( $widget, 'widget' ) ) {
		return $instance;
	}
	ob_start();
	$widget->widget( $args, $instance );
	$html = (string) ob_get_clean();
	echo cindemir_lang_filter_list_html( $html, cindemir_lang_current() );
	return false;
}

add_filter( 'the_content', 'cindemir_lang_filter_hub_content', 20 );
function cindemir_lang_filter_hub_content( $content ) {
	if ( ! is_string( $content ) || $content === '' ) {
		return $content;
	}
	$want = cindemir_lang_hub_for_path( cindemir_lang_request_path() );
	if ( ! is_string( $want ) ) {
		return $content;
	}
	return cindemir_lang_filter_list_html( $content, $want );
}
