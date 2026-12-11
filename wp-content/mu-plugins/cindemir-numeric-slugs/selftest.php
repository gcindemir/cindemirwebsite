<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-numeric-slugs/selftest.php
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

require dirname( __DIR__ ) . '/cindemir-numeric-slugs.php';

$fail = 0;
function num_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$redir = cindemir_numslug_redirects();
$alias = cindemir_numslug_aliases();

num_ok( 'three numeric 301s (incl. unprefixed 2433-2 hop)', count( $redir ) === 3 );
num_ok(
	'3210-2 → escrow pretty',
	( $redir['/3210-2'] ?? '' ) === '/escrow-ve-oyun-hesabi-transferi/'
);
num_ok(
	'EN 2433-2 → liaison pretty',
	( $redir['/en/2433-2'] ?? '' ) === '/en/liaison-office-establishment-in-turkey/'
);
num_ok(
	'unprefixed 2433-2 → liaison pretty (live extra hop)',
	( $redir['/2433-2'] ?? '' ) === '/en/liaison-office-establishment-in-turkey/'
);
num_ok(
	'alias escrow → 3210-2',
	( $alias['/escrow-ve-oyun-hesabi-transferi'] ?? '' ) === '3210-2'
);
num_ok(
	'alias liaison → 2433-2',
	( $alias['/en/liaison-office-establishment-in-turkey'] ?? '' ) === '2433-2'
);
num_ok( 'does not copy PR #8 trafik 301', ! isset( $redir['/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2'] ) );
num_ok( 'does not copy PR #8 foreigners 301', ! isset( $redir['/en/foreigners-and-international-protection-in-turkey-2'] ) );
num_ok( 'does not 301 nominee', ! isset( $redir['/en/nominee-director-in-turkey'] ) );

num_ok(
	'path key strips slash',
	cindemir_numslug_path_key( '/3210-2/' ) === '/3210-2'
);

$_SERVER['REQUEST_URI'] = '/en/2433-2/?utm=1';
num_ok(
	'request path 2433',
	cindemir_numslug_request_path() === '/en/2433-2/'
);
num_ok(
	'redirect lookup with slash',
	isset( $redir[ cindemir_numslug_path_key( cindemir_numslug_request_path() ) ] )
);

$entry = cindemir_numslug_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/3210-2/' ),
	'post',
	null
);
num_ok(
	'sitemap rewrites 3210-2 to pretty',
	is_array( $entry ) && $entry['loc'] === 'https://cindemir.av.tr/escrow-ve-oyun-hesabi-transferi/'
);

$keep = cindemir_numslug_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/bisiklet-kazalarinda-tazminat/' ),
	'post',
	null
);
num_ok( 'sitemap leaves compensation posts alone', is_array( $keep ) && str_contains( $keep['loc'], 'bisiklet' ) );

$post = (object) array( 'post_name' => '3210-2' );
$link = cindemir_numslug_pretty_permalink( 'https://cindemir.av.tr/3210-2/', $post );
num_ok( 'permalink filter for 3210-2', $link === 'https://cindemir.av.tr/escrow-ve-oyun-hesabi-transferi/' );

$other = (object) array( 'post_name' => 'bisiklet-kazalarinda-tazminat' );
$olink = cindemir_numslug_pretty_permalink( 'https://cindemir.av.tr/bisiklet-kazalarinda-tazminat/', $other );
num_ok( 'permalink filter ignores other posts', $olink === 'https://cindemir.av.tr/bisiklet-kazalarinda-tazminat/' );

$_SERVER['REQUEST_URI'] = '/escrow-ve-oyun-hesabi-transferi/';
$vars = cindemir_numslug_alias_query( array( 'error' => '404' ) );
num_ok( 'alias query name', ( $vars['name'] ?? '' ) === '3210-2' );
num_ok( 'alias query post_type', ( $vars['post_type'] ?? '' ) === 'post' );
num_ok( 'alias query clears 404', ! isset( $vars['error'] ) );

$stop = cindemir_numslug_stop_pretty_canonical(
	'https://cindemir.av.tr/3210-2/',
	'https://cindemir.av.tr/escrow-ve-oyun-hesabi-transferi/'
);
num_ok( 'canonical redirect does not send pretty back to numeric', $stop === false );

echo $fail === 0 ? "all passed\n" : "$fail failed\n";
exit( $fail > 0 ? 1 : 0 );
