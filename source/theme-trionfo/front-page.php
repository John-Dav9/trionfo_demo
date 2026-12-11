<?php defined( 'ABSPATH' ) || exit; get_header(); $i = trionfo_info(); $menu_url = trionfo_page_url( 'menu' ); ?>
	<div class="wrap hero">
		<p class="kicker kicker--light"><?php echo esc_html( trionfo_t( 'Trattoria · Paris 17 · depuis 1989', 'Trattoria · Paris 17 · since 1989' ) ); ?></p>
		<h1 class="hero__title"><?php echo esc_html( trionfo_t( 'La pizza au feu de bois,', 'Wood-fired pizza,' ) ); ?> <em><?php echo esc_html( trionfo_t( 'à deux pas de l\'Étoile', 'a stroll from the Arc de Triomphe' ) ); ?></em></h1>
		<p class="hero__lead"><?php echo esc_html( trionfo_t( 'Depuis 1989, notre four à bois chauffe au 11 rue de l\'Étoile. Pâte croustillante dehors, moelleuse dedans, et un accueil qui fait revenir.', 'Since 1989, our wood-fired oven has been burning at 11 rue de l\'Étoile. Crisp outside, soft inside, and a welcome that keeps people coming back.' ) ); ?></p>
		<p class="hero__meta"><?php echo esc_html( trionfo_t( 'Ouvert 7j/7 le soir · 11 rue de l\'Étoile', 'Open every evening · 11 rue de l\'Étoile' ) ); ?></p>
	</div>
</header>

<main id="contenu">
	<section class="gallery" aria-roledescription="<?php echo esc_attr( trionfo_t( 'carrousel', 'carousel' ) ); ?>" aria-label="<?php echo esc_attr( trionfo_t( 'Photos du restaurant', 'Photos of the restaurant' ) ); ?>">
		<?php $gal = trionfo_gallery(); $total = count( $gal ); $u = get_template_directory_uri() . '/assets/img/'; ?>
		<div class="gallery__track" tabindex="0" data-gallery-track role="region" aria-label="<?php echo esc_attr( trionfo_t( 'Photos : glissez ou utilisez les flèches du clavier', 'Photos: swipe or use the arrow keys' ) ); ?>">
			<?php foreach ( $gal as $n => $g ) : ?>
				<div class="gallery__slide<?php echo 0 === $n ? ' is-active' : ''; ?>" role="group" aria-roledescription="<?php echo esc_attr( trionfo_t( 'diapositive', 'slide' ) ); ?>" aria-label="<?php echo esc_attr( ( $n + 1 ) . ' / ' . $total ); ?>">
					<figure>
						<img src="<?php echo esc_url( $u . 'g-' . $g['file'] . '-480.webp' ); ?>"<?php if ( $g['hd'] ) : ?> srcset="<?php echo esc_attr( $u . 'g-' . $g['file'] . '-480.webp 480w, ' . $u . 'g-' . $g['file'] . '-640.webp 640w' ); ?>" sizes="(max-width: 860px) 76vw, 440px"<?php endif; ?> width="480" height="600" alt="<?php echo esc_attr( $g['alt'] ); ?>"<?php echo $n > 2 ? ' loading="lazy"' : ''; ?> decoding="async" draggable="false">
						<figcaption><?php echo esc_html( $g['caption'] ); ?></figcaption>
					</figure>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="wrap gallery__bar">
			<button type="button" class="gallery__btn" data-gallery-prev aria-label="<?php echo esc_attr( trionfo_t( 'Photo précédente', 'Previous photo' ) ); ?>"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg></button>
			<div class="gallery__progress" aria-hidden="true"><span data-gallery-progress style="width: <?php echo esc_attr( round( 100 / $total, 2 ) ); ?>%"></span></div>
			<p class="gallery__count" aria-live="polite"><span data-gallery-current>1</span><span class="gallery__sep">/</span><?php echo (int) $total; ?></p>
			<button type="button" class="gallery__btn" data-gallery-next aria-label="<?php echo esc_attr( trionfo_t( 'Photo suivante', 'Next photo' ) ); ?>"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg></button>
		</div>
	</section>

	<section class="wrap">
		<div class="formule">
			<div>
				<p class="kicker kicker--light"><?php echo esc_html( trionfo_t( 'Le midi, du lundi au samedi', 'Lunch, Monday to Saturday' ) ); ?></p>
				<h2 class="formule__title"><?php echo esc_html( trionfo_t( 'Pizza + dessert maison :', 'Pizza + homemade dessert:' ) ); ?> <em><?php echo esc_html( trionfo_t( '16,90 €', '€16.90' ) ); ?></em></h2>
			</div>
			<a class="btn-gold btn-lg" href="<?php echo esc_url( $menu_url ); ?>"><?php echo esc_html( trionfo_t( 'Voir le menu', 'See the menu' ) ); ?></a>
		</div>
	</section>

	<section id="restaurant" class="wrap-narrow intro">
		<p class="kicker"><?php echo esc_html( trionfo_t( 'Le restaurant', 'The restaurant' ) ); ?></p>
		<h2 class="h2"><?php echo esc_html( trionfo_t( 'Une trattoria de quartier', 'A neighbourhood trattoria' ) ); ?> <em><?php echo esc_html( trionfo_t( 'depuis 1989', 'since 1989' ) ); ?></em></h2>
		<p class="muted"><?php echo esc_html( trionfo_t( 'Né à l\'ombre de l\'Arc de Triomphe, Trionfo garde le même principe : des produits italiens, une pâte qui prend son temps et un four à bois qui donne le goût.', 'Born in the shadow of the Arc de Triomphe, Trionfo has kept the same recipe: Italian produce, slow-rising dough and a wood-fired oven that brings the flavour.' ) ); ?></p>
	</section>

	<section class="wrap split">
		<?php echo trionfo_img( 'four-detail', array( 600 ), '(max-width: 900px) 100vw, 560px', trionfo_t( 'Dôme en mosaïque et habillage en cuivre du four à bois, avec le bois de chauffe', 'Mosaic dome and copper casing of the wood-fired oven, with firewood' ), array( 'width' => 600, 'height' => 400, 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<div class="split__text">
			<h3 class="h3"><?php echo esc_html( trionfo_t( 'Le four à bois', 'The wood-fired oven' ) ); ?></h3>
			<span class="rule" aria-hidden="true"></span>
			<p class="muted"><?php echo esc_html( trionfo_t( 'Cuivre, mosaïque et bois de chauffe : il trône au milieu de la salle et chauffe dès le service du midi. C\'est lui qui donne à la pâte son bord croustillant et son cœur moelleux.', 'Copper, mosaic and firewood: it sits in the middle of the room and is lit from lunchtime. It gives the dough its crisp crust and soft centre.' ) ); ?></p>
		</div>
	</section>

	<section class="wrap split split--reverse">
		<?php echo trionfo_img( 'salle', array( 765 ), '(max-width: 900px) 100vw, 560px', trionfo_t( 'La salle de Trionfo : briques blanches, grand miroir rond, banquettes et chaises bistrot en bois', 'Trionfo\'s dining room: white brick, large round mirror, banquettes and wooden bistro chairs' ), array( 'width' => 765, 'height' => 510, 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
		<div class="split__text">
			<h3 class="h3"><?php echo esc_html( trionfo_t( 'La salle', 'The dining room' ) ); ?></h3>
			<span class="rule" aria-hidden="true"></span>
			<p class="muted"><?php echo esc_html( trionfo_t( 'Briques, poutres, parquet blanchi, banquettes et grand miroir : une salle de bistrot soignée où l\'on se sent vite chez soi.', 'Brick, beams, whitewashed floorboards, banquettes and a large mirror: a smart bistro room where you quickly feel at home.' ) ); ?></p>
		</div>
	</section>

	<section id="groupes" class="band">
		<div class="wrap-narrow band__inner">
			<h2 class="h2"><em><?php echo esc_html( trionfo_t( 'Vos repas de groupe près de l\'Étoile', 'Group dining near the Arc de Triomphe' ) ); ?></em></h2>
			<div class="trio">
				<div><h3 class="h4"><?php echo esc_html( trionfo_t( 'Repas d\'équipe', 'Team meals' ) ); ?></h3><p><?php echo esc_html( trionfo_t( 'Midi ou soir, un menu partagé : antipasti, pizzas, dolci.', 'Lunch or dinner, a sharing menu: antipasti, pizzas, dolci.' ) ); ?></p></div>
				<div><h3 class="h4"><?php echo esc_html( trionfo_t( 'Anniversaires', 'Birthdays' ) ); ?></h3><p><?php echo esc_html( trionfo_t( 'Une grande tablée et le dessert de votre choix.', 'One long table and the dessert of your choice.' ) ); ?></p></div>
				<div><h3 class="h4"><?php echo esc_html( trionfo_t( 'Privatisation', 'Private hire' ) ); ?></h3><p><?php echo esc_html( trionfo_t( 'Toute la salle pour votre événement.', 'The whole restaurant for your event.' ) ); ?></p></div>
			</div>
			<ul class="group-facts" aria-label="<?php echo esc_attr( trionfo_t( 'Informations groupes', 'Group details' ) ); ?>">
				<li><span class="group-facts__label"><?php echo esc_html( trionfo_t( 'Capacité', 'Capacity' ) ); ?></span><span class="group-facts__value"><?php echo esc_html( trionfo_group_text( 'capacity' ) ); ?></span></li>
				<li><span class="group-facts__label"><?php echo esc_html( trionfo_t( 'Groupes', 'Groups' ) ); ?></span><span class="group-facts__value"><?php echo esc_html( trionfo_group_text( 'minimum' ) ); ?></span></li>
				<li><span class="group-facts__label"><?php echo esc_html( trionfo_t( 'Menus groupe', 'Group menus' ) ); ?></span><span class="group-facts__value"><?php echo esc_html( trionfo_group_text( 'budget' ) ); ?></span></li>
			</ul>
			<p class="caps"><?php echo esc_html( trionfo_t( 'Veuillez nous contacter pour toute réservation', 'Please call us to book' ) ); ?></p>
			<a class="phone-framed" href="tel:<?php echo esc_attr( $i['phone_e164'] ); ?>" aria-label="<?php echo esc_attr( trionfo_t( 'Appeler le ', 'Call ' ) . $i['phone'] ); ?>"><?php echo trionfo_phone_icon(); ?><span><?php echo esc_html( $i['phone'] ); ?></span></a>
		</div>
	</section>

	<?php $rv = trionfo_google_reviews(); ?>
	<section id="avis" class="wrap-narrow reviews" aria-labelledby="avis-titre">
		<p class="kicker"><?php echo esc_html( trionfo_t( 'Avis Google', 'Google reviews' ) ); ?></p>
		<?php $note = $rv['rating'] ? ( trionfo_is_en() ? number_format( $rv['rating'], 1 ) : number_format( $rv['rating'], 1, ',', '' ) ) : ''; ?>
		<h2 id="avis-titre" class="h2"><?php echo esc_html( trionfo_t( 'Nos clients nous notent', 'Our guests rate us' ) ); ?> <em><?php echo esc_html( sprintf( trionfo_t( '%s/5 sur Google', '%s/5 on Google' ), $note ) ); ?></em></h2>
		<?php if ( $rv['rating'] ) : ?>
			<div class="reviews__score">
				<?php echo trionfo_stars( $rv['rating'] ); ?>
				<p class="reviews__count"><?php echo esc_html( sprintf( trionfo_t( '%s avis', '%s reviews' ), ( $rv['live'] ? '' : trionfo_t( 'Environ ', 'About ' ) ) . ( trionfo_is_en() ? number_format( $rv['count'] ) : number_format( $rv['count'], 0, ',', "\u{202F}" ) ) ) . ( empty( $rv['asof'] ) ? '' : ' · ' . trionfo_t( 'chiffres ', 'figures ' ) . trionfo_t( $rv['asof'][0], $rv['asof'][1] ) ) ); ?></p>
			</div>
		<?php endif; ?>
		<?php if ( $rv['items'] ) : ?>
			<ul class="reviews__list">
				<?php foreach ( $rv['items'] as $r ) : ?>
					<li class="review">
						<?php echo trionfo_stars( $r['rating'] ); ?><span class="sr-only"><?php echo esc_html( sprintf( trionfo_t( '%d sur 5', '%d out of 5' ), $r['rating'] ) ); ?></span>
						<blockquote><p><?php echo esc_html( wp_trim_words( $r['text'], 45 ) ); ?></p></blockquote>
						<p class="review__meta"><?php if ( $r['url'] ) : ?><a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $r['author'] ); ?></a><?php else : echo esc_html( $r['author'] ); endif; ?> · <?php echo esc_html( $r['when'] ); ?> · Google</p>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="btn-line-dark" href="<?php echo esc_url( trionfo_info()['maps_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( trionfo_t( 'Lire les avis sur Google', 'Read the reviews on Google' ) ); ?><span class="sr-only"><?php echo esc_html( trionfo_t( ' (nouvel onglet)', ' (new tab)' ) ); ?></span></a>
	</section>

	<section id="contact" class="wrap contact">
		<div class="contact__info">
			<h2 class="sr-only"><?php echo esc_html( trionfo_t( 'Infos pratiques', 'Practical information' ) ); ?></h2>
			<div>
				<h3 class="h5"><?php echo esc_html( trionfo_t( 'Adresse', 'Address' ) ); ?></h3>
				<p><?php echo esc_html( $i['address'] ); ?></p>
				<a class="caps-link" href="<?php echo esc_url( $i['maps_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( trionfo_t( 'Itinéraire Google Maps', 'Directions on Google Maps' ) ); ?> <span aria-hidden="true">→</span><span class="sr-only"><?php echo esc_html( trionfo_t( ' (nouvel onglet)', ' (new tab)' ) ); ?></span></a>
			</div>
			<div>
				<h3 class="h5"><?php echo esc_html( trionfo_t( 'Horaires', 'Opening hours' ) ); ?></h3>
				<dl class="hours"><?php foreach ( $i['hours'] as $h ) : ?><dt><?php echo esc_html( $h['label'] ); ?></dt><dd><?php echo esc_html( $h['value'] ); ?></dd><?php endforeach; ?></dl>
			</div>
			<div>
				<h3 class="h5"><?php echo esc_html( trionfo_t( 'Accès', 'Getting here' ) ); ?></h3>
				<p><?php echo esc_html( $i['access'] ); ?><br><?php echo esc_html( $i['parking'] ); ?></p>
			</div>
		</div>
		<div class="map" data-map-src="<?php echo esc_url( $i['maps_embed'] ); ?>">
			<div class="map__placeholder">
				<p><?php echo esc_html( trionfo_t( 'La carte Google Maps n\'est chargée qu\'avec votre accord.', 'The Google Maps map only loads with your consent.' ) ); ?></p>
				<button type="button" class="btn-line-dark" data-map-accept><?php echo esc_html( trionfo_t( 'Afficher la carte', 'Show the map' ) ); ?></button>
				<a class="caps-link" href="<?php echo esc_url( $i['maps_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( trionfo_t( 'Ouvrir dans Google Maps', 'Open in Google Maps' ) ); ?><span class="sr-only"><?php echo esc_html( trionfo_t( ' (nouvel onglet)', ' (new tab)' ) ); ?></span></a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
