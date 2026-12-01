<?php
/**
 * Small stand-ins for the WordPress functions the plugin calls, so its logic can be
 * tested with plain PHP. This is not a replacement for testing inside WordPress.
 */
error_reporting( E_ALL );
define( 'ABSPATH', '/' );
define( 'HOUR_IN_SECONDS', 3600 );
$S = array( 'posts' => array(), 'meta' => array(), 'opt' => array(), 'tr' => array(), 'hooks' => array(), 'mail' => array(), 'hook' => array(), 'terms' => array(), 'code' => 200, 'sc' => array(), 'routes' => array(), 'blocks' => array(), 'can' => true );

class Redirect extends Exception {}

function add_action( $hook, $callback, ...$rest ) { global $S; $S['hooks'][ $hook ][] = $callback; }
function add_filter( ...$a ) {}
function run( $hook ) { global $S; foreach ( $S['hooks'][ $hook ] ?? array() as $callback ) { $callback(); } }
function plugin_dir_path( $file ) { return dirname( $file ) . '/'; }
function register_activation_hook( $file, $callback ) { global $S; $S['hooks']['activate'][] = $callback; }
function register_deactivation_hook() {}
function register_post_type() {}
function register_taxonomy() {}
function register_setting() {}
function register_block_type( $path ) { global $S; $S['blocks'][] = $path; }
function register_rest_route( $space, $route, $args ) { global $S; $S['routes'][ $space . $route ] = $args; }
function rest_ensure_response( $data ) { return $data; }
function flush_rewrite_rules() {}
function add_meta_box() {}

function get_option( $key ) { global $S; return $S['opt'][ $key ] ?? ( 'admin_email' === $key ? 'admin@example.com' : false ); }
function update_option( $key, $value ) { global $S; $S['opt'][ $key ] = $value; }
function get_posts( $args ) {
	global $S;
	$found = array_filter( $S['posts'], function ( $post ) use ( $args, $S ) {
		if ( $post->post_type !== $args['post_type'] ) { return false; }
		if ( empty( $args['tax_query'] ) ) { return true; }
		return strtolower( $S['terms'][ $post->ID ] ?? '' ) === $args['tax_query'][0]['terms'];
	} );
	return array_values( $found );
}
function wp_insert_post( $data ) { global $S; $data['ID'] = count( $S['posts'] ) + 1; $S['posts'][ $data['ID'] ] = (object) $data; return $data['ID']; }
function get_the_title( $post ) { return $post->post_title; }
function get_the_terms( $id ) { global $S; $name = $S['terms'][ $id ] ?? ''; return $name ? array( (object) array( 'slug' => strtolower( $name ), 'name' => $name ) ) : false; }
function wp_set_object_terms( $id, $term ) { global $S; $S['terms'][ $id ] = $term; }
function update_post_meta( $id, $key, $value ) { global $S; $S['meta'][ $id ][ $key ] = $value; }
function get_post_meta( $id, $key ) { global $S; return $S['meta'][ $id ][ $key ] ?? ''; }
function is_wp_error( $value ) { return 'ERR' === $value; }
function current_user_can() { global $S; return $S['can']; }

function __( $text ) { return $text; }
function esc_html( $text ) { return htmlspecialchars( (string) $text ); }
function esc_attr( $text ) { return esc_html( $text ); }
function esc_url( $text ) { return esc_html( $text ); }
function esc_html__( $text ) { return esc_html( $text ); }
function esc_html_e( $text ) { echo esc_html( $text ); }
function absint( $value ) { return abs( (int) $value ); }
function number_format_i18n( $number ) { return number_format( $number ); }
function wp_strip_all_tags( $text ) { return trim( strip_tags( (string) $text ) ); }
function sanitize_text_field( $text ) { return trim( preg_replace( '/\s+/', ' ', strip_tags( $text ) ) ); }
function sanitize_textarea_field( $text ) { return trim( strip_tags( $text ) ); }
function sanitize_email( $text ) { return filter_var( $text, FILTER_SANITIZE_EMAIL ); }
function is_email( $text ) { return (bool) filter_var( $text, FILTER_VALIDATE_EMAIL ); }
function sanitize_key( $text ) { return preg_replace( '/[^a-z0-9_-]/', '', strtolower( $text ) ); }
function wp_unslash( $value ) { return $value; }
function wp_verify_nonce( $nonce ) { return 'good' === $nonce; }
function wp_hash( $text ) { return md5( $text ); }
function get_transient( $key ) { global $S; return $S['tr'][ $key ] ?? false; }
function set_transient( $key, $value ) { global $S; $S['tr'][ $key ] = $value; }
function wp_get_referer() { return 'https://x.test/'; }
function home_url( $path = '' ) { return 'https://x.test' . $path; }
function admin_url() { return '#'; }
function add_query_arg( $key, $value, $url ) { return $url . "?$key=$value"; }
function wp_safe_redirect( $url ) { throw new Redirect( $url ); }
function wp_date( $format ) { return date( $format ); }
function wp_mail( ...$args ) { global $S; $S['mail'][] = $args; return true; }
function wp_safe_remote_post( $url, $args ) { global $S; $S['hook'][] = array( $url, $args ); return array(); }
function wp_remote_retrieve_response_code() { global $S; return $S['code']; }
function wp_json_encode( $data ) { return json_encode( $data ); }
function add_shortcode( $tag, $callback ) { global $S; $S['sc'][ $tag ] = $callback; }
function wp_nonce_field() { echo '<input type="hidden" name="hinay_nonce" value="good">'; }
function get_block_wrapper_attributes() { return 'class="wp-block-hinay-menu"'; }
