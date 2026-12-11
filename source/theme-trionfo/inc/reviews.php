<?php
/**
 * Avis Google.
 * - Démo : note globale provisoire (à vérifier) + lien vers la fiche Google, aucun avis recopié.
 * - Site final : API Google Places (New), appelée CÔTÉ SERVEUR, 5 avis maximum.
 *   Définir dans wp-config.php (jamais dans le thème ni le JS) :
 *     define( 'TRIONFO_PLACES_KEY', '...' );      // clé restreinte à l'API Places et à l'IP du serveur
 *     define( 'TRIONFO_PLACE_ID', 'ChIJ...' );    // identifiant de la fiche Google du restaurant
 *   Le visiteur n'envoie rien à Google (appel serveur) : pas de consentement cookies requis pour l'affichage.
 *   Cache court (6 h) ; attribution Google et liens vers les auteurs obligatoires.
 */
defined( 'ABSPATH' ) || exit;

function trionfo_reviews_fallback() {
	return array(
		'rating' => 4.3,   // Provisoire, à vérifier sur la fiche Google.
		'count'  => 1000,  // Provisoire (« environ »).
		'asof'   => array( 'au 10 décembre 2026, à vérifier', 'as of 10 December 2026, to be checked' ),
		'items'  => array(),
		'live'   => false,
	);
}

function trionfo_google_reviews() {
	if ( ! defined( 'TRIONFO_PLACES_KEY' ) || ! defined( 'TRIONFO_PLACE_ID' ) || ! TRIONFO_PLACES_KEY ) {
		return trionfo_reviews_fallback();
	}
	$lang  = trionfo_is_en() ? 'en' : 'fr';
	$cache = 'trionfo_reviews_' . $lang;
	$data  = get_transient( $cache );
	if ( false === $data ) {
		$res = wp_remote_get(
			'https://places.googleapis.com/v1/places/' . rawurlencode( TRIONFO_PLACE_ID ) . '?languageCode=' . $lang,
			array(
				'timeout' => 5,
				'headers' => array(
					'X-Goog-Api-Key'   => TRIONFO_PLACES_KEY,
					'X-Goog-FieldMask' => 'rating,userRatingCount,reviews,googleMapsUri',
				),
			)
		);
		if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
			return trionfo_reviews_fallback();
		}
		$json  = json_decode( wp_remote_retrieve_body( $res ), true );
		$items = array();
		foreach ( array_slice( isset( $json['reviews'] ) ? $json['reviews'] : array(), 0, 5 ) as $r ) {
			$items[] = array(
				'author' => isset( $r['authorAttribution']['displayName'] ) ? $r['authorAttribution']['displayName'] : '',
				'url'    => isset( $r['authorAttribution']['uri'] ) ? $r['authorAttribution']['uri'] : '',
				'rating' => isset( $r['rating'] ) ? (int) $r['rating'] : 0,
				'text'   => isset( $r['text']['text'] ) ? $r['text']['text'] : '',
				'when'   => isset( $r['relativePublishTimeDescription'] ) ? $r['relativePublishTimeDescription'] : '',
			);
		}
		$data = array(
			'rating' => isset( $json['rating'] ) ? (float) $json['rating'] : null,
			'count'  => isset( $json['userRatingCount'] ) ? (int) $json['userRatingCount'] : null,
			'items'  => $items,
			'live'   => true,
		);
		set_transient( $cache, $data, 6 * HOUR_IN_SECONDS );
	}
	return $data;
}

/** Étoiles SVG (décoratives : la note est donnée en texte). */
function trionfo_stars( $rating ) {
	$out = '<span class="stars" aria-hidden="true">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$fill = max( 0, min( 1, $rating - ( $i - 1 ) ) );
		$id   = 'st' . wp_rand( 1000, 999999 );
		$out .= '<svg width="18" height="18" viewBox="0 0 24 24"><defs><linearGradient id="' . $id . '"><stop offset="' . ( $fill * 100 ) . '%" stop-color="currentColor"/><stop offset="' . ( $fill * 100 ) . '%" stop-color="transparent"/></linearGradient></defs><path d="M12 2.5l2.9 6 6.6.8-4.9 4.5 1.3 6.5L12 17l-5.9 3.3 1.3-6.5L2.5 9.3l6.6-.8z" fill="url(#' . $id . ')" stroke="currentColor" stroke-width="1.2"/></svg>';
	}
	return $out . '</span>';
}
