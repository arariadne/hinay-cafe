<?php
/**
 * Single page.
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
			'lede'  => has_excerpt() ? esc_html( get_the_excerpt() ) : '',
			'image' => get_post_thumbnail_id(),
			'scene' => 'calamansi',
		)
	);
	?>
	<article <?php post_class(); ?>>
		<div class="entry">
			<?php
			the_content();
			wp_link_pages();
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
