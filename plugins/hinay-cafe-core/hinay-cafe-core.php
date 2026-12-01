<?php
/**
 * Plugin Name: Hinay Café Core
 * Description: Menu items, a menu block, a menu REST endpoint, table reservations and an automation webhook for the Hinay Café demo site.
 * Version: 1.1.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Elaisha Mae Arias
 * License: GPL-2.0-or-later
 * Text Domain: hinay-cafe-core
 *
 * @package hinay-cafe-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HINAY_PATH', plugin_dir_path( __FILE__ ) );

require HINAY_PATH . 'includes/menu.php';
require HINAY_PATH . 'includes/rest.php';
require HINAY_PATH . 'includes/reservations.php';
require HINAY_PATH . 'includes/settings.php';

/** Register content types and add sample dishes on first activation. */
function hinay_activate() {
	hinay_register_menu();
	hinay_register_reservations();
	hinay_seed_menu();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'hinay_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
