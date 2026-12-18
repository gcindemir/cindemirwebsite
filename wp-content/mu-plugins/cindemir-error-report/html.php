<?php
/**
 * Pure HTML transforms for the verified error-report items.
 */

defined( 'ABSPATH' ) || exit;

function cindemir_er_home(): string {
	return 'https://cindemir.av.tr';
}

function cindemir_er_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = rtrim( $path, '/' );
	}
	return $path;
}

function cindemir_er_privacy_url( string $path ): string {
	$key = cindemir_er_path_key( $path );
	if ( str_starts_with( $key, '/en' ) ) {
		return cindemir_er_home() . '/en/privacy-and-cookie-policy-2/';
	}
	return cindemir_er_home() . '/privacy-settings-page/';
}

function cindemir_er_privacy_label( string $path ): string {
	$key = cindemir_er_path_key( $path );
	if ( str_starts_with( $key, '/en' ) ) {
		return 'Privacy';
	}
	if ( str_starts_with( $key, '/ru' ) ) {
		return 'KVKK';
	}
	if ( str_starts_with( $key, '/zh' ) ) {
		return 'KVKK';
	}
	return 'KVKK';
}

/**
 * @return array<string, array{title:string, desc?:string}>
 */
function cindemir_er_title_overrides( string $path ): array {
	$key = cindemir_er_path_key( $path );
	if ( $key === '/sss' ) {
		return array(
			'title' => 'İş Kazalarında Bacak Kırılması veya Kol Kırılması',
			'desc'  => 'İş kazası veya trafik kazasında bacak ya da kol kırılması sonrası tazminat: yasal çerçeve.',
		);
	}

	$decoded = rawurldecode( $key );
	if ( $decoded === '/ru/признание-и-исполнение-решений-судов-2' ) {
		return array(
			'title' => 'Признание решений австрийских судов в Турции',
		);
	}
	if ( $decoded === '/ru/признание-и-исполнение-решений-судов' ) {
		return array(
			'title' => 'Признание решений немецких судов в Турции',
		);
	}

	return array();
}

function cindemir_er_replace_meta_title( string $html, string $title ): string {
	$safe = htmlspecialchars( $title, ENT_QUOTES, 'UTF-8' );
	$html = preg_replace( '#<title>[^<]*</title>#i', '<title>' . $safe . '</title>', $html, 1 ) ?? $html;
	$html = preg_replace(
		'#(<meta\s+property="og:title"\s+content=")[^"]*(")#i',
		'$1' . $safe . '$2',
		$html
	) ?? $html;
	$html = preg_replace(
		'#(<meta\s+name="twitter:title"\s+content=")[^"]*(")#i',
		'$1' . $safe . '$2',
		$html
	) ?? $html;
	return $html;
}

function cindemir_er_replace_meta_desc( string $html, string $desc ): string {
	$safe = htmlspecialchars( $desc, ENT_QUOTES, 'UTF-8' );
	$html = preg_replace(
		'#(<meta\s+name="description"\s+content=")[^"]*(")#i',
		'$1' . $safe . '$2',
		$html
	) ?? $html;
	$html = preg_replace(
		'#(<meta\s+property="og:description"\s+content=")[^"]*(")#i',
		'$1' . $safe . '$2',
		$html
	) ?? $html;
	return $html;
}

function cindemir_er_strip_baro_tck( string $html ): string {
	$callback = static function ( array $m ): string {
		$url  = html_entity_decode( $m[0], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$part = function_exists( 'wp_parse_url' ) ? wp_parse_url( $url ) : parse_url( $url );
		if ( ! is_array( $part ) ) {
			return preg_replace( '/([?&]|&amp;)tck=\d+/i', '', $m[0] ) ?? $m[0];
		}
		$query = array();
		if ( ! empty( $part['query'] ) ) {
			parse_str( (string) $part['query'], $query );
		}
		unset( $query['tck'] );
		$built  = ( isset( $part['scheme'] ) ? $part['scheme'] . '://' : '' );
		$built .= $part['host'] ?? '';
		$built .= $part['path'] ?? '';
		if ( $query !== array() ) {
			$built .= '?' . http_build_query( $query, '', '&amp;' );
		}
		return $built;
	};

	$out = preg_replace_callback(
		'#https://baronet\.istanbulbarosu\.org\.tr/[^"\']+#i',
		$callback,
		$html
	);
	return is_string( $out ) ? $out : $html;
}

function cindemir_er_strip_chatgpt_utm( string $html ): string {
	$html = preg_replace( '/\?utm_source=chatgpt\.com/i', '', $html ) ?? $html;
	$html = preg_replace( '/&amp;utm_source=chatgpt\.com/i', '', $html ) ?? $html;
	$html = preg_replace( '/&utm_source=chatgpt\.com/i', '', $html ) ?? $html;
	return $html;
}

function cindemir_er_fix_preview_link( string $html ): string {
	$target = cindemir_er_home() . '/yayinlar/';
	$html   = str_replace(
		array(
			cindemir_er_home() . '/?p=10278&amp;preview=true',
			cindemir_er_home() . '/?p=10278&preview=true',
			'/?p=10278&amp;preview=true',
			'/?p=10278&preview=true',
		),
		array( $target, $target, $target, $target ),
		$html
	);
	return $html;
}

function cindemir_er_fix_broken_externals( string $html ): string {
	$html = str_replace(
		array(
			'https://baro.gov.tr/',
			'http://baro.gov.tr/',
			'https://baro.gov.tr',
			'http://baro.gov.tr',
		),
		'https://www.barobirlik.org.tr/',
		$html
	);

	$html = str_replace(
		array(
			'https://www.escrowturk.com/',
			'http://www.escrowturk.com/',
			'https://escrowturk.com/',
			'http://escrowturk.com/',
			'https://www.escrowturk.com',
			'http://www.escrowturk.com',
			'https://escrowturk.com',
			'http://escrowturk.com',
		),
		cindemir_er_home() . '/en/escrow-agreement-in-turkey/',
		$html
	);

	return $html;
}

function cindemir_er_remove_kep_placeholder( string $html ): string {
	$out = preg_replace(
		'/veya\s*(?:&nbsp;|\s)*[.…\x{2026}]{2,}\s*(?:&nbsp;|\s)*adresine güvenli elektronik imzalı\/mobil imzalı olarak veya/u',
		'veya',
		$html
	);
	return is_string( $out ) ? $out : $html;
}

function cindemir_er_localize_contact_form( string $html ): string {
	$html = str_replace(
		array(
			'"label":"Name"',
			'"label":"Email"',
			'"label":"Message"',
			'"label":"Submit"',
			'"container_label":"Name"',
		),
		array(
			'"label":"Ad Soyad"',
			'"label":"E-posta"',
			'"label":"Mesaj"',
			'"label":"Gönder"',
			'"container_label":"Ad Soyad"',
		),
		$html
	);

	if ( ! str_contains( $html, 'cdm-kvkk-note' ) ) {
		$note = '<p class="cdm-kvkk-note">Kişisel verileriniz <a href="' . cindemir_er_home() . '/privacy-settings-page/">KVKK Aydınlatma Metni</a> kapsamında işlenir.</p>';
		if ( str_contains( $html, '<p class="cindemir-contact-form-desc">' ) ) {
			$html = preg_replace(
				'#(<p class="cindemir-contact-form-desc">.*?</p>)#s',
				'$1' . $note,
				$html,
				1
			) ?? $html;
		} elseif ( str_contains( $html, '<h3>İletişim Formu</h3>' ) ) {
			$html = str_replace( '<h3>İletişim Formu</h3>', '<h3>İletişim Formu</h3>' . $note, $html );
		}
	}

	return $html;
}

function cindemir_er_inject_footer_kvkk( string $html, string $path ): string {
	if ( str_contains( $html, 'cdm-footer-kvkk' ) ) {
		return $html;
	}

	$url   = cindemir_er_privacy_url( $path );
	$label = cindemir_er_privacy_label( $path );
	$link  = '<p class="cdm-footer-kvkk"><a href="' . $url . '">' . $label . '</a></p>';

	if ( str_contains( $html, '<div class="footer-widgets-wrapper">' ) ) {
		return str_replace(
			'<div class="footer-widgets-wrapper">',
			$link . '<div class="footer-widgets-wrapper">',
			$html
		);
	}

	return $html;
}

function cindemir_er_strip_desk_photo_script( string $html ): string {
	$out = preg_replace(
		'#<script[^>]*id="cindemir-services-desk-photo"[^>]*>.*?</script>#is',
		'',
		$html
	);
	return is_string( $out ) ? $out : $html;
}

function cindemir_er_fix_headings_and_alt( string $html ): string {
	$html = preg_replace( '/\salt="health-image"/i', ' alt="Cindemir Hukuk Bürosu"', $html ) ?? $html;
	$html = preg_replace(
		'#<h4(\b[^>]*)>(\s*(?:<[^>]+>\s*)*Çalışma alanlarımız(?:\s*<[^>]+>)*\s*)</h4>#u',
		'<h2$1>$2</h2>',
		$html
	) ?? $html;
	$html = str_replace(
		'Foreigners and International Protection in Turkey 1',
		'Foreigners and International Protection in Turkey',
		$html
	);
	return $html;
}

function cindemir_er_fix_menu_label( string $html ): string {
	$html = str_replace( 'aria-label="Menuyu ac"', 'aria-label="Menüyü aç"', $html );
	$html = str_replace( ">Toggle navigation<", ">Menüyü aç<", $html );
	$html = str_replace( 'langTr?"Menuyu ac":"Open menu"', 'langTr?"Menüyü aç":"Open menu"', $html );
	$html = str_replace( "langTr?\"Menuyu ac\":\"Open menu\"", "langTr?\"Menüyü aç\":\"Open menu\"", $html );
	return $html;
}

function cindemir_er_css(): string {
	return <<<'CSS'
.cdm-kvkk-note,.cdm-footer-kvkk{font-size:.92rem;line-height:1.5;margin:8px 0 0}
.cdm-kvkk-note a,.cdm-footer-kvkk a{color:#2e5f5f;font-weight:600;text-decoration:underline;text-underline-offset:2px}
.cindemir-services-desk-photo{display:none!important}
@media(min-width:768px){
	.elementor-element-93a25f4,.elementor-element-93a25f4>.elementor-widget-wrap{
		background-color:#140f0d!important;
		background-image:none!important
	}
}
.elementor-element-075b6e5 .elementor-widget-container>p,
.elementor-element-075b6e5 p{text-align:left;text-justify:auto}
CSS;
}

function cindemir_er_inject_css( string $html ): string {
	if ( str_contains( $html, 'id="cindemir-error-report-css"' ) ) {
		return $html;
	}
	$tag = '<style id="cindemir-error-report-css">' . cindemir_er_css() . '</style>';
	if ( str_contains( $html, '</head>' ) ) {
		return str_replace( '</head>', $tag . '</head>', $html );
	}
	return $tag . $html;
}

function cindemir_er_transform_html( string $html, string $path = '/' ): string {
	if ( $html === '' ) {
		return $html;
	}

	$html = cindemir_er_fix_broken_externals( $html );
	$html = cindemir_er_strip_baro_tck( $html );
	$html = cindemir_er_strip_chatgpt_utm( $html );
	$html = cindemir_er_fix_preview_link( $html );
	$html = cindemir_er_remove_kep_placeholder( $html );
	$html = cindemir_er_strip_desk_photo_script( $html );
	$html = cindemir_er_fix_headings_and_alt( $html );
	$html = cindemir_er_fix_menu_label( $html );
	$html = cindemir_er_inject_footer_kvkk( $html, $path );

	$key = cindemir_er_path_key( $path );
	if ( $key === '/iletisim' ) {
		$html = cindemir_er_localize_contact_form( $html );
	}

	$seo = cindemir_er_title_overrides( $path );
	if ( $seo !== array() ) {
		if ( ! empty( $seo['title'] ) ) {
			$html = cindemir_er_replace_meta_title( $html, $seo['title'] );
		}
		if ( ! empty( $seo['desc'] ) ) {
			$html = cindemir_er_replace_meta_desc( $html, $seo['desc'] );
		}
	}

	$html = cindemir_er_inject_css( $html );
	return $html;
}
