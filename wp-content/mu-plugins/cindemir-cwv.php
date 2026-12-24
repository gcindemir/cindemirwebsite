<?php
/**
 * Plugin Name: Cindemir Core Web Vitals
 * Description: Mobile LCP: non-blocking CSS, critical H1 paint, CSS glue fix, homepage LCP preload.
 * Version: 1.0.2
 * Author: Cindemir Hukuk Bürosu
 *
 * Nested: upload folder cindemir-cwv/ first, then this loader. If the folder
 * is missing the loader no-ops so File Manager cannot white-screen the site.
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'CINDEMIR_CWV_VER' ) ) {
	return;
}

define( 'CINDEMIR_CWV_VER', '1.0.2' );
define( 'CINDEMIR_CWV_DIR', __DIR__ . '/cindemir-cwv' );

if ( ! is_readable( CINDEMIR_CWV_DIR . '/html.php' ) || ! is_readable( CINDEMIR_CWV_DIR . '/hooks.php' ) ) {
	return;
}

require_once CINDEMIR_CWV_DIR . '/html.php';
require_once CINDEMIR_CWV_DIR . '/hooks.php';
