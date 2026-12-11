<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
	<div class="wrap hero hero--compact">
		<h1 class="hero__title hero__title--md"><?php the_title(); ?></h1>
	</div>
</header>
<main id="contenu" class="wrap-narrow prose">
	<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer(); ?>
