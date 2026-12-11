<?php defined( 'ABSPATH' ) || exit; get_header(); $i = trionfo_info(); ?>
	<div class="wrap hero hero--compact">
		<p class="kicker kicker--gold"><?php echo esc_html( trionfo_t( 'Erreur 404', 'Error 404' ) ); ?></p>
		<h1 class="hero__title hero__title--md"><?php echo esc_html( trionfo_t( 'Cette page s\'est', 'This page has' ) ); ?> <em><?php echo esc_html( trionfo_t( 'envolée du four', 'gone up in smoke' ) ); ?></em></h1>
		<p class="hero__lead"><?php echo esc_html( trionfo_t( 'Elle n\'existe pas ou a été déplacée. Voici de quoi retrouver votre chemin.', 'It doesn\'t exist or has moved. Here\'s how to find your way back.' ) ); ?></p>
	</div>
</header>
<main id="contenu" class="wrap-narrow center notfound">
	<a class="btn-gold btn-lg" href="<?php echo esc_url( trionfo_page_url( 'menu' ) ); ?>"><?php echo esc_html( trionfo_t( 'Voir le menu', 'See the menu' ) ); ?></a>
	<a class="btn-line-dark" href="<?php echo esc_url( trionfo_home_url() ); ?>"><?php echo esc_html( trionfo_t( 'Retour à l\'accueil', 'Back to home' ) ); ?></a>
	<p class="muted"><?php echo esc_html( trionfo_t( 'Ou appelez-nous :', 'Or call us:' ) ); ?> <a href="tel:<?php echo esc_attr( $i['phone_e164'] ); ?>"><?php echo esc_html( $i['phone'] ); ?></a></p>
</main>
<?php get_footer(); ?>
