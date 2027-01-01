<?php
/**
 * Plugin Name: Cindemir Homepage Hero LCP
 * Description: Homepage-only: serve a compressed team-meeting WebP as the Elementor hero background, kill the PNG/courthouse CSS conflict, preload the LCP image, and stop lazy-loading it.
 * Version: 1.0.1
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_HERO_LCP_PNG      = 'cindemir-team-meeting-2026.png';
const CINDEMIR_HERO_LCP_COURTHOUSE = '2019/12/rsz_18-2.webp';
const CINDEMIR_HERO_LCP_W        = 1024;
const CINDEMIR_HERO_LCP_H        = 683;

function cindemir_hero_lcp_is_privileged(): bool {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return true;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	return str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' );
}

/**
 * Language homepages only. Does not run on /iletisim/, /makaleler/, landings, or articles.
 */
function cindemir_hero_lcp_is_homepage(): bool {
	if ( cindemir_hero_lcp_is_privileged() ) {
		return false;
	}
	if ( is_front_page() ) {
		return true;
	}
	$id = (int) get_queried_object_id();
	return in_array( $id, array( 771, 2445, 774 ), true );
}

function cindemir_hero_lcp_url( string $file ): string {
	$uploads = WP_CONTENT_DIR . '/uploads/2026/11/' . $file;
	if ( is_readable( $uploads ) ) {
		return content_url( '/uploads/2026/11/' . $file );
	}
	$bundled = WP_CONTENT_DIR . '/mu-plugins/cindemir-hero-lcp/' . $file;
	if ( is_readable( $bundled ) ) {
		return content_url( '/mu-plugins/cindemir-hero-lcp/' . $file );
	}
	return content_url( '/mu-plugins/' . $file );
}

function cindemir_hero_lcp_full_url(): string {
	return cindemir_hero_lcp_url( 'cindemir-team-meeting-2026.webp' );
}

function cindemir_hero_lcp_mobile_url(): string {
	return cindemir_hero_lcp_url( 'cindemir-team-meeting-2026-768.webp' );
}

function cindemir_hero_lcp_css(): string {
	$full = cindemir_hero_lcp_full_url();
	$mob  = cindemir_hero_lcp_mobile_url();
	return <<<CSS
.elementor-771 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-771 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.elementor-2445 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-2445 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.elementor-774 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-774 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.home .elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.home .elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.home .elementor-element-03fc622:not(.elementor-motion-effects-element-type-background),
.home .elementor-element-03fc622 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
.home .home-bg-item,
.home #slider-inner {
	background-image: url("{$full}") !important;
	background-size: cover !important;
	background-position: center center !important;
	background-repeat: no-repeat !important;
}
.home .elementor-element-8873fd6 {
	min-height: 280px;
}
.home img.wp-image-6184,
.home img[src*="health-image"] {
	width: 560px;
	height: 373px;
	max-width: 100%;
	height: auto;
	aspect-ratio: 560 / 373;
}
@media (max-width: 767px) {
	.elementor-771 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
	.elementor-771 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
	.elementor-2445 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
	.elementor-2445 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
	.elementor-774 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
	.elementor-774 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
	.home .elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
	.home .elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
	.home .elementor-element-03fc622:not(.elementor-motion-effects-element-type-background),
	.home .elementor-element-03fc622 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
	.home .home-bg-item,
	.home #slider-inner {
		background-image: url("{$mob}") !important;
	}
	.home .elementor-element-8873fd6 {
		min-height: 220px;
	}
}
CSS;
}

add_action( 'wp_head', 'cindemir_hero_lcp_head', 120 );
function cindemir_hero_lcp_head(): void {
	if ( ! cindemir_hero_lcp_is_homepage() ) {
		return;
	}
	$full = esc_url( cindemir_hero_lcp_full_url() );
	$mob  = esc_url( cindemir_hero_lcp_mobile_url() );
	echo '<link rel="preload" as="image" href="' . $mob . '" type="image/webp" media="(max-width: 767px)" fetchpriority="high">' . "\n";
	echo '<link rel="preload" as="image" href="' . $full . '" type="image/webp" media="(min-width: 768px)" fetchpriority="high">' . "\n";
	echo '<style id="cindemir-hero-lcp">' . cindemir_hero_lcp_css() . '</style>' . "\n";
}

add_action( 'template_redirect', 'cindemir_hero_lcp_buffer_start', 3 );
function cindemir_hero_lcp_buffer_start(): void {
	if ( ! cindemir_hero_lcp_is_homepage() || is_feed() || is_robots() ) {
		return;
	}
	ob_start( 'cindemir_hero_lcp_buffer_html' );
}

add_filter( 'rocket_buffer', 'cindemir_hero_lcp_buffer_html', 999 );

function cindemir_hero_lcp_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	if ( ! cindemir_hero_lcp_html_looks_like_homepage( $html ) ) {
		return $html;
	}

	$full = cindemir_hero_lcp_full_url();

	$html = str_replace(
		array(
			'https://cindemir.av.tr/wp-content/uploads/2026/11/' . CINDEMIR_HERO_LCP_PNG,
			'/wp-content/uploads/2026/11/' . CINDEMIR_HERO_LCP_PNG,
			'https://cindemir.av.tr/wp-content/uploads/' . CINDEMIR_HERO_LCP_COURTHOUSE,
			'/wp-content/uploads/' . CINDEMIR_HERO_LCP_COURTHOUSE,
		),
		array(
			$full,
			$full,
			$full,
			$full,
		),
		$html
	);

	$slider = preg_replace(
		'#(<div id="slider-inner"[^>]*data-image-src=")[^"]+(")#',
		'$1' . $full . '$2',
		$html,
		1
	);
	if ( is_string( $slider ) ) {
		$html = $slider;
	}

	$html = preg_replace(
		'#<link rel="preload" as="image" href="[^"]*cindemir-team-meeting-2026\.png"[^>]*>#',
		'',
		$html
	);
	$html = preg_replace(
		'#<link rel="preload" as="image" href="' . preg_quote( $full, '#' ) . '"(?![^>]*media=)[^>]*>#',
		'',
		$html
	);

	$html = preg_replace(
		'#(<img\b[^>]*health-image[^>]*?)\sloading="lazy"#i',
		'$1',
		$html
	);
	$html = preg_replace(
		'#(<img\b[^>]*health-image[^>]*?)\sloading="lazy"#i',
		'$1',
		$html
	);

	return is_string( $html ) ? $html : '';
}

function cindemir_hero_lcp_html_looks_like_homepage( string $html ): bool {
	return str_contains( $html, 'elementor-771' )
		|| str_contains( $html, 'elementor-2445' )
		|| str_contains( $html, 'elementor-774' );
}
