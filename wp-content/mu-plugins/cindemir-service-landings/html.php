<?php
/**
 * HTML rendering for service landings (theme-agnostic article body).
 */

defined( 'ABSPATH' ) || exit;

function cindemir_svc_esc( string $text ): string {
	if ( function_exists( 'esc_html' ) ) {
		return esc_html( $text );
	}
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function cindemir_svc_esc_url( string $url ): string {
	if ( function_exists( 'esc_url' ) ) {
		return esc_url( $url );
	}
	return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
}

function cindemir_svc_css(): string {
	return <<<'CSS'
.cindemir-svc{max-width:760px;margin:0 auto;padding:8px 4px 48px;color:#1c1c1c;line-height:1.7;font-size:17px}
.cindemir-svc h1{font-size:1.9rem;line-height:1.25;margin:0 0 1rem}
.cindemir-svc h2{font-size:1.28rem;margin:2rem 0 .75rem;line-height:1.3}
.cindemir-svc h3{font-size:1.05rem;margin:1.4rem 0 .5rem}
.cindemir-svc p,.cindemir-svc li{margin:0 0 .85rem}
.cindemir-svc ul{padding-left:1.2rem;margin:0 0 1rem}
.cindemir-svc a{color:#1a4f8b;text-decoration:underline}
.cindemir-svc-lead{font-size:1.05rem}
.cindemir-svc-box,.cindemir-svc-related,.cindemir-svc-faq{background:#f4f6f8;border:1px solid #e2e6ea;border-radius:8px;padding:1rem 1.15rem;margin:1.5rem 0}
.cindemir-svc-cta{margin-top:2rem;padding:1.1rem 1.2rem;border-left:4px solid #1a4f8b;background:#f7fafc}
.cindemir-svc-hubnav{display:flex;flex-wrap:wrap;gap:.5rem .85rem;margin:1rem 0 1.6rem;padding:0;list-style:none}
.cindemir-svc-hubnav a{display:inline-block;padding:.35rem .7rem;background:#f4f6f8;border-radius:999px;text-decoration:none;font-size:.92rem}
.cindemir-svc-kicker{font-size:.85rem;letter-spacing:.04em;text-transform:uppercase;color:#555;margin:0 0 .4rem}
CSS;
}

function cindemir_svc_hub_nav_html( string $lang, string $current_key = '' ): string {
	$labels = array(
		'tr' => array(
			'tazminat'   => 'Tazminat',
			'tenfiz'     => 'Tanıma / tenfiz',
			'mohuk'      => 'MÖHUK',
			'yabancilar' => 'Yabancılar',
			'sirket'     => 'Şirket / alacak',
			'kripto'     => 'Kripto',
			'ceza'       => 'Ceza',
		),
		'en' => array(
			'tazminat'   => 'Compensation',
			'tenfiz'     => 'Enforcement',
			'mohuk'      => 'Private intl. law',
			'yabancilar' => 'Immigration',
			'sirket'     => 'Company / debt',
			'kripto'     => 'Crypto',
			'ceza'       => 'Criminal',
		),
		'ru' => array(
			'tazminat'   => 'Возмещение',
			'tenfiz'     => 'Исполнение',
			'mohuk'      => 'МЧП',
			'yabancilar' => 'Иностранцы',
			'sirket'     => 'Компании',
			'kripto'     => 'Крипто',
			'ceza'       => 'Уголовные',
		),
	);
	$catalog = cindemir_svc_catalog();
	$html    = '<ul class="cindemir-svc-hubnav">';
	foreach ( $labels[ $lang ] as $key => $label ) {
		$path = $catalog[ $key ][ $lang ]['path'];
		$html .= '<li><a href="' . cindemir_svc_esc_url( $path ) . '">' . cindemir_svc_esc( $label ) . '</a></li>';
	}
	$html .= '</ul>';
	return $html;
}

/**
 * @param array<string, mixed> $page catalog row plus key/lang
 * @param array<string, mixed> $body from content_* functions
 */
function cindemir_svc_render_body( array $page, array $body, bool $with_h1 = true ): string {
	$lang = $page['lang'];
	$hubs = cindemir_svc_hubs()[ $lang ];
	$html = '<article class="cindemir-svc" lang="' . cindemir_svc_esc( $lang ) . '">';
	$html .= '<p class="cindemir-svc-kicker"><a href="' . cindemir_svc_esc_url( $hubs['hub'] ) . '">';
	$html .= $lang === 'tr' ? 'Hizmetlerimiz' : ( $lang === 'en' ? 'Our services' : 'Услуги' );
	$html .= '</a></p>';
	if ( $with_h1 ) {
		$html .= '<h1>' . cindemir_svc_esc( $page['title'] ) . '</h1>';
	}
	$html .= cindemir_svc_hub_nav_html( $lang, $page['key'] );
	if ( ! empty( $body['lead'] ) ) {
		$html .= '<p class="cindemir-svc-lead">' . $body['lead'] . '</p>';
	}
	foreach ( $body['sections'] as $section ) {
		if ( ! empty( $section['h2'] ) ) {
			$html .= '<h2>' . cindemir_svc_esc( $section['h2'] ) . '</h2>';
		}
		foreach ( $section['blocks'] as $block ) {
			if ( isset( $block['p'] ) ) {
				$html .= '<p>' . $block['p'] . '</p>';
			}
			if ( ! empty( $block['ul'] ) ) {
				$html .= '<ul>';
				foreach ( $block['ul'] as $item ) {
					$html .= '<li>' . $item . '</li>';
				}
				$html .= '</ul>';
			}
			if ( isset( $block['note'] ) ) {
				$html .= '<div class="cindemir-svc-box">' . $block['note'] . '</div>';
			}
		}
	}
	if ( ! empty( $body['related'] ) ) {
		$rel_title = $lang === 'tr' ? 'İlgili yazılar' : ( $lang === 'en' ? 'Related articles' : 'Связанные материалы' );
		$html     .= '<div class="cindemir-svc-related"><h2>' . cindemir_svc_esc( $rel_title ) . '</h2><ul>';
		foreach ( $body['related'] as $rel ) {
			$html .= '<li><a href="' . cindemir_svc_esc_url( $rel['href'] ) . '">' . cindemir_svc_esc( $rel['text'] ) . '</a></li>';
		}
		$html .= '</ul></div>';
	}
	if ( ! empty( $body['faq'] ) ) {
		$faq_title = $lang === 'tr' ? 'Sık sorulanlar' : ( $lang === 'en' ? 'Common questions' : 'Частые вопросы' );
		$html     .= '<div class="cindemir-svc-faq"><h2>' . cindemir_svc_esc( $faq_title ) . '</h2>';
		foreach ( $body['faq'] as $item ) {
			$html .= '<h3>' . cindemir_svc_esc( $item['q'] ) . '</h3><p>' . $item['a'] . '</p>';
		}
		$html .= '</div>';
	}
	$cta = $lang === 'tr'
		? 'Dosyanın belgelerini <a href="' . cindemir_svc_esc_url( $hubs['contact'] ) . '">iletişim</a> sayfasından iletebilirsiniz. Genel bakış için <a href="' . cindemir_svc_esc_url( $hubs['hub'] ) . '">hizmetlerimiz</a> sayfası duruyor.'
		: ( $lang === 'en'
			? 'Send the papers for the matter via the <a href="' . cindemir_svc_esc_url( $hubs['contact'] ) . '">contact</a> page. The <a href="' . cindemir_svc_esc_url( $hubs['hub'] ) . '">services</a> page remains the overview.'
			: 'Документы по делу можно направить через страницу <a href="' . cindemir_svc_esc_url( $hubs['contact'] ) . '">контактов</a>. Обзор практики — на странице <a href="' . cindemir_svc_esc_url( $hubs['hub'] ) . '">услуг</a>.' );
	$html .= '<div class="cindemir-svc-cta"><p>' . $cta . '</p></div>';
	$html .= '</article>';
	return $html;
}

function cindemir_svc_schema( array $page, array $body ): string {
	$home = function_exists( 'home_url' ) ? untrailingslashit( home_url() ) : 'https://cindemir.av.tr';
	$url  = $home . $page['path'];
	$data = array(
		'@context'          => 'https://schema.org',
		'@type'             => 'LegalService',
		'name'              => $page['title'],
		'url'               => $url,
		'description'       => $page['meta'],
		'areaServed'        => 'TR',
		'availableLanguage' => array( 'tr', 'en', 'ru' ),
		'provider'          => array(
			'@type' => 'LegalService',
			'name'  => 'Cindemir Hukuk Bürosu',
			'url'   => $home . '/',
		),
	);
	if ( ! empty( $body['faq'] ) ) {
		$main = array();
		foreach ( $body['faq'] as $item ) {
			$text = function_exists( 'wp_strip_all_tags' ) ? wp_strip_all_tags( $item['a'] ) : strip_tags( $item['a'] );
			$main[] = array(
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $text,
				),
			);
		}
		$faq = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $main,
		);
		return cindemir_svc_json_ld( $data ) . cindemir_svc_json_ld( $faq );
	}
	return cindemir_svc_json_ld( $data );
}

function cindemir_svc_json_ld( array $data ): string {
	$json = function_exists( 'wp_json_encode' )
		? wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
		: json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	if ( ! is_string( $json ) ) {
		$json = '{}';
	}
	return '<script type="application/ld+json">' . $json . '</script>' . "\n";
}

function cindemir_svc_linkify_html( string $html, array $map ): string {
	foreach ( $map as $text => $href ) {
		if ( str_contains( $html, '>' . $text . '</a>' ) ) {
			continue;
		}
		$quoted = preg_quote( $text, '#' );
		$href_e = htmlspecialchars( $href, ENT_QUOTES, 'UTF-8' );
		$repl   = '<a href="' . $href_e . '">' . $text . '</a>';
		$html   = preg_replace(
			'#(<(?:h2|h3|li)\b[^>]*>)(' . $quoted . ')(</(?:h2|h3|li)>)#u',
			'$1' . $repl . '$3',
			$html,
			1
		) ?? $html;
		$html = str_replace( '<h3>' . $text . '</h3>', '<h3>' . $repl . '</h3>', $html );
		$html = str_replace( '<li>' . $text . '</li>', '<li>' . $repl . '</li>', $html );
	}
	return $html;
}

function cindemir_svc_hub_inject( string $html, string $lang ): string {
	$nav = '<nav class="cindemir-svc-hubnav-wrap" aria-label="service landings">' . cindemir_svc_hub_nav_html( $lang ) . '</nav>';
	$replaced = preg_replace( '#(<h1[^>]*>.*?</h1>)#s', '$1' . $nav, $html, 1 );
	return is_string( $replaced ) ? $replaced : $html;
}
