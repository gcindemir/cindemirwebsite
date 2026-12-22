<?php
/**
 * Plugin Name: Cindemir Tazminat Internal Links
 * Description: In-body links between /tazminat-hukuku/ and six GSC-losing TR compensation articles.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hub path (trailing slash).
 */
function cindemir_tazminat_hub_path(): string {
	return '/tazminat-hukuku/';
}

/**
 * Six GSC-losing TR articles (9 Dec 2026 page list).
 *
 * @return array<string, string> slug => in-body anchor text
 */
function cindemir_tazminat_cluster(): array {
	return array(
		'is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi' => 'iş kazasında bacak veya kol kırılması',
		'bisiklet-kazalarinda-tazminat'                                     => 'bisiklet kazalarında tazminat',
		'yanlis-tedavi-tazminati-ve-doktor-tazminat-davalari'               => 'yanlış tedavi ve malpraktis',
		'asansor-kazasi-tazminat-davasi'                                    => 'asansör kazası tazminatı',
		'trafik-kazalarinda-yayalara-carpma-tazminati'                      => 'yayaya çarpma tazminatı',
		'yuz-izi-trafik-kazasi-tazminat-davasi'                             => 'yüzde kalıcı iz tazminatı',
	);
}

/**
 * Sentence-case labels for the landing related list (Turkish dotted İ).
 *
 * @return array<string, string>
 */
function cindemir_tazminat_cluster_related_labels(): array {
	return array(
		'is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi' => 'İş kazasında bacak veya kol kırılması',
		'bisiklet-kazalarinda-tazminat'                                     => 'Bisiklet kazalarında tazminat',
		'yanlis-tedavi-tazminati-ve-doktor-tazminat-davalari'               => 'Yanlış tedavi ve malpraktis',
		'asansor-kazasi-tazminat-davasi'                                    => 'Asansör kazası tazminatı',
		'trafik-kazalarinda-yayalara-carpma-tazminati'                      => 'Yayaya çarpma tazminatı',
		'yuz-izi-trafik-kazasi-tazminat-davasi'                             => 'Yüzde kalıcı iz tazminatı',
	);
}

/**
 * Article-body inject rules. Bacak already links the hub in WP content; omitted here.
 *
 * @return array<string, array{wrap?:string,marker:string,html:string}>
 */
function cindemir_tazminat_article_rules(): array {
	$hub = cindemir_tazminat_href( cindemir_tazminat_hub_path() );
	$a   = static function ( string $text ) use ( $hub ): string {
		return '<a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( $hub ) . '">' . $text . '</a>';
	};

	return array(
		'bisiklet-kazalarinda-tazminat' => array(
			'wrap'   => 'tazminat hukuku',
			'marker' => 'trafik kazası ve tazminat hukuku',
			'html'   => '<p class="cindemir-tazminat-ilink">Bisiklet kazası trafik kazası sayıldığında bedensel zarar ve sigorta başvurusu ' . $a( 'tazminat hukuku' ) . ' çerçevesinde incelenir.</p>',
		),
		'yanlis-tedavi-tazminati-ve-doktor-tazminat-davalari' => array(
			'marker' => 'gibi sorunlar ortaya',
			'html'   => '<p class="cindemir-tazminat-ilink">Tıbbi uygulama hatası, trafik ve iş kazalarındaki bedensel zarardan ayrı incelenir; genel çerçeve için ' . $a( 'tazminat hukuku' ) . ' sayfasına bakılabilir.</p>',
		),
		'asansor-kazasi-tazminat-davasi' => array(
			'marker' => 'maddi ve manevi tazminat talepleri',
			'html'   => '<p class="cindemir-tazminat-ilink">Site, işyeri ve otel asansör kazaları ' . $a( 'tazminat hukuku' ) . ' içinde yapı ve işletmeci sorumluluğuyla birlikte ele alınır.</p>',
		),
		'trafik-kazalarinda-yayalara-carpma-tazminati' => array(
			'marker' => 'beraberinde getirmektedir',
			'html'   => '<p class="cindemir-tazminat-ilink">Yaya kazası trafik kazasıdır; bedensel zarar ve sigorta başvurusu ' . $a( 'tazminat hukuku' ) . ' çerçevesinde incelenir.</p>',
		),
		'yuz-izi-trafik-kazasi-tazminat-davasi' => array(
			'marker' => 'tazminat haklar',
			'html'   => '<p class="cindemir-tazminat-ilink">Yüzde kalıcı iz, trafik kazasından doğan bedensel zararın bir görünümüdür; genel başvuru yolları için ' . $a( 'tazminat hukuku' ) . ' açıklamasına bakılabilir.</p>',
		),
	);
}

function cindemir_tazminat_esc_url( string $url ): string {
	if ( function_exists( 'esc_url' ) ) {
		return esc_url( $url );
	}
	return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
}

function cindemir_tazminat_esc( string $text ): string {
	if ( function_exists( 'esc_html' ) ) {
		return esc_html( $text );
	}
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function cindemir_tazminat_href( string $path ): string {
	$path = '/' . ltrim( $path, '/' );
	if ( ! str_ends_with( $path, '/' ) ) {
		$path .= '/';
	}
	return $path;
}

function cindemir_tazminat_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( $uri, PHP_URL_PATH ) : parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_tazminat_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = function_exists( 'untrailingslashit' ) ? untrailingslashit( $path ) : rtrim( $path, '/\\' );
	}
	return $path;
}

function cindemir_tazminat_slug_from_path( string $path ): string {
	$key = cindemir_tazminat_path_key( $path );
	return trim( $key, '/' );
}

function cindemir_tazminat_html_has_href( string $html, string $path ): bool {
	$slug = trim( $path, '/' );
	return (bool) preg_match( '#href=(["\'])[^"\']*' . preg_quote( $slug, '#' ) . '/?\1#i', $html );
}

/**
 * Wrap the first $phrase that sits outside an existing <a>.
 */
function cindemir_tazminat_wrap_outside_anchors( string $html, string $phrase, string $href, int $limit = 1 ): string {
	if ( $phrase === '' || $limit < 1 ) {
		return $html;
	}
	$parts = preg_split( '#(<a\b[^>]*>.*?</a>)#sui', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	$done  = 0;
	$open  = '<a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( $href ) . '">';
	$plen  = strlen( $phrase );
	foreach ( $parts as $i => $part ) {
		if ( $done >= $limit ) {
			break;
		}
		if ( $part === '' || preg_match( '#^<a\b#i', $part ) ) {
			continue;
		}
		$pos = strpos( $part, $phrase );
		if ( $pos === false ) {
			continue;
		}
		$parts[ $i ] = substr( $part, 0, $pos ) . $open . $phrase . '</a>' . substr( $part, $pos + $plen );
		$done++;
	}
	return implode( '', $parts );
}

function cindemir_tazminat_insert_after_p_containing( string $html, string $marker, string $insert ): string {
	if ( $marker === '' || $insert === '' ) {
		return $html;
	}
	$pos = strpos( $html, $marker );
	if ( $pos === false ) {
		return $html;
	}
	$end = strpos( $html, '</p>', $pos );
	if ( $end === false ) {
		return $html;
	}
	$end += 4;
	return substr( $html, 0, $end ) . $insert . substr( $html, $end );
}

/**
 * Inject a hub link into one of the five articles that lack it.
 */
function cindemir_tazminat_inject_article( string $html, string $slug ): string {
	$rules = cindemir_tazminat_article_rules();
	if ( ! isset( $rules[ $slug ] ) ) {
		return $html;
	}
	if ( cindemir_tazminat_html_has_href( $html, cindemir_tazminat_hub_path() ) ) {
		return $html;
	}

	$rule = $rules[ $slug ];
	$hub  = cindemir_tazminat_href( cindemir_tazminat_hub_path() );

	if ( ! empty( $rule['wrap'] ) ) {
		$wrapped = cindemir_tazminat_wrap_outside_anchors( $html, (string) $rule['wrap'], $hub, 1 );
		if ( $wrapped !== $html && cindemir_tazminat_html_has_href( $wrapped, cindemir_tazminat_hub_path() ) ) {
			return $wrapped;
		}
	}

	return cindemir_tazminat_insert_after_p_containing( $html, (string) $rule['marker'], (string) $rule['html'] );
}

function cindemir_tazminat_cluster_paragraph(): string {
	$bits = array();
	foreach ( cindemir_tazminat_cluster() as $slug => $text ) {
		$href   = cindemir_tazminat_href( '/' . $slug . '/' );
		$bits[] = '<a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( $href ) . '">' . cindemir_tazminat_esc( $text ) . '</a>';
	}
	$list = implode( ', ', $bits );
	return '<p class="cindemir-tazminat-cluster">Somut olay türleri ayrıca yazılmıştır: ' . $list . '.</p>';
}

/**
 * Landing: in-body links to the six articles, plus related-list entries if missing.
 */
function cindemir_tazminat_inject_landing( string $html ): string {
	$related_open = '<div class="cindemir-svc-related"><h2>İlgili yazılar</h2><ul>';
	if ( str_contains( $html, $related_open ) ) {
		$related_html = '';
		if ( preg_match( '#<div class="cindemir-svc-related">.*?</div>#su', $html, $rm ) ) {
			$related_html = $rm[0];
		}
		$items  = '';
		$labels = cindemir_tazminat_cluster_related_labels();
		foreach ( cindemir_tazminat_cluster() as $slug => $text ) {
			if ( $related_html !== '' && cindemir_tazminat_html_has_href( $related_html, '/' . $slug . '/' ) ) {
				continue;
			}
			$href  = cindemir_tazminat_href( '/' . $slug . '/' );
			$label = cindemir_tazminat_esc( $labels[ $slug ] ?? $text );
			$items .= '<li class="cindemir-tazminat-related"><a href="' . cindemir_tazminat_esc_url( $href ) . '">' . $label . '</a></li>';
		}
		if ( $items !== '' ) {
			$html = str_replace( $related_open, $related_open . $items, $html );
		}
	}

	if ( ! str_contains( $html, 'cindemir-tazminat-cluster' ) ) {
		$needle = '<li><strong>Ölüm:</strong> destekten yoksun kalma ve yakınların manevi tazminatı.</li></ul>';
		if ( str_contains( $html, $needle ) ) {
			$html = str_replace( $needle, $needle . cindemir_tazminat_cluster_paragraph(), $html );
		} elseif ( preg_match( '#<h2>Hangi olaylar bu sayfanın konusudur</h2>.*?</ul>#su', $html ) ) {
			$html = preg_replace(
				'#(<h2>Hangi olaylar bu sayfanın konusudur</h2>.*?</ul>)#su',
				'$1' . cindemir_tazminat_cluster_paragraph(),
				$html,
				1
			) ?? $html;
		}
	}

	$inbody = array(
		'sürücü, yolcu, yaya;' => 'sürücü, yolcu, <a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( cindemir_tazminat_href( '/trafik-kazalarinda-yayalara-carpma-tazminati/' ) ) . '">yaya</a>;',
		'balkon, asansör, gıda zehirlenmesi' => 'balkon, <a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( cindemir_tazminat_href( '/asansor-kazasi-tazminat-davasi/' ) ) . '">asansör</a>, gıda zehirlenmesi',
		'<strong>Tıbbi uygulama hatası:</strong>' => '<strong><a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( cindemir_tazminat_href( '/yanlis-tedavi-tazminati-ve-doktor-tazminat-davalari/' ) ) . '">Tıbbi uygulama hatası</a>:</strong>',
		'<strong>İş kazaları:</strong>' => '<strong><a class="cindemir-tazminat-ilink" href="' . cindemir_tazminat_esc_url( cindemir_tazminat_href( '/is-kazalarinda-bacak-kirilmasi-veya-kol-kirilmasi-tazminat-davasi/' ) ) . '">İş kazaları</a>:</strong>',
	);
	foreach ( $inbody as $from => $to ) {
		if ( str_contains( $html, $from ) && ! str_contains( $html, $to ) ) {
			$html = str_replace( $from, $to, $html );
		}
	}

	return $html;
}

function cindemir_tazminat_transform( string $html, string $path ): string {
	if ( $html === '' ) {
		return $html;
	}
	$key = cindemir_tazminat_path_key( $path );
	if ( $key === '/tazminat-hukuku' ) {
		return cindemir_tazminat_inject_landing( $html );
	}
	$slug = cindemir_tazminat_slug_from_path( $path );
	return cindemir_tazminat_inject_article( $html, $slug );
}

add_filter( 'the_content', 'cindemir_tazminat_filter_content', 10000 );
function cindemir_tazminat_filter_content( $content ) {
	if ( ! is_string( $content ) || $content === '' ) {
		return $content;
	}
	if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return $content;
	}
	if ( ! is_singular() ) {
		return $content;
	}
	return cindemir_tazminat_transform( $content, cindemir_tazminat_request_path() );
}

add_action( 'template_redirect', 'cindemir_tazminat_buffer_start', 4 );
function cindemir_tazminat_buffer_start(): void {
	if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return;
	}
	if ( function_exists( 'is_feed' ) && is_feed() ) {
		return;
	}
	if ( function_exists( 'is_robots' ) && is_robots() ) {
		return;
	}
	$key  = cindemir_tazminat_path_key( cindemir_tazminat_request_path() );
	$slug = trim( $key, '/' );
	$want = $key === '/tazminat-hukuku' || isset( cindemir_tazminat_article_rules()[ $slug ] );
	if ( ! $want ) {
		return;
	}
	ob_start( 'cindemir_tazminat_buffer_html' );
}

function cindemir_tazminat_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	return cindemir_tazminat_transform( $html, cindemir_tazminat_request_path() );
}
