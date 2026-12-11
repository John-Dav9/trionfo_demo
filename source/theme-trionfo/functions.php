<?php
/**
 * Thème Trionfo — fonctions.
 */
defined( 'ABSPATH' ) || exit;

define( 'TRIONFO_VERSION', '1.0.0' );

require get_template_directory() . '/inc/i18n.php';
require get_template_directory() . '/inc/data.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/security.php';
require get_template_directory() . '/inc/reviews.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
} );

/** Styles et scripts : polices auto-hébergées (aucun appel à Google avant consentement). */
add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'trionfo-fonts', $uri . '/assets/css/fonts.css', array(), TRIONFO_VERSION );
	wp_enqueue_style( 'trionfo', get_stylesheet_uri(), array( 'trionfo-fonts' ), TRIONFO_VERSION );
	wp_enqueue_script( 'trionfo', $uri . '/assets/js/main.js', array(), TRIONFO_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	// Configuration passée au script en JSON non exécutable (compatible avec une CSP sans script en ligne).
	// analyticsSrc : URL du script de mesure (ex. Matomo / Plausible) à renseigner à la mise en ligne, chargé seulement après consentement.
} );
add_action( 'wp_footer', function () {
	$cfg = array(
		'analyticsSrc' => apply_filters( 'trionfo_analytics_src', '' ),
		'privacyUrl'   => trionfo_page_url( 'confidentialite' ),
		'mapTitle'     => trionfo_t( 'Plan d’accès à Trionfo sur Google Maps', 'Map to Trionfo on Google Maps' ),
	);
	echo '<script type="application/json" id="trionfo-config">' . wp_json_encode( $cfg, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );

/** Précharge les polices du titre et l'image principale (LCP). */
add_action( 'wp_head', function () {
	$uri = get_template_directory_uri();
	echo '<link rel="preload" href="' . esc_url( $uri . '/assets/fonts/CormorantGaramond-500.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	if ( trionfo_is_home() ) {
		// Fond du hero (façade), image LCP.
		echo '<link rel="preload" as="image" href="' . esc_url( $uri . '/assets/img/facade-1440.webp' ) . '" media="(min-width: 861px)">' . "\n";
		echo '<link rel="preload" as="image" href="' . esc_url( $uri . '/assets/img/facade-m-600.webp' ) . '" media="(max-width: 860px)">' . "\n";
	}
	// Favicon (toutes tailles).
	echo '<link rel="icon" href="' . esc_url( $uri . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $uri . '/assets/img/favicon-32.png' ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $uri . '/assets/img/favicon-192.png' ) . '" sizes="192x192">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $uri . '/assets/img/favicon-180.png' ) . '">' . "\n";
	echo '<meta name="theme-color" content="#5B1A25">' . "\n";
}, 1 );

/** Classe « is-home » sur les deux accueils (FR et EN) pour le fond façade. */
add_filter( 'body_class', function ( $classes ) {
	if ( trionfo_is_home() ) {
		$classes[] = 'is-home';
	}
	return $classes;
} );

/** Allège le <head> : emojis, oEmbed, RSD, générateur. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/** Pas de styles de blocs inutiles sur ce thème classique. */
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'global-styles' );
}, 100 );

/** URL d'une page par son slug, dans la langue courante si elle est traduite (repli sur l'accueil). */
function trionfo_page_url( $slug, $lang = null ) {
	$lang = $lang ? $lang : trionfo_lang();
	if ( 'en' === $lang && in_array( $slug, array( 'menu' ), true ) ) {
		$p = get_page_by_path( 'en/' . $slug );
		if ( $p ) {
			return get_permalink( $p );
		}
	}
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : trionfo_home_url( $lang );
}

function trionfo_img( $name, $widths, $sizes, $alt, $attrs = array() ) {
	$uri    = get_template_directory_uri() . '/assets/img/';
	$srcset = array();
	foreach ( $widths as $w ) {
		$srcset[] = $uri . $name . '-' . $w . '.webp ' . $w . 'w';
	}
	$largest = $uri . $name . '-' . max( $widths ) . '.webp';
	$extra   = '';
	foreach ( $attrs as $k => $v ) {
		$extra .= ' ' . $k . '="' . esc_attr( $v ) . '"';
	}
	return '<img src="' . esc_url( $largest ) . '" srcset="' . esc_attr( implode( ', ', $srcset ) ) . '" sizes="' . esc_attr( $sizes ) . '" alt="' . esc_attr( $alt ) . '"' . $extra . '>';
}

function trionfo_phone_icon() {
	return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>';
}

