<?php
/**
 * The header for The Post theme.
 *
 * @package ThePost
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'thepost' ); ?></a>

<header class="site-header">
	<div class="container site-header__row">

		<div class="site-header__logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>

		<button class="menu-toggle" aria-expanded="false" aria-controls="primary-nav">
			<span aria-hidden="true">&#9776;</span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'thepost' ); ?></span>
		</button>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'thepost' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) );
			} else {
				thepost_default_menu();
			}
			?>
		</nav>

		<div class="site-header__actions">
			<?php thepost_language_switch(); ?>
		</div>

	</div>
</header>

<main id="main">
