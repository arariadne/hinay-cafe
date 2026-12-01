<?php
/**
 * Public, read-only menu endpoint: /wp-json/hinay/v1/menu
 *
 * @package hinay-cafe-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the route. */
function hinay_register_rest_routes() {
	register_rest_route(
		'hinay/v1',
		'/menu',
		array(
			'methods'             => 'GET',
			'callback'            => 'hinay_rest_menu',
			// The menu is already public on the website, so no login is required.
			'permission_callback' => '__return_true',
			'args'                => array(
				'category' => array(
					'description'       => __( 'Category slug to filter by.', 'hinay-cafe-core' ),
					'type'              => 'string',
					'default'           => '',
					'validate_callback' => 'rest_validate_request_arg',
					'sanitize_callback' => 'sanitize_key',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'hinay_register_rest_routes' );

/**
 * Return menu items.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function hinay_rest_menu( $request ) {
	return rest_ensure_response( hinay_get_menu( (string) $request->get_param( 'category' ) ) );
}
