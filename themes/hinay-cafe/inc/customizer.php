<?php
/**
 * Editable content under Appearance > Customize > Café content.
 *
 * @package hinay-cafe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Setting key => label, control type, default and optional section. */
function hinay_fields() {
	return array(
		'hinay_headline'         => array( __( 'Headline', 'hinay-cafe' ), 'text', __( 'Slow mornings, good coffee.', 'hinay-cafe' ) ),
		'hinay_intro'            => array( __( 'Intro', 'hinay-cafe' ), 'textarea', __( 'A neighborhood café for unhurried cups, warm bread and long conversations.', 'hinay-cafe' ) ),
		'hinay_morning_title'    => array( __( 'Morning pick', 'hinay-cafe' ), 'text', __( 'Barako Brew', 'hinay-cafe' ) ),
		'hinay_morning_text'     => array( __( 'Morning note', 'hinay-cafe' ), 'textarea', __( 'Start strong, with ube cheese pandesal while it is still warm.', 'hinay-cafe' ) ),
		'hinay_afternoon_title'  => array( __( 'Afternoon pick', 'hinay-cafe' ), 'text', __( 'Iced Muscovado Latte', 'hinay-cafe' ) ),
		'hinay_afternoon_text'   => array( __( 'Afternoon note', 'hinay-cafe' ), 'textarea', __( 'Cool down over ice and stay until the heat passes.', 'hinay-cafe' ) ),
		'hinay_evening_title'    => array( __( 'Evening pick', 'hinay-cafe' ), 'text', __( 'Tablea Chocolate', 'hinay-cafe' ) ),
		'hinay_evening_text'     => array( __( 'Evening note', 'hinay-cafe' ), 'textarea', __( 'Thick, warm cacao for the last long conversation of the day.', 'hinay-cafe' ) ),
		'hinay_story'            => array( __( 'Our story', 'hinay-cafe' ), 'textarea', __( '“Hinay” is Cebuano for slow. We imagined a place where nobody rushes you out of your seat.', 'hinay-cafe' ) ),
		'hinay_hours'            => array( __( 'Opening hours (shown text)', 'hinay-cafe' ), 'textarea', "Monday to Sunday\n8:00 AM – 9:00 PM" ),
		'hinay_open'             => array( __( 'Opens at (for the open sign)', 'hinay-cafe' ), 'time', '08:00' ),
		'hinay_close'            => array( __( 'Closes at (for the open sign)', 'hinay-cafe' ), 'time', '21:00' ),
		'hinay_address'          => array( __( 'Address', 'hinay-cafe' ), 'textarea', "Sample address\nCebu, Philippines" ),
		'hinay_credit_url'       => array( __( 'Your portfolio link (footer credit)', 'hinay-cafe' ), 'url', '' ),
		'hinay_about_lede'       => array( __( 'Introduction', 'hinay-cafe' ), 'textarea', __( 'A small café in Cebu built around one idea: good things are worth slowing down for.', 'hinay-cafe' ), 'hinay_about' ),
		'hinay_about_day'        => array( __( 'A day at Hinay (one per line: time | menu item | note)', 'hinay-cafe' ), 'textarea', "8:00 AM | Barako Brew | The doors open and the first cups go out strong and black.\n12:00 PM | Tuna Pesto Melt | Lunch arrives toasted, and nobody hurries it.\n3:00 PM | Iced Muscovado Latte | Merienda time, and the best answer to a warm afternoon.\n7:00 PM | Tablea Chocolate | Thick cacao for the last long conversation.", 'hinay_about' ),
		'hinay_about_values'     => array( __( 'What we care about (one per line: title | text)', 'hinay-cafe' ), 'textarea', "Stay as long as you like | One cup holds your table. Bring a book, a friend or your laptop.\nFlavors from home | Barako, tablea, ube, muscovado and calamansi shape the menu.\nMade when you order | Coffee is brewed one cup at a time, and bread comes out warm.", 'hinay_about' ),
	);
}

function hinay_text( $key ) {
	$fields = hinay_fields();
	return get_theme_mod( $key, $fields[ $key ][2] );
}

/**
 * Pick the cleaner for a control type.
 *
 * @param string $type Control type.
 * @return string Function name.
 */
function hinay_sanitizer( $type ) {
	$map = array(
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'esc_url_raw',
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : 'sanitize_text_field';
}

/**
 * Show edit shortcuts in the preview and update text without reloading the page.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function hinay_partials( $wp_customize ) {
	if ( ! isset( $wp_customize->selective_refresh ) ) {
		return;
	}
	$selectors = array(
		'hinay_headline' => '.hero h1',
		'hinay_intro'    => '.hero .lede',
		'hinay_story'    => '.story-text',
		'hinay_hours'    => '.hinay-hours',
		'hinay_address'  => '.hinay-address',
	);
	foreach ( $selectors as $key => $selector ) {
		$wp_customize->get_setting( $key )->transport = 'postMessage';
		$wp_customize->selective_refresh->add_partial(
			$key,
			array(
				'selector'        => $selector,
				'render_callback' => function () use ( $key ) {
					return esc_html( hinay_text( $key ) );
				},
			)
		);
	}
}

/**
 * Register the Customizer section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function hinay_customize( $wp_customize ) {
	$wp_customize->add_section( 'hinay_content', array( 'title' => __( 'Café content', 'hinay-cafe' ), 'priority' => 30 ) );
	$wp_customize->add_section( 'hinay_about', array( 'title' => __( 'About page', 'hinay-cafe' ), 'priority' => 31 ) );
	foreach ( hinay_fields() as $key => $field ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $field[2],
			'sanitize_callback' => hinay_sanitizer( $field[1] ),
		) );
		$wp_customize->add_control( $key, array( 'label' => $field[0], 'type' => $field[1], 'section' => isset( $field[3] ) ? $field[3] : 'hinay_content' ) );
	}
	$wp_customize->add_setting( 'hinay_story_photo', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'hinay_story_photo', array(
		'label'     => __( 'Story photo', 'hinay-cafe' ),
		'section'   => 'hinay_content',
		'mime_type' => 'image',
	) ) );
	hinay_partials( $wp_customize );
}
add_action( 'customize_register', 'hinay_customize' );
