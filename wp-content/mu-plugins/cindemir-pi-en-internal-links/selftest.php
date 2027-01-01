<?php
/**
 * CLI: php wp-content/mu-plugins/cindemir-pi-en-internal-links/selftest.php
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
function wp_json_encode( $data, $flags = 0 ) {
	return json_encode( $data, $flags );
}

require dirname( __DIR__ ) . '/cindemir-pi-en-internal-links.php';

$fail = 0;
function pi_ok( string $label, bool $cond ): void {
	global $fail;
	echo ( $cond ? 'ok  ' : 'FAIL' ) . " $label\n";
	if ( ! $cond ) {
		$fail++;
	}
}

$cluster = cindemir_pi_cluster();
pi_ok( 'seven cluster posts', count( $cluster ) === 7 );
pi_ok( 'named Handa path', isset( $cluster['/en/fatal-hotel-accidents-negligence-turkiye'] ) );
pi_ok( 'named Avanos path', isset( $cluster['/en/avanos-hotel-canopy-collapse-insurer-liability'] ) );
pi_ok( 'named Hilton path', isset( $cluster['/en/hotel-accident-criminal-liability-turkey'] ) );
pi_ok( 'named Irish path', isset( $cluster['/irlandali-boksor-davasi-yabanci-tibbi-belgeler-maluliyet'] ) );
pi_ok( 'hub URL has no utm', ! str_contains( cindemir_pi_hub_url(), 'utm' ) );
pi_ok( 'hub URL is av.tr EN', cindemir_pi_hub_url() === 'https://cindemir.av.tr/en/compensation-law/' );
pi_ok( 'bio is EN our-team not author archive', cindemir_pi_bio_url() === 'https://cindemir.av.tr/en/our-team/' );
pi_ok( 'author display PhD', cindemir_pi_author_name() === 'Gökhan Cindemir, PhD' );

$fatal = '<p class="wp-block-paragraph is-justified">A separate civil action concerned compensation arising from the same accident. DHA report.</p>';
$fatal_out = cindemir_pi_transform( $fatal, '/en/fatal-hotel-accidents-negligence-turkiye/' );
pi_ok( 'Handa wraps civil compensation', str_contains( $fatal_out, 'href="https://cindemir.av.tr/en/compensation-law/">civil action concerned compensation</a>' ) );
pi_ok( 'Handa one hub href', substr_count( $fatal_out, 'compensation-law' ) === 1 );
$fatal_again = cindemir_pi_transform( $fatal_out, '/en/fatal-hotel-accidents-negligence-turkiye/' );
pi_ok( 'Handa idempotent', $fatal_again === $fatal_out );

$avanos = '<p class="is-justified">The family brought a civil compensation action against the hotel company and its liability insurer.</p>';
$avanos_out = cindemir_pi_transform( $avanos, '/en/avanos-hotel-canopy-collapse-insurer-liability/' );
pi_ok( 'Avanos wraps civil compensation action', str_contains( $avanos_out, 'href="https://cindemir.av.tr/en/compensation-law/">civil compensation action</a>' ) );

$hilton = '<p>The decision does not establish criminal liability on the part of Hilton as a corporate entity.</p>';
$hilton_out = cindemir_pi_transform( $hilton, '/en/hotel-accident-criminal-liability-turkey/' );
pi_ok( 'Hilton inserts hub paragraph', str_contains( $hilton_out, 'href="https://cindemir.av.tr/en/compensation-law/"' ) && str_contains( $hilton_out, 'cindemir-pi-ilink' ) );
pi_ok( 'Hilton insert not solicitation', ! str_contains( strtolower( $hilton_out ), 'do you need a lawyer' ) && ! str_contains( $hilton_out, 'success' ) );

$irish = '<p>2017 yılında açılan tazminat davasında Cindemir Hukuk Bürosu avukatlarından Av. Dr. Gökhan Cindemir davanın vekilliğini üstlenmiştir.</p>';
$irish_out = cindemir_pi_transform( $irish, '/irlandali-boksor-davasi-yabanci-tibbi-belgeler-maluliyet/' );
pi_ok( 'Irish wraps tazminat davasında', str_contains( $irish_out, 'href="https://cindemir.av.tr/en/compensation-law/">tazminat davasında</a>' ) );

$irish_ent = '<p>2017 y&#305;l&#305;nda a&ccedil;&#305;lan tazminat davas&#305;nda Cindemir Hukuk B&uuml;rosu.</p>';
$irish_ent_out = cindemir_pi_transform( $irish_ent, '/irlandali-boksor-davasi-yabanci-tibbi-belgeler-maluliyet/' );
pi_ok( 'Irish entity HTML still gets hub href', str_contains( $irish_ent_out, 'compensation-law' ) );

$pi = '<p>Personal injury liability is well described under Tort Law Definition of Turkish Obligation Code.</p>';
$pi_out = cindemir_pi_transform( $pi, '/en/personal-injury-liability-in-turkey/' );
pi_ok( 'PI liability wraps phrase', str_contains( $pi_out, 'href="https://cindemir.av.tr/en/compensation-law/">Personal injury liability</a>' ) );

$sol = '<p>The claims of compensation because of a unlawful act cease after a certain period of time.</p>';
$sol_out = cindemir_pi_transform( $sol, '/en/statute-of-limitations-related-to-personal-injury-cases-in-turkey/' );
pi_ok( 'Limitations wraps claims of compensation', str_contains( $sol_out, 'href="https://cindemir.av.tr/en/compensation-law/">claims of compensation</a>' ) );

$bina = '<p>If someone is injured, the building owner may be required to pay compensation, including in cases involving tourists.</p>';
$bina_out = cindemir_pi_transform( $bina, '/en/building-owner-liability-and-compensation-in-turkey/' );
pi_ok( 'Building-owner wraps pay compensation', str_contains( $bina_out, 'href="https://cindemir.av.tr/en/compensation-law/">pay compensation</a>' ) );

$landing = <<<'HTML'
<article class="cindemir-svc" lang="en">
<div class="cindemir-svc-related"><h2>Related articles</h2><ul><li><a href="/en/hotel-accident-claims-in-turkey/">Hotel accident claims</a></li></ul></div>
<div class="cindemir-svc-faq"><h2>Common questions</h2><h3>Can a tourist sue after a hotel accident in Antalya or Istanbul?</h3><p>Yes.</p></div>
<div class="cindemir-svc-cta"><p>Send the papers for the matter via the <a href="/en/cindemir-law-office-contact/">contact</a> page.</p></div>
</article>
HTML;
$landing_out = cindemir_pi_transform( $landing, '/en/compensation-law/' );
pi_ok( 'hub section title exact', str_contains( $landing_out, '<h2>Related Case Law and Legal Analysis</h2>' ) );
foreach ( array_keys( $cluster ) as $key ) {
	pi_ok( "hub lists $key", str_contains( $landing_out, $key . '/' ) );
}
pi_ok( 'hub keeps Related articles', str_contains( $landing_out, '<h2>Related articles</h2>' ) );
pi_ok( 'hub CTA still contact', str_contains( $landing_out, '>contact</a>' ) && ! str_contains( $landing_out, 'hukuki destek' ) );
pi_ok( 'hub no fees', ! str_contains( $landing_out, '$150' ) && ! str_contains( $landing_out, 'fee' ) );
$landing_again = cindemir_pi_transform( $landing_out, '/en/compensation-law/' );
pi_ok( 'hub section once', substr_count( $landing_again, 'Related Case Law and Legal Analysis' ) === 1 );

$byline = '<span class="meta-item"><a class="author-post-url" href="https://cindemir.av.tr/en/author/cindemirav/">Gökhan Cindemir</a></span>';
$byline_out = cindemir_pi_transform( $byline, '/en/fatal-hotel-accidents-negligence-turkiye/' );
pi_ok( 'byline name PhD', str_contains( $byline_out, '>Gökhan Cindemir, PhD</a>' ) );
pi_ok( 'byline links EN bio', str_contains( $byline_out, 'href="https://cindemir.av.tr/en/our-team/"' ) );
pi_ok( 'byline not author archive', ! str_contains( $byline_out, '/author/cindemirav' ) );
pi_ok( 'byline not wp-admin users', ! str_contains( $byline_out, 'wp-admin' ) && ! str_contains( $byline_out, '/users/' ) );

$tr_byline = '<a class="author-post-url" href="https://cindemir.av.tr/av-dr-gokhan-cindemir/">Gökhan Cindemir</a>';
$tr_byline_out = cindemir_pi_transform( $tr_byline, '/irlandali-boksor-davasi-yabanci-tibbi-belgeler-maluliyet/' );
pi_ok( 'TR byline retargeted to EN bio', str_contains( $tr_byline_out, 'href="https://cindemir.av.tr/en/our-team/"' ) && str_contains( $tr_byline_out, 'Gökhan Cindemir, PhD' ) );

$inbody_author = 'By <a rel="author" href="https://cindemir.av.tr/av-dr-gokhan-cindemir/">G&ouml;khan Cindemir, PhD</a>';
$inbody_author_out = cindemir_pi_transform( $inbody_author, '/en/hotel-accident-criminal-liability-turkey/' );
pi_ok( 'in-body rel=author to EN bio', str_contains( $inbody_author_out, 'href="https://cindemir.av.tr/en/our-team/"' ) );

$hakan = '<a class="author-post-url" href="https://cindemir.av.tr/en/author/hakan/">Hakan Cindemir, PhD</a>';
$hakan_out = cindemir_pi_transform( $hakan, '/en/fatal-hotel-accidents-negligence-turkiye/' );
pi_ok( 'other lawyer byline unchanged', $hakan_out === $hakan );

$schema = '<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"Article","author":{"@type":"Person","name":"Gökhan Cindemir","url":"https://cindemir.av.tr/en/author/cindemirav/"}},{"@type":"Person","name":"Hakan Cindemir"}]}</script>';
$schema_out = cindemir_pi_transform( $schema, '/en/fatal-hotel-accidents-negligence-turkiye/' );
$data = json_decode( preg_replace( '#^.*?<script[^>]*>|</script>.*$#s', '', $schema_out ), true );
$author = $data['@graph'][0]['author'] ?? array();
pi_ok( 'Article author name PhD', ( $author['name'] ?? '' ) === 'Gökhan Cindemir, PhD' );
pi_ok( 'Article author url EN bio', ( $author['url'] ?? '' ) === 'https://cindemir.av.tr/en/our-team/' );
pi_ok( 'Hakan Person untouched', ( $data['@graph'][1]['name'] ?? '' ) === 'Hakan Cindemir' );

$other = '<p>civil action concerned compensation</p>';
$other_out = cindemir_pi_transform( $other, '/en/crypto-assets/' );
pi_ok( 'unrelated slug unchanged', $other_out === $other );

pi_ok( 'no Telegram in plugin copy', ! str_contains( file_get_contents( dirname( __DIR__ ) . '/cindemir-pi-en-internal-links.php' ), 't.me' ) );
pi_ok( 'no $150', ! str_contains( file_get_contents( dirname( __DIR__ ) . '/cindemir-pi-en-internal-links.php' ), '$150' ) );

echo $fail === 0 ? "PASS\n" : "FAIL $fail\n";
exit( $fail === 0 ? 0 : 1 );
