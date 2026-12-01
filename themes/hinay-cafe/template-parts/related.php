<?php
/**
 * Up to three other posts, shown under a post.
 *
 * @package hinay-cafe
 */

$hinay_more = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( $hinay_more->have_posts() ) :
	?>
	<section class="journal related">
		<div class="wrap">
			<h2><?php esc_html_e( 'Keep reading', 'hinay-cafe' ); ?></h2>
			<div class="posts">
				<?php
				while ( $hinay_more->have_posts() ) :
					$hinay_more->the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>
		</div>
	</section>
	<?php
endif;
wp_reset_postdata();
