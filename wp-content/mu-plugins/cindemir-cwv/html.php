<?php
/**
 * HTML transforms for GSC mobile LCP (2.5s+ on article groups).
 *
 * Does not change CTA copy, Telegram FAB, KEP, TCK, landings, contact-cta,
 * crypto-h1, or tazminat-internal-links.
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_CWV_MARKER = 'cindemir-cwv-css-v102';
const CINDEMIR_CWV_HERO_PNG = 'https://cindemir.av.tr/wp-content/uploads/2026/11/cindemir-team-meeting-2026.png';
const CINDEMIR_CWV_HERO_OLD = 'https://cindemir.av.tr/wp-content/uploads/2019/12/rsz_18-2.webp';

/**
 * Stylesheets that must not stay as a head <link rel=stylesheet>.
 *
 * v1.0.0 left <noscript><link rel=stylesheet></noscript> fallbacks in <head>
 * (Chrome/Lighthouse/guest grep still treat those as blocking). v1.0.1 drops
 * those tags and also catches the rest of elementor/assets/css/.
 *
 * @return list<string>
 */
function cindemir_cwv_async_needles(): array {
	return array(
		'krystal-style.min.css',
		'krystal-style-responsive.min.css',
		'joinchat.min.css',
		'joinchat.css',
		'elementor/assets/css/',
		'/uploads/elementor/css/post-',
	);
}

function cindemir_cwv_should_async_href( string $href ): bool {
	foreach ( cindemir_cwv_async_needles() as $needle ) {
		if ( str_contains( $href, $needle ) ) {
			return true;
		}
	}
	return false;
}

function cindemir_cwv_critical_css(): string {
	return <<<'CSS'
html{background:#fff}
body{margin:0;color:#222;font-family:Arial,Helvetica,sans-serif}
body.single div.page-title,body.single-post div.page-title,body.post-template-default div.page-title,body.page:not(.home) div.page-title,body.wp-singular:not(.home) div.page-title,body.archive div.page-title,body.search div.page-title{background:#2e5f5f;padding:0!important;margin:0}
body.single .page-title .section-title.page-title,body.single-post .page-title .section-title.page-title,body.post-template-default .page-title .section-title.page-title,body.page:not(.home) .page-title .section-title.page-title,body.wp-singular:not(.home) .page-title .section-title.page-title,body.archive .page-title .section-title.page-title,body.search .page-title .section-title.page-title{padding:72px 16px 16px!important}
body.single .page-title .main-title,body.single-post .page-title .main-title,body.post-template-default .page-title .main-title,body.page:not(.home) .page-title .main-title,body.wp-singular:not(.home) .page-title .main-title,body.archive .page-title .main-title,body.search .page-title .main-title,body.single h1.entry-title,body.page:not(.home) h1.entry-title{color:#fff!important;font-family:Arial,Helvetica,sans-serif!important;font-weight:700!important;line-height:1.3!important;margin:0!important;padding:.25rem .5rem .5rem!important;font-size:clamp(1.35rem,4.2vw,2rem)!important;visibility:visible!important;opacity:1!important}
.bread-crumb{display:none!important}
@media(max-width:767px){header.menu-wrapper,body header.menu-wrapper,body header.menu-wrapper.fixed,body.single header.menu-wrapper.fixed,body.page:not(.home) header.menu-wrapper.fixed{position:sticky!important;top:0!important;left:auto!important;right:auto!important;width:100%!important;background:#2e5f5f!important;z-index:1001!important}body.single .page-title .section-title.page-title,body.single-post .page-title .section-title.page-title,body.post-template-default .page-title .section-title.page-title,body.page:not(.home) .page-title .section-title.page-title,body.wp-singular:not(.home) .page-title .section-title.page-title,body.archive .page-title .section-title.page-title{padding:16px 12px 14px!important}}
@media(min-width:768px){html body.home .elementor-element-93a25f4,html body.home .elementor-element-93a25f4>.elementor-widget-wrap{background-color:transparent!important;background-image:none!important}html body.home .elementor-element-93a25f4 .elementor-widget-image,html body.home .elementor-element-93a25f4 .elementor-widget-container{height:100%!important;padding:0!important;margin:0!important}html body.home .elementor-element-93a25f4 img{width:100%!important;height:100%!important;object-fit:cover!important;object-position:left center!important;display:block!important}}
CSS;
}

function cindemir_cwv_fix_css_glue( string $html ): string {
	if ( ! str_contains( $html, 'importantbody' ) ) {
		return $html;
	}
	return str_replace( 'top:0!importantbody.single', 'top:0!important}body.single', $html );
}

/**
 * Drop <noscript><link rel=stylesheet></noscript> for delayed CSS.
 * Those fallbacks stay in <head> as real stylesheet tokens for guest grep
 * and some parsers even when JS is on.
 */
function cindemir_cwv_strip_noscript_css( string $html ): string {
	if ( ! str_contains( strtolower( $html ), '<noscript>' ) ) {
		return $html;
	}

	return preg_replace_callback(
		'#<noscript>\s*(<link\b[^>]*>)\s*</noscript>#i',
		static function ( array $m ): string {
			$tag = $m[1];
			if ( ! preg_match( '/\bhref\s*=\s*(["\'])([^"\']+)\1/i', $tag, $hm ) ) {
				return $m[0];
			}
			return cindemir_cwv_should_async_href( $hm[2] ) ? '' : $m[0];
		},
		$html
	) ?? $html;
}

function cindemir_cwv_delay_script_id( string $href ): string {
	return 'cindemir-cwv-css-' . substr( md5( $href ), 0, 8 );
}

/**
 * Convert matching render-blocking stylesheets to a first-paint delay script.
 * If the delay script already exists, delete leftover <link> copies.
 */
function cindemir_cwv_async_css( string $html ): string {
	if ( ! preg_match_all( '#<link\b[^>]*>#i', $html, $matches, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}

	$delta = 0;
	foreach ( $matches[0] as $match ) {
		$tag    = $match[0];
		$offset = $match[1] + $delta;
		$lower  = strtolower( $tag );

		if ( ! str_contains( $lower, 'rel="stylesheet"' ) && ! str_contains( $lower, "rel='stylesheet'" ) ) {
			continue;
		}
		if ( str_contains( $tag, 'data-cindemir-cwv-async' ) ) {
			continue;
		}
		$prefix     = substr( $html, 0, $offset );
		$ns_open    = strrpos( $prefix, '<noscript>' );
		$ns_close   = strrpos( $prefix, '</noscript>' );
		$inside_ns  = $ns_open !== false && ( $ns_close === false || $ns_open > $ns_close );
		if ( $inside_ns ) {
			continue;
		}
		if ( ! preg_match( '/\bhref\s*=\s*(["\'])([^"\']+)\1/i', $tag, $hm ) ) {
			continue;
		}
		$href = $hm[2];
		if ( ! cindemir_cwv_should_async_href( $href ) ) {
			continue;
		}

		$href_js = function_exists( 'wp_json_encode' )
			? wp_json_encode( $href )
			: json_encode( $href, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS );
		if ( ! is_string( $href_js ) ) {
			$href_js = '"' . str_replace( array( '\\', '"' ), array( '\\\\', '\\"' ), $href ) . '"';
		}
		$id = cindemir_cwv_delay_script_id( $href );
		if ( str_contains( $html, 'id="' . $id . '"' ) ) {
			$html   = substr_replace( $html, '', $offset, strlen( $tag ) );
			$delta -= strlen( $tag );
			continue;
		}

		$script = '<script id="' . $id . '" data-cindemir-cwv-async="1" data-no-optimize="1">(function(){var h=' . $href_js . ',l=0;function go(){if(l)return;l=1;var e=document.createElement("link");e.rel="stylesheet";e.href=h;document.head.appendChild(e);}function start(){if("requestAnimationFrame"in window)requestAnimationFrame(function(){setTimeout(go,0);});else setTimeout(go,0);}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",start,{once:true});else start();})();</script>';

		$html   = substr_replace( $html, $script, $offset, strlen( $tag ) );
		$delta += strlen( $script ) - strlen( $tag );
	}

	return $html;
}

function cindemir_cwv_inject_critical( string $html ): string {
	$block = '<style id="' . CINDEMIR_CWV_MARKER . '">' . cindemir_cwv_critical_css() . '</style>' . "\n";
	if ( str_contains( $html, 'id="' . CINDEMIR_CWV_MARKER . '"' ) ) {
		return $html;
	}
	$html = preg_replace( '#<style id="cindemir-cwv-css-v10[0-9]">.*?</style>\s*#s', '', $html, 1 ) ?? $html;
	if ( ! str_contains( strtolower( $html ), '</head>' ) ) {
		return $html;
	}
	return preg_replace( '#</head>#i', $block . '</head>', $html, 1 ) ?? $html;
}

/**
 * Homepage currently preloads rsz_18-2.webp but paints the 676KB team PNG.
 * Retarget the preload at the image that is actually LCP.
 */
function cindemir_cwv_fix_homepage_preload( string $html ): string {
	if ( ! str_contains( $html, 'cindemir-team-meeting-2026.png' ) ) {
		return $html;
	}
	if ( ! str_contains( $html, 'rsz_18-2.webp' ) ) {
		return $html;
	}

	return preg_replace_callback(
		'#<link\b[^>]*>#i',
		static function ( array $m ): string {
			$tag   = $m[0];
			$lower = strtolower( $tag );
			if ( ! str_contains( $lower, 'rel="preload"' ) && ! str_contains( $lower, "rel='preload'" ) ) {
				return $tag;
			}
			if ( ! str_contains( $lower, 'as="image"' ) && ! str_contains( $lower, "as='image'" ) ) {
				return $tag;
			}
			if ( ! str_contains( $tag, 'rsz_18-2.webp' ) ) {
				return $tag;
			}
			return str_replace( CINDEMIR_CWV_HERO_OLD, CINDEMIR_CWV_HERO_PNG, $tag );
		},
		$html
	) ?? $html;
}

/**
 * Featured images must not be lazy if they can be LCP on some singles.
 */
function cindemir_cwv_unlazy_lcp_images( string $html ): string {
	if ( ! str_contains( $html, 'wp-post-image' ) && ! str_contains( $html, 'fetchpriority' ) ) {
		return $html;
	}

	return preg_replace_callback(
		'#<img\b[^>]*>#i',
		static function ( array $m ): string {
			$tag = $m[0];
			if ( ! str_contains( $tag, 'wp-post-image' ) ) {
				return $tag;
			}
			if ( str_contains( $tag, 'data-lazy-src=' ) ) {
				$tag = preg_replace( '/\ssrc=(["\'])[^"\']*\1/i', '', $tag ) ?? $tag;
				$tag = str_replace( 'data-lazy-src=', 'src=', $tag );
			}
			$tag = preg_replace( '/\sloading=(["\'])lazy\1/i', ' loading="eager"', $tag ) ?? $tag;
			if ( ! str_contains( strtolower( $tag ), 'fetchpriority' ) ) {
				$tag = preg_replace( '/<img\b/i', '<img fetchpriority="high"', $tag, 1 ) ?? $tag;
			}
			return $tag;
		},
		$html
	) ?? $html;
}

function cindemir_cwv_transform_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}

	$html = cindemir_cwv_fix_css_glue( $html );
	$html = cindemir_cwv_strip_noscript_css( $html );
	$html = cindemir_cwv_async_css( $html );
	$html = cindemir_cwv_inject_critical( $html );
	$html = cindemir_cwv_fix_homepage_preload( $html );
	$html = cindemir_cwv_unlazy_lcp_images( $html );

	return $html;
}
