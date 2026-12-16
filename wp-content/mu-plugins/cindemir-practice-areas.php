<?php
/**
 * Plugin Name: Cindemir Practice Areas
 * Description: Readable homepage “Çalışma alanlarımız” boxes on mobile (white links on teal, no clip).
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Homepage practice-area boxes are teal (#2e5f5f) with linkified titles/items.
 * cindemir-service-landings paints `.cdm-pa-wrap a { color:#1a4f8b }`, which
 * is dark-on-teal (~1.5:1). Also reset extra h3 margin and inline-block
 * wrapping that put list bullets on the last wrapped line.
 */
function cindemir_pa_css(): string {
	return <<<'CSS'
.cdm-pa-wrap,
.cdm-pa-grid,
.cdm-pa-box,
.elementor-element-dfa401c,
.elementor-element-dfa401c .elementor-widget-container,
.elementor-element-dfa401a,
.elementor-element-dfa401a .elementor-container,
.elementor-element-dfa401b,
.elementor-element-dfa401b > .elementor-element-populated {
	overflow: visible !important;
	height: auto !important;
	max-height: none !important;
	clip: auto !important;
	clip-path: none !important;
	opacity: 1 !important;
	visibility: visible !important;
}
.cdm-pa-h {
	color: #1a3333 !important;
	background: transparent !important;
	font-size: 22px !important;
	line-height: 1.3 !important;
	font-weight: 700 !important;
	margin: 0 0 16px !important;
	padding: 0 !important;
	text-align: center !important;
}
.cdm-pa-grid {
	display: grid !important;
	grid-template-columns: 1fr 1fr;
	gap: 20px !important;
	align-items: stretch !important;
}
.cdm-pa-box {
	background: #2e5f5f !important;
	color: #fff !important;
	text-align: left !important;
	padding: 24px 20px !important;
	border: 2px solid #e0cfae !important;
	border-radius: 10px !important;
	box-sizing: border-box !important;
	height: auto !important;
	min-height: 0 !important;
	font-size: 16px !important;
	line-height: 1.5 !important;
}
.cdm-pa-box h3,
.cdm-pa-box h3.elementor-heading-title {
	color: #fff !important;
	background: transparent !important;
	text-align: left !important;
	margin: 0 0 10px !important;
	padding: 0 !important;
	font-size: 18px !important;
	line-height: 1.3 !important;
	font-weight: 700 !important;
	letter-spacing: normal !important;
	text-transform: none !important;
}
html body .cdm-pa-box a,
html body .cdm-pa-box h3 a,
html body .cdm-pa-box li a,
html body .cdm-pa-wrap .cdm-pa-box a {
	color: #fff !important;
	-webkit-text-fill-color: #fff !important;
	background: transparent !important;
	display: inline !important;
	padding: 0 !important;
	margin: 0 !important;
	border: 0 !important;
	border-radius: 0 !important;
	font-size: inherit !important;
	line-height: inherit !important;
	font-weight: inherit !important;
	text-decoration: underline !important;
	text-underline-offset: 2px !important;
	text-decoration-thickness: 1px !important;
	text-decoration-color: rgba(255, 255, 255, 0.55) !important;
	white-space: normal !important;
	overflow: visible !important;
	max-width: none !important;
}
html body .cdm-pa-box a:hover,
html body .cdm-pa-box a:focus-visible,
html body .cdm-pa-box h3 a:hover,
html body .cdm-pa-box li a:hover {
	color: #f3ead6 !important;
	-webkit-text-fill-color: #f3ead6 !important;
	text-decoration-color: #f3ead6 !important;
}
.cdm-pa-box ul {
	margin: 0 !important;
	padding: 0 0 0 1.2em !important;
	list-style: disc outside !important;
}
.cdm-pa-box li {
	color: #fff !important;
	display: list-item !important;
	margin: 0 0 8px !important;
	padding: 0 !important;
	line-height: 1.45 !important;
	font-size: 15px !important;
	list-style: disc outside !important;
}
.cdm-pa-langs,
.cdm-pa-bam {
	color: #333 !important;
	font-size: 16px !important;
	line-height: 1.5 !important;
	text-align: left !important;
}
.cdm-pa-bam a {
	color: #1a4f8b !important;
	-webkit-text-fill-color: #1a4f8b !important;
	text-decoration: underline !important;
}
@media (min-width: 768px) {
	.cdm-pa-grid .cdm-pa-box:nth-child(5) {
		grid-column: 1 / -1;
		width: calc((100% - 20px) / 2);
		max-width: 100%;
		justify-self: center;
		height: auto !important;
	}
}
@media (max-width: 767px) {
	.cdm-pa-grid {
		grid-template-columns: 1fr !important;
		gap: 14px !important;
	}
	.cdm-pa-h {
		font-size: 22px !important;
		margin: 0 0 14px !important;
	}
	.cdm-pa-box {
		padding: 18px 16px !important;
		width: 100% !important;
		max-width: 100% !important;
	}
	.cdm-pa-box h3,
	.cdm-pa-box h3.elementor-heading-title {
		font-size: 17px !important;
	}
	.cdm-pa-box li {
		font-size: 15px !important;
	}
}
CSS;
}

function cindemir_pa_print_css(): void {
	if ( is_admin() ) {
		return;
	}
	echo '<style id="cindemir-practice-areas-css">' . cindemir_pa_css() . '</style>' . "\n";
}
add_action( 'wp_head', 'cindemir_pa_print_css', 110 );
add_action( 'wp_footer', 'cindemir_pa_print_css', 110 );
