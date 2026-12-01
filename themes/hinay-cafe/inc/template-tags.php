<?php
/**
 * Small helpers used by the templates.
 *
 * @package hinay-cafe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Navigation shown until a menu is assigned under Appearance > Menus. */
function hinay_default_menu() {
	$links = array(
		home_url( '/#menu' )    => __( 'Menu', 'hinay-cafe' ),
		home_url( '/#journal' ) => __( 'Journal', 'hinay-cafe' ),
		home_url( '/#visit' )   => __( 'Visit', 'hinay-cafe' ),
	);
	if ( ! wp_count_posts()->publish ) {
		unset( $links[ home_url( '/#journal' ) ] );
	}
	$about = get_page_by_path( 'about' );
	if ( $about && 'publish' === $about->post_status ) {
		$links[ get_permalink( $about ) ] = __( 'About', 'hinay-cafe' );
	}
	$current = $about && is_page( $about->ID ) ? get_permalink( $about ) : '';
	echo '<ul>';
	foreach ( $links as $url => $label ) {
		printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $url ), $url === $current ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</ul>';
}

/** Menu items from the plugin, or nothing if it is inactive. */
function hinay_menu_items() {
	static $items = null;
	if ( null === $items ) {
		$items = function_exists( 'hinay_get_menu' ) ? hinay_get_menu() : array();
	}
	return $items;
}

/**
 * Group menu items under their first category, keeping menu order.
 *
 * @param array $items Menu items.
 * @return array Slug => name and items.
 */
function hinay_group_menu( array $items ) {
	$groups = array();
	foreach ( $items as $item ) {
		$category = $item['categories'] ? $item['categories'][0] : array(
			'slug' => 'more',
			'name' => __( 'More', 'hinay-cafe' ),
		);
		$slug     = $category['slug'];
		if ( ! isset( $groups[ $slug ] ) ) {
			$groups[ $slug ] = array(
				'name'  => $category['name'],
				'items' => array(),
			);
		}
		$groups[ $slug ]['items'][] = $item;
	}
	return $groups;
}

/**
 * Print a price, or a sold-out label.
 *
 * @param array  $item  Menu item.
 * @param string $class Class for the price.
 */
function hinay_price_tag( array $item, $class = 'price' ) {
	if ( $item['sold_out'] ) {
		printf( '<span class="sold-out">%s</span>', esc_html__( 'Sold out today', 'hinay-cafe' ) );
	} elseif ( null !== $item['price'] ) {
		printf( '<span class="%s">%s</span>', esc_attr( $class ), esc_html( '₱' . number_format_i18n( $item['price'] ) ) );
	}
}

/**
 * Find a menu item by name, ignoring letter case.
 *
 * @param string $name Item name.
 * @return array|null
 */
function hinay_find_item( $name ) {
	foreach ( hinay_menu_items() as $item ) {
		if ( 0 === strcasecmp( trim( $name ), $item['name'] ) ) {
			return $item;
		}
	}
	return null;
}

/**
 * Split "A | B | C" lines from the Customizer into rows.
 *
 * @param string $text  One row per line.
 * @param int    $parts Number of columns.
 * @return array[] Rows that have every column filled.
 */
function hinay_rows( $text, $parts ) {
	$rows = array();
	foreach ( preg_split( '/\R/u', (string) $text ) as $line ) {
		$row = array_map( 'trim', explode( '|', $line, $parts ) );
		if ( count( $row ) === $parts && ! in_array( '', $row, true ) ) {
			$rows[] = $row;
		}
	}
	return $rows;
}

/** "December 1, 2026 in News, 1 minute read", already escaped. */
function hinay_post_meta_line() {
	$minutes = max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) );
	$line    = sprintf( '<time datetime="%s">%s</time>', esc_attr( get_the_date( 'c' ) ), esc_html( get_the_date() ) );
	$topics  = get_the_category_list( ', ' );
	if ( $topics ) {
		/* translators: %s: category links. */
		$line .= ' ' . sprintf( __( 'in %s', 'hinay-cafe' ), $topics );
	}
	/* translators: %s: minutes. */
	return $line . ', ' . sprintf( esc_html( _n( '%s minute read', '%s minute read', $minutes, 'hinay-cafe' ) ), esc_html( number_format_i18n( $minutes ) ) );
}
