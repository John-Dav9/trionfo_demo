<?php
/**
 * Page « Le menu » (slug : menu).
 */
defined( 'ABSPATH' ) || exit; get_header(); $i = trionfo_info(); ?>
	<div class="wrap hero hero--compact">
		<p class="kicker kicker--gold"><?php echo esc_html( trionfo_t( 'Le menu', 'Menu' ) ); ?></p>
		<h1 class="hero__title hero__title--md"><?php echo esc_html( trionfo_t( 'Pizzas au feu de bois,', 'Wood-fired pizzas,' ) ); ?> <em><?php echo esc_html( trionfo_t( 'pâtes et desserts maison', 'pasta and homemade desserts' ) ); ?></em></h1>
		<p class="hero__lead"><?php echo esc_html( trionfo_t( 'Formule midi du lundi au samedi : pizza + dessert maison à 16,90 €', 'Lunch deal, Monday to Saturday: pizza + homemade dessert for €16.90' ) ); ?></p>
	</div>
</header>

<main id="contenu">
	<div class="wrap filters" role="group" aria-label="<?php echo esc_attr( trionfo_t( 'Filtrer la carte', 'Filter the menu' ) ); ?>">
		<button type="button" class="chip" data-filter="all" aria-pressed="true"><?php echo esc_html( trionfo_t( 'Tout', 'All' ) ); ?></button>
		<?php foreach ( trionfo_menu() as $key => $cat ) : ?>
			<button type="button" class="chip" data-filter="cat:<?php echo esc_attr( $key ); ?>" aria-pressed="false"><?php echo esc_html( 'pizzas' === $key ? 'Pizzas' : $cat['title'] ); ?></button>
		<?php endforeach; ?>
		<button type="button" class="chip" data-filter="tag:vegetarien" aria-pressed="false"><?php echo esc_html( trionfo_t( 'Végétarien', 'Vegetarian' ) ); ?></button>
		<button type="button" class="chip" data-filter="tag:sans-gluten" aria-pressed="false"><?php echo esc_html( trionfo_t( 'Sans gluten', 'Gluten-free' ) ); ?></button>
	</div>

	<div class="wrap menu-grid">
		<?php foreach ( trionfo_menu() as $key => $cat ) : ?>
			<section class="menu-cat" data-cat="<?php echo esc_attr( $key ); ?>" aria-labelledby="cat-<?php echo esc_attr( $key ); ?>">
				<h2 id="cat-<?php echo esc_attr( $key ); ?>" class="menu-cat__title"><em><?php echo esc_html( $cat['title'] ); ?></em></h2>
				<ul class="menu-list">
					<?php foreach ( $cat['items'] as $it ) : list( $name, $desc, $price, $tags ) = $it; ?>
						<li class="menu-item" data-tags="<?php echo esc_attr( implode( ' ', $tags ) ); ?>">
							<div>
								<p class="menu-item__name"><?php echo esc_html( $name ); ?>
									<?php foreach ( $tags as $t ) : ?><span class="tag"><?php echo esc_html( trionfo_tag_label( $t ) ); ?></span><?php endforeach; ?>
								</p>
								<p class="menu-item__desc"><?php echo esc_html( $desc ); ?></p>
							</div>
							<?php if ( $price ) : ?><p class="menu-item__price"><?php if ( trionfo_is_en() ) : ?><span aria-hidden="true">€</span><?php echo esc_html( $price ); ?><span class="sr-only"> euros</span><?php else : ?><?php echo esc_html( $price ); ?>&nbsp;<span aria-hidden="true">€</span><span class="sr-only"> euros</span><?php endif; ?></p><?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
		<p class="menu-empty" hidden><?php echo esc_html( trionfo_t( 'Aucun plat ne correspond à ce filtre.', 'No dishes match this filter.' ) ); ?></p>
	</div>
	<p class="wrap center muted small menu-note"><?php echo esc_html( trionfo_t( 'Prix en euros, service compris. Liste des allergènes disponible sur demande.', 'Prices in euros, service included. Allergen information available on request.' ) ); ?></p>

	<section class="band">
		<div class="wrap-narrow band__inner">
			<h2 class="h2"><em><?php echo esc_html( trionfo_t( 'Pour réserver, appelez-nous', 'To book, give us a call' ) ); ?></em></h2>
			<a class="btn-gold phone-big" href="tel:<?php echo esc_attr( $i['phone_e164'] ); ?>"><?php echo esc_html( $i['phone'] ); ?></a>
			<p class="band__hours"><?php foreach ( $i['hours'] as $k => $h ) : ?><?php echo $k ? '<span aria-hidden="true"> · </span>' : ''; ?><span><?php echo esc_html( $h['label'] . trionfo_t( ' : ', ': ' ) . $h['value'] ); ?></span><?php endforeach; ?></p>
		</div>
	</section>
</main>
<?php get_footer(); ?>
