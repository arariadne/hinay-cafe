<?php
/**
 * Front-end output of the Café menu block.
 *
 * @package hinay-cafe-core
 *
 * @var array $attributes Block attributes.
 */

$hinay_block_items = hinay_get_menu( isset( $attributes['category'] ) ? sanitize_key( $attributes['category'] ) : '' );
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! $hinay_block_items ) : ?>
		<p><?php esc_html_e( 'No menu items yet.', 'hinay-cafe-core' ); ?></p>
	<?php else : ?>
		<ul class="hinay-menu-list">
			<?php foreach ( $hinay_block_items as $hinay_item ) : ?>
				<li>
					<span class="hinay-menu-line">
						<strong><?php echo esc_html( $hinay_item['name'] ); ?></strong>
						<span class="hinay-menu-price">
							<?php
							if ( $hinay_item['sold_out'] ) {
								esc_html_e( 'Sold out today', 'hinay-cafe-core' );
							} elseif ( null !== $hinay_item['price'] ) {
								echo esc_html( '₱' . number_format_i18n( $hinay_item['price'] ) );
							}
							?>
						</span>
					</span>
					<?php if ( '' !== $hinay_item['description'] ) : ?>
						<span class="hinay-menu-note"><?php echo esc_html( $hinay_item['description'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
