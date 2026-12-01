<?php
/**
 * Menu board grouped by category, fed by the Hinay Café Core plugin.
 *
 * @package hinay-cafe
 */

$hinay_groups = hinay_group_menu( hinay_menu_items() );
?>
<section class="menu-board" id="menu">
	<div class="wrap">
		<div class="menu-head">
			<h2><?php esc_html_e( 'On the menu', 'hinay-cafe' ); ?></h2>
			<?php if ( count( $hinay_groups ) > 1 ) : ?>
				<div class="filters" role="group" aria-label="<?php esc_attr_e( 'Filter the menu', 'hinay-cafe' ); ?>">
					<button type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'Everything', 'hinay-cafe' ); ?></button>
					<?php foreach ( $hinay_groups as $slug => $group ) : ?>
						<button type="button" data-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $group['name'] ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $hinay_groups ) : ?>
			<div class="menu-groups">
				<?php foreach ( $hinay_groups as $slug => $group ) : ?>
					<div class="menu-group" data-group="<?php echo esc_attr( $slug ); ?>">
						<h3><?php echo esc_html( $group['name'] ); ?></h3>
						<ul class="menu-list">
							<?php foreach ( $group['items'] as $item ) : ?>
								<li class="dish<?php echo $item['sold_out'] ? ' is-sold-out' : ''; ?>">
									<?php echo get_the_post_thumbnail( $item['id'], 'thumbnail', array( 'alt' => '' ) ); ?>
									<div class="dish-body">
										<div class="dish-line">
											<h4><?php echo esc_html( $item['name'] ); ?></h4>
											<span class="leader" aria-hidden="true"></span>
											<?php hinay_price_tag( $item ); ?>
										</div>
										<?php if ( '' !== $item['description'] ) : ?><p><?php echo esc_html( $item['description'] ); ?></p><?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'The menu is coming soon.', 'hinay-cafe' ); ?></p>
		<?php endif; ?>
	</div>
</section>
