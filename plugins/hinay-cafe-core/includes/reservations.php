<?php
/**
 * Reservation form, validation, storage, email and webhook.
 *
 * @package hinay-cafe-core
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const HINAY_OPEN       = '08:00';
const HINAY_LAST_SEAT  = '20:00';
const HINAY_MAX_GUESTS = 12;
const HINAY_MAX_DAYS   = 90;
const HINAY_HOURLY_CAP = 5;

/** Largest party the form accepts, editable under Settings > Hinay Café. */
function hinay_max_guests() {
	$saved = (int) get_option( 'hinay_max_guests' );
	return $saved > 0 ? $saved : HINAY_MAX_GUESTS;
}

/** Register the private reservation post type. */
function hinay_register_reservations() {
	register_post_type( 'hinay_reservation', array(
		'labels'       => array(
			'name'          => __( 'Reservations', 'hinay-cafe-core' ),
			'singular_name' => __( 'Reservation', 'hinay-cafe-core' ),
			'edit_item'     => __( 'Reservation', 'hinay-cafe-core' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title' ),
		// Only editors and administrators may see guest details.
		'capabilities' => array(
			'edit_post'          => 'edit_others_posts',
			'read_post'          => 'edit_others_posts',
			'delete_post'        => 'edit_others_posts',
			'edit_posts'         => 'edit_others_posts',
			'edit_others_posts'  => 'edit_others_posts',
			'delete_posts'       => 'edit_others_posts',
			'publish_posts'      => 'edit_others_posts',
			'read_private_posts' => 'edit_others_posts',
			'create_posts'       => 'do_not_allow',
		),
		'map_meta_cap' => false,
	) );
}
add_action( 'init', 'hinay_register_reservations' );

/**
 * Check submitted values.
 *
 * @param array  $input Raw, unslashed form values.
 * @param string $today Today's date (Y-m-d) in the site's time zone.
 * @return array { data: clean values, errors: list of field names }
 */
function hinay_validate_reservation( array $input, $today ) {
	$get  = function ( $key ) use ( $input ) {
		return isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? $input[ $key ] : '';
	};
	$data = array(
		'name'   => sanitize_text_field( $get( 'name' ) ),
		'email'  => sanitize_email( $get( 'email' ) ),
		'date'   => sanitize_text_field( $get( 'date' ) ),
		'time'   => sanitize_text_field( $get( 'time' ) ),
		'guests' => (int) $get( 'guests' ),
		'notes'  => sanitize_textarea_field( $get( 'notes' ) ),
	);

	$errors = array();
	if ( '' === $data['name'] || mb_strlen( $data['name'] ) > 80 ) {
		$errors[] = 'name';
	}
	if ( ! is_email( $data['email'] ) ) {
		$errors[] = 'email';
	}
	$date   = DateTime::createFromFormat( '!Y-m-d', $data['date'] );
	$latest = ( new DateTime( $today ) )->modify( '+' . HINAY_MAX_DAYS . ' days' )->format( 'Y-m-d' );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $data['date'] || $data['date'] < $today || $data['date'] > $latest ) {
		$errors[] = 'date';
	}
	if ( ! preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $data['time'] ) || $data['time'] < HINAY_OPEN || $data['time'] > HINAY_LAST_SEAT ) {
		$errors[] = 'time';
	}
	if ( $data['guests'] < 1 || $data['guests'] > hinay_max_guests() ) {
		$errors[] = 'guests';
	}
	if ( mb_strlen( $data['notes'] ) > 500 ) {
		$errors[] = 'notes';
	}

	return array( 'data' => $data, 'errors' => $errors );
}

/**
 * Send the visitor back to the form with a status code.
 *
 * @param string $status ok, invalid, expired, limit or failed.
 */
function hinay_redirect( $status ) {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'reservation', $status, $back ) . '#reserve' );
	exit;
}

/** Handle a submitted reservation form. */
function hinay_handle_reservation() {
	if ( ! isset( $_POST['hinay_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hinay_nonce'] ) ), 'hinay_reserve' ) ) {
		hinay_redirect( 'expired' );
	}
	// Honeypot: people never see this field, so a value means a bot.
	if ( ! empty( $_POST['website'] ) ) {
		hinay_redirect( 'ok' );
	}

	$result = hinay_validate_reservation( wp_unslash( $_POST ), wp_date( 'Y-m-d' ) );
	if ( $result['errors'] ) {
		hinay_redirect( 'invalid' );
	}

	// Limit repeat submissions. Only a hash of the address is stored, for one hour.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'hinay_rate_' . wp_hash( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= HINAY_HOURLY_CAP ) {
		hinay_redirect( 'limit' );
	}

	$data = $result['data'];
	$id   = wp_insert_post( array(
		'post_type'   => 'hinay_reservation',
		'post_status' => 'private',
		'post_title'  => $data['name'] . ' – ' . $data['date'] . ' ' . $data['time'],
	) );
	if ( ! $id || is_wp_error( $id ) ) {
		hinay_redirect( 'failed' );
	}
	foreach ( $data as $field => $value ) {
		update_post_meta( $id, '_hinay_' . $field, $value );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	hinay_notify( $id, $data );
	hinay_redirect( 'ok' );
}
add_action( 'admin_post_nopriv_hinay_reserve', 'hinay_handle_reservation' );
add_action( 'admin_post_hinay_reserve', 'hinay_handle_reservation' );

/**
 * Email the café and send the reservation to the automation webhook.
 *
 * @param int   $id   Reservation ID.
 * @param array $data Clean reservation values.
 */
function hinay_notify( $id, array $data ) {
	$to = get_option( 'hinay_notify_email' ) ? get_option( 'hinay_notify_email' ) : get_option( 'admin_email' );
	$body = sprintf(
		"Name: %s\nEmail: %s\nDate: %s\nTime: %s\nGuests: %d\nNotes: %s",
		$data['name'], $data['email'], $data['date'], $data['time'], $data['guests'], $data['notes']
	);
	wp_mail( $to, 'New reservation request: ' . $data['date'] . ' ' . $data['time'], $body );

	$webhook = get_option( 'hinay_webhook_url' );
	if ( ! $webhook ) {
		return;
	}
	$response = wp_safe_remote_post( $webhook, array(
		'timeout' => 5,
		'headers' => array( 'Content-Type' => 'application/json' ),
		'body'    => wp_json_encode( array_merge( array( 'id' => $id ), $data ) ),
	) );
	$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	update_post_meta( $id, '_hinay_webhook', ( $code >= 200 && $code < 300 ) ? 'sent' : 'failed' );
}

/**
 * Output the [hinay_reservation_form] shortcode.
 *
 * @return string Form HTML.
 */
function hinay_form_shortcode() {
	$messages = array(
		'ok'      => __( 'Thank you. Your request was received.', 'hinay-cafe-core' ),
		/* translators: %d: largest party size. */
		'invalid' => sprintf( __( 'Please check your details. Choose a time from 8:00 AM to 8:00 PM within the next 90 days, for up to %d guests.', 'hinay-cafe-core' ), hinay_max_guests() ),
		'expired' => __( 'The form expired. Please reload the page and try again.', 'hinay-cafe-core' ),
		'limit'   => __( 'Too many requests. Please try again in an hour.', 'hinay-cafe-core' ),
		'failed'  => __( 'Something went wrong. Please try again.', 'hinay-cafe-core' ),
	);
	$status = isset( $_GET['reservation'] ) ? sanitize_key( $_GET['reservation'] ) : '';
	$today  = wp_date( 'Y-m-d' );
	$latest = ( new DateTime( $today ) )->modify( '+' . HINAY_MAX_DAYS . ' days' )->format( 'Y-m-d' );

	ob_start();
	if ( isset( $messages[ $status ] ) ) {
		printf( '<p class="notice notice--%s" role="status">%s</p>', 'ok' === $status ? 'ok' : 'error', esc_html( $messages[ $status ] ) );
	}
	?>
	<form class="reserve-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="hinay_reserve">
		<?php wp_nonce_field( 'hinay_reserve', 'hinay_nonce' ); ?>
		<p class="hp" aria-hidden="true"><label><?php esc_html_e( 'Leave this empty', 'hinay-cafe-core' ); ?> <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
		<label><?php esc_html_e( 'Name', 'hinay-cafe-core' ); ?> <input type="text" name="name" maxlength="80" autocomplete="name" required></label>
		<label><?php esc_html_e( 'Email', 'hinay-cafe-core' ); ?> <input type="email" name="email" autocomplete="email" required></label>
		<label><?php esc_html_e( 'Date', 'hinay-cafe-core' ); ?> <input type="date" name="date" min="<?php echo esc_attr( $today ); ?>" max="<?php echo esc_attr( $latest ); ?>" required></label>
		<label><?php esc_html_e( 'Time', 'hinay-cafe-core' ); ?> <input type="time" name="time" min="<?php echo esc_attr( HINAY_OPEN ); ?>" max="<?php echo esc_attr( HINAY_LAST_SEAT ); ?>" required></label>
		<label><?php esc_html_e( 'Guests', 'hinay-cafe-core' ); ?> <input type="number" name="guests" min="1" max="<?php echo (int) hinay_max_guests(); ?>" value="2" required></label>
		<label class="full"><?php esc_html_e( 'Notes (optional)', 'hinay-cafe-core' ); ?> <textarea name="notes" rows="3" maxlength="500"></textarea></label>
		<button type="submit" class="btn full"><?php esc_html_e( 'Request a table', 'hinay-cafe-core' ); ?></button>
		<p class="full small"><?php esc_html_e( 'Demo site: please do not enter real personal details.', 'hinay-cafe-core' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'hinay_reservation_form', 'hinay_form_shortcode' );

/**
 * Reservation list columns.
 *
 * @param array $columns Default columns.
 * @return array
 */
function hinay_columns( $columns ) {
	return array(
		'cb'      => $columns['cb'],
		'title'   => __( 'Reservation', 'hinay-cafe-core' ),
		'email'   => __( 'Email', 'hinay-cafe-core' ),
		'guests'  => __( 'Guests', 'hinay-cafe-core' ),
		'notes'   => __( 'Notes', 'hinay-cafe-core' ),
		'webhook' => __( 'Webhook', 'hinay-cafe-core' ),
		'date'    => __( 'Received', 'hinay-cafe-core' ),
	);
}
add_filter( 'manage_hinay_reservation_posts_columns', 'hinay_columns' );

/**
 * Fill the reservation list columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Reservation ID.
 */
function hinay_column_value( $column, $post_id ) {
	if ( in_array( $column, array( 'email', 'guests', 'notes', 'webhook' ), true ) ) {
		$value = get_post_meta( $post_id, '_hinay_' . $column, true );
		echo esc_html( $value ? $value : '—' );
	}
}
add_action( 'manage_hinay_reservation_posts_custom_column', 'hinay_column_value', 10, 2 );
