<?php
/**
 * Closing invitation on inner pages.
 *
 * @package hinay-cafe
 */
?>
<aside class="cta">
	<div class="wrap cta-inner">
		<h2><?php esc_html_e( 'Come sit for a while.', 'hinay-cafe' ); ?></h2>
		<div class="actions">
			<a class="btn btn--peach" href="<?php echo esc_url( home_url( '/#reserve' ) ); ?>"><?php esc_html_e( 'Reserve a table', 'hinay-cafe' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/#menu' ) ); ?>"><?php esc_html_e( 'See the menu', 'hinay-cafe' ); ?></a>
		</div>
	</div>
</aside>
