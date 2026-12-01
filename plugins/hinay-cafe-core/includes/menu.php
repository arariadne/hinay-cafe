<?php
/**
 * Menu items, categories, prices, availability and the menu block.
 *
 * @package hinay-cafe-core
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the menu post type and its categories. */
function hinay_register_menu() {
	register_post_type( 'hinay_menu', array(
		'labels'       => array(
			'name'          => __( 'Menu Items', 'hinay-cafe-core' ),
			'singular_name' => __( 'Menu Item', 'hinay-cafe-core' ),
			'add_new_item'  => __( 'Add New Menu Item', 'hinay-cafe-core' ),
			'edit_item'     => __( 'Edit Menu Item', 'hinay-cafe-core' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-coffee',
		'supports'     => array( 'title', 'excerpt', 'page-attributes' ),
	) );
	register_taxonomy( 'hinay_category', 'hinay_menu', array(
		'labels'            => array(
			'name'          => __( 'Menu Categories', 'hinay-cafe-core' ),
			'singular_name' => __( 'Menu Category', 'hinay-cafe-core' ),
		),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
	) );
}
add_action( 'init', 'hinay_register_menu' );

/** Add the price and availability box to the menu item screen. */
function hinay_price_box() {
	add_meta_box( 'hinay_price', __( 'Price and availability', 'hinay-cafe-core' ), 'hinay_price_box_html', 'hinay_menu', 'side' );
}
add_action( 'add_meta_boxes', 'hinay_price_box' );

/**
 * Meta box fields.
 *
 * @param WP_Post $post Menu item being edited.
 */
function hinay_price_box_html( $post ) {
	wp_nonce_field( 'hinay_save_price', 'hinay_price_nonce' );
	printf(
		'<p><label for="hinay_price_input">%s</label><input type="number" min="0" step="1" class="widefat" id="hinay_price_input" name="hinay_price" value="%s"></p>',
		esc_html__( 'Price in pesos', 'hinay-cafe-core' ),
		esc_attr( get_post_meta( $post->ID, '_hinay_price', true ) )
	);
	printf(
		'<p><label><input type="checkbox" name="hinay_sold_out" value="1"%s> %s</label></p>',
		get_post_meta( $post->ID, '_hinay_sold_out', true ) ? ' checked' : '',
		esc_html__( 'Sold out today', 'hinay-cafe-core' )
	);
}

/**
 * Save the meta box.
 *
 * @param int $post_id Menu item ID.
 */
function hinay_save_price( $post_id ) {
	if ( ! isset( $_POST['hinay_price_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hinay_price_nonce'] ) ), 'hinay_save_price' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['hinay_price'] ) ) {
		$price = sanitize_text_field( wp_unslash( $_POST['hinay_price'] ) );
		update_post_meta( $post_id, '_hinay_price', '' === $price ? '' : absint( $price ) );
	}
	update_post_meta( $post_id, '_hinay_sold_out', empty( $_POST['hinay_sold_out'] ) ? '' : '1' );
}
add_action( 'save_post_hinay_menu', 'hinay_save_price' );

/**
 * Published menu items in menu order. One source for the theme, block and REST endpoint.
 *
 * @param string $category Optional category slug.
 * @return array[] Items with id, name, description, price, sold_out and categories.
 */
function hinay_get_menu( $category = '' ) {
	$args = array(
		'post_type'   => 'hinay_menu',
		'post_status' => 'publish',
		'numberposts' => 100,
		'orderby'     => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	);
	if ( '' !== $category ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'hinay_category',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$items = array();
	foreach ( get_posts( $args ) as $post ) {
		$terms      = get_the_terms( $post->ID, 'hinay_category' );
		$categories = array();
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$categories[] = array(
					'slug' => $term->slug,
					'name' => html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ),
				);
			}
		}
		$price   = get_post_meta( $post->ID, '_hinay_price', true );
		$items[] = array(
			'id'          => $post->ID,
			'name'        => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'description' => wp_strip_all_tags( $post->post_excerpt ),
			'price'       => '' === $price ? null : (int) $price,
			'sold_out'    => (bool) get_post_meta( $post->ID, '_hinay_sold_out', true ),
			'categories'  => $categories,
		);
	}
	return $items;
}

/** Register the "Café menu" block from its block.json. */
function hinay_register_menu_block() {
	register_block_type( HINAY_PATH . 'blocks/menu' );
}
add_action( 'init', 'hinay_register_menu_block' );

/**
 * Show price and availability in the admin list.
 *
 * @param array $columns Default columns.
 * @return array
 */
function hinay_menu_columns( $columns ) {
	$date = isset( $columns['date'] ) ? $columns['date'] : '';
	unset( $columns['date'] );
	$columns['hinay_price'] = __( 'Price', 'hinay-cafe-core' );
	$columns['hinay_stock'] = __( 'Availability', 'hinay-cafe-core' );
	if ( $date ) {
		$columns['date'] = $date;
	}
	return $columns;
}
add_filter( 'manage_hinay_menu_posts_columns', 'hinay_menu_columns' );

/**
 * Fill the price and availability columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Menu item ID.
 */
function hinay_menu_column_value( $column, $post_id ) {
	if ( 'hinay_price' === $column ) {
		$price = get_post_meta( $post_id, '_hinay_price', true );
		echo '' === $price ? '—' : esc_html( '₱' . number_format_i18n( (int) $price ) );
	} elseif ( 'hinay_stock' === $column ) {
		echo get_post_meta( $post_id, '_hinay_sold_out', true ) ? esc_html__( 'Sold out', 'hinay-cafe-core' ) : esc_html__( 'Available', 'hinay-cafe-core' );
	}
}
add_action( 'manage_hinay_menu_posts_custom_column', 'hinay_menu_column_value', 10, 2 );

/**
 * Let the price column be sorted.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function hinay_menu_sortable_columns( $columns ) {
	$columns['hinay_price'] = 'hinay_price';
	return $columns;
}
add_filter( 'manage_edit-hinay_menu_sortable_columns', 'hinay_menu_sortable_columns' );

/**
 * Sort the admin list by numeric price.
 *
 * @param WP_Query $query Current query.
 */
function hinay_menu_sort_by_price( $query ) {
	if ( is_admin() && $query->is_main_query() && 'hinay_price' === $query->get( 'orderby' ) ) {
		$query->set( 'meta_key', '_hinay_price' );
		$query->set( 'orderby', 'meta_value_num' );
	}
}
add_action( 'pre_get_posts', 'hinay_menu_sort_by_price' );

/** Add sample dishes once, only if the menu is empty. */
function hinay_seed_menu() {
	if ( get_option( 'hinay_menu_seeded' ) || get_posts( array( 'post_type' => 'hinay_menu', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		return;
	}
	// category, name, description, price.
	$items = array(
		array( 'Coffee', 'Barako Brew', 'Strong, full-bodied black coffee.', 90 ),
		array( 'Coffee', 'Spanish Latte', 'Espresso with fresh and condensed milk.', 140 ),
		array( 'Coffee', 'Iced Muscovado Latte', 'Espresso, milk and muscovado syrup over ice.', 150 ),
		array( 'Non-coffee', 'Tablea Chocolate', 'Hot chocolate made from cacao tablets.', 120 ),
		array( 'Non-coffee', 'Calamansi Cooler', 'Fresh calamansi, honey and soda.', 100 ),
		array( 'Food', 'Ube Cheese Pandesal', 'Warm rolls with ube and melted cheese.', 85 ),
		array( 'Food', 'Banana Bread', 'Baked in thick slices, served warm.', 95 ),
		array( 'Food', 'Tuna Pesto Melt', 'Toasted sandwich with tuna, pesto and cheese.', 175 ),
	);
	foreach ( $items as $order => $item ) {
		$id = wp_insert_post( array(
			'post_type'    => 'hinay_menu',
			'post_status'  => 'publish',
			'post_title'   => $item[1],
			'post_excerpt' => $item[2],
			'menu_order'   => $order,
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_hinay_price', $item[3] );
			wp_set_object_terms( $id, $item[0], 'hinay_category' );
		}
	}
	update_option( 'hinay_menu_seeded', 1 );
}
