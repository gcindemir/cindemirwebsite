<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-lang-archives/selftest.php
 */

if ( PHP_SAPI !== 'cli' ) {
	fwrite( STDERR, "CLI only\n" );
	exit( 1 );
}

define( 'ABSPATH', '/tmp/' );

function add_action( $hook, $cb, $prio = 10 ) {}
function add_filter( $hook, $cb, $prio = 10, $accepted = 1 ) {}
function apply_filters( $hook, $value ) {
	return $value;
}
function home_url() {
	return 'https://cindemir.av.tr';
}
function untrailingslashit( $value ) {
	return rtrim( (string) $value, '/\\' );
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function wp_strip_all_tags( $value ) {
	return trim( strip_tags( (string) $value ) );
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

require dirname( __DIR__ ) . '/cindemir-lang-archives.php';

$fail = 0;
function lang_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

lang_ok( 'TR hub path', cindemir_lang_hub_for_path( '/makaleler/' ) === 'tr' );
lang_ok( 'TR hub page 2', cindemir_lang_hub_for_path( '/makaleler/page/2/' ) === 'tr' );
lang_ok( 'EN hub', cindemir_lang_hub_for_path( '/en/articles/' ) === 'en' );
lang_ok( 'RU hub', cindemir_lang_hub_for_path( '/ru/articles-ru/' ) === 'ru' );
lang_ok( 'ZH hub', cindemir_lang_hub_for_path( '/zh/articles-zh/' ) === 'zh' );
lang_ok( 'not a hub', cindemir_lang_hub_for_path( '/bisiklet-kazalarinda-tazminat/' ) === null );

lang_ok( 'path /en/', cindemir_lang_from_path( '/en/avanos-hotel-canopy-collapse-insurer-liability/' ) === 'en' );
lang_ok( 'path /ru/', cindemir_lang_from_path( '/ru/obrushenie-navesa-otelya-avanos-strahovshchik/' ) === 'ru' );
lang_ok( 'path /zh/', cindemir_lang_from_path( '/zh/articles-zh/' ) === 'zh' );
lang_ok( 'TR-root path is not en', cindemir_lang_from_path( '/hybrid-tokens-mica-legal-classification/' ) === null );

$live = array(
	'tr' => array(
		'Türkiye’de Sınır Ötesi Kripto Varlık Dolandırıcılığı ve Savcının Soruşturma Yükümlülüğü',
		'Karma Tokenlerin Hukuki Sınıflandırılması: MiCA’da Sınır Sorunları',
		'Merkeziyetsiz Finans (DeFi) MiCA Kapsamına Girer mi?',
		'MiCA Kapsamında Kripto Varlık Hizmet Sağlayıcılarının Yükümlülükleri',
		'Elektronik Para Tokenleri (EMT): MiCA’da İhraç ve Geri Ödeme',
		'Varlığa Dayalı Tokenler (ART): MiCA’da Rezerv ve Geri Alım Rejimi',
		'Kripto Varlıkların Hukuki Niteliği ve Mülkiyet Hakkı',
		'İtalyan Mahkeme Kararlarının Türkiye’de Tanınması ve Tenfizi: İkili Mukavelename ve Yargıtay Kararları',
		'Bisiklet Kazalarında Tazminat',
		'Trafik Kazalarında Yayalara Çarpma Tazminatı',
	),
	'en' => array(
		'Hybrid Tokens under MiCA: Problems of Legal Classification',
		'Does MiCA Cover Decentralised Finance (DeFi)?',
		'Crypto-Asset Service Providers under MiCA: Authorisation and Duties',
		'E-Money Tokens under MiCA: Issuance and Redemption',
		'Asset-Referenced Tokens under MiCA: Reserves and Redemption',
		'The Legal Nature of Crypto Assets and Property Rights in Türkiye',
		'Fatal Hotel Canopy Collapse in Türkiye: Hotel Liability and the Direct Claim Against the Insurer',
	),
	'ru' => array(
		'Гибридные токены по MiCA: проблемы правовой классификации',
		'Подпадает ли DeFi под действие MiCA?',
		'Обязанности поставщиков криптоуслуг по MiCA',
		'Токены электронных денег по MiCA: выпуск и погашение',
		'Токены, привязанные к активам, по MiCA: резервы и погашение',
		'Правовая природа криптоактивов и имущественные права в Турции',
	),
	'zh' => array(
		'土耳其G-87入境禁令的司法审查与具体证据要求',
		'土耳其跨境加密资产诈骗与检察机关的调查义务',
		'UNCITRAL仲裁裁决在土耳其的承认与执行：2026年土耳其最高上诉法院重要判决',
	),
);

foreach ( $live as $expect => $titles ) {
	foreach ( $titles as $title ) {
		$got = cindemir_lang_from_text( $title );
		lang_ok( "$expect :: $title", $got === $expect );
	}
}

$post_en = (object) array(
	'ID'         => 11742,
	'post_type'  => 'post',
	'post_title' => 'Hybrid Tokens under MiCA: Problems of Legal Classification',
	'post_name'  => 'hybrid-tokens-mica-legal-classification',
);
$post_ru = (object) array(
	'ID'         => 11741,
	'post_type'  => 'post',
	'post_title' => 'Гибридные токены по MiCA: проблемы правовой классификации',
	'post_name'  => 'gibridnye-tokeny-mica-klassifikatsiya',
);
$post_tr = (object) array(
	'ID'         => 11740,
	'post_type'  => 'post',
	'post_title' => 'Karma Tokenlerin Hukuki Sınıflandırılması: MiCA’da Sınır Sorunları',
	'post_name'  => 'karma-tokenler-mica-hukuki-siniflandirma',
);
lang_ok( 'detect EN at TR-root slug', cindemir_lang_detect_post( $post_en ) === 'en' );
lang_ok( 'detect RU at TR-root slug', cindemir_lang_detect_post( $post_ru ) === 'ru' );
lang_ok( 'detect TR', cindemir_lang_detect_post( $post_tr ) === 'tr' );

$mixed = array( $post_en, $post_ru, $post_tr );
$kept  = cindemir_lang_keep_matching_posts( $mixed, 'tr' );
lang_ok( 'keep only TR from mixed query', count( $kept ) === 1 && $kept[0]->ID === 11740 );
$kept_en = cindemir_lang_keep_matching_posts( $mixed, 'en' );
lang_ok( 'keep only EN from mixed query', count( $kept_en ) === 1 && $kept_en[0]->ID === 11742 );

$_SERVER['REQUEST_URI'] = '/makaleler/';
lang_ok( 'current lang on /makaleler/', cindemir_lang_current() === 'tr' );
$_SERVER['REQUEST_URI'] = '/en/articles/';
lang_ok( 'current lang on /en/articles/', cindemir_lang_current() === 'en' );
$_SERVER['REQUEST_URI'] = '/ru/articles-ru/page/2/';
lang_ok( 'current lang on RU page 2', cindemir_lang_current() === 'ru' );
$_SERVER['REQUEST_URI'] = '/zh/articles-zh/';
lang_ok( 'current lang on ZH hub', cindemir_lang_current() === 'zh' );

$tr_list = '<ul class="display-posts-listing cindemir-article-list">'
	. '<li class="listing-item"><a href="https://cindemir.av.tr/hybrid-tokens-mica-legal-classification/">Hybrid Tokens under MiCA: Problems of Legal Classification</a></li>'
	. '<li class="listing-item"><a href="https://cindemir.av.tr/gibridnye-tokeny-mica-klassifikatsiya/">Гибридные токены по MiCA: проблемы правовой классификации</a></li>'
	. '<li class="listing-item"><a href="https://cindemir.av.tr/karma-tokenler-mica-hukuki-siniflandirma/">Karma Tokenlerin Hukuki Sınıflandırılması: MiCA’da Sınır Sorunları</a></li>'
	. '</ul>';
$filtered = cindemir_lang_filter_list_html( $tr_list, 'tr' );
lang_ok( 'hub HTML drops EN title', ! str_contains( $filtered, 'Hybrid Tokens' ) );
lang_ok( 'hub HTML drops RU title', ! str_contains( $filtered, 'Гибридные' ) );
lang_ok( 'hub HTML keeps TR title', str_contains( $filtered, 'Karma Tokenlerin' ) );

$_SERVER['REQUEST_URI'] = '/makaleler/';
$via_content = cindemir_lang_filter_hub_content( $tr_list );
lang_ok( 'the_content on TR hub strips mix', ! str_contains( (string) $via_content, 'Hybrid Tokens' ) && str_contains( (string) $via_content, 'Karma Tokenlerin' ) );

$_SERVER['REQUEST_URI'] = '/bisiklet-kazalarinda-tazminat/';
lang_ok( 'the_content on a post is unchanged', cindemir_lang_filter_hub_content( $tr_list ) === $tr_list );

$en_list = '<ul><li><a href="https://cindemir.av.tr/en/fatal-hotel-accidents-negligence-turkiye/">Fatal Hotel Accidents in Türkiye and the Assessment of Negligence</a></li>'
	. '<li><a href="https://cindemir.av.tr/bisiklet-kazalarinda-tazminat/">Bisiklet Kazalarında Tazminat</a></li></ul>';
$en_filtered = cindemir_lang_filter_list_html( $en_list, 'en' );
lang_ok( 'EN hub keeps EN Türkiye title', str_contains( $en_filtered, 'Fatal Hotel' ) );
lang_ok( 'EN hub drops TR title', ! str_contains( $en_filtered, 'Bisiklet' ) );

$recent = '<aside id="recent-posts-2" class="widget widget_recent_entries"><h2>Son Yazılar</h2><ul>'
	. '<li><a href="https://cindemir.av.tr/hybrid-tokens-mica-legal-classification/">Hybrid Tokens under MiCA: Problems of Legal Classification</a></li>'
	. '<li><a href="https://cindemir.av.tr/karma-tokenler-mica-hukuki-siniflandirma/">Karma Tokenlerin Hukuki Sınıflandırılması: MiCA’da Sınır Sorunları</a></li>'
	. '</ul></aside>';
$recent_tr = cindemir_lang_filter_list_html( $recent, 'tr' );
lang_ok( 'recent widget drops EN crypto', ! str_contains( $recent_tr, 'Hybrid Tokens' ) );
lang_ok( 'recent widget keeps TR crypto', str_contains( $recent_tr, 'Karma Tokenlerin' ) );

$related = '<aside id="cdm-related-2" class="widget widget_cdm_related"><ul>'
	. '<li><a href="https://cindemir.av.tr/trafik-kazalarinda-yayalara-carpma-tazminati/">Trafik Kazalarında Yayalara Çarpma Tazminatı</a></li>'
	. '<li><a href="https://cindemir.av.tr/gibridnye-tokeny-mica-klassifikatsiya/">Гибридные токены по MiCA: проблемы правовой классификации</a></li>'
	. '</ul></aside>';
$related_tr = cindemir_lang_filter_list_html( $related, 'tr' );
lang_ok( 'related keeps TR tazminat', str_contains( $related_tr, 'Yayalara Çarpma' ) );
lang_ok( 'related drops RU crypto', ! str_contains( $related_tr, 'Гибридные' ) );

class Cindemir_Lang_Fake_Query {
	public $is_singular = false;
	public $is_home     = false;
	public $is_archive  = false;
	public $is_search   = false;
	public array $q     = array();
	public function get( $key ) {
		return $this->q[ $key ] ?? '';
	}
	public function set( $key, $value ) {
		$this->q[ $key ] = $value;
	}
}
$q = new Cindemir_Lang_Fake_Query();
$q->q['post_type'] = 'post';
lang_ok( 'listing query for posts', cindemir_lang_is_listing_query( $q ) );

$page_q = new Cindemir_Lang_Fake_Query();
$page_q->q['pagename'] = 'makaleler';
$page_q->q['post_type'] = 'page';
lang_ok( 'skips the makaleler page query', ! cindemir_lang_is_listing_query( $page_q ) );

$single = new Cindemir_Lang_Fake_Query();
$single->is_singular = true;
$single->q['name']   = 'bisiklet-kazalarinda-tazminat';
lang_ok( 'skips singular post query', ! cindemir_lang_is_listing_query( $single ) );

$_SERVER['REQUEST_URI'] = '/makaleler/';
$dps = cindemir_lang_dps_args( array( 'posts_per_page' => 20 ) );
lang_ok( 'Display Posts gets lang=tr on hub', ( $dps['lang'] ?? '' ) === 'tr' );

lang_ok( 'does not mention cindemirlaw.com', ! str_contains( file_get_contents( dirname( __DIR__ ) . '/cindemir-lang-archives.php' ), 'cindemirlaw.com' ) );
lang_ok( 'does not mention KEP', ! str_contains( file_get_contents( dirname( __DIR__ ) . '/cindemir-lang-archives.php' ), 'KEP' ) );

echo $fail === 0 ? "all passed\n" : "$fail failed\n";
exit( $fail > 0 ? 1 : 0 );
