<?php
/**
 * Plugin Name: Cindemir Empty Team Placeholders
 * Description: Removes leftover empty Elementor sections on team pages (grey placeholder cards under Accounting).
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

/**
 * English Our Team (124) still has the old photo/bio Elementor shells after
 * the HTML team widget. Those columns use #eaeaea and 30px padding, which
 * render as empty grey cards under Accounting. TR/RU/ZH are included so the
 * same leftover empty sections/containers stay hidden if they reappear.
 */
function cindemir_empty_team_is_team_page(): bool {
	if ( is_admin() || ! is_singular() ) {
		return false;
	}

	$id   = (int) get_queried_object_id();
	$slug = (string) get_post_field( 'post_name', $id );

	return in_array( $id, array( 124, 440, 471, 576 ), true )
		|| in_array( $slug, array( 'our-team', 'avukatlarimiz', 'our-team-ru', 'our-team-zn' ), true );
}

function cindemir_empty_team_element_has_widget( $element ): bool {
	if ( ! is_object( $element ) ) {
		return false;
	}

	if ( method_exists( $element, 'get_type' ) && $element->get_type() === 'widget' ) {
		return true;
	}

	if ( ! method_exists( $element, 'get_children' ) ) {
		return false;
	}

	foreach ( $element->get_children() as $child ) {
		if ( cindemir_empty_team_element_has_widget( $child ) ) {
			return true;
		}
	}

	return false;
}

function cindemir_empty_team_should_render( $should_render, $element ) {
	if ( $should_render && cindemir_empty_team_is_team_page() && ! cindemir_empty_team_element_has_widget( $element ) ) {
		return false;
	}

	return $should_render;
}

add_filter( 'elementor/frontend/section/should_render', 'cindemir_empty_team_should_render', 10, 2 );
add_filter( 'elementor/frontend/container/should_render', 'cindemir_empty_team_should_render', 10, 2 );
add_filter( 'elementor/frontend/column/should_render', 'cindemir_empty_team_should_render', 10, 2 );

function cindemir_empty_team_assets(): void {
	if ( ! cindemir_empty_team_is_team_page() ) {
		return;
	}

	$css = <<<'CSS'
body.page-id-124 .elementor-124 > .elementor-section.elementor-top-section:not(:has(.elementor-widget)),
body.page-id-576 .elementor-576 > .elementor-section.elementor-top-section:not(:has(.elementor-widget)),
body.page-id-124 .elementor-widget-wrap:not(:has(.elementor-widget)),
body.page-id-440 .elementor-440 > .e-con.e-parent:not(:has(.elementor-widget)),
body.page-id-471 .elementor-471 > .e-con.e-parent:not(:has(.elementor-widget)),
body.page-id-576 .elementor-576 > .e-con.e-parent:not(:has(.elementor-widget)),
body.page-id-124 .elementor-element-97c2be1,
body.page-id-124 .elementor-element-6e63525,
body.page-id-124 .elementor-element-e82faf5,
body.page-id-124 .elementor-element-49f54c1,
body.page-id-124 .elementor-element-2a1bad1,
body.page-id-124 .elementor-element-53506f2,
body.page-id-124 .elementor-element-9c130e8,
body.page-id-576 .elementor-element-d860856 {
	display: none !important;
	height: 0 !important;
	min-height: 0 !important;
	margin: 0 !important;
	padding: 0 !important;
	overflow: hidden !important;
	background: none !important;
	border: 0 !important;
	box-shadow: none !important;
}
CSS;

	$js = <<<'JS'
(function(){
	function run(){
		var root=document.querySelector(".elementor");
		if(!root)return;
		root.querySelectorAll(".elementor-top-section,.e-con.e-parent").forEach(function(el){
			if(!el.querySelector(".elementor-widget")){el.remove();}
		});
	}
	if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",run);
	else run();
})();
JS;

	echo '<style id="cindemir-empty-team-placeholders">' . $css . '</style>' . "\n";
	echo '<script id="cindemir-empty-team-placeholders-js" data-no-optimize="1">' . $js . '</script>' . "\n";
}
add_action( 'wp_head', 'cindemir_empty_team_assets', 99 );
