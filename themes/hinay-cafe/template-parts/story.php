<?php
/**
 * Story, with an optional photo.
 *
 * @package hinay-cafe
 */

$hinay_photo = (int) get_theme_mod( 'hinay_story_photo', 0 );
?>
<section class="story" id="story">
	<div class="wrap story-grid<?php echo $hinay_photo ? ' has-photo' : ''; ?>">
		<div>
			<h2><?php esc_html_e( 'Why slow?', 'hinay-cafe' ); ?></h2>
			<div>
				<p class="story-text"><?php echo esc_html( hinay_text( 'hinay_story' ) ); ?></p>
				<?php
				$hinay_about = get_page_by_path( 'about' );
				if ( $hinay_about && 'publish' === $hinay_about->post_status ) :
					?>
					<p><a class="btn btn--line" href="<?php echo esc_url( get_permalink( $hinay_about ) ); ?>"><?php esc_html_e( 'Read about the café', 'hinay-cafe' ); ?></a></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $hinay_photo ) { echo wp_get_attachment_image( $hinay_photo, 'large' ); } ?>
	</div>
</section>
