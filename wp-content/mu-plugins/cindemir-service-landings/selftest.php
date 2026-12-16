<?php
/**
 * CLI self-test (no WordPress). php selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', __DIR__ . '/' );

require __DIR__ . '/data.php';
require __DIR__ . '/html.php';
require __DIR__ . '/content-tr.php';
require __DIR__ . '/content-en.php';
require __DIR__ . '/content-ru.php';

$fail = 0;

function svc_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'OK  ' : 'FAIL' ) . ' ' . $label . "\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$catalog = cindemir_svc_catalog();
svc_ok( '7 practice keys', count( $catalog ) === 7 );
foreach ( $catalog as $key => $langs ) {
	svc_ok( "$key has tr/en/ru", isset( $langs['tr'], $langs['en'], $langs['ru'] ) );
}

$paths = array();
foreach ( $catalog as $key => $langs ) {
	foreach ( $langs as $lang => $page ) {
		svc_ok( "$lang/$key unique path", ! isset( $paths[ $page['path'] ] ) );
		$paths[ $page['path'] ] = $key . ':' . $lang;
		$body                   = call_user_func( 'cindemir_svc_content_' . $lang, $key );
		$html                   = cindemir_svc_render_body( array_merge( $page, array( 'key' => $key, 'lang' => $lang ) ), $body );
		$text                   = strip_tags( $html );
		$words                  = preg_match_all( '/\p{L}+/u', $text );
		svc_ok( "$lang/$key wordcount>=220 ($words)", $words >= 220 );
		svc_ok( "$lang/$key has hub+contact", str_contains( $html, 'hizmetlerimiz' ) || str_contains( $html, '/en/services/' ) || str_contains( $html, '/ru/services-ru/' ) );
		svc_ok( "$lang/$key has related", ! empty( $body['related'] ) && count( $body['related'] ) >= 3 );
	}
}

$tenfiz = cindemir_svc_render_body(
	array_merge( $catalog['tenfiz']['tr'], array( 'key' => 'tenfiz', 'lang' => 'tr' ) ),
	cindemir_svc_content_tr( 'tenfiz' )
);
svc_ok( 'TR tenfiz cites 5718', str_contains( $tenfiz, '5718' ) );
svc_ok( 'TR tenfiz does not push 2675 as current', ! preg_match( '/2675 sayılı yasa gereğince/u', $tenfiz ) );
svc_ok( 'TR tenfiz mentions 2675 only as repealed', str_contains( $tenfiz, '2675' ) && str_contains( $tenfiz, 'yürürlükte değildir' ) );

$en_tenfiz = cindemir_svc_render_body(
	array_merge( $catalog['tenfiz']['en'], array( 'key' => 'tenfiz', 'lang' => 'en' ) ),
	cindemir_svc_content_en( 'tenfiz' )
);
svc_ok( 'EN tenfiz cites 5718', str_contains( $en_tenfiz, '5718' ) );

$home = '<div class="cdm-pa-wrap"><h3>Tazminat Hukuku</h3><ul><li>Trafik kazalarından doğan tazminat</li><li>Kripto varlıklar ve dijital ekonomi mevzuatı</li></ul><h3>Ceza Hukuku ve Ceza Yargılaması</h3></div>';
$linked = cindemir_svc_linkify_html( $home, cindemir_svc_homepage_links()['tr'] );
svc_ok( 'homepage h3 tazminat linked', str_contains( $linked, '<a href="/tazminat-hukuku/">Tazminat Hukuku</a>' ) );
svc_ok( 'homepage kripto li linked', str_contains( $linked, '<a href="/kripto-varliklar/">Kripto varlıklar ve dijital ekonomi mevzuatı</a>' ) );
svc_ok( 'homepage ceza h3 linked', str_contains( $linked, '<a href="/ceza-hukuku/">Ceza Hukuku ve Ceza Yargılaması</a>' ) );

$front_src = (string) file_get_contents( dirname( __DIR__ ) . '/cindemir-service-landings.php' );
svc_ok( 'front css does not paint all wrap links blue', ! str_contains( $front_src, '.cdm-pa-wrap a,.cindemir-svc-hubnav a{color:#1a4f8b}' ) );
svc_ok( 'front css paints box links white', str_contains( $front_src, '.cdm-pa-box a,.cdm-pa-box h3 a,.cdm-pa-box li a{color:#fff}' ) );

$pa_src = (string) file_get_contents( dirname( __DIR__ ) . '/cindemir-practice-areas.php' );
svc_ok( 'practice-areas css forces white box links', str_contains( $pa_src, '.cdm-pa-wrap .cdm-pa-box a' ) && str_contains( $pa_src, 'color: #fff !important' ) );
svc_ok( 'practice-areas css keeps bam links blue', str_contains( $pa_src, '.cdm-pa-bam a' ) && str_contains( $pa_src, 'color: #1a4f8b !important' ) );

$redir = cindemir_svc_redirects();
svc_ok( 'trafik -2 301', $redir['/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat-2'] === '/olumlu-ve-yaralanmali-trafik-kazalarinda-tazminat/' );
svc_ok( 'foreigners -2 301', $redir['/en/foreigners-and-international-protection-in-turkey-2'] === '/en/foreigners-and-international-protection-in-turkey/' );
svc_ok( '3210-2 301', $redir['/3210-2'] === '/escrow-ve-oyun-hesabi-transferi/' );
svc_ok( '2433-2 301', $redir['/en/2433-2'] === '/en/liaison-office-establishment-in-turkey/' );

$noindex = cindemir_svc_noindex_canonical();
svc_ok( 'polonya noindex', isset( $noindex['polonya-mahkeme-kararlarinin-taninmasi-ve-tenfizi'] ) );
svc_ok( 'mogolistan noindex', isset( $noindex['mogolistan-mahkeme-kararlarinin-taninmasi-ve-tenfizi'] ) );
svc_ok( 'almanya still indexed', ! isset( $noindex['almanya-mahkeme-kararlarinin-taninmasi-ve-tenfizi'] ) );
svc_ok( 'rusya pillar indexed', ! isset( $noindex['rusya-federasyonu-kararlarinin-taninmasi-ve-tenfizi'] ) );

$preview = sys_get_temp_dir() . '/cindemir-svc-preview';
if ( ! is_dir( $preview ) ) {
	mkdir( $preview, 0777, true );
}
$index = '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8"><title>Service landing preview</title><style>body{font-family:sans-serif;max-width:720px;margin:2rem auto;padding:0 1rem}li{margin:.3rem 0}</style></head><body><h1>Service landings</h1><ul>';
foreach ( $catalog as $key => $langs ) {
	foreach ( $langs as $lang => $page ) {
		$slug = $lang . '-' . $page['slug'] . '.html';
		$body = call_user_func( 'cindemir_svc_content_' . $lang, $key );
		$doc  = '<!DOCTYPE html><html lang="' . $lang . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . htmlspecialchars( $page['seo_title'] ) . '</title><meta name="description" content="' . htmlspecialchars( $page['meta'] ) . '"><style>' . cindemir_svc_css() . '</style></head><body>';
		$doc .= cindemir_svc_render_body( array_merge( $page, array( 'key' => $key, 'lang' => $lang ) ), $body );
		$doc .= '</body></html>';
		file_put_contents( $preview . '/' . $slug, $doc );
		$index .= '<li><a href="' . htmlspecialchars( $slug ) . '">' . htmlspecialchars( $page['path'] . ' — ' . $page['title'] ) . '</a></li>';
	}
}
$index .= '</ul></body></html>';
file_put_contents( $preview . '/index.html', $index );
echo "Preview: $preview\n";

exit( $fail > 0 ? 1 : 0 );
