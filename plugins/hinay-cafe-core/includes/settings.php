<?php
/**
 * Settings > Hinay Café.
 *
 * @package hinay-cafe-core
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the plugin options. */
function hinay_register_settings() {
	register_setting( 'hinay_settings', 'hinay_notify_email', array( 'sanitize_callback' => 'sanitize_email' ) );
	register_setting( 'hinay_settings', 'hinay_webhook_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
	register_setting( 'hinay_settings', 'hinay_max_guests', array( 'sanitize_callback' => 'absint' ) );
}
add_action( 'admin_init', 'hinay_register_settings' );

/** Add the settings screen. */
function hinay_settings_menu() {
	add_options_page( 'Hinay Café', 'Hinay Café', 'manage_options', 'hinay-cafe', 'hinay_settings_page' );
}
add_action( 'admin_menu', 'hinay_settings_menu' );

/** Print the settings screen. */
function hinay_settings_page() {
	?>
	<div class="wrap">
		<h1>Hinay Café</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'hinay_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="hinay_notify_email"><?php esc_html_e( 'Notification email', 'hinay-cafe-core' ); ?></label></th>
					<td><input type="email" class="regular-text" id="hinay_notify_email" name="hinay_notify_email" value="<?php echo esc_attr( get_option( 'hinay_notify_email' ) ); ?>">
					<p class="description"><?php esc_html_e( 'Leave empty to use the site admin email.', 'hinay-cafe-core' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="hinay_webhook_url"><?php esc_html_e( 'Automation webhook URL', 'hinay-cafe-core' ); ?></label></th>
					<td><input type="url" class="regular-text" id="hinay_webhook_url" name="hinay_webhook_url" value="<?php echo esc_attr( get_option( 'hinay_webhook_url' ) ); ?>">
					<p class="description"><?php esc_html_e( 'Each new reservation is posted here as JSON (n8n, Zapier and similar).', 'hinay-cafe-core' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="hinay_max_guests"><?php esc_html_e( 'Largest party size', 'hinay-cafe-core' ); ?></label></th>
					<td><input type="number" min="1" max="100" id="hinay_max_guests" name="hinay_max_guests" value="<?php echo (int) hinay_max_guests(); ?>">
					<p class="description"><?php esc_html_e( 'The most guests one online booking can include.', 'hinay-cafe-core' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
