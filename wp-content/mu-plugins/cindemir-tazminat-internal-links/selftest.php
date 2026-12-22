<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-tazminat-internal-links/selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', '/tmp/' );

function add_action( $hook, $cb, $prio = 10 ) {}
function add_filter( $hook, $cb, $prio = 10, $accepted = 1 ) {}
function is_admin() {
	return false;
}
function wp_doing_ajax() {
	return false;
}
function is_singular() {
	return true;
}
function is_feed() {
	return false;
}
function is_robots() {
	return false;
}
function esc_url( $url ) {
	return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}

require dirname( __DIR__ ) . '/cindemir-tazminat-internal-links.php';

$fail = 0;
function taz_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$cluster = cindemir_tazminat_cluster();
taz_ok( 'six cluster slugs', count( $cluster ) === 6 );
taz_ok( 'bacak in cluster (landing backlink)', isset( $cluster['is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi'] ) );
taz_ok( 'bacak not in article inject rules', ! isset( cindemir_tazminat_article_rules()['is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi'] ) );
taz_ok( 'five article rules', count( cindemir_tazminat_article_rules() ) === 5 );

$bisiklet = '<p>Bu nedenle bisiklet veya elektrikli bisikletle meydana gelen kazalar, yalnızca basit bir yaralanma olayı olarak değil, trafik kazası ve tazminat hukuku bakımından da ayrıca değerlendirilmelidir. Azami sürekli anma gücü 0,25 kW.</p>';
$bisiklet_out = cindemir_tazminat_transform( $bisiklet, '/bisiklet-kazalarinda-tazminat/' );
taz_ok( 'bisiklet wraps tazminat hukuku', str_contains( $bisiklet_out, '<a class="cindemir-tazminat-ilink" href="/tazminat-hukuku/">tazminat hukuku</a>' ) );
taz_ok( 'bisiklet does not duplicate wrap', substr_count( $bisiklet_out, '/tazminat-hukuku/' ) === 1 );
$bisiklet_again = cindemir_tazminat_transform( $bisiklet_out, '/bisiklet-kazalarinda-tazminat/' );
taz_ok( 'bisiklet idempotent', $bisiklet_again === $bisiklet_out );

$bisiklet_ent = '<p>trafik kazas&#305; ve tazminat hukuku bak&#305;m&#305;ndan da ayr&#305;ca de&#287;erlendirilmelidir.</p>';
$bisiklet_ent_out = cindemir_tazminat_transform( $bisiklet_ent, '/bisiklet-kazalarinda-tazminat/' );
taz_ok( 'bisiklet wrap works on entity HTML', str_contains( $bisiklet_ent_out, 'href="/tazminat-hukuku/">tazminat hukuku</a>' ) );

$yanlis = '<p class="is-justified">yanlış tedavi sonucu tazminat gibi sorunlar ortaya çıkmaktadır.</p><p>next</p>';
$yanlis_out = cindemir_tazminat_transform( $yanlis, '/yanlis-tedavi-tazminati-ve-doktor-tazminat-davalari/' );
taz_ok( 'yanlis inserts hub paragraph', str_contains( $yanlis_out, 'href="/tazminat-hukuku/"' ) && str_contains( $yanlis_out, 'cindemir-tazminat-ilink' ) );
taz_ok( 'yanlis insert sits after first p', strpos( $yanlis_out, 'çıkmaktadır.</p><p class="cindemir-tazminat-ilink">' ) !== false );

$asansor = '<p>Bu nedenle asansör kazaları sonucunda maddi ve manevi tazminat talepleri gündeme gelebilir.</p>';
$asansor_out = cindemir_tazminat_transform( $asansor, '/asansor-kazasi-tazminat-davasi/' );
taz_ok( 'asansor hub link', str_contains( $asansor_out, 'href="/tazminat-hukuku/"' ) );

$yaya = '<p>Özellikle yayalar için ciddi riskler oluşturan bu kazalar, tazminat süreçlerini de beraberinde getirmektedir.</p>';
$yaya_out = cindemir_tazminat_transform( $yaya, '/trafik-kazalarinda-yayalara-carpma-tazminati/' );
taz_ok( 'yaya hub link', str_contains( $yaya_out, 'href="/tazminat-hukuku/"' ) );

$yuz = '<p>mağdurların tazminat hakları ele alınacaktır.</p>';
$yuz_out = cindemir_tazminat_transform( $yuz, '/yuz-izi-trafik-kazasi-tazminat-davasi/' );
taz_ok( 'yuz hub link', str_contains( $yuz_out, 'href="/tazminat-hukuku/"' ) );

$bacak = '<p>Bedensel zarar ve başvuru yolları için <a href="https://cindemir.av.tr/tazminat-hukuku/">iş kazalarından doğan tazminat taleplerine ilişkin genel açıklamaya</a> bakılabilir.</p>';
$bacak_out = cindemir_tazminat_transform( $bacak, '/is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi/' );
taz_ok( 'bacak unchanged (already has hub href)', $bacak_out === $bacak );

$landing = <<<'HTML'
<article class="cindemir-svc" lang="tr">
<h2>Hangi olaylar bu sayfanın konusudur</h2>
<ul><li><strong>Trafik kazaları:</strong> sürücü, yolcu, yaya; zorunlu mali sorumluluk sigortası, kasko ve Güvence Hesabı.</li><li><strong>İş kazaları:</strong> işveren sorumluluğu, SGK rücuu, uzuv kaybı ve sürekli iş göremezlik.</li><li><strong>Otel ve turizm kazaları:</strong> havuz, kaydırak, balkon, asansör, gıda zehirlenmesi; işletmeci ve sigortacı.</li><li><strong>Tıbbi uygulama hatası:</strong> tedavi ve malpraktis iddialarında uzman raporu ve zamanaşımı.</li><li><strong>Ölüm:</strong> destekten yoksun kalma ve yakınların manevi tazminatı.</li></ul>
<div class="cindemir-svc-related"><h2>İlgili yazılar</h2><ul><li><a href="/trafik-kazalari-ve-tazminat-miktari/">Trafik kazaları ve tazminat miktarı</a></li></ul></div>
<div class="cindemir-svc-cta"><p>Dosyanın belgelerini <a href="/iletisim/">iletişim</a> sayfasından iletebilirsiniz.</p></div>
</article>
HTML;
$landing_out = cindemir_tazminat_transform( $landing, '/tazminat-hukuku/' );
foreach ( array_keys( $cluster ) as $slug ) {
	taz_ok( "landing links $slug", cindemir_tazminat_html_has_href( $landing_out, '/' . $slug . '/' ) );
}
taz_ok( 'landing in-body yaya wrap', str_contains( $landing_out, 'href="/trafik-kazalarinda-yayalara-carpma-tazminati/">yaya</a>' ) );
taz_ok( 'landing in-body asansor wrap', str_contains( $landing_out, 'href="/asansor-kazasi-tazminat-davasi/">asansör</a>' ) );
taz_ok( 'landing cluster paragraph', str_contains( $landing_out, 'cindemir-tazminat-cluster' ) && str_contains( $landing_out, 'Somut olay türleri' ) );
preg_match( '#<div class="cindemir-svc-related">.*?</div>#su', $landing_out, $rel_m );
$related_html = $rel_m[0] ?? '';
taz_ok( 'landing related has bacak', str_contains( $related_html, '/is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi/' ) );
taz_ok( 'landing related has bisiklet', str_contains( $related_html, '/bisiklet-kazalarinda-tazminat/' ) );
taz_ok( 'landing related uses dotted İş', str_contains( $related_html, 'İş kazasında bacak veya kol kırılması' ) && ! str_contains( $related_html, '>Iş kazasında' ) );
taz_ok( 'landing CTA still iletişim', str_contains( $landing_out, 'href="/iletisim/">iletişim</a>' ) && ! str_contains( $landing_out, 'hukuki destek' ) );
taz_ok( 'no KEP', ! str_contains( $landing_out, 'KEP' ) && ! str_contains( $yanlis_out, 'KEP' ) );
taz_ok( 'no TCK print', ! str_contains( $landing_out, 'TCK' ) && ! str_contains( $yaya_out, 'TCK' ) );
taz_ok( 'no Telegram', ! str_contains( $landing_out, 'Telegram' ) && ! str_contains( $landing_out, 't.me' ) );

$landing_again = cindemir_tazminat_transform( $landing_out, '/tazminat-hukuku/' );
taz_ok( 'landing idempotent cluster once', substr_count( $landing_again, 'Somut olay türleri' ) === 1 );

$other = '<p>trafik kazası ve tazminat hukuku bakımından</p>';
$other_out = cindemir_tazminat_transform( $other, '/kripto-varliklar-hukuki-nitelik-mulkiyet-hakki/' );
taz_ok( 'unrelated slug unchanged', $other_out === $other );

echo $fail === 0 ? "PASS\n" : "FAIL $fail\n";
exit( $fail === 0 ? 0 : 1 );
