<?php
/**
 * Plugin Name: Cindemir Crypto Heading Dedup
 * Description: Removes the duplicate title heading on the TR crypto-assets property-rights article only.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_CRYPTO_H1_SLUG  = 'kripto-varliklar-hukuki-nitelik-mulkiyet-hakki';
const CINDEMIR_CRYPTO_H1_TITLE = 'Kripto Varlıkların Hukuki Niteliği ve Mülkiyet Hakkı';

function cindemir_crypto_h1_request_path_key(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( $uri, PHP_URL_PATH ) : parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	$path = rawurldecode( $path );
	if ( $path !== '/' ) {
		$path = function_exists( 'untrailingslashit' ) ? untrailingslashit( $path ) : rtrim( $path, '/\\' );
	}
	return $path;
}

function cindemir_crypto_h1_is_target(): bool {
	if ( function_exists( 'is_admin' ) && is_admin() ) {
		return false;
	}

	if ( cindemir_crypto_h1_request_path_key() === '/' . CINDEMIR_CRYPTO_H1_SLUG ) {
		return true;
	}

	if ( function_exists( 'is_singular' ) && is_singular() && function_exists( 'get_queried_object_id' ) && function_exists( 'get_post_field' ) ) {
		$id   = (int) get_queried_object_id();
		$slug = $id ? (string) get_post_field( 'post_name', $id ) : '';
		if ( $slug === CINDEMIR_CRYPTO_H1_SLUG ) {
			return true;
		}
	}

	return false;
}

function cindemir_crypto_h1_normalize( string $text ): string {
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	if ( function_exists( 'wp_strip_all_tags' ) ) {
		$text = wp_strip_all_tags( $text );
	} else {
		$text = trim( strip_tags( $text ) );
	}
	$collapsed = preg_replace( '/\s+/u', ' ', $text );
	return is_string( $collapsed ) ? trim( $collapsed ) : trim( $text );
}

function cindemir_crypto_h1_heading_text( string $heading_html ): string {
	$inner = preg_replace( '/^<h[1-6]\b[^>]*>|<\/h[1-6]>$/is', '', $heading_html );
	return cindemir_crypto_h1_normalize( is_string( $inner ) ? $inner : '' );
}

/**
 * Drop the first H1/H2 in post content when it repeats the post title.
 * Live REST still has a content H1; the theme already prints the same string as H1.
 */
function cindemir_crypto_h1_strip_leading_title_heading( string $content, string $title ): string {
	$norm_title = cindemir_crypto_h1_normalize( $title );
	if ( $norm_title === '' || ! preg_match( '/<(h[12])\b[^>]*>.*?<\/\1>/is', $content, $match, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}

	$full = $match[0][0];
	if ( cindemir_crypto_h1_heading_text( $full ) !== $norm_title ) {
		return $content;
	}

	$pos = $match[0][1];
	return substr( $content, 0, $pos ) . ltrim( substr( $content, $pos + strlen( $full ) ) );
}

/**
 * Live HTML: theme H1.main-title, then the same string as the next H2.
 * Remove only that following H2; keep the H1 and later section headings.
 */
function cindemir_crypto_h1_strip_duplicate_h2_after_h1( string $html ): string {
	if ( ! preg_match( '/<h1\b[^>]*>.*?<\/h1>/is', $html, $h1, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}

	$h1_html = $h1[0][0];
	$h1_end  = $h1[0][1] + strlen( $h1_html );
	$rest    = substr( $html, $h1_end );
	if ( ! preg_match( '/<(h[1-6])\b[^>]*>.*?<\/\1>/is', $rest, $next, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}

	if ( strtolower( $next[1][0] ) !== 'h2' ) {
		return $html;
	}

	$h2_html = $next[0][0];
	$h1_text = cindemir_crypto_h1_heading_text( $h1_html );
	if ( $h1_text === '' || $h1_text !== cindemir_crypto_h1_heading_text( $h2_html ) ) {
		return $html;
	}

	$h2_pos = $h1_end + $next[0][1];
	return substr( $html, 0, $h2_pos ) . substr( $html, $h2_pos + strlen( $h2_html ) );
}

function cindemir_crypto_h1_filter_content( $content ) {
	if ( ! is_string( $content ) || $content === '' || ! cindemir_crypto_h1_is_target() ) {
		return $content;
	}

	$title = CINDEMIR_CRYPTO_H1_TITLE;
	if ( function_exists( 'get_the_title' ) ) {
		$from_post = (string) get_the_title();
		if ( $from_post !== '' ) {
			$title = $from_post;
		}
	}

	return cindemir_crypto_h1_strip_leading_title_heading( $content, $title );
}
add_filter( 'the_content', 'cindemir_crypto_h1_filter_content', 12 );

function cindemir_crypto_h1_buffer_start(): void {
	if ( ! cindemir_crypto_h1_is_target() ) {
		return;
	}
	if ( function_exists( 'is_feed' ) && is_feed() ) {
		return;
	}
	ob_start( 'cindemir_crypto_h1_buffer_html' );
}
add_action( 'template_redirect', 'cindemir_crypto_h1_buffer_start', 3 );

function cindemir_crypto_h1_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<h1' ) ) {
		return $html;
	}
	return cindemir_crypto_h1_strip_duplicate_h2_after_h1( $html );
}
