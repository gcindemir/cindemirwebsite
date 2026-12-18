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
er_ok( 'css v103 marker', str_contains( $out, 'id="cindemir-error-report-css-v103"' ) );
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

echo $fail === 0 ? "\nALL OK\n" : "\n$fail FAILED\n";
exit( $fail === 0 ? 0 : 1 );
