<?php
/**
 * Latest three posts. Hidden when there are none.
 *
 * @package hinay-cafe
 */

$hinay_posts = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( $hinay_posts->have_posts() ) :
	?>
	<section class="journal" id="journal">
		<div class="wrap">
			<h2><?php esc_html_e( 'News from the counter', 'hinay-cafe' ); ?></h2>
			<div class="posts">
				<?php
				while ( $hinay_posts->have_posts() ) :
					$hinay_posts->the_post();
					get_template_part( 'template-parts/post-card' );
				endwhile;
				?>
			</div>
		</div>
	</section>
	<?php
endif;
wp_reset_postdata();
