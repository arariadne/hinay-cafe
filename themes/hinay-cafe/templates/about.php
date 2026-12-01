<?php
/**
 * Template Name: About page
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
			'lede'  => esc_html( has_excerpt() ? get_the_excerpt() : hinay_text( 'hinay_about_lede' ) ),
			'image' => get_post_thumbnail_id(),
			'scene' => 'table',
		)
	);
	?>
	<section class="about-story">
		<div class="wrap about-grid">
			<aside class="word" aria-label="<?php esc_attr_e( 'What the name means', 'hinay-cafe' ); ?>">
				<p class="word-term" lang="ceb">hinay</p>
				<p class="word-type"><?php esc_html_e( 'Cebuano, adjective', 'hinay-cafe' ); ?></p>
				<p class="word-meaning"><?php esc_html_e( 'Slow, gentle, unhurried.', 'hinay-cafe' ); ?></p>
				<p><span lang="ceb">“Hinay-hinay lang.”</span> <?php esc_html_e( 'Take it slow.', 'hinay-cafe' ); ?></p>
			</aside>
			<div class="entry">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;

$hinay_day = hinay_rows( hinay_text( 'hinay_about_day' ), 3 );
if ( $hinay_day ) :
	?>
	<section class="day-plan">
		<div class="wrap">
			<h2><?php esc_html_e( 'A day at Hinay', 'hinay-cafe' ); ?></h2>
			<ol class="day-list">
				<?php
				foreach ( $hinay_day as list( $time, $name, $note ) ) :
					$item = hinay_find_item( $name );
					?>
					<li>
						<span class="day-time"><?php echo esc_html( $time ); ?></span>
						<h3><?php echo esc_html( $name ); ?></h3>
						<p><?php echo esc_html( $note ); ?></p>
						<?php if ( $item ) { hinay_price_tag( $item ); } ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
	<?php
endif;

$hinay_values = hinay_rows( hinay_text( 'hinay_about_values' ), 2 );
if ( $hinay_values ) :
	?>
	<section class="values">
		<div class="wrap">
			<h2><?php esc_html_e( 'What we care about', 'hinay-cafe' ); ?></h2>
			<dl>
				<?php foreach ( $hinay_values as list( $title, $text ) ) : ?>
					<div><dt><?php echo esc_html( $title ); ?></dt><dd><?php echo esc_html( $text ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>
	<?php
endif;

get_template_part( 'template-parts/cta' );
get_footer();
