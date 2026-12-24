<?php
/**
 * CLI self-test (no WordPress). php selftest.php [optional.html ...]
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', __DIR__ . '/' );
require __DIR__ . '/html.php';

$fail = 0;
function cwv_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'OK  ' : 'FAIL' ) . ' ' . $label . "\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$article = <<<'HTML'
<!DOCTYPE html>
<html lang="tr-TR"><head>
<link rel="stylesheet" href="https://cindemir.av.tr/wp-content/themes/krystalpro/css/krystal-style.min.css?ver=5.0.0">
<link rel="stylesheet" href="https://cindemir.av.tr/wp-content/themes/krystalpro/css/krystal-style-responsive.min.css?ver=5.0.0">
<link rel="stylesheet" id="joinchat-css" href="https://cindemir.av.tr/wp-content/plugins/creame-whatsapp-me/public/css/joinchat.min.css?ver=6.4.3" media="all">
<style id="cindemir-cls-critical">@media(max-width:767px){header.menu-wrapper,body header.menu-wrapper{position:sticky!important;top:0!importantbody.single .page-title .section-title.page-title{padding-top:24px!important}}</style>
</head>
<body class="single single-post">
<header class="menu-wrapper"></header>
<div class="page-title"><h1 class="main-title">Binance Global ve Tahkim Klozu</h1></div>
<p>İletişim</p>
<img class="wp-post-image" loading="lazy" src="https://example.com/hero.jpg" alt="">
</body></html>
HTML;

$out = cindemir_cwv_transform_html( $article );
cwv_ok( 'starts with doctype', str_starts_with( $out, '<!DOCTYPE' ) );
cwv_ok( 'marker inside head', preg_match( '#<style id="cindemir-cwv-css-v102">[\s\S]*</style>\s*</head>#', $out ) === 1 );
cwv_ok( 'desktop title clears 66px header', str_contains( $out, 'padding:72px 16px 16px!important' ) );
cwv_ok( 'page titles included', str_contains( $out, 'body.page:not(.home) .page-title .section-title.page-title' ) );
cwv_ok( 'does not prepend css', ! str_starts_with( ltrim( $out ), '<style' ) );
cwv_ok( 'glue closed', str_contains( $out, 'top:0!important}body.single' ) && ! str_contains( $out, 'importantbody' ) );
cwv_ok( 'joinchat delayed', str_contains( $out, 'data-cindemir-cwv-async="1"' ) && str_contains( $out, 'joinchat.min.css' ) && str_contains( $out, '<script id="cindemir-cwv-css-' ) );
cwv_ok( 'joinchat no leftover link', ! preg_match( '#<link[^>]*joinchat\.min\.css#i', $out ) );
cwv_ok( 'krystal delayed', str_contains( $out, 'krystal-style.min.css' ) && substr_count( $out, 'id="cindemir-cwv-css-' ) >= 2 );
cwv_ok( 'cta iletisim kept', str_contains( $out, 'İletişim' ) );
cwv_ok( 'no telegram fab added', ! str_contains( $out, 'cindemir-tg-button' ) );
cwv_ok( 'no kep invented', ! str_contains( strtolower( $out ), 'kep@' ) && ! str_contains( $out, 'KEP' ) );
cwv_ok( 'no tck=', ! str_contains( $out, 'tck=' ) );
cwv_ok( 'featured unlazy', str_contains( $out, 'fetchpriority="high"' ) && str_contains( $out, 'loading="eager"' ) );
cwv_ok( 'h1 kept', str_contains( $out, 'Binance Global ve Tahkim Klozu' ) );

$twice = cindemir_cwv_transform_html( $out );
cwv_ok( 'idempotent marker once', substr_count( $twice, 'id="cindemir-cwv-css-v102"' ) === 1 );
cwv_ok( 'idempotent async once', substr_count( $twice, 'data-cindemir-cwv-async="1"' ) === substr_count( $out, 'data-cindemir-cwv-async="1"' ) );
cwv_ok( 'idempotent glue', substr_count( $twice, 'top:0!important}body.single' ) === 1 );

$home = <<<'HTML'
<!DOCTYPE html>
<html><head>
<link rel="preload" as="image" href="https://cindemir.av.tr/wp-content/uploads/2019/12/rsz_18-2.webp" fetchpriority="high">
<style id="cindemir-hero-photo">.x{background-image:url("https://cindemir.av.tr/wp-content/uploads/2026/11/cindemir-team-meeting-2026.png")}</style>
<link rel="stylesheet" href="https://cindemir.av.tr/wp-content/plugins/elementor/assets/css/frontend.min.css?ver=4.4.3">
</head><body class="home"><h1>Cindemir Hukuk Bürosu'na Hoş Geldiniz</h1></body></html>
HTML;
$hout = cindemir_cwv_transform_html( $home );
cwv_ok( 'homepage preload retargeted', str_contains( $hout, CINDEMIR_CWV_HERO_PNG ) && str_contains( $hout, 'rel="preload"' ) );
cwv_ok( 'homepage old preload gone', ! preg_match( '#rel="preload"[^>]*rsz_18-2#', $hout ) );
cwv_ok( 'elementor frontend delayed', str_contains( $hout, 'frontend.min.css' ) && str_contains( $hout, 'data-cindemir-cwv-async="1"' ) );
cwv_ok( 'elementor frontend no leftover link', ! preg_match( '#<link[^>]*frontend\.min\.css#i', $hout ) );
cwv_ok( 'homepage photo column not black', str_contains( $hout, 'html body.home .elementor-element-93a25f4' ) && str_contains( $hout, 'background-color:transparent!important' ) );

$join_href = 'https://cindemir.av.tr/wp-content/plugins/creame-whatsapp-me/public/css/joinchat.min.css?ver=6.4.3';
$join_id   = cindemir_cwv_delay_script_id( $join_href );
$leftover  = '<!DOCTYPE html><html><head>'
	. '<script id="' . $join_id . '" data-cindemir-cwv-async="1" data-no-optimize="1">(function(){var h="' . $join_href . '";})();</script>'
	. '<noscript><link rel="stylesheet" id="joinchat-css" href="' . $join_href . '" media="all"></noscript>'
	. '<link rel="stylesheet" id="joinchat-css" href="' . $join_href . '" media="all">'
	. '</head><body class="single-post"><p>İletişim</p></body></html>';
$lout = cindemir_cwv_transform_html( $leftover );
cwv_ok( 'article leftover joinchat link gone', ! preg_match( '#<link[^>]*joinchat\.min\.css#i', $lout ) );
cwv_ok( 'article leftover delay script kept', str_contains( $lout, 'id="' . $join_id . '"' ) );

$front_href = 'https://cindemir.av.tr/wp-content/plugins/elementor/assets/css/frontend.min.css?ver=4.4.3';
$front_id   = cindemir_cwv_delay_script_id( $front_href );
$langhome   = '<!DOCTYPE html><html><head>'
	. '<script id="' . $front_id . '" data-cindemir-cwv-async="1">(function(){var h="' . $front_href . '";})();</script>'
	. '<noscript><link rel=\'stylesheet\' id=\'elementor-frontend-css\' href=\'' . $front_href . '\' media="all" /></noscript>'
	. '<link rel=\'stylesheet\' id=\'widget-divider-css\' href=\'https://cindemir.av.tr/wp-content/plugins/elementor/assets/css/widget-divider.min.css?ver=4.4.3\' media=\'all\' />'
	. '</head><body class="home"><p>Contact</p></body></html>';
$langout = cindemir_cwv_transform_html( $langhome );
cwv_ok( 'lang home frontend noscript gone', ! preg_match( '#<link[^>]*frontend\.min\.css#i', $langout ) );
cwv_ok( 'lang home divider delayed', str_contains( $langout, 'widget-divider.min.css' ) && str_contains( $langout, 'data-cindemir-cwv-async="1"' ) && ! preg_match( '#<link[^>]*widget-divider#i', $langout ) );

$v100 = '<!DOCTYPE html><html><head><style id="cindemir-cwv-css-v100">old</style></head><body></body></html>';
$v102 = cindemir_cwv_transform_html( $v100 );
cwv_ok( 'upgrades v100 marker', str_contains( $v102, 'id="cindemir-cwv-css-v102"' ) && ! str_contains( $v102, 'cindemir-cwv-css-v100' ) );

$v101html = '<!DOCTYPE html><html><head><style id="cindemir-cwv-css-v101">padding:16px 12px 12px!important</style></head><body class="single"></body></html>';
$v102from101 = cindemir_cwv_transform_html( $v101html );
cwv_ok( 'upgrades v101 marker', str_contains( $v102from101, 'id="cindemir-cwv-css-v102"' ) && ! str_contains( $v102from101, 'cindemir-cwv-css-v101' ) );
cwv_ok( 'v102 not leftover 16px title pad', ! str_contains( $v102from101, 'padding:16px 12px 12px!important' ) );

$nohead = '<html><body>no head</body></html>';
$nout = cindemir_cwv_transform_html( $nohead );
cwv_ok( 'no head: do not prepend', ! str_contains( $nout, 'cindemir-cwv-css-v102' ) );

$skip = '<link rel="stylesheet" href="https://cindemir.av.tr/wp-content/themes/krystalpro/css/other.css">';
cwv_ok( 'unrelated css not async', ! str_contains( cindemir_cwv_async_css( $skip ), 'data-cindemir-cwv-async' ) );

$fixtures = array_slice( $argv, 1 );
foreach ( $fixtures as $path ) {
	if ( ! is_readable( $path ) ) {
		cwv_ok( "fixture readable $path", false );
		continue;
	}
	$raw = file_get_contents( $path );
	if ( ! is_string( $raw ) ) {
		cwv_ok( "fixture read $path", false );
		continue;
	}
	$base = basename( $path );
	$got  = cindemir_cwv_transform_html( $raw );
	cwv_ok( "$base doctype", str_starts_with( ltrim( $got ), '<!DOCTYPE' ) );
	cwv_ok( "$base marker before /head", str_contains( $got, 'id="cindemir-cwv-css-v102"' ) && strpos( $got, 'id="cindemir-cwv-css-v102"' ) < strpos( $got, '</head>' ) );
	cwv_ok( "$base glue fixed or absent", ! str_contains( $got, 'importantbody' ) );
	cwv_ok( "$base joinchat async if present", ! str_contains( $raw, 'joinchat.min.css' ) || str_contains( $got, 'data-cindemir-cwv-async="1"' ) );
	cwv_ok( "$base no joinchat link", ! preg_match( '#<link[^>]*joinchat\.min\.css#i', $got ) );
	cwv_ok( "$base no frontend.min.css link", ! preg_match( '#<link[^>]*frontend\.min\.css#i', $got ) );
	cwv_ok( "$base no tck=", ! str_contains( $got, 'tck=' ) );
	cwv_ok( "$base no kep@", ! str_contains( strtolower( $got ), 'kep@' ) );
	cwv_ok( "$base no extra telegram fab", substr_count( $got, 'id="cindemir-tg-button"' ) === substr_count( $raw, 'id="cindemir-tg-button"' ) );
	if ( str_contains( $raw, 'İletişim' ) ) {
		cwv_ok( "$base iletisim kept", str_contains( $got, 'İletişim' ) );
	}
	if ( str_contains( $raw, '>Contact<' ) ) {
		cwv_ok( "$base contact kept", str_contains( $got, '>Contact<' ) );
	}
}

echo $fail === 0 ? "ALL OK\n" : "FAILED $fail\n";
exit( $fail === 0 ? 0 : 1 );
