<?php
/**
 * Données du restaurant (provisoires, à confirmer avec le propriétaire).
 * Tout le texte factuel du site vient d'ici : un seul endroit à mettre à jour.
 */
defined( 'ABSPATH' ) || exit;

function trionfo_info() {
	$en = trionfo_is_en();
	return array(
		'name'        => 'Trionfo',
		'street'      => "11 rue de l'Étoile",
		'postcode'    => '75017',
		'city'        => 'Paris',
		'address'     => $en ? "11 rue de l'Étoile, 75017 Paris, France" : "11 rue de l'Étoile, 75017 Paris",
		// Format national en FR, international pour les visiteurs étrangers.
		'phone'       => $en ? "+33\u{00A0}1\u{00A0}43\u{00A0}80\u{00A0}42\u{00A0}58" : "01\u{00A0}43\u{00A0}80\u{00A0}42\u{00A0}58",
		'phone_e164'  => '+33143804258',
		'lat'         => 48.8771,
		'lng'         => 2.2938,
		'maps_url'    => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( "Trionfo 11 rue de l'Étoile 75017 Paris" ),
		'maps_embed'  => 'https://www.google.com/maps?q=' . rawurlencode( "Trionfo, 11 rue de l'Étoile, 75017 Paris" ) . '&output=embed&hl=' . ( $en ? 'en' : 'fr' ),
		'ubereats'    => 'https://www.ubereats.com/' . ( $en ? 'fr-en' : 'fr' ) . '/store/pizzeria-trionfo/14z7ipy9TDGHJnJoSD5qcA',
		// Horaires provisoires (sources publiques divergentes).
		'hours'       => $en ? array(
			array( 'label' => 'Monday – Saturday', 'value' => '12–3 pm · 7–11 pm' ),
			array( 'label' => 'Sunday', 'value' => '6:30–10:15 pm' ),
		) : array(
			array( 'label' => 'Lundi – samedi', 'value' => '12h–15h · 19h–23h' ),
			array( 'label' => 'Dimanche', 'value' => '18h30–22h15' ),
		),
		'hours_schema' => array(
			array( 'days' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), 'opens' => '12:00', 'closes' => '15:00' ),
			array( 'days' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ), 'opens' => '19:00', 'closes' => '23:00' ),
			array( 'days' => array( 'Sunday' ), 'opens' => '18:30', 'closes' => '22:15' ),
		),
		'access'      => $en ? 'Metro & RER: Charles de Gaulle–Étoile · Metro: Ternes' : 'M° et RER Charles de Gaulle-Étoile, M° Ternes',
		'parking'     => $en ? 'Car parks: Wagram and Mac-Mahon' : 'Parkings Wagram et Mac-Mahon',
		// Groupes : chiffres à confirmer avec le restaurant (null = emplacement provisoire affiché).
		'groups'      => array(
			'capacity' => null, // couverts maximum en privatisation
			'minimum'  => null, // nombre minimum de personnes pour un menu groupe
			'budget'   => null, // prix par personne à partir de, en euros
		),
	);
}

/** Texte d'un chiffre groupe : « sur demande » tant que le restaurant ne l'a pas confirmé. */
function trionfo_group_text( $key ) {
	$i = trionfo_info();
	$v = $i['groups'][ $key ];
	if ( null === $v ) {
		return trionfo_t( 'Sur demande', 'On request' );
	}
	$f = array(
		'capacity' => array( "Jusqu'à %s couverts", 'Up to %s guests' ),
		'minimum'  => array( 'Dès %s personnes', 'From %s people' ),
		'budget'   => array( 'Dès %s € par personne', 'From €%s per person' ),
	);
	return sprintf( trionfo_t( $f[ $key ][0], $f[ $key ][1] ), $v );
}

/**
 * Carte : catégories > plats. Prix en euros (provisoires).
 * Plat : nom, description FR, prix, tags, description EN, nom EN (seulement si le nom n'est pas italien).
 */
function trionfo_menu() {
	$en   = trionfo_is_en();
	$cats = array(
		'antipasti' => array(
			'title' => array( 'Antipasti', 'Antipasti' ),
			'items' => array(
				array( 'Pomodoro e mozzarella', 'Tomates, mozzarella, basilic', '10,90', array( 'vegetarien' ), 'Tomatoes, mozzarella, basil' ),
				array( 'Melanzane alla parmigiana', 'Aubergines gratinées, parmesan', '12,90', array( 'vegetarien' ), 'Baked aubergine, parmesan' ),
				array( 'Antipasti di verdure', "Légumes grillés à l'huile d'olive", '16,90', array( 'vegetarien' ), 'Grilled vegetables, olive oil' ),
				array( 'Assiette de charcuterie', 'À partager', '18,90', array(), 'To share', 'Italian cured meats platter' ),
			),
		),
		'pizzas' => array(
			'title' => array( 'Pizzas au feu de bois', 'Wood-fired pizzas' ),
			'items' => array(
				array( 'Margherita', 'Tomate, mozzarella, basilic', '14,90', array( 'vegetarien' ), 'Tomato, mozzarella, basil' ),
				array( 'Tartufo-Bresaola', 'Crème de truffe, bresaola, roquette', '13,50', array(), 'Truffle cream, bresaola, rocket' ),
				array( 'Regina', 'Tomate, mozzarella, jambon, champignons', '16,90', array(), 'Tomato, mozzarella, ham, mushrooms' ),
				array( 'Caprino e miele', 'Chèvre, miel, noix', '16,90', array( 'vegetarien' ), "Goat's cheese, honey, walnuts" ),
				array( 'Quattro formaggi', 'Quatre fromages italiens', '17,90', array( 'vegetarien' ), 'Four Italian cheeses' ),
				array( 'Piccante', 'Tomate, mozzarella, salami piquant', '17,90', array(), 'Tomato, mozzarella, spicy salami' ),
			),
		),
		'pates' => array(
			'title' => array( 'Pâtes', 'Pasta' ),
			'items' => array(
				array( 'Spaghetti bolognaise', 'Sauce bolognaise maison', '14,90', array(), 'Homemade meat sauce', 'Spaghetti bolognese' ),
				array( 'Spaghetti carbonara', 'Guanciale, œuf, pecorino', '15,90', array(), 'Guanciale, egg, pecorino' ),
				array( 'Penne funghi e tartufo', 'Champignons, truffe', '15,90', array( 'sans-gluten' ), 'Mushrooms, truffle' ),
				array( 'Rigatoni gorgonzola', 'Crème de gorgonzola', '15,90', array( 'vegetarien' ), 'Gorgonzola cream' ),
				array( 'Risotto seppie e carciofi', 'Seiches, artichaut, ail', '14,90', array(), 'Cuttlefish, artichoke, garlic' ),
			),
		),
		'desserts' => array(
			'title' => array( 'Desserts', 'Desserts' ),
			'items' => array(
				array( 'Tiramisu maison', 'La recette de la maison', '5,90', array(), 'Our house recipe', 'Homemade tiramisu' ),
				array( 'Panna cotta', 'Coulis de fruits rouges', '', array(), 'Red berry coulis' ), // Prix à confirmer.
				array( 'Tarte au citron meringuée', 'Maison', '5,90', array(), 'Homemade', 'Lemon meringue tart' ),
				array( 'Café gourmand', 'Café et trois mignardises', '7,90', array(), 'Espresso with three mini desserts', 'Café gourmand' ),
			),
		),
	);
	// Normalise selon la langue : array( nom, description, prix, tags ).
	foreach ( $cats as $k => $cat ) {
		$cats[ $k ]['title'] = $en ? $cat['title'][1] : $cat['title'][0];
		foreach ( $cat['items'] as $n => $it ) {
			$name = ( $en && ! empty( $it[5] ) ) ? $it[5] : $it[0];
			$desc = $en ? $it[4] : $it[1];
			$cats[ $k ]['items'][ $n ] = array( $name, $desc, $en ? str_replace( ',', '.', $it[2] ) : $it[2], $it[3] );
		}
	}
	return $cats;
}

function trionfo_tag_label( $tag ) {
	$labels = trionfo_is_en()
		? array( 'vegetarien' => 'Vegetarian', 'sans-gluten' => 'Gluten-free' )
		: array( 'vegetarien' => 'Végétarien', 'sans-gluten' => 'Sans gluten' );
	return isset( $labels[ $tag ] ) ? $labels[ $tag ] : $tag;
}

/** Carrousel de l'accueil : photos provisoires envoyées par John (à remplacer). */
function trionfo_gallery() {
	$items = array(
		array( 'file' => 'facade', 'hd' => false, 'fr' => array( 'La devanture', "La façade de Trionfo rue de l'Étoile : store rouge, enseigne TRIONFO et balcons haussmanniens" ), 'en' => array( 'The shopfront', "Trionfo's shopfront on rue de l'Étoile: red awning, TRIONFO sign and Haussmann balconies" ) ),
		array( 'file' => 'pizza', 'hd' => true, 'fr' => array( 'La Margherita · photo d\'illustration', 'Photo d\'illustration : pizza Margherita au feu de bois : tomate, mozzarella et basilic frais' ), 'en' => array( 'The Margherita · illustrative photo', 'Illustrative photo: wood-fired Margherita pizza: tomato, mozzarella and fresh basil' ) ),
		array( 'file' => 'four', 'hd' => true, 'fr' => array( 'Le four à bois', 'Le four à bois en cuivre et mosaïque, avec le bois de chauffe' ), 'en' => array( 'The wood-fired oven', 'The copper and mosaic wood-fired oven with firewood' ) ),
		array( 'file' => 'salle-miroir', 'hd' => true, 'fr' => array( 'La salle', 'La salle : briques blanches, grand miroir rond, tables dressées et chaises bistrot' ), 'en' => array( 'The dining room', 'The dining room: white brick, large round mirror, laid tables and bistro chairs' ) ),
		array( 'file' => 'salle', 'hd' => false, 'fr' => array( 'Sous les poutres', 'Tables en bois sous les poutres apparentes, près de la vitrine' ), 'en' => array( 'Under the beams', 'Wooden tables under exposed beams, by the front window' ) ),
		array( 'file' => 'banquette', 'hd' => true, 'fr' => array( 'Les banquettes', 'Banquettes et chaises bistrot en bois courbé le long du mur de briques' ), 'en' => array( 'The banquettes', 'Banquettes and bentwood bistro chairs along the brick wall' ) ),
	);
	$en = trionfo_is_en();
	foreach ( $items as $k => $it ) {
		$t = $en ? $it['en'] : $it['fr'];
		$items[ $k ]['caption'] = $t[0];
		$items[ $k ]['alt']     = $t[1];
	}
	return $items;
}
