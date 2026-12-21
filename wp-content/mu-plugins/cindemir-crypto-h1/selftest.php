<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-crypto-h1/selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', '/tmp/' );

function add_action( $hook, $cb, $prio = 10 ) {}
function add_filter( $hook, $cb, $prio = 10, $accepted = 1 ) {}
function untrailingslashit( $value ) {
	return rtrim( (string) $value, '/\\' );
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function is_admin() {
	return false;
}
function is_feed() {
	return false;
}
function is_singular() {
	return true;
}
function get_queried_object_id() {
	return 0;
}
function get_post_field( $field, $id ) {
	return '';
}
function get_the_title() {
	return 'Kripto Varlıkların Hukuki Niteliği ve Mülkiyet Hakkı';
}

require dirname( __DIR__ ) . '/cindemir-crypto-h1.php';

$fail = 0;
function crypto_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$title = CINDEMIR_CRYPTO_H1_TITLE;

crypto_ok(
	'entities decode to the live title',
	cindemir_crypto_h1_normalize( 'Kripto Varl&#305;klar&#305;n Hukuki Niteli&#287;i ve M&uuml;lkiyet Hakk&#305;' ) === $title
);

$live_content = '<p><?xml encoding="UTF-8"><span class="entry-content"><h2>Kripto Varl&#305;klar&#305;n Hukuki Niteli&#287;i ve M&uuml;lkiyet Hakk&#305;</h2>
<p class="is-justified">Kripto varl&#305;klar&#305;n sermaye piyasas&#305; mevzuat&#305;nda tan&#305;mlanmas&#305;.</p>
<h2>Kripto varl&#305;klar m&uuml;lkiyet hakk&#305;na konu olabilir mi?</h2>
<p class="is-justified">T&uuml;rk e&#351;ya hukukunda.</p>';

$live_stripped = cindemir_crypto_h1_strip_leading_title_heading( $live_content, $title );
preg_match_all( '/<h2\b[^>]*>.*?<\/h2>/is', $live_stripped, $live_h2s );
$live_h2_texts = array_map( 'cindemir_crypto_h1_heading_text', $live_h2s[0] );
crypto_ok( 'live content loses duplicate title H2', ! in_array( $title, $live_h2_texts, true ) );
crypto_ok( 'live content keeps exactly one remaining H2', count( $live_h2_texts ) === 1 );
crypto_ok( 'live content keeps section H2', str_contains( $live_stripped, 'konu olabilir mi' ) );

$rest_content = '<h1>Kripto Varlıkların Hukuki Niteliği ve Mülkiyet Hakkı</h1>
<p>Kripto varlıkların sermaye piyasası mevzuatında tanımlanması.</p>
<h2>Kripto varlıklar mülkiyet hakkına konu olabilir mi?</h2>';

$rest_stripped = cindemir_crypto_h1_strip_leading_title_heading( $rest_content, $title );
crypto_ok( 'REST content loses duplicate H1', ! str_contains( $rest_stripped, '<h1>' ) );
crypto_ok( 'REST content keeps first section H2', str_contains( $rest_stripped, '<h2>Kripto varlıklar mülkiyet hakkına konu olabilir mi?</h2>' ) );
crypto_ok( 'REST content keeps intro paragraph', str_contains( $rest_stripped, 'sermaye piyasası mevzuatında' ) );

$page = '<html><body><h1 class="main-title">Kripto Varlıkların Hukuki Niteliği ve Mülkiyet Hakkı</h1>
<div class="blog-content"><h2>Kripto Varl&#305;klar&#305;n Hukuki Niteli&#287;i ve M&uuml;lkiyet Hakk&#305;</h2>
<p>Intro.</p>
<h2>Kripto varlıklar mülkiyet hakkına konu olabilir mi?</h2></div></body></html>';

$page_out = cindemir_crypto_h1_strip_duplicate_h2_after_h1( $page );
crypto_ok( 'page keeps theme H1', str_contains( $page_out, '<h1 class="main-title">' . $title . '</h1>' ) );
crypto_ok( 'page removes duplicate H2 after H1', substr_count( strtolower( $page_out ), '<h2' ) === 1 );
crypto_ok( 'page keeps section H2', str_contains( $page_out, 'konu olabilir mi?' ) );

$other = '<h1>Elektronik Para Kripto Varlıkları Türk Hukukunda Nasıl Değerlendirilir?</h1>
<h2>Elektronik Para Nedir?</h2>';
crypto_ok(
	'other article H2 is not stripped',
	cindemir_crypto_h1_strip_duplicate_h2_after_h1( $other ) === $other
);

$en = '<h1>The Legal Nature of Crypto Assets and Property Rights in Türkiye</h1>
<h2>Can crypto-assets be the subject of property rights?</h2>';
crypto_ok(
	'EN sibling is not stripped',
	cindemir_crypto_h1_strip_duplicate_h2_after_h1( $en ) === $en
);

$_SERVER['REQUEST_URI'] = '/kripto-varliklar-hukuki-nitelik-mulkiyet-hakki/';
crypto_ok( 'target path matches TR slug', cindemir_crypto_h1_is_target() );

$_SERVER['REQUEST_URI'] = '/legal-nature-crypto-assets-property-rights-turkey/';
crypto_ok( 'EN path is not a target', ! cindemir_crypto_h1_is_target() );

$_SERVER['REQUEST_URI'] = '/kripto-varliklar/';
crypto_ok( 'TR landing is not a target', ! cindemir_crypto_h1_is_target() );

$_SERVER['REQUEST_URI'] = '/elektronik-para-kripto-varliklari-turk-hukukunda-nasil-degerlendirilir/';
crypto_ok( 'other TR crypto article is not a target', ! cindemir_crypto_h1_is_target() );

$plugin = file_get_contents( dirname( __DIR__ ) . '/cindemir-crypto-h1.php' );
crypto_ok( 'plugin does not contain tck=', is_string( $plugin ) && ! str_contains( $plugin, 'tck=' ) );
crypto_ok( 'plugin does not invent KEP', is_string( $plugin ) && ! str_contains( strtolower( $plugin ), 'kep' ) );
crypto_ok( 'plugin does not solicit', is_string( $plugin ) && ! preg_match( '/bize ulaşın|iletişime geç|randevu/i', $plugin ) );

echo $fail === 0 ? "ALL PASSED\n" : "FAILED $fail\n";
exit( $fail === 0 ? 0 : 1 );
