<?php
/**
 * Header shared by inner pages.
 *
 * @package hinay-cafe
 *
 * @var array $args title, lede, image (attachment ID), scene and search.
 */

$hinay_head = wp_parse_args(
	$args,
	array(
		'title'  => '',
		'lede'   => '',
		'image'  => 0,
		'scene'  => '',
		'search' => false,
	)
);
$hinay_art  = $hinay_head['image'] || $hinay_head['scene'];

// The post meta line uses <time>, so allow it alongside the usual post markup.
$hinay_allowed         = wp_kses_allowed_html( 'post' );
$hinay_allowed['time'] = array( 'datetime' => true );
?>
<header class="page-head<?php echo $hinay_art ? ' has-art' : ''; ?>">
	<div class="wrap page-head-grid">
		<div class="head-text">
			<h1><?php echo wp_kses_post( $hinay_head['title'] ); ?></h1>
			<?php if ( $hinay_head['lede'] ) : ?><p class="lede"><?php echo wp_kses( $hinay_head['lede'], $hinay_allowed ); ?></p><?php endif; ?>
			<?php if ( $hinay_head['search'] ) { get_search_form(); } ?>
		</div>
		<?php if ( $hinay_art ) : ?>
			<div class="arch">
				<?php
				if ( $hinay_head['image'] ) {
					echo wp_get_attachment_image( $hinay_head['image'], 'large', false, array( 'class' => 'scene' ) );
				} else {
					get_template_part( 'template-parts/art', null, array( 'scene' => $hinay_head['scene'] ) );
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</header>
