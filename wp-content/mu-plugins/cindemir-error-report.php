<?php
/**
 * Plugin Name: Cindemir Error Report Fixes
 * Description: Live fixes from the 18 Dec 2026 verified error report (ZH home loop, spam pings, KVKK, titles, sitemap, footer).
 * Version: 1.0.5
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

define( 'CINDEMIR_ER_DIR', __DIR__ . '/cindemir-error-report' );

require_once CINDEMIR_ER_DIR . '/html.php';
require_once CINDEMIR_ER_DIR . '/hooks.php';
