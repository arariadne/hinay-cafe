<?php
/**
 * Document head and site navigation.
 *
 * @package hinay-cafe
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'hinay-cafe' ); ?></a>
<header class="site-header">
	<div class="wrap header-inner">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Hinay Café</a>
		<?php endif; ?>
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><?php esc_html_e( 'Browse', 'hinay-cafe' ); ?></button>
		<nav class="nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'hinay-cafe' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => 'hinay_default_menu' ) ); ?>
			<a class="btn" href="<?php echo esc_url( home_url( '/#reserve' ) ); ?>"><?php esc_html_e( 'Reserve a table', 'hinay-cafe' ); ?></a>
		</nav>
	</div>
</header>
<main id="main">
