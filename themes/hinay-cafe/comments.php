<?php
/**
 * Comment list and form.
 *
 * @package hinay-cafe
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			/* translators: %s: number of comments. */
			printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'hinay-cafe' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?></ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() ) : ?>
		<p><?php esc_html_e( 'Comments are closed.', 'hinay-cafe' ); ?></p>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
