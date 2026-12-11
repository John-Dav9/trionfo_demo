<?php
/**
 * Durcissement léger (site vitrine sans blog ni comptes publics).
 */
defined( 'ABSPATH' ) || exit;

// XML-RPC inutile : désactivé.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Pas d'énumération des comptes : endpoint users réservé aux connectés.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// Archives auteur et flux RSS sans objet : 404.
add_action( 'template_redirect', function () {
	if ( is_author() || is_feed() || isset( $_GET['author'] ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
} );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

// En-têtes de sécurité (HSTS ajouté au niveau serveur une fois le HTTPS en place).
add_action( 'send_headers', function () {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

/* ---- Audit sécurité du 11/12 (ingénieur cybersécurité + hacker éthique) ---- */

// Pas d'indice sur les identifiants à la connexion (empêche l'énumération des comptes).
add_filter( 'login_errors', function () {
	return __( '<strong>Erreur :</strong> identifiant ou mot de passe incorrect.', 'trionfo' );
} );

// Pas de version de PHP dans les en-têtes.
add_action( 'send_headers', function () {
	if ( function_exists( 'header_remove' ) ) {
		header_remove( 'X-Powered-By' );
	}
}, 1 );

// Politique de sécurité du contenu (site public uniquement, l'admin WordPress garde ses règles).
// Si une mesure d'audience est ajoutée, autoriser son domaine via le filtre « trionfo_csp_extra ».
add_action( 'send_headers', function () {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$extra = apply_filters( 'trionfo_csp_extra', array( 'script' => '', 'connect' => '', 'img' => '' ) );
	$csp   = array(
		"default-src 'self'",
		"script-src 'self' " . $extra['script'],
		"style-src 'self' 'unsafe-inline'",
		"img-src 'self' data: " . $extra['img'],
		"font-src 'self'",
		"connect-src 'self' " . $extra['connect'],
		'frame-src https://www.google.com',
		"object-src 'none'",
		"base-uri 'self'",
		"form-action 'self'",
		"frame-ancestors 'self'",
	);
	if ( is_ssl() ) {
		$csp[] = 'upgrade-insecure-requests';
	}
	header( 'Content-Security-Policy: ' . preg_replace( '/\s+;/', ';', implode( '; ', array_map( 'trim', $csp ) ) ) );
	header( 'Cross-Origin-Opener-Policy: same-origin' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}
}, 20 );

// Règles de spéculation de WordPress (script en ligne) inutiles ici : retirées, la CSP reste sans « unsafe-inline » pour les scripts.
add_filter( 'wp_speculation_rules_configuration', '__return_null' );

// Pas de recherche sur ce site : ?s= renvoie une 404 au lieu de l'accueil.
add_action( 'template_redirect', function () {
	if ( is_search() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}, 1 );

// API REST : les visiteurs anonymes n'ont accès qu'en lecture et seulement aux routes utiles (oEmbed exclu).
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( preg_match( '#^/wp/v2/(users|comments|settings|plugins|themes|block-renderer|search|media)#', $route ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
} );

// Pas de modification de fichiers PHP depuis l'admin (à doubler par DISALLOW_FILE_EDIT dans wp-config).
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}
// Mots de passe d'application inutiles pour un site vitrine.
add_filter( 'wp_is_application_passwords_available', '__return_false' );
