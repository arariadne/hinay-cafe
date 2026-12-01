<?php
/**
 * Page not found.
 *
 * @package hinay-cafe
 */

get_header();
get_template_part(
	'template-parts/page-header',
	null,
	array(
		'title'  => esc_html__( 'That page is not on the menu.', 'hinay-cafe' ),
		'lede'   => esc_html__( 'The address may be mistyped, or the page has moved. Search for it, or head back to the counter.', 'hinay-cafe' ),
		'scene'  => 'spill',
		'search' => true,
	)
);
?>
<div class="wrap listing">
	<div class="actions">
		<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'hinay-cafe' ); ?></a>
		<a class="btn btn--line" href="<?php echo esc_url( home_url( '/#menu' ) ); ?>"><?php esc_html_e( 'See the menu', 'hinay-cafe' ); ?></a>
	</div>
</div>
<?php
get_footer();
