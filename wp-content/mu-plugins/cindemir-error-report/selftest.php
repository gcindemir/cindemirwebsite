<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-error-report/selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', '/tmp/' );

require __DIR__ . '/html.php';

$fail = 0;
function er_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$entity_tck = '<html><head></head><body><a href="https://baronet.istanbulbarosu.org.tr/avukat/belge_dogrulama?lang=EN&#038;onayno=HBE4U7ES3DM6C52&#038;tck=11111111111">Baro</a></body></html>';
$entity_out = cindemir_er_transform_html( $entity_tck, '/' );
er_ok( 'strips html-entity tck', ! str_contains( $entity_out, 'tck=' ) && ! str_contains( $entity_out, '11111111111' ) && str_contains( $entity_out, 'baronet.istanbulbarosu.org.tr' ) );

$home = '<html><head></head><body>'
	. '<a href="https://baronet.istanbulbarosu.org.tr/avukat/belge_dogrulama?lang=EN&amp;onayno=HBE4U7ES3DM6C52&amp;tck=11111111111">Baro</a>'
	. '<a href="https://baro.gov.tr">TBB</a>'
	. '<a href="https://escrowturk.com/">escrow</a>'
	. '<a href="https://cindemir.av.tr/?p=10278&amp;preview=true">Yayınlar</a>'
	. '<a href="https://www.cumhuriyet.com.tr/x?utm_source=chatgpt.com">haber</a>'
	. '<img alt="health-image" src="health-image.webp">'
	. '<h4 class="elementor-heading-title">Çalışma alanlarımız</h4>'
	. '<button aria-label="Menuyu ac"><span class="sr-only">Toggle navigation</span></button>'
	. '<script>toggles.forEach(function(b){b.setAttribute("aria-label",langTr?"Menuyu ac":"Open menu")});</script>'
	. '<script id="cindemir-services-desk-photo">(function(){document.querySelector(".cindemir-services-desk-photo")})</script>'
	. '<div class="footer-widgets-wrapper"></div>'
	. '</body></html>';

$out = cindemir_er_transform_html( $home, '/' );
er_ok( 'strips tck param', ! str_contains( $out, 'tck=' ) && ! str_contains( $out, '11111111111' ) );
er_ok( 'keeps baronet host', str_contains( $out, 'baronet.istanbulbarosu.org.tr' ) );
er_ok( 'baro.gov → barobirlik', str_contains( $out, 'https://www.barobirlik.org.tr/' ) && ! str_contains( $out, 'baro.gov.tr' ) );
er_ok( 'escrowturk → internal article', str_contains( $out, '/en/escrow-agreement-in-turkey/' ) && ! str_contains( $out, 'escrowturk.com' ) );
er_ok( 'preview → /yayinlar/', str_contains( $out, '/yayinlar/' ) && ! str_contains( $out, 'preview=true' ) );
er_ok( 'strips chatgpt utm', ! str_contains( $out, 'utm_source=chatgpt.com' ) );
er_ok( 'health-image alt rewritten', str_contains( $out, 'alt="Cindemir Hukuk Bürosu"' ) && ! str_contains( $out, 'alt="health-image"' ) );
er_ok( 'Çalışma alanlarımız becomes h2', str_contains( $out, '<h2 class="elementor-heading-title">Çalışma alanlarımız</h2>' ) );
er_ok( 'Menüyü aç aria-label', str_contains( $out, 'aria-label="Menüyü aç"' ) && ! str_contains( $out, 'Menuyu ac' ) );
er_ok( 'sr-only Turkish', str_contains( $out, '>Menüyü aç<' ) && ! str_contains( $out, 'Toggle navigation' ) );
er_ok( 'desk photo script removed', ! str_contains( $out, 'cindemir-services-desk-photo' ) || ( str_contains( $out, 'display:none' ) && ! str_contains( $out, '<script id="cindemir-services-desk-photo">' ) ) );
er_ok( 'footer KVKK injected', str_contains( $out, 'cdm-footer-kvkk' ) && str_contains( $out, '/privacy-settings-page/' ) );
er_ok( 'hero css present', str_contains( $out, 'elementor-element-93a25f4' ) );
er_ok( 'css v105 marker', str_contains( $out, 'id="cindemir-error-report-css-v105"' ) );
$orphan = cindemir_er_transform_html( '<p>no head</p>', '/' );
er_ok( 'does not prepend css outside document', ! str_starts_with( ltrim( $orphan ), '<style' ) && str_contains( $orphan, '<p>no head</p>' ) );
$frag = '<div id="cindemir-baro-verification-bar"><a href="https://baronet.istanbulbarosu.org.tr/avukat/belge_dogrulama?lang=EN&#038;onayno=HBE4U7ES3DM6C52&#038;tck=11111111111">x</a></div>';
$frag_out = cindemir_er_strip_baro_tck( $frag );
er_ok( 'strips tck in footer fragment', ! str_contains( $frag_out, 'tck=' ) && ! str_contains( $frag_out, '11111111111' ) && str_contains( $frag_out, 'baronet.istanbulbarosu.org.tr' ) );

$ilet = '<html><head></head><body><h3>İletişim Formu</h3><p class="cindemir-contact-form-desc">Mesajınız büromuza iletilecektir; en kısa sürede size dönüş yapılacaktır.</p>'
	. '{"label":"Name","label":"Email","label":"Message","label":"Submit"}'
	. '<div class="footer-widgets-wrapper"></div></body></html>';
$ilet_out = cindemir_er_transform_html( $ilet, '/iletisim/' );
er_ok( 'form labels Turkish', str_contains( $ilet_out, '"label":"Ad Soyad"' ) && str_contains( $ilet_out, '"label":"E-posta"' ) && str_contains( $ilet_out, '"label":"Mesaj"' ) );
er_ok( 'form KVKK note', str_contains( $ilet_out, 'cdm-kvkk-note' ) && str_contains( $ilet_out, 'KVKK Aydınlatma Metni' ) );
er_ok( 'English Name label gone on contact', ! str_contains( $ilet_out, '"label":"Name"' ) );

$kvkk = '<html><head></head><body>veya …………………….. adresine güvenli elektronik imzalı/mobil imzalı olarak veya <a href="mailto:gokhan@cindemir.av.tr">mail</a></body></html>';
$kvkk_out = cindemir_er_transform_html( $kvkk, '/privacy-settings-page/' );
er_ok( 'KEP placeholder removed', ! str_contains( $kvkk_out, '……………………' ) && str_contains( $kvkk_out, 'mailto:gokhan@cindemir.av.tr' ) );
er_ok( 'does not invent a KEP address', ! str_contains( strtolower( $kvkk_out ), '@hs' ) && ! str_contains( $kvkk_out, 'kep.tr' ) );

$sss = '<html><head><title>Fracture Compensation Lawsuits in Turkey</title><meta name="description" content="Bone fracture"></head><body></body></html>';
$sss_out = cindemir_er_transform_html( $sss, '/sss/' );
er_ok( 'sss title Turkish', str_contains( $sss_out, 'İş Kazalarında Bacak Kırılması veya Kol Kırılması' ) );

$ru_de = cindemir_er_transform_html(
	'<html><head><title>Признание решений итальянских судов в Турции</title></head><body></body></html>',
	'/ru/' . rawurlencode( 'признание-и-исполнение-решений-судов' ) . '/'
);
er_ok( 'RU Germany title', str_contains( $ru_de, 'Признание решений немецких судов в Турции' ) );

$ru_at = cindemir_er_transform_html(
	'<html><head><title>Признание решений итальянских судов в Турции</title></head><body></body></html>',
	'/ru/' . rawurlencode( 'признание-и-исполнение-решений-судов-2' ) . '/'
);
er_ok( 'RU Austria title', str_contains( $ru_at, 'Признание решений австрийских судов в Турции' ) );

$en_h1 = cindemir_er_transform_html(
	'<html><head></head><body><h1>Foreigners and International Protection in Turkey 1</h1></body></html>',
	'/en/foreigners-and-international-protection-in-turkey/'
);
er_ok( 'foreigners H1 drops trailing 1', str_contains( $en_h1, 'Foreigners and International Protection in Turkey</h1>' ) && ! str_contains( $en_h1, 'Turkey 1' ) );

er_ok( 'no soliciting CTA copy added', ! str_contains( $out, 'hukuki destek' ) );
er_ok( 'does not print sample tckn in output', ! str_contains( $out, '58612509084' ) );

$hub = '<!DOCTYPE html><html lang="en-US"><head><style id="cindemir-joinchat-mobile">x</style>'
	. '<script id="cindemir-joinchat-mobile-js">void 0;</script>'
	. '<title>Services | Cindemir Law Office</title></head>'
	. '<body><header id="home-inner" class="menu-wrapper"><ul id="menu-primary-en"></ul></header>'
	. '<h1>Our Services</h1>'
	. '<script id="cindemir-services-desk-photo">(function(){document.querySelector(".cindemir-services-desk-photo")})</script>'
	. '<footer>end</footer></body></html>';
$hub_out = cindemir_er_transform_html( $hub, '/en/services/' );
er_ok( 'services hub keeps doctype', str_contains( $hub_out, '<!DOCTYPE html>' ) );
er_ok( 'services hub keeps </head>', str_contains( $hub_out, '</head>' ) );
er_ok( 'services hub keeps <body>', str_contains( $hub_out, '<body>' ) );
er_ok( 'services hub keeps document title', str_contains( $hub_out, '<title>Services | Cindemir Law Office</title>' ) );
er_ok( 'services hub keeps H1', str_contains( $hub_out, '<h1>Our Services</h1>' ) );
er_ok( 'services hub keeps header', str_contains( $hub_out, '<header' ) );
er_ok( 'services hub drops desk-photo script', ! str_contains( $hub_out, '<script id="cindemir-services-desk-photo">' ) );
er_ok( 'services hub not truncated to footer-only', str_contains( $hub_out, 'joinchat-mobile-js' ) && str_contains( $hub_out, '<footer>end</footer>' ) );

$zh_miss = '<!DOCTYPE html><html lang="zh-CN"><head><title>Cindemir 律师事务所</title></head>'
	. '<body class="home"><!-- Header Styles -->'
	. '<section id="parallax-bg"><h1>欢迎来到 Cindemir 律师事务所</h1></section></body></html>';
$zh_header = '<header id="home-inner" class="menu-wrapper"><ul id="menu-primary-zn"><li><a href="/zh/">我们是谁</a></li><li><a href="/zh/contact-zn/">联系我们</a></li></ul></header>';
$zh_out = cindemir_er_maybe_inject_zh_header( $zh_miss, '/zh/', $zh_header );
er_ok( 'ZH home injects header when missing', str_contains( $zh_out, '<header' ) && str_contains( $zh_out, 'id="menu-primary-zn"' ) );
er_ok( 'ZH home keeps H1 after header inject', str_contains( $zh_out, '<h1>欢迎来到 Cindemir 律师事务所</h1>' ) );
er_ok( 'ZH inject is after Header Styles', (int) strpos( $zh_out, '<!-- Header Styles -->' ) < (int) strpos( $zh_out, '<header' ) );
$zh_keep = cindemir_er_maybe_inject_zh_header(
	'<!DOCTYPE html><html><head></head><body><!-- Header Styles --><header id="home-inner" class="menu-wrapper"><ul id="menu-primary-zn"></ul></header><h1>欢迎来到</h1></body></html>',
	'/zh/',
	'<header id="dup">x</header>'
);
er_ok( 'ZH home does not duplicate existing header', substr_count( $zh_keep, '<header' ) === 1 && ! str_contains( $zh_keep, 'id="dup"' ) );
$en_no_zh_header = cindemir_er_maybe_inject_zh_header(
	'<!DOCTYPE html><html><head></head><body class="home"><h1>Welcome</h1></body></html>',
	'/en/',
	$zh_header
);
er_ok( 'header inject is ZH-home only', ! str_contains( $en_no_zh_header, 'menu-primary-zn' ) );
$zh_auto = cindemir_er_maybe_inject_zh_header( $zh_miss, '/zh/' );
er_ok( 'ZH header fallback works without wp_nav_menu', str_contains( $zh_auto, 'id="menu-primary-zn"' ) && str_contains( $zh_auto, '联系我们' ) );
er_ok( 'ZH fallback has no soliciting CTA', ! str_contains( $zh_auto, 'hukuki destek' ) && ! str_contains( $zh_auto, '法律协助' ) );
er_ok( 'ZH fallback has no telegram FAB', ! str_contains( $zh_auto, 'cindemir-tg-button' ) );

echo $fail === 0 ? "\nALL OK\n" : "\n$fail FAILED\n";
exit( $fail === 0 ? 0 : 1 );
