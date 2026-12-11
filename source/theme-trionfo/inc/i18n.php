<?php
/**
 * Bilingue FR / EN sans extension : les pages anglaises vivent sous /en/.
 * Mentions légales, confidentialité et cookies restent en français (droit français).
 */
defined( 'ABSPATH' ) || exit;

function trionfo_lang() {
	static $lang = null;
	if ( null === $lang ) {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) : '/';
		$base = (string) parse_url( home_url( '/' ), PHP_URL_PATH );
		$rel  = '/' . ltrim( substr( $path, strlen( rtrim( $base, '/' ) ) ), '/' );
		$lang = preg_match( '#^/en(/|$)#', $rel ) ? 'en' : 'fr';
	}
	return $lang;
}

function trionfo_is_en() {
	return 'en' === trionfo_lang();
}

/** Texte bilingue : trionfo_t( 'français', 'English' ). */
function trionfo_t( $fr, $en ) {
	return trionfo_is_en() ? $en : $fr;
}

/** Accueil de la langue courante (ou de la langue demandée). */
function trionfo_home_url( $lang = null ) {
	$lang = $lang ? $lang : trionfo_lang();
	return 'en' === $lang ? home_url( '/en/' ) : home_url( '/' );
}

function trionfo_is_home() {
	return is_front_page() || is_page( 'en' );
}

/** Équivalent de la page courante dans l'autre langue. */
function trionfo_alt_url() {
	$other = trionfo_is_en() ? 'fr' : 'en';
	if ( is_page( 'menu' ) ) {
		return trionfo_page_url( 'menu', $other );
	}
	return trionfo_home_url( $other );
}

/** Pages traduites (hreflang). */
function trionfo_has_translation() {
	return trionfo_is_home() || is_page( 'menu' );
}

add_filter( 'locale', function ( $locale ) {
	if ( is_admin() ) {
		return 'fr_FR';
	}
	return trionfo_is_en() ? 'en_GB' : 'fr_FR';
} );
