<?php
/**
 * Plugin Name: Cindemir Contact CTAs
 * Description: Always-visible Call / WhatsApp / Contact actions on every language and viewport.
 * Version: 1.0.0
 * Author: Cindemir Hukuk Bürosu
 */

defined( 'ABSPATH' ) || exit;

const CINDEMIR_CTA_PHONE_E164 = '+902165506775';
const CINDEMIR_CTA_PHONE_WA   = '902165506775';

/**
 * @return 'tr'|'en'|'ru'|'zh'
 */
function cindemir_cta_lang(): string {
	if ( defined( 'ICL_LANGUAGE_CODE' ) && is_string( ICL_LANGUAGE_CODE ) && ICL_LANGUAGE_CODE !== '' ) {
		$code = strtolower( substr( ICL_LANGUAGE_CODE, 0, 2 ) );
		if ( in_array( $code, array( 'tr', 'en', 'ru', 'zh' ), true ) ) {
			return $code;
		}
	}
	if ( function_exists( 'pll_current_language' ) ) {
		$pll = pll_current_language();
		if ( is_string( $pll ) && $pll !== '' ) {
			$code = strtolower( substr( $pll, 0, 2 ) );
			if ( in_array( $code, array( 'tr', 'en', 'ru', 'zh' ), true ) ) {
				return $code;
			}
		}
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) : '';
	if ( is_string( $path ) && preg_match( '#^/(en|ru|zh)(/|$)#', $path, $m ) ) {
		return $m[1];
	}
	$html_lang = function_exists( 'get_bloginfo' ) ? strtolower( substr( (string) get_bloginfo( 'language' ), 0, 2 ) ) : 'tr';
	return in_array( $html_lang, array( 'en', 'ru', 'zh' ), true ) ? $html_lang : 'tr';
}

function cindemir_cta_copy(): array {
	switch ( cindemir_cta_lang() ) {
		case 'en':
			return array(
				'bar'     => 'Contact Cindemir Law Office',
				'call'    => 'Call',
				'wa'      => 'WhatsApp',
				'contact' => 'Contact',
				'prefill' => 'Hello, I am writing from your website.',
				'band'    => 'Need legal help in Türkiye?',
				'band_p'  => 'Call, message on WhatsApp, or open the contact page.',
			);
		case 'ru':
			return array(
				'bar'     => 'Связаться с Cindemir Hukuk Bürosu',
				'call'    => 'Звонок',
				'wa'      => 'WhatsApp',
				'contact' => 'Контакты',
				'prefill' => 'Здравствуйте, пишу с вашего сайта.',
				'band'    => 'Нужна юридическая помощь в Турции?',
				'band_p'  => 'Позвоните, напишите в WhatsApp или откройте страницу контактов.',
			);
		case 'zh':
			return array(
				'bar'     => '联系 Cindemir 律师事务所',
				'call'    => '电话',
				'wa'      => 'WhatsApp',
				'contact' => '联系我们',
				'prefill' => '您好，我通过贵所网站联系您。',
				'band'    => '需要在土耳其的法律协助？',
				'band_p'  => '可电话、WhatsApp 或打开联系页面。',
			);
		default:
			return array(
				'bar'     => 'Cindemir Hukuk Bürosu ile iletişim',
				'call'    => 'Ara',
				'wa'      => 'WhatsApp',
				'contact' => 'İletişim',
				'prefill' => 'Merhaba, web siteniz üzerinden yazıyorum.',
				'band'    => 'Türkiye’de hukuki destek mi arıyorsunuz?',
				'band_p'  => 'Arayın, WhatsApp’tan yazın veya iletişim sayfasını açın.',
			);
	}
}

function cindemir_cta_contact_url(): string {
	switch ( cindemir_cta_lang() ) {
		case 'en':
			return home_url( '/en/cindemir-law-office-contact/' );
		case 'ru':
			return home_url( '/ru/contact-ru/' );
		case 'zh':
			return home_url( '/zh/contact-zn/' );
		default:
			return home_url( '/iletisim/' );
	}
}

function cindemir_cta_wa_url( string $text ): string {
	return 'https://wa.me/' . CINDEMIR_CTA_PHONE_WA . '?text=' . rawurlencode( $text );
}

function cindemir_cta_is_contact_page(): bool {
	if ( ! is_singular() ) {
		return false;
	}
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	return in_array(
		$slug,
		array( 'iletisim', 'cindemir-law-office-contact', 'contact-ru', 'contact-zn' ),
		true
	);
}

function cindemir_cta_icon( string $name ): string {
	if ( 'phone' === $name ) {
		return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24 11.36 11.36 0 0 0 3.58.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.36 11.36 0 0 0 .57 3.58 1 1 0 0 1-.25 1.01z"/></svg>';
	}
	if ( 'wa' === $name ) {
		return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12.04 2C6.58 2 2.15 6.4 2.15 11.84c0 1.77.46 3.45 1.28 4.92L2 22l5.4-1.4a10 10 0 0 0 4.64 1.18h.01c5.46 0 9.89-4.4 9.89-9.84C21.94 6.4 17.5 2 12.04 2m5.76 14.16c-.24.68-1.4 1.26-1.94 1.34-.5.08-1.12.11-1.81-.11-.42-.13-.95-.31-1.64-.61-2.89-1.25-4.77-4.16-4.92-4.35-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.26-.29.57-.36.76-.36h.55c.17 0 .41-.07.64.49.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.32-.3.49-.14.17-.3.38-.43.51-.14.13-.29.28-.12.54.16.26.73 1.2 1.57 1.95 1.08.96 1.99 1.26 2.27 1.4.28.14.44.12.6-.07.16-.2.7-.81.88-1.09.19-.27.37-.23.62-.14.26.1 1.64.77 1.92.91.28.14.46.21.53.32.07.12.07.68-.17 1.36"/></svg>';
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2m0 4-8 5L4 8V6l8 5 8-5z"/></svg>';
}

function cindemir_cta_css(): string {
	return <<<'CSS'
.cdm-cta-bar{display:none}
.cindemir-contact-hero h2,.cindemir-contact-hero h2.elementor-heading-title{color:#fff!important}
.cindemir-contact-hero p{color:#fff!important}
.cindemir-contact-item a[href^="tel"]{display:inline-flex;align-items:center;gap:6px;background:#2e5f5f;color:#fff!important;padding:8px 14px;border-radius:8px;font-weight:600;text-decoration:none!important}
.cindemir-contact-wa a{display:inline-flex!important;align-items:center;gap:6px;background:#25d366!important;color:#fff!important;padding:10px 16px;border-radius:8px;font-weight:600;text-decoration:none!important}
.cindemir-contact-item a[href^="mailto"]{color:#2e5f5f!important;font-weight:600;text-decoration:underline}
.cdm-cta-band{margin:28px 0 12px;padding:20px 18px;border:1px solid #d9e6e6;border-radius:14px;background:#f7fbfb;text-align:center}
.cdm-cta-band p{margin:0 0 8px;color:#2e5f5f}
.cdm-cta-band__lead{font-size:1.05rem;font-weight:700}
.cdm-cta-band__actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:12px}
.cdm-cta-band__actions a{display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:8px;font-weight:600;text-decoration:none!important;line-height:1.2}
.cdm-cta-band__call{background:#2e5f5f;color:#fff!important}
.cdm-cta-band__wa{background:#25d366;color:#fff!important}
.cdm-cta-band__contact{background:#fff;color:#2e5f5f!important;border:1px solid #2e5f5f}
@media(min-width:768px){
	header.menu-wrapper .main-menu .nav>li>a[href*="/iletisim/"],
	header.menu-wrapper .main-menu .nav>li>a[href*="cindemir-law-office-contact"],
	header.menu-wrapper .main-menu .nav>li>a[href*="/contact-ru/"],
	header.menu-wrapper .main-menu .nav>li>a[href*="/contact-zn/"]{
		background:#fff!important;color:#2e5f5f!important;border-radius:999px;padding:8px 14px!important;font-weight:700!important;margin-left:4px
	}
	header.menu-wrapper.fixed .main-menu .nav>li>a[href*="/iletisim/"],
	header.menu-wrapper.fixed .main-menu .nav>li>a[href*="cindemir-law-office-contact"],
	header.menu-wrapper.fixed .main-menu .nav>li>a[href*="/contact-ru/"],
	header.menu-wrapper.fixed .main-menu .nav>li>a[href*="/contact-zn/"]{
		background:#2e5f5f!important;color:#fff!important
	}
	html body .joinchat,html body .joinchat .joinchat__button{visibility:visible!important;opacity:1!important;pointer-events:auto!important}
}
@media(max-width:767px){
	html body{padding-bottom:calc(62px + env(safe-area-inset-bottom,0px))!important}
	.cdm-cta-bar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:1000000;background:#163838;padding:8px 8px calc(8px + env(safe-area-inset-bottom,0px));gap:6px;box-shadow:0 -6px 20px rgba(0,0,0,.18)}
	.cdm-cta-bar a{flex:1 1 0;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;min-height:46px;border-radius:10px;color:#fff!important;text-decoration:none!important;font-size:12px;font-weight:700;line-height:1.15;padding:6px 4px}
	.cdm-cta-bar a span{max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
	html body #cindemir-tg-button,html body a#cindemir-tg-button{bottom:calc(72px + env(safe-area-inset-bottom,0px))!important;left:10px!important;z-index:999990!important}
	.cdm-cta-bar__call{background:#2e5f5f}
	.cdm-cta-bar__wa{background:#1dae57}
	.cdm-cta-bar__contact{background:#0f2d2d}
	html body div.joinchat,html body div.joinchat.joinchat--right,html body .joinchat .joinchat__button{display:none!important;visibility:hidden!important;opacity:0!important;pointer-events:none!important}
	header.menu-wrapper .res-menu .nav>li>a[href*="/iletisim/"],
	header.menu-wrapper .res-menu .nav>li>a[href*="cindemir-law-office-contact"],
	header.menu-wrapper .res-menu .nav>li>a[href*="/contact-ru/"],
	header.menu-wrapper .res-menu .nav>li>a[href*="/contact-zn/"]{font-weight:700!important}
}
@media print{
	.cdm-cta-bar,.cdm-cta-band,html body .joinchat{display:none!important}
}
CSS;
}

function cindemir_cta_print_css(): void {
	if ( is_admin() ) {
		return;
	}
	echo '<style id="cindemir-contact-cta-css">' . cindemir_cta_css() . '</style>' . "\n";
}
add_action( 'wp_head', 'cindemir_cta_print_css', 99 );
add_action( 'wp_footer', 'cindemir_cta_print_css', 99 );

function cindemir_cta_bar(): void {
	if ( is_admin() ) {
		return;
	}
	$copy    = cindemir_cta_copy();
	$wa      = cindemir_cta_wa_url( $copy['prefill'] );
	$contact = cindemir_cta_contact_url();
	$tel     = 'tel:' . CINDEMIR_CTA_PHONE_E164;
	echo '<nav class="cdm-cta-bar" aria-label="' . esc_attr( $copy['bar'] ) . '">';
	echo '<a class="cdm-cta-bar__call" href="' . esc_url( $tel ) . '">' . cindemir_cta_icon( 'phone' ) . '<span>' . esc_html( $copy['call'] ) . '</span></a>';
	echo '<a class="cdm-cta-bar__wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener noreferrer">' . cindemir_cta_icon( 'wa' ) . '<span>' . esc_html( $copy['wa'] ) . '</span></a>';
	echo '<a class="cdm-cta-bar__contact" href="' . esc_url( $contact ) . '">' . cindemir_cta_icon( 'mail' ) . '<span>' . esc_html( $copy['contact'] ) . '</span></a>';
	echo '</nav>' . "\n";
}
add_action( 'wp_footer', 'cindemir_cta_bar', 5 );

function cindemir_cta_band_html(): string {
	$copy    = cindemir_cta_copy();
	$wa      = cindemir_cta_wa_url( $copy['prefill'] );
	$contact = cindemir_cta_contact_url();
	$tel     = 'tel:' . CINDEMIR_CTA_PHONE_E164;
	$html    = '<aside class="cdm-cta-band" aria-label="' . esc_attr( $copy['bar'] ) . '">';
	$html   .= '<p class="cdm-cta-band__lead">' . esc_html( $copy['band'] ) . '</p>';
	$html   .= '<p>' . esc_html( $copy['band_p'] ) . '</p>';
	$html   .= '<div class="cdm-cta-band__actions">';
	$html   .= '<a class="cdm-cta-band__call" href="' . esc_url( $tel ) . '">' . cindemir_cta_icon( 'phone' ) . '<span>' . esc_html( $copy['call'] ) . '</span></a>';
	$html   .= '<a class="cdm-cta-band__wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener noreferrer">' . cindemir_cta_icon( 'wa' ) . '<span>' . esc_html( $copy['wa'] ) . '</span></a>';
	$html   .= '<a class="cdm-cta-band__contact" href="' . esc_url( $contact ) . '">' . cindemir_cta_icon( 'mail' ) . '<span>' . esc_html( $copy['contact'] ) . '</span></a>';
	$html   .= '</div></aside>';
	return $html;
}

function cindemir_cta_append_band( string $content ): string {
	static $done = false;
	if ( $done || is_admin() || is_feed() || is_preview() || ! is_singular() ) {
		return $content;
	}
	if ( ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( cindemir_cta_is_contact_page() ) {
		return $content;
	}
	$done = true;
	return $content . cindemir_cta_band_html();
}
add_filter( 'the_content', 'cindemir_cta_append_band', 30 );

function cindemir_cta_js(): void {
	if ( is_admin() ) {
		return;
	}
	$copy = cindemir_cta_copy();
	$wa   = cindemir_cta_wa_url( $copy['prefill'] );
	$css  = cindemir_cta_css();
	$payload = wp_json_encode(
		array(
			'wa'  => $wa,
			'css' => $css,
		)
	);
	echo '<script id="cindemir-contact-cta-js" data-no-optimize="1">(function(){';
	echo 'var cfg=' . $payload . ';';
	echo <<<'JS'
function paint(){var s=document.getElementById("cindemir-contact-cta-late");if(!s){s=document.createElement("style");s.id="cindemir-contact-cta-late";(document.body||document.documentElement).appendChild(s)}s.textContent=cfg.css}
paint();if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",paint);window.addEventListener("load",paint);setTimeout(paint,0);setTimeout(paint,700);
function waHref(){var j=document.querySelector(".joinchat");var tel="";var msg="";if(j){try{var st=JSON.parse(j.getAttribute("data-settings")||"{}");tel=String(st.telephone||"").replace(/\D/g,"");msg=st.message_send||""}catch(e){}}if(!tel)return cfg.wa;var u="https://wa.me/"+tel;if(msg)u+="?text="+encodeURIComponent(msg);return u}
function go(e){var t=e.target&&e.target.closest?e.target.closest(".joinchat__button,.joinchat__open"):null;if(!t)return;if(window.matchMedia("(max-width:767px)").matches)return;e.preventDefault();e.stopPropagation();if(e.stopImmediatePropagation)e.stopImmediatePropagation();window.open(waHref(),"_blank","noopener");}
document.addEventListener("click",go,true);
JS;
	echo '})();</script>' . "\n";
}
add_action( 'wp_footer', 'cindemir_cta_js', 20 );
