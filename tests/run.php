<?php
/**
 * Plugin logic tests. Run: php tests/run.php
 */
require __DIR__ . '/stubs.php';
require dirname( __DIR__ ) . '/plugins/hinay-cafe-core/hinay-cafe-core.php';

$failures = 0;
function check( $condition, $label ) {
	global $failures;
	echo ( $condition ? 'pass ' : 'FAIL ' ) . $label . "\n";
	$failures += $condition ? 0 : 1;
}

// Menu.
run( 'activate' );
run( 'activate' );
check( 8 === count( $S['posts'] ), 'sample menu is added once (8 items)' );
check( 8 === count( hinay_get_menu() ), 'menu returns every item' );
check( 3 === count( hinay_get_menu( 'food' ) ), 'menu filters by category' );
check( array() === hinay_get_menu( 'none' ), 'unknown category is empty' );
check( 90 === hinay_get_menu()[0]['price'] && false === hinay_get_menu()[0]['sold_out'], 'item has a number price and is available' );

$_POST = array( 'hinay_price_nonce' => 'good', 'hinay_price' => '95', 'hinay_sold_out' => '1' );
hinay_save_price( 1 );
check( 95 === hinay_get_menu()[0]['price'] && true === hinay_get_menu()[0]['sold_out'], 'price and sold-out flag are saved' );
$_POST = array( 'hinay_price_nonce' => 'good', 'hinay_price' => '' );
hinay_save_price( 1 );
check( null === hinay_get_menu()[0]['price'] && false === hinay_get_menu()[0]['sold_out'], 'empty price stays empty, unchecked box clears flag' );
$_POST = array( 'hinay_price_nonce' => 'bad', 'hinay_price' => '1' );
hinay_save_price( 2 );
$S['can'] = false;
$_POST    = array( 'hinay_price_nonce' => 'good', 'hinay_price' => '1' );
hinay_save_price( 2 );
$S['can'] = true;
check( 140 === hinay_get_menu()[1]['price'], 'bad nonce or missing permission changes nothing' );

// REST and block.
run( 'rest_api_init' );
check( isset( $S['routes']['hinay/v1/menu']['permission_callback'] ), 'REST route is registered with a permission callback' );
$request = new class() { function get_param() { return 'coffee'; } };
check( 3 === count( hinay_rest_menu( $request ) ), 'REST returns the requested category' );
run( 'init' );
check( is_file( $S['blocks'][0] . '/block.json' ), 'block is registered from block.json' );
$S['posts'][1]->post_title = '<script>x</script>';
$attributes                = array( 'category' => 'coffee' );
ob_start();
require $S['blocks'][0] . '/render.php';
$html = ob_get_clean();
check( false === strpos( $html, '<script>' ) && false !== strpos( $html, 'Spanish Latte' ), 'block output is escaped' );

// Reservations.
$today = date( 'Y-m-d' );
$good  = array( 'name' => 'Ana', 'email' => 'ana@example.com', 'date' => $today, 'time' => '09:30', 'guests' => '2', 'notes' => '' );
check( ! hinay_validate_reservation( $good, $today )['errors'], 'valid request accepted' );
foreach ( array( 'name' => '', 'email' => 'nope', 'date' => '2020-01-01', 'time' => '07:59', 'guests' => '13', 'notes' => str_repeat( 'a', 501 ) ) as $key => $value ) {
	check( array( $key ) === hinay_validate_reservation( array( $key => $value ) + $good, $today )['errors'], "bad $key rejected" );
}
$edges = array( array( 'date', '2027-13-40' ), array( 'date', date( 'Y-m-d', strtotime( '+91 days' ) ) ), array( 'time', '20:01' ), array( 'guests', '0' ), array( 'name', array( 'x' ) ) );
foreach ( $edges as list( $key, $value ) ) {
	check( in_array( $key, hinay_validate_reservation( array( $key => $value ) + $good, $today )['errors'], true ), "edge case $key " . json_encode( $value ) );
}
check( ! hinay_validate_reservation( array( 'name' => str_repeat( 'ñ', 80 ) ) + $good, $today )['errors'], '80 accented characters are accepted' );
$S['opt']['hinay_max_guests'] = 20;
check( ! hinay_validate_reservation( array( 'guests' => '20' ) + $good, $today )['errors'] && false !== strpos( hinay_form_shortcode(), 'max="20"' ), 'party size follows the setting' );
unset( $S['opt']['hinay_max_guests'] );

function send( $post ) {
	$_POST = $post;
	try {
		hinay_handle_reservation();
	} catch ( Redirect $redirect ) {
		return preg_replace( '/.*=(\w+)#.*/', '$1', $redirect->getMessage() );
	}
}
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';
$before                 = count( $S['posts'] );
$post                   = $good + array( 'hinay_nonce' => 'good' );
check( 'expired' === send( $good ), 'missing nonce blocked' );
check( 'ok' === send( $post + array( 'website' => 'spam' ) ) && count( $S['posts'] ) === $before, 'honeypot stores nothing' );
check( 'invalid' === send( array( 'email' => 'bad' ) + $post ) && count( $S['posts'] ) === $before, 'invalid request stores nothing' );
check( 'ok' === send( $post ) && count( $S['posts'] ) === $before + 1 && 1 === count( $S['mail'] ) && ! $S['hook'], 'saved and emailed, no webhook when unset' );
$S['opt']['hinay_webhook_url'] = 'https://hooks.example.com/x';
send( $post );
check( 'Ana' === json_decode( $S['hook'][0][1]['body'], true )['name'] && 'sent' === get_post_meta( count( $S['posts'] ), '_hinay_webhook' ), 'webhook sends JSON' );
$S['code'] = 500;
send( $post );
check( 'failed' === get_post_meta( count( $S['posts'] ), '_hinay_webhook' ), 'webhook failure recorded, booking kept' );
send( $post );
send( $post );
check( 'limit' === send( $post ), 'sixth request in an hour is limited' );

echo "failures: $failures\n";
exit( $failures ? 1 : 0 );
