<?php
/**
 * Plugin Name: Cindemir Hero Photo
 * Description: Serves the 2026 team-meeting PNG in place of 2019/12/540664430.webp (Elementor, theme, srcset, og:image) without deleting the old file. Also paints language homepages with that PNG.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_HERO_PHOTO_OLD_DIR = '/wp-content/uploads/2019/12/';
const CINDEMIR_HERO_PHOTO_NEW_DIR = '/wp-content/uploads/2026/11/';
const CINDEMIR_HERO_PHOTO_PNG     = 'https://cindemir.av.tr/wp-content/uploads/2026/11/cindemir-team-meeting-2026.png';

/**
 * Longest-first filename map so sized srcset URLs rewrite before the full file.
 *
 * @return array<string, string>
 */
function cindemir_hero_photo_file_map(): array {
	return array(
		'540664430-300x200.webp' => 'cindemir-team-meeting-2026-300x200.png',
		'540664430-768x512.webp' => 'cindemir-team-meeting-2026-768x512.png',
		'540664430-150x150.webp' => 'cindemir-team-meeting-2026-150x150.png',
		'540664430.webp'         => 'cindemir-team-meeting-2026.png',
	);
}

/**
 * Rewrite 2019/12/540664430.webp (and its srcset sizes) to the 2026 PNG.
 * Leaves 2020/01 JPG copies and the old webp file on disk untouched.
 *
 * @param mixed $value HTML, URL, JSON, or srcset string.
 * @return mixed
 */
function cindemir_hero_photo_rewrite( $value ) {
	if ( ! is_string( $value ) || $value === '' ) {
		return $value;
	}
	if ( ! str_contains( $value, '540664430' ) ) {
		return $value;
	}

	foreach ( cindemir_hero_photo_file_map() as $old_file => $new_file ) {
		$old_path = CINDEMIR_HERO_PHOTO_OLD_DIR . $old_file;
		$new_path = CINDEMIR_HERO_PHOTO_NEW_DIR . $new_file;
		$value    = str_replace(
			array(
				$old_path,
				str_replace( '/', '\/', $old_path ),
			),
			array(
				$new_path,
				str_replace( '/', '\/', $new_path ),
			),
			$value
		);
	}

	return $value;
}

function cindemir_hero_photo_is_privileged(): bool {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return true;
	}
	if ( is_user_logged_in() ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	return str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' );
}

function cindemir_hero_photo_css(): string {
	$url = CINDEMIR_HERO_PHOTO_PNG;
	return <<<CSS
.elementor-771 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-771 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.elementor-2445 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-2445 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.elementor-774 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-774 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.elementor-element-03fc622:not(.elementor-motion-effects-element-type-background),
.elementor-element-03fc622 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.home-bg-item,
#slider-inner {
	background-image: url("{$url}") !important;
	background-size: cover !important;
	background-position: center center !important;
}
CSS;
}

add_action( 'wp_head', 'cindemir_hero_photo_head', 100 );
function cindemir_hero_photo_head(): void {
	if ( cindemir_hero_photo_is_privileged() ) {
		return;
	}
	echo '<style id="cindemir-hero-photo">' . cindemir_hero_photo_css() . '</style>' . "\n";
}

add_action( 'template_redirect', 'cindemir_hero_photo_buffer_start', 4 );
function cindemir_hero_photo_buffer_start(): void {
	if ( cindemir_hero_photo_is_privileged() || is_feed() || is_robots() ) {
		return;
	}
	ob_start( 'cindemir_hero_photo_buffer_html' );
}

function cindemir_hero_photo_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	$html = cindemir_hero_photo_rewrite( $html );
	$png  = CINDEMIR_HERO_PHOTO_PNG;
	$next = preg_replace(
		'#(<div id="slider-inner"[^>]*data-image-src=")[^"]+(")#',
		'$1' . $png . '$2',
		$html,
		1
	);
	if ( is_string( $next ) ) {
		$html = $next;
	}
	return $html;
}

add_filter( 'rocket_buffer', 'cindemir_hero_photo_buffer_html', 20 );

add_filter( 'wp_get_attachment_url', 'cindemir_hero_photo_rewrite' );
add_filter( 'wp_get_attachment_thumb_url', 'cindemir_hero_photo_rewrite' );
add_filter( 'the_content', 'cindemir_hero_photo_rewrite', 20 );
add_filter( 'wpseo_opengraph_image', 'cindemir_hero_photo_rewrite' );
add_filter( 'wpseo_twitter_image', 'cindemir_hero_photo_rewrite' );
add_filter( 'wpseo_xml_sitemap_img_src', 'cindemir_hero_photo_rewrite' );

add_filter( 'wp_get_attachment_image_src', 'cindemir_hero_photo_image_src' );
/**
 * @param array<int, mixed>|false $image
 * @return array<int, mixed>|false
 */
function cindemir_hero_photo_image_src( $image ) {
	if ( is_array( $image ) && isset( $image[0] ) && is_string( $image[0] ) ) {
		$image[0] = cindemir_hero_photo_rewrite( $image[0] );
	}
	return $image;
}

add_filter( 'wp_calculate_image_srcset', 'cindemir_hero_photo_srcset' );
/**
 * @param array<int, array<string, mixed>> $sources
 * @return array<int, array<string, mixed>>
 */
function cindemir_hero_photo_srcset( $sources ) {
	if ( ! is_array( $sources ) ) {
		return $sources;
	}
	foreach ( $sources as $width => $source ) {
		if ( isset( $source['url'] ) && is_string( $source['url'] ) ) {
			$sources[ $width ]['url'] = cindemir_hero_photo_rewrite( $source['url'] );
		}
	}
	return $sources;
}

add_filter( 'wp_get_attachment_image_attributes', 'cindemir_hero_photo_image_attrs' );
/**
 * @param array<string, mixed> $attr
 * @return array<string, mixed>
 */
function cindemir_hero_photo_image_attrs( $attr ) {
	if ( ! is_array( $attr ) ) {
		return $attr;
	}
	foreach ( array( 'src', 'srcset' ) as $key ) {
		if ( isset( $attr[ $key ] ) && is_string( $attr[ $key ] ) ) {
			$attr[ $key ] = cindemir_hero_photo_rewrite( $attr[ $key ] );
		}
	}
	return $attr;
}
