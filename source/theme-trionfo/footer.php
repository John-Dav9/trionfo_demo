<?php defined( 'ABSPATH' ) || exit; $i = trionfo_info(); ?>
<footer class="site-footer">
	<div class="wrap site-footer__row">
		<a class="logo logo--dark" href="<?php echo esc_url( trionfo_home_url() ); ?>" aria-label="<?php echo esc_attr( trionfo_t( 'Trionfo, retour à l\'accueil', 'Trionfo, back to home' ) ); ?>">TRIONFO</a>
		<nav class="site-footer__links" aria-label="<?php echo esc_attr( trionfo_t( 'Informations légales', 'Legal information' ) ); ?>">
			<a href="<?php echo esc_url( trionfo_page_url( 'mentions-legales' ) ); ?>"><?php echo esc_html( trionfo_t( 'Mentions légales', 'Legal notice (FR)' ) ); ?></a>
			<a href="<?php echo esc_url( trionfo_page_url( 'confidentialite' ) ); ?>"><?php echo esc_html( trionfo_t( 'Confidentialité', 'Privacy (FR)' ) ); ?></a>
			<a href="<?php echo esc_url( trionfo_page_url( 'cookies' ) ); ?>"><?php echo esc_html( trionfo_t( 'Cookies', 'Cookies (FR)' ) ); ?></a>
			<button type="button" class="link-button" data-consent-open><?php echo esc_html( trionfo_t( 'Gérer mes cookies', 'Cookie settings' ) ); ?></button>
		</nav>
		<p class="site-footer__copy">© <?php echo esc_html( gmdate( 'Y' ) ); ?> Trionfo · <?php echo esc_html( trionfo_t( 'Pizzeria depuis 1989', 'Pizzeria since 1989' ) ); ?></p>
	</div>
</footer>

<nav class="quickbar" aria-label="<?php echo esc_attr( trionfo_t( 'Actions rapides', 'Quick actions' ) ); ?>">
	<a class="btn-gold" href="tel:<?php echo esc_attr( $i['phone_e164'] ); ?>"><?php echo esc_html( trionfo_t( 'Appeler', 'Call' ) ); ?></a>
	<a class="btn-line" href="<?php echo esc_url( trionfo_page_url( 'menu' ) ); ?>"><?php echo esc_html( trionfo_t( 'Menu', 'Menu' ) ); ?></a>
	<a class="btn-line" href="<?php echo esc_url( $i['maps_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( trionfo_t( 'Itinéraire', 'Directions' ) ); ?></a>
</nav>

<div class="consent" role="dialog" aria-modal="false" aria-labelledby="consent-title" hidden>
	<div class="consent__box">
		<p id="consent-title" class="consent__title"><?php echo esc_html( trionfo_t( 'Vos choix de cookies', 'Your cookie choices' ) ); ?></p>
		<p><?php echo esc_html( trionfo_t( 'Nous utilisons des services tiers seulement si vous l\'acceptez : la carte Google Maps et une mesure d\'audience anonyme. Rien n\'est chargé avant votre choix.', 'We only use third-party services if you agree: the Google Maps map and anonymous visitor statistics. Nothing is loaded before you choose.' ) ); ?> <a href="<?php echo esc_url( trionfo_page_url( 'cookies' ) ); ?>"><?php echo esc_html( trionfo_t( 'En savoir plus', 'Learn more (FR)' ) ); ?></a></p>
		<div class="consent__options" hidden>
			<label><input type="checkbox" name="maps"> <?php echo esc_html( trionfo_t( 'Carte Google Maps', 'Google Maps map' ) ); ?></label>
			<label><input type="checkbox" name="analytics"> <?php echo esc_html( trionfo_t( 'Mesure d\'audience', 'Visitor statistics' ) ); ?></label>
		</div>
		<div class="consent__actions">
			<button type="button" class="btn-line-dark" data-consent="refuse"><?php echo esc_html( trionfo_t( 'Tout refuser', 'Reject all' ) ); ?></button>
			<button type="button" class="btn-line-dark" data-consent="custom"><?php echo esc_html( trionfo_t( 'Personnaliser', 'Customise' ) ); ?></button>
			<button type="button" class="btn-line-dark" data-consent="save" hidden><?php echo esc_html( trionfo_t( 'Enregistrer', 'Save' ) ); ?></button>
			<button type="button" class="btn-bordeaux" data-consent="accept"><?php echo esc_html( trionfo_t( 'Tout accepter', 'Accept all' ) ); ?></button>
		</div>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
