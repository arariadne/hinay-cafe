<?php
/**
 * One post in a list.
 *
 * @package hinay-cafe
 *
 * @var array $args feature: true to show the card large.
 */
?>
<article <?php post_class( empty( $args['feature'] ) ? 'post-card' : 'post-card is-feature' ); ?>>
	<a class="post-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?>
		<?php else : ?>
			<svg viewBox="0 0 300 200" focusable="false"><rect width="300" height="200" style="fill:var(--sage)"/><path d="M175 85h12a22 22 0 0 1 0 44h-18" fill="none" stroke="#f6c9a4" stroke-width="10"/><path d="M105 70h74v42a37 37 0 0 1-74 0z" fill="#f6c9a4"/></svg>
		<?php endif; ?>
	</a>
	<div>
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php the_excerpt(); ?>
	</div>
</article>
