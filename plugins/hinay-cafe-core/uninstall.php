<?php
/**
 * Runs when the plugin is deleted. Removes settings and keeps menu items and reservations.
 *
 * @package hinay-cafe-core
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

foreach ( array( 'hinay_notify_email', 'hinay_webhook_url', 'hinay_max_guests', 'hinay_menu_seeded' ) as $hinay_option ) {
	delete_option( $hinay_option );
}
