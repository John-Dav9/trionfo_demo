<?php defined( 'ABSPATH' ) || exit; $i = trionfo_info(); $home = trionfo_home_url(); $menu_url = trionfo_page_url( 'menu' ); ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenu"><?php echo esc_html( trionfo_t( 'Aller au contenu', 'Skip to content' ) ); ?></a>
<header class="site-header">
	<div class="wrap site-header__inner">
		<a class="logo" href="<?php echo esc_url( $home ); ?>" aria-label="<?php echo esc_attr( trionfo_t( "Trionfo, retour à l'accueil", 'Trionfo, back to home' ) ); ?>">TRIONFO</a>
		<?php if ( trionfo_is_en() ) : ?>
			<a class="lang-mobile" href="<?php echo esc_url( trionfo_alt_url() ); ?>" lang="fr" hreflang="fr" aria-label="Version française">FR</a>
		<?php else : ?>
			<a class="lang-mobile" href="<?php echo esc_url( trionfo_alt_url() ); ?>" lang="en" hreflang="en" aria-label="English version">EN</a>
		<?php endif; ?>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-principale" aria-label="<?php echo esc_attr( trionfo_t( 'Ouvrir le menu', 'Open navigation' ) ); ?>">
			<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
		</button>
		<nav id="nav-principale" class="site-nav" aria-label="<?php echo esc_attr( trionfo_t( 'Navigation principale', 'Main navigation' ) ); ?>">
			<a href="<?php echo esc_url( $menu_url ); ?>"<?php echo is_page( 'menu' ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( trionfo_t( 'Le menu', 'Menu' ) ); ?></a>
			<a href="<?php echo esc_url( $home . '#restaurant' ); ?>"><?php echo esc_html( trionfo_t( 'Le restaurant', 'The restaurant' ) ); ?></a>
			<a href="<?php echo esc_url( $home . '#contact' ); ?>"><?php echo esc_html( trionfo_t( 'Info', 'Info' ) ); ?></a>
			<span class="lang-switch" role="group" aria-label="<?php echo esc_attr( trionfo_t( 'Langue', 'Language' ) ); ?>">
				<?php if ( trionfo_is_en() ) : ?>
					<a href="<?php echo esc_url( trionfo_alt_url() ); ?>" lang="fr" hreflang="fr" aria-label="Version française">FR</a><span aria-hidden="true">/</span><span class="lang-switch__current" lang="en" aria-current="true">EN</span>
				<?php else : ?>
					<span class="lang-switch__current" lang="fr" aria-current="true">FR</span><span aria-hidden="true">/</span><a href="<?php echo esc_url( trionfo_alt_url() ); ?>" lang="en" hreflang="en" aria-label="English version">EN</a>
				<?php endif; ?>
			</span>
			<a class="site-nav__phone btn-outline" href="tel:<?php echo esc_attr( $i['phone_e164'] ); ?>" aria-label="<?php echo esc_attr( trionfo_t( 'Nous contacter par téléphone au ', 'Contact us by phone on ' ) . $i['phone'] ); ?>"><?php echo trionfo_phone_icon(); ?><span><?php echo esc_html( trionfo_t( 'Nous contacter', 'Contact us' ) ); ?></span></a>
		</nav>
	</div>
