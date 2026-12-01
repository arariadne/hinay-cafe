<?php
/**
 * Reservation form from the plugin.
 *
 * @package hinay-cafe
 */
?>
<section class="reserve" id="reserve">
	<div class="wrap reserve-grid">
		<div>
			<h2><?php esc_html_e( 'Save a table', 'hinay-cafe' ); ?></h2>
			<p><?php esc_html_e( 'Tell us when you are coming and how many are joining you.', 'hinay-cafe' ); ?></p>
		</div>
		<div class="reserve-card">
			<?php
			if ( shortcode_exists( 'hinay_reservation_form' ) ) {
				echo do_shortcode( '[hinay_reservation_form]' );
			} else {
				echo '<p>' . esc_html__( 'Online reservations are not available yet.', 'hinay-cafe' ) . '</p>';
			}
			?>
		</div>
	</div>
</section>
