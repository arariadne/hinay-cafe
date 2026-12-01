<?php
/**
 * Site footer.
 *
 * @package hinay-cafe
 */

$hinay_author = wp_get_theme()->get( 'Author' );
$hinay_credit = hinay_text( 'hinay_credit_url' );
?>
</main>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<p class="footer-brand">Hinay Café</p>
			<p><?php esc_html_e( 'Hinay Café is a fictional business, created as a portfolio concept project.', 'hinay-cafe' ); ?></p>
		</div>
		<?php if ( ! is_front_page() ) : // The home page already has a Visit section. ?>
			<div><h2><?php esc_html_e( 'Opening hours', 'hinay-cafe' ); ?></h2><p class="lines hinay-hours"><?php echo esc_html( hinay_text( 'hinay_hours' ) ); ?></p></div>
			<div><h2><?php esc_html_e( 'Find us', 'hinay-cafe' ); ?></h2><p class="lines hinay-address"><?php echo esc_html( hinay_text( 'hinay_address' ) ); ?></p></div>
		<?php endif; ?>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'hinay-cafe' ); ?>">
			<h2><?php esc_html_e( 'Explore', 'hinay-cafe' ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1, 'fallback_cb' => 'hinay_default_menu' ) ); ?>
		</nav>
	</div>
	<div class="wrap footer-base">
		<p>
			<?php
			esc_html_e( 'A concept project by', 'hinay-cafe' );
			echo ' ';
			if ( $hinay_credit ) {
				printf( '<a href="%s">%s</a>', esc_url( $hinay_credit ), esc_html( $hinay_author ) );
			} else {
				echo esc_html( $hinay_author );
			}
			?>
		</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
