<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-uncategorized/selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', '/tmp/' );

function add_action( $hook, $cb, $prio = 10 ) {}
function add_filter( $hook, $cb, $prio = 10, $accepted = 1 ) {}
function home_url() {
	return 'https://cindemir.av.tr';
}
function untrailingslashit( $value ) {
	return rtrim( (string) $value, '/\\' );
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function is_admin() {
	return false;
}
function wp_doing_ajax() {
	return false;
}
function wp_doing_cron() {
	return false;
}
function is_user_logged_in() {
	return false;
}

require dirname( __DIR__ ) . '/cindemir-uncategorized.php';

$fail = 0;
function uncat_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

uncat_ok( 'tr archive', cindemir_uncat_is_archive_path( '/category/uncategorized-tr/' ) );
uncat_ok( 'tr page 2', cindemir_uncat_is_archive_path( '/category/uncategorized-tr/page/2/' ) );
uncat_ok( 'az-tr', cindemir_uncat_is_archive_path( '/category/uncategorized-az-tr/' ) );
uncat_ok( 'az remnant', cindemir_uncat_is_archive_path( '/category/uncategorized-az/' ) );
uncat_ok( 'ru', cindemir_uncat_is_archive_path( '/ru/category/uncategorized-ru/' ) );
uncat_ok( 'zh', cindemir_uncat_is_archive_path( '/zh/category/uncategorized-zh/' ) );
uncat_ok( 'child family under uncat-tr', cindemir_uncat_is_archive_path( '/category/uncategorized-tr/family/' ) );
uncat_ok( 'does not match EN general', ! cindemir_uncat_is_archive_path( '/en/category/general/' ) );
uncat_ok( 'does not match post permalink', ! cindemir_uncat_is_archive_path( '/bisiklet-kazalarinda-tazminat/' ) );
uncat_ok( 'does not match makaleler page', ! cindemir_uncat_is_archive_path( '/makaleler/' ) );

uncat_ok( 'TR hub', cindemir_uncat_hub_for_path( '/category/uncategorized-tr/' ) === '/makaleler/' );
uncat_ok( 'az-tr hub is TR articles', cindemir_uncat_hub_for_path( '/category/uncategorized-az-tr/' ) === '/makaleler/' );
uncat_ok( 'RU hub', cindemir_uncat_hub_for_path( '/ru/category/uncategorized-ru/' ) === '/ru/articles-ru/' );
uncat_ok( 'ZH hub', cindemir_uncat_hub_for_path( '/zh/category/uncategorized-zh/' ) === '/zh/articles-zh/' );
uncat_ok( 'page 2 still hub not paged', cindemir_uncat_hub_for_path( '/category/uncategorized-tr/page/2/' ) === '/makaleler/' );

$entry = cindemir_uncat_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/category/uncategorized-tr/' ),
	'term',
	(object) array( 'slug' => 'uncategorized-tr' )
);
uncat_ok( 'sitemap drops uncategorized-tr', $entry === false );

$keep = cindemir_uncat_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/en/category/general/' ),
	'term',
	(object) array( 'slug' => 'general' )
);
uncat_ok( 'sitemap keeps EN general', is_array( $keep ) );

$post = cindemir_uncat_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/bisiklet-kazalarinda-tazminat/' ),
	'post',
	null
);
uncat_ok( 'sitemap keeps compensation post', is_array( $post ) && str_contains( $post['loc'], 'bisiklet' ) );

uncat_ok( 'slug helper', cindemir_uncat_is_uncategorized_slug( 'uncategorized-zh' ) );
uncat_ok( 'slug helper ignores general', ! cindemir_uncat_is_uncategorized_slug( 'general' ) );

echo $fail === 0 ? "all passed\n" : "$fail failed\n";
exit( $fail > 0 ? 1 : 0 );
