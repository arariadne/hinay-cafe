<?php
/**
 * Single blog post.
 *
 * @package hinay-cafe
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part(
		'template-parts/page-header',
		null,
		array(
			'title' => get_the_title(),
			'lede'  => hinay_post_meta_line(),
		)
	);
	?>
	<article <?php post_class(); ?>>
		<div class="entry">
			<?php if ( has_post_thumbnail() ) : ?><figure class="featured"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
			<?php
			the_content();
			wp_link_pages();
			the_post_navigation(
				array(
					'prev_text' => '<span>' . esc_html__( 'Older story', 'hinay-cafe' ) . '</span> %title',
					'next_text' => '<span>' . esc_html__( 'Newer story', 'hinay-cafe' ) . '</span> %title',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
	get_template_part( 'template-parts/related' );
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
