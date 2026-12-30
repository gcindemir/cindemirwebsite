<?php
/**
 * Plugin Name: Cindemir EN SimplyBook
 * Description: SimplyBook calendar on the English contact page only. Does not add a calendar on TR, RU, or ZH.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

function cindemir_en_simplybook_is_en_contact(): bool {
	if ( is_admin() ) {
		return false;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return false;
	}
	if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
		return false;
	}
	if ( ! function_exists( 'is_singular' ) || ! is_singular() ) {
		return false;
	}

	$id   = (int) get_queried_object_id();
	$slug = (string) get_post_field( 'post_name', $id );
	if ( $slug !== 'cindemir-law-office-contact' && $id !== 185 ) {
		return false;
	}

	$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) : '';
	if ( is_string( $path ) && str_starts_with( $path, '/en/' ) ) {
		return true;
	}

	return $id === 185;
}

function cindemir_en_simplybook_src(): string {
	return 'https://cindemirlaw.simplybook.it/v2/#book';
}

function cindemir_en_simplybook_css(): string {
	return '#cindemir-en-simplybook{position:relative;z-index:1000001;max-width:1140px;margin:8px auto 48px;padding:0 16px;box-sizing:border-box}'
		. '#cindemir-en-simplybook h2{margin:0 0 8px;font-size:1.35rem;color:#2e5f5f}'
		. '#cindemir-en-simplybook .cindemir-en-simplybook__open{display:inline-block;margin:0 0 12px;color:#2e5f5f}'
		. '#cindemir-en-simplybook .cindemir-en-simplybook__frame{overflow-x:auto;max-width:100%}'
		. '#cindemir-en-simplybook iframe{display:block;width:100%;max-width:100%;height:920px;border:0;background:#fff}'
		. '@media (max-width:479px){#cindemir-en-simplybook iframe{height:780px}}';
}

function cindemir_en_simplybook_html(): string {
	$src = esc_url( cindemir_en_simplybook_src() );
	$html  = '<section id="cindemir-en-simplybook" aria-label="Appointment">';
	$html .= '<h2>Appointment</h2>';
	$html .= '<p><a class="cindemir-en-simplybook__open" href="' . $src . '" target="_blank" rel="noopener noreferrer">Open booking in a new tab</a></p>';
	$html .= '<div class="cindemir-en-simplybook__frame">';
	$html .= '<iframe src="' . $src . '" width="100%" height="920" title="Appointment" loading="eager" class="skip-lazy" data-no-lazy="1" data-no-optimize="1" allow="payment *; fullscreen *"></iframe>';
	$html .= '</div></section>';
	return $html;
}

function cindemir_en_simplybook_footer(): void {
	if ( ! cindemir_en_simplybook_is_en_contact() ) {
		return;
	}
	echo '<style id="cindemir-en-simplybook-css">' . cindemir_en_simplybook_css() . '</style>' . "\n";
	echo cindemir_en_simplybook_html();
	echo '<script id="cindemir-en-simplybook-js" data-no-optimize="1">(function(){var box=document.getElementById("cindemir-en-simplybook");if(!box)return;var wrap=document.querySelector(".cindemir-contact-wrap");if(wrap&&wrap.parentNode){wrap.parentNode.insertBefore(box,wrap.nextSibling);}})();</script>' . "\n";
}
add_action( 'wp_footer', 'cindemir_en_simplybook_footer', 5 );
