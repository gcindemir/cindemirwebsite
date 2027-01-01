<?php
/**
 * Plugin Name: Cindemir Homepage Hero LCP
 * Description: Homepage-only: compressed hero WebP, deferred Maps iframe, and reserved Elementor hero geometry so desktop CLS cannot jump.
 * Version: 1.2.3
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
	return in_array( $id, array( 771, 2445, 774, 777 ), true );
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
.elementor-777 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
.elementor-777 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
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
@media (min-width: 768px) {
	.home .elementor-element-8873fd6 {
		min-height: 0;
		padding: 0 0 400px 0 !important;
	}
	.home .elementor-element-8873fd6 > .elementor-container {
		min-height: 53px;
	}
	.home .elementor-element-a709fa8 {
		margin-top: -300px !important;
	}
}
.home section.elementor-element-8873fd6.elementor-section-stretched {
	width: 100vw !important;
	max-width: 100vw !important;
	left: calc(50% - 50vw) !important;
	right: auto !important;
	position: relative;
}
.home .elementor-section .elementor-container {
	display: flex;
	margin-inline: auto;
	position: relative;
	flex-wrap: wrap;
}
.home .elementor-section.elementor-section-boxed > .elementor-container {
	max-width: 1140px;
}
.home .elementor-section.elementor-section-items-middle > .elementor-container {
	align-items: center;
}
@media (max-width: 1024px) {
	.home .elementor-section.elementor-section-boxed > .elementor-container {
		max-width: 1024px;
	}
}
@media (max-width: 767px) {
	.home .elementor-section.elementor-section-boxed > .elementor-container {
		max-width: 767px;
	}
}
.home .elementor-column {
	display: flex;
	min-height: 1px;
	position: relative;
	width: 100%;
}
.home .elementor-widget-wrap {
	display: flex;
	align-content: flex-start;
	flex-wrap: wrap;
	position: relative;
	width: 100%;
}
.home .elementor-widget-wrap > .elementor-element {
	width: 100%;
}
@media (min-width: 768px) {
	.home .elementor-column.elementor-col-50,
	.home .elementor-column[data-col="50"] {
		width: 50%;
	}
	.home .elementor-column.elementor-col-100,
	.home .elementor-column[data-col="100"] {
		width: 100%;
	}
	.home .elementor-column.elementor-element-72bd0f3 {
		width: 40.532%;
	}
	.home .elementor-column.elementor-element-93a25f4 {
		width: 59.468%;
	}
	.home .elementor-element-72bd0f3 > .elementor-element-populated {
		padding: 70px 60px;
	}
	.home .elementor-element-2ca8b23 .elementor-heading-title {
		font-size: 24px;
		font-weight: 700;
		letter-spacing: 0;
	}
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
	.elementor-777 .elementor-element.elementor-element-8873fd6:not(.elementor-motion-effects-element-type-background),
	.elementor-777 .elementor-element.elementor-element-8873fd6 > .elementor-motion-effects-container > .elementor-motion-effects-layer,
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
		padding-bottom: 120px !important;
	}
	.home .elementor-element-a709fa8 {
		margin-top: -80px !important;
	}
}
.home .elementor-widget-google_maps .elementor-custom-embed {
	position: relative;
	min-height: 300px;
	background: #eef5f5;
	overflow: hidden;
}
.home .elementor-widget-google_maps iframe {
	display: block;
	width: 100%;
	min-height: 300px;
	border: 0;
	background: #eef5f5;
}
.home .cindemir-map-facade {
	position: absolute;
	inset: 0;
	z-index: 2;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 10px;
	margin: 0;
	padding: 16px;
	border: 0;
	background: #eef5f5;
	color: #1a3333;
	font: 600 15px/1.3 Inter,"Helvetica Neue",Arial,sans-serif;
	cursor: pointer;
}
.home .cindemir-map-facade[hidden] {
	display: none !important;
}
.home .elementor-widget-google_maps.is-map-live .cindemir-map-facade {
	display: none !important;
}
CSS;
}

function cindemir_hero_lcp_maps_js(): string {
	return <<<'JS'
(function(){
	function iframe(){
		return document.querySelector(".home iframe[data-cindemir-map],.home iframe[data-src*='maps.google.com']");
	}
	function load(){
		var el=iframe();
		if(!el)return;
		var src=el.getAttribute("data-src");
		if(!src||el.getAttribute("data-cindemir-map-loaded")==="1")return;
		el.setAttribute("data-cindemir-map-loaded","1");
		el.src=src;
		var w=el.closest(".elementor-widget-google_maps");
		if(w)w.classList.add("is-map-live");
		var f=document.querySelector(".cindemir-map-facade");
		if(f)f.hidden=true;
	}
	function setup(){
		var el=iframe();
		if(!el)return;
		var box=el.closest(".elementor-custom-embed")||el.parentNode;
		if(box&&!box.querySelector(".cindemir-map-facade")){
			var b=document.createElement("button");
			b.type="button";
			b.className="cindemir-map-facade";
			b.textContent="Ofis konumu — haritayı göster";
			b.addEventListener("click",function(e){e.preventDefault();load();});
			box.appendChild(b);
		}
		function watch(){
			if(!("IntersectionObserver" in window)){load();return;}
			var io=new IntersectionObserver(function(entries){
				entries.forEach(function(en){
					if(en.isIntersecting){load();io.disconnect();}
				});
			},{root:null,rootMargin:"0px",threshold:0.2});
			io.observe(box);
		}
		if(document.readyState==="complete"){
			if("requestIdleCallback" in window)requestIdleCallback(watch,{timeout:2500});
			else setTimeout(watch,1);
		}else{
			window.addEventListener("load",function(){
				if("requestIdleCallback" in window)requestIdleCallback(watch,{timeout:2500});
				else setTimeout(watch,1);
			},{once:true});
		}
	}
	if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",setup,{once:true});
	else setup();
})();
JS;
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
	echo '<script id="cindemir-hero-lcp-maps" data-no-optimize="1">' . cindemir_hero_lcp_maps_js() . '</script>' . "\n";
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

	$map = preg_replace(
		'#(<iframe\b[^>]*?)\s+src="(https://maps\.google\.com/maps[^"]*)"#i',
		'$1 data-cindemir-map="1" data-src="$2"',
		$html,
		1
	);
	if ( is_string( $map ) ) {
		$html = $map;
	}

	return is_string( $html ) ? $html : '';
}

function cindemir_hero_lcp_html_looks_like_homepage( string $html ): bool {
	return str_contains( $html, 'elementor-771' )
		|| str_contains( $html, 'elementor-2445' )
		|| str_contains( $html, 'elementor-774' )
		|| str_contains( $html, 'elementor-777' )
		|| ( str_contains( $html, 'elementor-element-8873fd6' ) && str_contains( $html, 'home' ) );
}
