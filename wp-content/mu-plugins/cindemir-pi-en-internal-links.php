<?php
/**
 * Plugin Name: Cindemir EN PI Internal Links
 * Description: Bidirectional in-body links between EN compensation-law and personal-injury case-law articles; Gökhan Cindemir, PhD byline and Article author.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

function cindemir_pi_hub_url(): string {
	return 'https://cindemir.av.tr/en/compensation-law/';
}

function cindemir_pi_hub_path(): string {
	return '/en/compensation-law/';
}

function cindemir_pi_bio_url(): string {
	return 'https://cindemir.av.tr/en/our-team/';
}

function cindemir_pi_author_name(): string {
	return 'Gökhan Cindemir, PhD';
}

/**
 * Case-law / legal-analysis posts linked from the EN hub.
 *
 * @return array<string, string> path-key (no trailing slash) => hub list label
 */
function cindemir_pi_cluster(): array {
	return array(
		'/en/fatal-hotel-accidents-negligence-turkiye' => 'Fatal hotel accidents and the assessment of fault (Handa ventilation-shaft case)',
		'/en/avanos-hotel-canopy-collapse-insurer-liability' => 'Avanos hotel canopy collapse and insurer liability',
		'/en/hotel-accident-criminal-liability-turkey' => 'DoubleTree Hilton Istanbul injury case (Court of Cassation)',
		'/irlandali-boksor-davasi-yabanci-tibbi-belgeler-maluliyet' => 'Irish tourist compensation case: proving foreign medical documents and disability',
		'/en/personal-injury-liability-in-turkey' => 'Personal injury liability in Turkey',
		'/en/statute-of-limitations-related-to-personal-injury-cases-in-turkey' => 'Statute of limitations for personal injury in Turkey',
		'/en/building-owner-liability-and-compensation-in-turkey' => 'Building-owner liability and compensation in Turkey',
	);
}

/**
 * In-body inject rules. Paths already containing a compensation-law href are skipped at runtime.
 *
 * @return array<string, array{wrap?:string[],marker:string,html:string}>
 */
function cindemir_pi_article_rules(): array {
	$a = static function ( string $text ): string {
		return '<a class="cindemir-pi-ilink" href="' . cindemir_pi_esc_url( cindemir_pi_hub_url() ) . '">' . $text . '</a>';
	};

	return array(
		'/en/fatal-hotel-accidents-negligence-turkiye' => array(
			'wrap'   => array( 'civil action concerned compensation' ),
			'marker' => 'compensation arising from the same accident',
			'html'   => '<p class="cindemir-pi-ilink">The civil file is a personal-injury claim; the English outline of that frame is the ' . $a( 'compensation-law' ) . ' page.</p>',
		),
		'/en/avanos-hotel-canopy-collapse-insurer-liability' => array(
			'wrap'   => array( 'civil compensation action' ),
			'marker' => 'civil compensation action against the hotel company',
			'html'   => '<p class="cindemir-pi-ilink">Hotel and tourism accidents of this kind sit in the same civil frame as other ' . $a( 'personal-injury and compensation' ) . ' claims.</p>',
		),
		'/en/hotel-accident-criminal-liability-turkey' => array(
			'marker' => 'does not establish criminal liability on the part of Hilton',
			'html'   => '<p class="cindemir-pi-ilink">The civil consequences of a hotel injury, including a claim for ' . $a( 'compensation' ) . ', are a separate inquiry from the criminal file.</p>',
		),
		'/irlandali-boksor-davasi-yabanci-tibbi-belgeler-maluliyet' => array(
			'wrap'   => array( 'tazminat davasında', 'tazminat davas&#305;nda' ),
			'marker' => 'tazminat davas',
			'html'   => '<p class="cindemir-pi-ilink">Bedensel zarara dayanan tazminat taleplerinin İngilizce çerçevesi ' . $a( 'compensation-law' ) . ' sayfasında özetlenmiştir.</p>',
		),
		'/en/personal-injury-liability-in-turkey' => array(
			'wrap'   => array( 'personal injury liability' ),
			'marker' => 'Tort Law Definition of Turkish Obligation Code',
			'html'   => '<p class="cindemir-pi-ilink">The current English landing for this subject is the ' . $a( 'compensation-law' ) . ' page.</p>',
		),
		'/en/statute-of-limitations-related-to-personal-injury-cases-in-turkey' => array(
			'wrap'   => array( 'claims of compensation' ),
			'marker' => 'claims of compensation because of a unlawful act',
			'html'   => '<p class="cindemir-pi-ilink">Limitation is one part of a ' . $a( 'personal-injury compensation' ) . ' claim; the English outline is on the compensation-law page.</p>',
		),
		'/en/building-owner-liability-and-compensation-in-turkey' => array(
			'wrap'   => array( 'pay compensation' ),
			'marker' => 'known as strict liability',
			'html'   => '<p class="cindemir-pi-ilink">Building-owner liability is one head of ' . $a( 'personal-injury and compensation' ) . ' under Turkish law.</p>',
		),
	);
}

function cindemir_pi_esc_url( string $url ): string {
	if ( function_exists( 'esc_url' ) ) {
		return esc_url( $url );
	}
	return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
}

function cindemir_pi_esc( string $text ): string {
	if ( function_exists( 'esc_html' ) ) {
		return esc_html( $text );
	}
	return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
}

function cindemir_pi_request_path(): string {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( $uri, PHP_URL_PATH ) : parse_url( $uri, PHP_URL_PATH );
	if ( ! is_string( $path ) || $path === '' ) {
		return '/';
	}
	return rawurldecode( $path );
}

function cindemir_pi_path_key( string $path ): string {
	$path = rawurldecode( $path );
	if ( $path === '' ) {
		return '/';
	}
	if ( $path !== '/' ) {
		$path = function_exists( 'untrailingslashit' ) ? untrailingslashit( $path ) : rtrim( $path, '/\\' );
	}
	return $path;
}

function cindemir_pi_html_has_hub_href( string $html ): bool {
	return (bool) preg_match( '#href=(["\'])[^"\']*compensation-law/?\1#i', $html );
}

/**
 * Wrap the first $phrase that sits outside an existing <a>.
 */
function cindemir_pi_wrap_outside_anchors( string $html, string $phrase, string $href, int $limit = 1 ): string {
	if ( $phrase === '' || $limit < 1 ) {
		return $html;
	}
	$parts = preg_split( '#(<a\b[^>]*>.*?</a>)#sui', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	$done = 0;
	$open = '<a class="cindemir-pi-ilink" href="' . cindemir_pi_esc_url( $href ) . '">';
	$plen = strlen( $phrase );
	foreach ( $parts as $i => $part ) {
		if ( $done >= $limit ) {
			break;
		}
		if ( $part === '' || preg_match( '#^<a\b#i', $part ) ) {
			continue;
		}
		$pos = stripos( $part, $phrase );
		if ( $pos === false ) {
			continue;
		}
		$matched = substr( $part, $pos, $plen );
		$parts[ $i ] = substr( $part, 0, $pos ) . $open . $matched . '</a>' . substr( $part, $pos + $plen );
		$done++;
	}
	return implode( '', $parts );
}

function cindemir_pi_insert_after_p_containing( string $html, string $marker, string $insert ): string {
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

function cindemir_pi_inject_article( string $html, string $key ): string {
	$rules = cindemir_pi_article_rules();
	if ( ! isset( $rules[ $key ] ) ) {
		return $html;
	}
	if ( cindemir_pi_html_has_hub_href( $html ) ) {
		return $html;
	}

	$rule = $rules[ $key ];
	$hub  = cindemir_pi_hub_url();

	if ( ! empty( $rule['wrap'] ) && is_array( $rule['wrap'] ) ) {
		foreach ( $rule['wrap'] as $phrase ) {
			$wrapped = cindemir_pi_wrap_outside_anchors( $html, (string) $phrase, $hub, 1 );
			if ( $wrapped !== $html && cindemir_pi_html_has_hub_href( $wrapped ) ) {
				return $wrapped;
			}
		}
	}

	return cindemir_pi_insert_after_p_containing( $html, (string) $rule['marker'], (string) $rule['html'] );
}

function cindemir_pi_caselaw_section(): string {
	$html = '<div class="cindemir-svc-related cindemir-pi-caselaw"><h2>Related Case Law and Legal Analysis</h2><ul>';
	foreach ( cindemir_pi_cluster() as $key => $label ) {
		$path = $key . '/';
		$html .= '<li><a href="' . cindemir_pi_esc_url( $path ) . '">' . cindemir_pi_esc( $label ) . '</a></li>';
	}
	$html .= '</ul></div>';
	return $html;
}

function cindemir_pi_inject_hub( string $html ): string {
	if ( str_contains( $html, 'Related Case Law and Legal Analysis' ) ) {
		return $html;
	}
	$section = cindemir_pi_caselaw_section();
	if ( preg_match( '#<div class="cindemir-svc-related">.*?</div>#su', $html, $m ) ) {
		return str_replace( $m[0], $m[0] . $section, $html );
	}
	if ( str_contains( $html, '<div class="cindemir-svc-cta">' ) ) {
		return str_replace( '<div class="cindemir-svc-cta">', $section . '<div class="cindemir-svc-cta">', $html );
	}
	return $html . $section;
}

function cindemir_pi_is_gokhan_person_name( string $name ): bool {
	if ( stripos( $name, 'Hakan' ) !== false ) {
		return false;
	}
	return (bool) preg_match( '/G[oö]khan Cindemir/iu', $name );
}

/**
 * @param mixed $node
 * @return mixed
 */
function cindemir_pi_schema_walk( $node, bool $as_article_author = false ) {
	if ( ! is_array( $node ) ) {
		return $node;
	}
	$is_list = array_is_list( $node );
	if ( $is_list ) {
		foreach ( $node as $i => $child ) {
			$node[ $i ] = cindemir_pi_schema_walk( $child, $as_article_author );
		}
		return $node;
	}

	$type = $node['@type'] ?? '';
	$types = is_array( $type ) ? $type : array( $type );
	$is_article = (bool) array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle' ) );
	$is_person  = in_array( 'Person', $types, true );

	if ( $is_article && isset( $node['author'] ) ) {
		$node['author'] = cindemir_pi_schema_walk( $node['author'], true );
	}

	if ( $is_person ) {
		$name = isset( $node['name'] ) && is_string( $node['name'] ) ? $node['name'] : '';
		$url  = isset( $node['url'] ) && is_string( $node['url'] ) ? $node['url'] : '';
		$gokhan = cindemir_pi_is_gokhan_person_name( $name )
			|| str_contains( $url, '/author/cindemirav' )
			|| str_contains( $url, '/av-dr-gokhan-cindemir' );
		if ( $gokhan && ( $as_article_author || $url !== '' || $name !== '' ) ) {
			$node['name'] = cindemir_pi_author_name();
			$node['url']  = cindemir_pi_bio_url();
		}
	}

	foreach ( $node as $k => $v ) {
		if ( $k === 'author' && $is_article ) {
			continue;
		}
		if ( is_array( $v ) ) {
			$node[ $k ] = cindemir_pi_schema_walk( $v, false );
		}
	}
	return $node;
}

function cindemir_pi_rewrite_jsonld_html( string $html ): string {
	$replaced = preg_replace_callback(
		'#(<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>)(.*?)(</script>)#si',
		static function ( array $m ): string {
			$raw = html_entity_decode( trim( $m[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$data = json_decode( $raw, true );
			if ( ! is_array( $data ) ) {
				return $m[0];
			}
			$walked = cindemir_pi_schema_walk( $data, false );
			$json   = function_exists( 'wp_json_encode' )
				? wp_json_encode( $walked, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
				: json_encode( $walked, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
			if ( ! is_string( $json ) ) {
				return $m[0];
			}
			return $m[1] . $json . $m[3];
		},
		$html
	);
	return is_string( $replaced ) ? $replaced : $html;
}

function cindemir_pi_rewrite_bylines( string $html ): string {
	$bio  = cindemir_pi_esc_url( cindemir_pi_bio_url() );
	$name = cindemir_pi_author_name();

	$html = preg_replace(
		'#(<a\b[^>]*class=["\'][^"\']*author-post-url[^"\']*["\'][^>]*href=["\'])https?://cindemir\.av\.tr(?:/en)?/author/cindemirav/?(["\'][^>]*>)(?:G[oö&](?:ouml;)?khan Cindemir(?:,\s*PhD)?)(</a>)#iu',
		'$1' . $bio . '$2' . $name . '$3',
		$html
	) ?? $html;

	$html = preg_replace(
		'#(<a\b[^>]*class=["\'][^"\']*author-post-url[^"\']*["\'][^>]*href=["\'])https?://cindemir\.av\.tr/av-dr-gokhan-cindemir/?(["\'][^>]*>)(?:Av\.?\s*Dr\.?\s*)?(?:G[oö&](?:ouml;)?khan Cindemir(?:,\s*PhD)?)(</a>)#iu',
		'$1' . $bio . '$2' . $name . '$3',
		$html
	) ?? $html;

	$html = preg_replace(
		'#(<a\b[^>]*rel=["\']author["\'][^>]*href=["\'])https?://cindemir\.av\.tr/av-dr-gokhan-cindemir/?(["\'][^>]*>)(?:Av\.?\s*Dr\.?\s*)?(?:G[oö&](?:ouml;)?khan Cindemir(?:,\s*PhD)?)(</a>)#iu',
		'$1' . $bio . '$2' . $name . '$3',
		$html
	) ?? $html;

	$html = preg_replace(
		'#(<a\b[^>]*class=["\'][^"\']*cdm-author-bio__name[^"\']*["\'][^>]*href=["\'])https?://cindemir\.av\.tr/av-dr-gokhan-cindemir/?(["\'][^>]*>)(?:<strong>)?(?:Av\.?\s*Dr\.?\s*)?(?:G[oö&](?:ouml;)?khan Cindemir(?:,\s*PhD)?)(</strong>)?(</a>)#iu',
		'$1' . $bio . '$2<strong>' . $name . '</strong>$4',
		$html
	) ?? $html;

	$html = preg_replace(
		'#(<meta\b[^>]*name=["\']author["\'][^>]*content=["\'])(?:Av\.?\s*Dr\.?\s*)?Gökhan Cindemir(?:,\s*PhD)?(["\'])#u',
		'$1' . $name . '$2',
		$html
	) ?? $html;

	return $html;
}

function cindemir_pi_transform( string $html, string $path ): string {
	if ( $html === '' ) {
		return $html;
	}
	$key = cindemir_pi_path_key( $path );
	if ( $key === '/en/compensation-law' ) {
		return cindemir_pi_inject_hub( $html );
	}
	if ( isset( cindemir_pi_cluster()[ $key ] ) ) {
		$html = cindemir_pi_inject_article( $html, $key );
		$html = cindemir_pi_rewrite_bylines( $html );
		$html = cindemir_pi_rewrite_jsonld_html( $html );
	}
	return $html;
}

add_filter( 'the_content', 'cindemir_pi_filter_content', 10000 );
function cindemir_pi_filter_content( $content ) {
	if ( ! is_string( $content ) || $content === '' ) {
		return $content;
	}
	if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return $content;
	}
	if ( ! is_singular() ) {
		return $content;
	}
	return cindemir_pi_transform( $content, cindemir_pi_request_path() );
}

add_filter( 'the_author', 'cindemir_pi_filter_the_author', 20 );
function cindemir_pi_filter_the_author( $name ) {
	if ( ! is_string( $name ) || $name === '' ) {
		return $name;
	}
	if ( ! function_exists( 'is_singular' ) || ! is_singular() ) {
		return $name;
	}
	$key = cindemir_pi_path_key( cindemir_pi_request_path() );
	if ( ! isset( cindemir_pi_cluster()[ $key ] ) ) {
		return $name;
	}
	if ( cindemir_pi_is_gokhan_person_name( $name ) ) {
		return cindemir_pi_author_name();
	}
	return $name;
}

add_filter( 'author_link', 'cindemir_pi_filter_author_link', 20, 3 );
function cindemir_pi_filter_author_link( $link, $author_id = 0, $author_nicename = '' ) {
	$key = cindemir_pi_path_key( cindemir_pi_request_path() );
	if ( ! isset( cindemir_pi_cluster()[ $key ] ) ) {
		return $link;
	}
	$nice = is_string( $author_nicename ) ? strtolower( $author_nicename ) : '';
	$href = is_string( $link ) ? $link : '';
	if ( $nice === 'cindemirav' || str_contains( $href, '/author/cindemirav' ) || str_contains( $href, '/av-dr-gokhan-cindemir' ) ) {
		return cindemir_pi_bio_url();
	}
	return $link;
}

add_filter( 'wpseo_schema_graph', 'cindemir_pi_filter_wpseo_graph', 20 );
function cindemir_pi_filter_wpseo_graph( $graph ) {
	$key = cindemir_pi_path_key( cindemir_pi_request_path() );
	if ( ! isset( cindemir_pi_cluster()[ $key ] ) || ! is_array( $graph ) ) {
		return $graph;
	}
	return cindemir_pi_schema_walk( $graph, false );
}

add_action( 'template_redirect', 'cindemir_pi_buffer_start', 4 );
function cindemir_pi_buffer_start(): void {
	if ( is_admin() || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ) {
		return;
	}
	if ( function_exists( 'is_feed' ) && is_feed() ) {
		return;
	}
	if ( function_exists( 'is_robots' ) && is_robots() ) {
		return;
	}
	$key  = cindemir_pi_path_key( cindemir_pi_request_path() );
	$want = $key === '/en/compensation-law' || isset( cindemir_pi_cluster()[ $key ] );
	if ( ! $want ) {
		return;
	}
	ob_start( 'cindemir_pi_buffer_html' );
}

function cindemir_pi_buffer_html( string $html ): string {
	if ( $html === '' || ! str_contains( $html, '<html' ) ) {
		return $html;
	}
	return cindemir_pi_transform( $html, cindemir_pi_request_path() );
}
