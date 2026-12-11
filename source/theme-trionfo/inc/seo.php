<?php
/**
 * SEO : titres, méta-descriptions, Open Graph / Twitter, JSON-LD, robots.txt.
 */
defined( 'ABSPATH' ) || exit;

function trionfo_seo_for_current() {
	$i    = trionfo_info();
	$data = array(
		'title' => 'Trionfo · Pizzeria au feu de bois près de l\'Arc de Triomphe',
		'desc'  => 'Pizzeria au feu de bois depuis 1989, rue de l\'Étoile à Paris 17. Pizzas, pâtes et desserts maison, ouvert 7j/7 le soir. Réservation par téléphone au ' . $i['phone'] . '.',
	);
	if ( trionfo_is_en() ) {
		if ( is_page( 'menu' ) ) {
			return array(
				'title' => 'Menu · Wood-fired pizza, pasta & desserts · Trionfo, Paris 17',
				'desc'  => 'Trionfo\'s menu: antipasti, wood-fired pizzas, pasta (including gluten-free) and homemade desserts. Lunch deal: pizza + dessert for €16.90.',
			);
		}
		if ( is_404() ) {
			return array( 'title' => 'Page not found · Trionfo', 'desc' => 'This page does not exist or has moved. Find Trionfo\'s menu, address and phone number.' );
		}
		return array(
			'title' => 'Trionfo · Wood-fired pizza near the Arc de Triomphe, Paris',
			'desc'  => 'Italian wood-fired pizzeria since 1989, 11 rue de l\'Étoile, Paris 17th, a short walk from the Arc de Triomphe. Open every evening. Book by phone: ' . $i['phone'] . '.',
		);
	}
	if ( is_page( 'menu' ) ) {
		$data = array(
			'title' => 'Le menu · Pizzas au feu de bois, pâtes et desserts · Trionfo Paris 17',
			'desc'  => 'La carte de Trionfo : antipasti, pizzas au feu de bois, pâtes (dont sans gluten) et desserts maison. Formule midi pizza + dessert à 16,90 €.',
		);
	} elseif ( is_page( 'mentions-legales' ) ) {
		$data = array( 'title' => 'Mentions légales · Trionfo', 'desc' => 'Mentions légales du site de la pizzeria Trionfo, 11 rue de l\'Étoile, 75017 Paris : éditeur, hébergeur, propriété intellectuelle.' );
	} elseif ( is_page( 'confidentialite' ) ) {
		$data = array( 'title' => 'Politique de confidentialité · Trionfo', 'desc' => 'Comment la pizzeria Trionfo traite vos données personnelles et vos droits (RGPD) : finalités, durées de conservation, contact.' );
	} elseif ( is_page( 'cookies' ) ) {
		$data = array( 'title' => 'Gestion des cookies · Trionfo', 'desc' => 'Les cookies utilisés sur le site de Trionfo, leur finalité et comment modifier vos choix à tout moment.' );
	} elseif ( is_404() ) {
		$data = array( 'title' => 'Page introuvable · Trionfo', 'desc' => 'Cette page n\'existe pas ou a été déplacée. Retrouvez le menu, l\'adresse et le téléphone de Trionfo.' );
	}
	return $data;
}

add_filter( 'pre_get_document_title', function () {
	$s = trionfo_seo_for_current();
	return esc_html( $s['title'] );
} );

add_action( 'wp_head', function () {
	$s    = trionfo_seo_for_current();
	$i    = trionfo_info();
	$url  = is_404() ? trionfo_home_url() : ( trionfo_is_home() ? trionfo_home_url() : get_permalink() );
	$img  = get_template_directory_uri() . '/assets/img/og-trionfo.jpg';
	echo '<meta name="description" content="' . esc_attr( $s['desc'] ) . '">' . "\n";
	if ( is_404() ) {
		echo '<meta name="robots" content="noindex">' . "\n";
	} else {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	if ( ! is_404() && trionfo_has_translation() ) {
		$fr = is_page( 'menu' ) ? trionfo_page_url( 'menu', 'fr' ) : trionfo_home_url( 'fr' );
		$en = is_page( 'menu' ) ? trionfo_page_url( 'menu', 'en' ) : trionfo_home_url( 'en' );
		echo '<link rel="alternate" hreflang="fr" href="' . esc_url( $fr ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="en" href="' . esc_url( $en ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $fr ) . '">' . "\n";
	}
	$og = array(
		'og:type'        => 'website',
		'og:locale'      => trionfo_is_en() ? 'en_GB' : 'fr_FR',
		'og:locale:alternate' => trionfo_is_en() ? 'fr_FR' : 'en_GB',
		'og:site_name'   => $i['name'],
		'og:title'       => $s['title'],
		'og:description' => $s['desc'],
		'og:url'         => $url,
		'og:image'       => $img,
		'og:image:width' => '1200',
		'og:image:height'=> '630',
		'og:image:alt'   => trionfo_t( 'Le four à bois en cuivre et mosaïque de Trionfo', 'Trionfo\'s copper and mosaic wood-fired oven' ),
	);
	foreach ( $og as $k => $v ) {
		echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $s['title'] ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $s['desc'] ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $img ) . '">' . "\n";

	if ( trionfo_is_home() || is_page( 'menu' ) ) {
		$hours = array();
		foreach ( $i['hours_schema'] as $h ) {
			$hours[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h['days'], 'opens' => $h['opens'], 'closes' => $h['closes'] );
		}
		$schema = array(
			'@context'                  => 'https://schema.org',
			'@type'                     => 'Restaurant',
			'@id'                       => home_url( '/#restaurant' ),
			'name'                      => $i['name'],
			'url'                       => home_url( '/' ),
			'image'                     => $img,
			'telephone'                 => $i['phone_e164'],
			'priceRange'                => '€€',
			'servesCuisine'             => trionfo_is_en() ? array( 'Italian', 'Pizza' ) : array( 'Italienne', 'Pizza' ),
			'acceptsReservations'       => 'True',
			'foundingDate'              => '1989',
			'hasMenu'                   => trionfo_page_url( 'menu' ),
			'address'                   => array( '@type' => 'PostalAddress', 'streetAddress' => $i['street'], 'postalCode' => $i['postcode'], 'addressLocality' => $i['city'], 'addressCountry' => 'FR' ),
			'geo'                       => array( '@type' => 'GeoCoordinates', 'latitude' => $i['lat'], 'longitude' => $i['lng'] ),
			'openingHoursSpecification' => $hours,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 2 );

/** robots.txt : sitemap natif de WordPress + admin exclu. */
add_filter( 'robots_txt', function ( $output, $public ) {
	if ( ! $public ) {
		return "User-agent: *\nDisallow: /\n";
	}
	return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
}, 10, 2 );

/** Sitemap : uniquement les pages (pas d'utilisateurs, catégories ni articles vides). */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	return array_intersect_key( $types, array( 'page' => true ) );
} );
add_filter( 'wp_sitemaps_taxonomies', '__return_empty_array' );
