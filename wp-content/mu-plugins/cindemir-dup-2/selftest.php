<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-dup-2/selftest.php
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

require dirname( __DIR__ ) . '/cindemir-dup-2.php';

$fail = 0;
function dup2_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$map = cindemir_dup2_redirects();
dup2_ok(
	'nominee EN short → -2',
	( $map['/en/nominee-director-in-turkey'] ?? '' ) === '/en/nominee-director-in-turkey-2/'
);
dup2_ok( 'exactly one 301 in this batch', count( $map ) === 1 );
dup2_ok(
	'does not copy PR #8 trafik 301',
	! isset( $map['/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2'] )
);
dup2_ok(
	'does not copy PR #8 foreigners 301',
	! isset( $map['/en/foreigners-and-international-protection-in-turkey-2'] )
);
dup2_ok( 'does not touch numeric 3210-2', ! isset( $map['/3210-2'] ) );
dup2_ok( 'does not touch numeric 2433-2', ! isset( $map['/en/2433-2'] ) );
dup2_ok(
	'does not 301 RU Austria -2 onto Germany',
	! isset( $map['/ru/признание-и-исполнение-решений-судов-2'] )
);

dup2_ok(
	'path key strips slash',
	cindemir_dup2_path_key( '/en/nominee-director-in-turkey/' ) === '/en/nominee-director-in-turkey'
);
dup2_ok(
	'path key decodes',
	cindemir_dup2_path_key( '/en/nominee-director-in-turkey' ) === '/en/nominee-director-in-turkey'
);

$_SERVER['REQUEST_URI'] = '/en/nominee-director-in-turkey/?utm=1';
dup2_ok(
	'request path from REQUEST_URI',
	cindemir_dup2_request_path() === '/en/nominee-director-in-turkey/'
);
dup2_ok(
	'redirect lookup with trailing slash',
	isset( $map[ cindemir_dup2_path_key( cindemir_dup2_request_path() ) ] )
);

$entry = cindemir_dup2_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/en/nominee-director-in-turkey/' ),
	'post',
	null
);
dup2_ok( 'sitemap drops nominee short slug', $entry === false );

$keep = cindemir_dup2_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/en/nominee-director-in-turkey-2/' ),
	'post',
	null
);
dup2_ok( 'sitemap keeps nominee -2', is_array( $keep ) && $keep['loc'] === 'https://cindemir.av.tr/en/nominee-director-in-turkey-2/' );

$trafik = cindemir_dup2_sitemap_entry(
	array( 'loc' => 'https://cindemir.av.tr/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2/' ),
	'post',
	null
);
dup2_ok( 'sitemap still lists trafik -2 (not this batch)', is_array( $trafik ) );

echo $fail === 0 ? "all passed\n" : "$fail failed\n";
exit( $fail > 0 ? 1 : 0 );
