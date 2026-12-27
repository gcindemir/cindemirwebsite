<?php
/**
 * Plugin Name: Cindemir AI Discoverability
 * Description: Accurate llms.txt, ai.txt, AI crawler Allows, and sitewide LegalService JSON-LD for cindemir.av.tr.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_AI_HOME = 'https://cindemir.av.tr';

/**
 * Visible NAP from live /iletisim/ (27 Dec 2026). Do not invent a KEP address.
 *
 * @return array<string, string>
 */
function cindemir_ai_nap(): array {
	return array(
		'name'             => 'Cindemir Hukuk Bürosu',
		'alternateName'    => 'Cindemir Law Office',
		'streetAddress'    => 'Ritim İstanbul Rezidansları, Zuhal Caddesi No: 44, B Blok Daire 18',
		'addressLocality'  => 'Maltepe',
		'addressRegion'    => 'İstanbul',
		'postalCode'       => '34846',
		'addressCountry'   => 'TR',
		'addressText'      => 'Ritim İstanbul Rezidansları, Zuhal Caddesi No: 44, B Blok Daire 18, 34846 Cevizli Mah., Maltepe / İstanbul, Türkiye',
		'telephone'        => '+90-216-550-6775',
		'telephoneDisplay' => '+90 216 550 67 75',
		'email'            => 'cindemir@cindemir.av.tr',
		'logo'             => 'https://cindemir.av.tr/wp-content/uploads/2020/01/logocd.webp',
	);
}

function cindemir_ai_home(): string {
	if ( function_exists( 'get_option' ) ) {
		$home = get_option( 'home' );
		if ( is_string( $home ) && $home !== '' ) {
			return untrailingslashit( $home );
		}
	}
	return CINDEMIR_AI_HOME;
}

function cindemir_ai_url( string $path ): string {
	if ( $path !== '' && $path[0] !== '/' ) {
		$path = '/' . $path;
	}
	return cindemir_ai_home() . $path;
}

function cindemir_ai_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( $uri, PHP_URL_PATH ) : parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

/**
 * Canonical public URLs verified live 27 Dec 2026 (HTTP 200, not 301 leftovers).
 *
 * @return array<string, array<int, array{0:string,1:string}>>
 */
function cindemir_ai_catalog(): array {
	return array(
		'homes'     => array(
			array( 'Türkçe', '/' ),
			array( 'English', '/en/' ),
			array( 'Русский', '/ru/' ),
			array( '中文', '/zh/' ),
		),
		'contact'   => array(
			array( 'İletişim', '/iletisim/' ),
			array( 'Contact', '/en/cindemir-law-office-contact/' ),
			array( 'Контакты', '/ru/contact-ru/' ),
			array( '联系我们', '/zh/contact-zn/' ),
		),
		'hubs'      => array(
			array( 'Hizmetlerimiz', '/hizmetlerimiz/' ),
			array( 'Our Legal Services', '/en/services/' ),
			array( 'Наши Услуги', '/ru/services-ru/' ),
			array( '服务', '/zh/services-zn/' ),
		),
		'practice'  => array(
			array( 'Tazminat hukuku', '/tazminat-hukuku/' ),
			array( 'Tanıma ve tenfiz', '/tanima-tenfiz/' ),
			array( 'Milletlerarası özel hukuk', '/milletlerarasi-ozel-hukuk/' ),
			array( 'Yabancılar hukuku', '/yabancilar-hukuku/' ),
			array( 'Şirketler hukuku', '/sirketler-hukuku/' ),
			array( 'Kripto varlıklar', '/kripto-varliklar/' ),
			array( 'Ceza hukuku', '/ceza-hukuku/' ),
			array( 'Compensation law', '/en/compensation-law/' ),
			array( 'Recognition and enforcement', '/en/recognition-enforcement/' ),
			array( 'Private international law', '/en/private-international-law/' ),
			array( 'Immigration and deportation', '/en/immigration-deportation/' ),
			array( 'Company law and debt collection', '/en/company-debt-collection/' ),
			array( 'Crypto-assets', '/en/crypto-assets/' ),
			array( 'Criminal law', '/en/criminal-law/' ),
			array( 'Возмещение вреда', '/ru/vozmeshchenie-ushcherba/' ),
			array( 'Признание и исполнение', '/ru/priznanie-i-ispolnenie/' ),
			array( 'Международное частное право', '/ru/mezhdunarodnoe-chastnoe-pravo/' ),
			array( 'Право иностранцев', '/ru/inostrancy-deportaciya/' ),
			array( 'Корпоративное право', '/ru/kompanii-vzyskanie/' ),
			array( 'Криптоактивы', '/ru/kryptoaktivy/' ),
			array( 'Уголовное право', '/ru/ugolovnoe-pravo/' ),
		),
		'about'     => array(
			array( 'Hakkımızda', '/hakkimizda/' ),
			array( 'About', '/en/about/' ),
			array( 'О бюро', '/ru/турции-на-русском-языке/' ),
			array( '关于我们', '/zh/about-zn/' ),
			array( 'Avukatlarımız', '/avukatlarimiz/' ),
			array( 'Our Legal Team', '/en/our-team/' ),
			array( 'Наша команда', '/ru/our-team-ru/' ),
			array( '我们的团队', '/zh/our-team-zn/' ),
			array( 'Av. Dr. Gökhan Cindemir', '/av-dr-gokhan-cindemir/' ),
		),
		'articles'  => array(
			array( 'Makaleler', '/makaleler/' ),
			array( 'Articles', '/en/articles/' ),
			array( 'Статьи', '/ru/articles-ru/' ),
			array( '文章', '/zh/articles-zh/' ),
		),
	);
}

/**
 * Stale locs that must not appear (301 leftovers / Yoast weekly picks).
 *
 * @return list<string>
 */
function cindemir_ai_stale_needles(): array {
	return array(
		'/en/home-2',
		'/ru/homepage-ru',
		'/zh/首页',
		'%e9%a6%96%e9%a1%b5',
		'%E9%A6%96%E9%A1%B5',
		'tazminat-2',
		'/category/uncategorized-tr',
		'/category/uncategorized-ru',
		'/category/uncategorized-zh',
		'/en/contact/',
	);
}

function cindemir_ai_md_link( string $label, string $path ): string {
	return '- [' . $label . '](' . cindemir_ai_url( $path ) . ')';
}

function cindemir_ai_llms_txt(): string {
	$nap = cindemir_ai_nap();
	$cat = cindemir_ai_catalog();

	$lines   = array();
	$lines[] = '# ' . $nap['name'];
	$lines[] = '> İstanbul / Maltepe. Diller: Türkçe, İngilizce, Rusça, Çince.';
	$lines[] = '>';
	$lines[] = '> Cindemir Law Office, Istanbul (Maltepe, Türkiye). Languages: Turkish, English, Russian, Chinese.';
	$lines[] = '';
	$lines[] = 'This file lists canonical public URLs for language-model crawlers. It is not an advertisement.';
	$lines[] = '';
	$lines[] = '## Identity';
	$lines[] = '- Name: ' . $nap['name'] . ' (' . $nap['alternateName'] . ')';
	$lines[] = '- Address: ' . $nap['addressText'];
	$lines[] = '- Telephone: ' . $nap['telephoneDisplay'];
	$lines[] = '- Email: ' . $nap['email'];
	$lines[] = '- Website: ' . cindemir_ai_url( '/' );
	$lines[] = '';
	$lines[] = '## Homepages';
	foreach ( $cat['homes'] as $row ) {
		$lines[] = cindemir_ai_md_link( $row[0], $row[1] );
	}
	$lines[] = '';
	$lines[] = '## Contact';
	foreach ( $cat['contact'] as $row ) {
		$lines[] = cindemir_ai_md_link( $row[0], $row[1] );
	}
	$lines[] = '';
	$lines[] = '## Service hubs';
	foreach ( $cat['hubs'] as $row ) {
		$lines[] = cindemir_ai_md_link( $row[0], $row[1] );
	}
	$lines[] = '';
	$lines[] = '## Practice areas';
	foreach ( $cat['practice'] as $row ) {
		$lines[] = cindemir_ai_md_link( $row[0], $row[1] );
	}
	$lines[] = '';
	$lines[] = '## About';
	foreach ( $cat['about'] as $row ) {
		$lines[] = cindemir_ai_md_link( $row[0], $row[1] );
	}
	$lines[] = '';
	$lines[] = '## Articles';
	foreach ( $cat['articles'] as $row ) {
		$lines[] = cindemir_ai_md_link( $row[0], $row[1] );
	}
	$lines[] = '';
	$lines[] = '## Optional';
	$lines[] = '- [Sitemap index](' . cindemir_ai_url( '/sitemap_index.xml' ) . ')';
	$lines[] = '- [ai.txt](' . cindemir_ai_url( '/ai.txt' ) . ')';
	$lines[] = '';

	return implode( "\n", $lines );
}

function cindemir_ai_ai_txt(): string {
	return implode(
		"\n",
		array(
			'# ai.txt for ' . cindemir_ai_home(),
			'# Curated facts for language-model crawlers: ' . cindemir_ai_url( '/llms.txt' ),
			'# Sitemap: ' . cindemir_ai_url( '/sitemap_index.xml' ),
			'# Contact: mailto:' . cindemir_ai_nap()['email'],
			'',
			'User-agent: *',
			'Allow: /',
			'',
		)
	);
}

/**
 * Sitewide LegalService / Attorney / Organization graph. No ratings, no KEP.
 *
 * @return array<string, mixed>
 */
function cindemir_ai_graph(): array {
	$nap  = cindemir_ai_nap();
	$home = cindemir_ai_home();
	$org  = $home . '/#cindemir-legal';

	$knows = array();
	foreach ( array_slice( cindemir_ai_catalog()['practice'], 0, 7 ) as $row ) {
		$knows[] = $row[0];
	}

	$makes = array();
	foreach ( array_slice( cindemir_ai_catalog()['practice'], 0, 7 ) as $row ) {
		$makes[] = array(
			'@type'       => 'Offer',
			'url'         => cindemir_ai_url( $row[1] ),
			'itemOffered' => array(
				'@type' => 'Service',
				'name'  => $row[0],
				'url'   => cindemir_ai_url( $row[1] ),
			),
		);
	}

	return array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'             => array( 'LegalService', 'Attorney', 'Organization' ),
				'@id'               => $org,
				'name'              => $nap['name'],
				'alternateName'     => $nap['alternateName'],
				'url'               => $home . '/',
				'logo'              => array(
					'@type' => 'ImageObject',
					'url'   => $nap['logo'],
				),
				'image'             => $nap['logo'],
				'email'             => $nap['email'],
				'telephone'         => $nap['telephone'],
				'address'           => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => $nap['streetAddress'],
					'addressLocality' => $nap['addressLocality'],
					'addressRegion'   => $nap['addressRegion'],
					'postalCode'      => $nap['postalCode'],
					'addressCountry'  => $nap['addressCountry'],
				),
				'areaServed'        => array(
					'@type' => 'Country',
					'name'  => 'Türkiye',
				),
				'availableLanguage' => array( 'tr', 'en', 'ru', 'zh' ),
				'knowsAbout'        => $knows,
				'makesOffer'        => $makes,
				'foundingDate'      => '2004',
				'founder'           => array(
					'@type' => 'Person',
					'name'  => 'Hakan Cindemir',
				),
				'sameAs'            => array(
					'https://www.facebook.com/people/Cindemir-Hukuk-B%C3%BCrosu-Cindemir-Law-Office/100066585793269/',
					'https://x.com/cindemirlegal',
				),
				'employee'          => array(
					'@id' => $home . '/#person-gokhan-cindemir',
				),
			),
			array(
				'@type'        => 'Person',
				'@id'          => $home . '/#person-gokhan-cindemir',
				'name'         => 'Gökhan Cindemir',
				'honorificPrefix' => 'Av. Dr.',
				'url'          => cindemir_ai_url( '/av-dr-gokhan-cindemir/' ),
				'jobTitle'     => 'Avukat',
				'worksFor'     => array(
					'@id' => $org,
				),
			),
		),
	);
}

function cindemir_ai_json_ld_script(): string {
	$data = cindemir_ai_graph();
	$json = function_exists( 'wp_json_encode' )
		? wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		: json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	if ( ! is_string( $json ) ) {
		return '';
	}
	return '<script type="application/ld+json" id="cindemir-ai-graph">' . $json . '</script>' . "\n";
}

function cindemir_ai_is_plain_path( string $path ): ?string {
	$key = $path === '/' ? '/' : rtrim( $path, '/' );
	$map = array(
		'/llms.txt'           => 'llms',
		'/ai.txt'             => 'ai',
		'/.well-known/ai.txt' => 'ai',
	);
	return $map[ $key ] ?? $map[ $path ] ?? null;
}

function cindemir_ai_body_for( string $kind ): string {
	return $kind === 'ai' ? cindemir_ai_ai_txt() : cindemir_ai_llms_txt();
}

function cindemir_ai_send_plain( string $kind ): void {
	$body = cindemir_ai_body_for( $kind );
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: index, follow' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'Content-Length: ' . (string) strlen( $body ) );
	echo $body;
	exit;
}

add_action( 'init', 'cindemir_ai_early_plain', 0 );
function cindemir_ai_early_plain(): void {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
	if ( $method !== 'GET' && $method !== 'HEAD' ) {
		return;
	}
	$kind = cindemir_ai_is_plain_path( cindemir_ai_request_path() );
	if ( $kind === null ) {
		return;
	}
	cindemir_ai_send_plain( $kind );
}

/**
 * Yoast writes a physical llms.txt in the web root (weekly). Point that writer
 * at a non-public directory so it cannot clobber the curated file.
 */
add_filter( 'wpseo_llmstxt_filesystem_path', 'cindemir_ai_yoast_llms_dir' );
function cindemir_ai_yoast_llms_dir( $path = '' ) {
	if ( defined( 'WP_CONTENT_DIR' ) ) {
		return trailingslashit( WP_CONTENT_DIR ) . 'cindemir-ai-yoast-llms/';
	}
	return $path;
}

add_action( 'init', 'cindemir_ai_take_over_yoast_llms', 20 );
function cindemir_ai_take_over_yoast_llms(): void {
	if ( get_option( 'cindemir_ai_yoast_llms_off' ) === '1' ) {
		cindemir_ai_sync_root_files();
		return;
	}
	if ( class_exists( 'WPSEO_Options' ) ) {
		WPSEO_Options::set( 'enable_llms_txt', false );
		update_option( 'cindemir_ai_yoast_llms_off', '1', true );
	}
	cindemir_ai_sync_root_files();
}

function cindemir_ai_sync_root_files(): void {
	if ( ! defined( 'ABSPATH' ) ) {
		return;
	}
	cindemir_ai_write_if_changed( ABSPATH . 'llms.txt', cindemir_ai_llms_txt() );
	cindemir_ai_write_if_changed( ABSPATH . 'ai.txt', cindemir_ai_ai_txt() );
	$well = ABSPATH . '.well-known/ai.txt';
	if ( is_dir( ABSPATH . '.well-known' ) ) {
		cindemir_ai_write_if_changed( $well, cindemir_ai_ai_txt() );
	}
}

function cindemir_ai_write_if_changed( string $path, string $body ): bool {
	$current = is_readable( $path ) ? (string) file_get_contents( $path ) : null;
	if ( is_string( $current ) && str_starts_with( $current, "\xEF\xBB\xBF" ) ) {
		$current = substr( $current, 3 );
	}
	if ( $current === $body ) {
		return true;
	}
	$dir = dirname( $path );
	if ( ! is_dir( $dir ) || ! is_writable( $dir ) ) {
		return false;
	}
	return @file_put_contents( $path, $body, LOCK_EX ) !== false;
}

add_action( 'wp_head', 'cindemir_ai_print_json_ld', 5 );
function cindemir_ai_print_json_ld(): void {
	if ( is_admin() || is_feed() || is_robots() ) {
		return;
	}
	if ( function_exists( 'is_404' ) && is_404() ) {
		return;
	}
	echo cindemir_ai_json_ld_script(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

add_action( 'template_redirect', 'cindemir_ai_buffer_start', 3 );
function cindemir_ai_buffer_start(): void {
	if ( is_admin() || is_feed() || is_robots() ) {
		return;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return;
	}
	ob_start( 'cindemir_ai_buffer_html' );
}

function cindemir_ai_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	$nap = cindemir_ai_nap();
	$html = str_replace(
		'Al Mazaya İstanbul Ritim Residences, Cevizli Mahallesi, Zuhal Caddesi No:44, B Blok Daire 18',
		$nap['streetAddress'],
		$html
	);
	return $html;
}

add_filter( 'robots_txt', 'cindemir_ai_robots_txt', 1000, 2 );
function cindemir_ai_robots_txt( $output, $public ): string {
	if ( (int) $public !== 1 ) {
		return (string) $output;
	}
	$extra  = "\n# Cindemir AI crawlers — curated facts at /llms.txt\n";
	$bots   = array(
		'GPTBot',
		'OAI-SearchBot',
		'ChatGPT-User',
		'ClaudeBot',
		'anthropic-ai',
		'Claude-Web',
		'Google-Extended',
		'PerplexityBot',
		'Perplexity-User',
		'Applebot-Extended',
		'Amazonbot',
		'Bytespider',
		'CCBot',
		'meta-externalagent',
		'FacebookBot',
		'cohere-ai',
	);
	foreach ( $bots as $bot ) {
		$extra .= "User-agent: {$bot}\nAllow: /\n\n";
	}
	$extra .= "User-agent: *\nAllow: /llms.txt\nAllow: /ai.txt\nAllow: /.well-known/ai.txt\n";
	return (string) $output . $extra;
}

add_filter( 'rocket_cache_reject_uri', 'cindemir_ai_rocket_skip_txt' );
function cindemir_ai_rocket_skip_txt( $uris ) {
	if ( ! is_array( $uris ) ) {
		$uris = array();
	}
	$uris[] = '/llms\\.txt(.*)';
	$uris[] = '/ai\\.txt(.*)';
	$uris[] = '/\\.well-known/ai\\.txt(.*)';
	return $uris;
}
