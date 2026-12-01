<?php
/**
 * Fallback for the journal, archives and search results.
 *
 * @package hinay-cafe
 */

get_header();
global $wp_query;

if ( is_search() ) {
	/* translators: %s: search words. */
	$hinay_title = sprintf( esc_html__( 'Results for “%s”', 'hinay-cafe' ), esc_html( get_search_query() ) );
	/* translators: %s: number of results. */
	$hinay_lede = sprintf( esc_html( _n( '%s result found.', '%s results found.', $wp_query->found_posts, 'hinay-cafe' ) ), esc_html( number_format_i18n( $wp_query->found_posts ) ) );
} elseif ( is_archive() ) {
	$hinay_title = get_the_archive_title();
	$hinay_lede  = get_the_archive_description();
} else {
	$hinay_title = esc_html__( 'News from the counter', 'hinay-cafe' );
	$hinay_lede  = esc_html__( 'New drinks, kitchen notes and whatever else is worth slowing down for.', 'hinay-cafe' );
}

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'title'  => $hinay_title,
		'lede'   => wp_strip_all_tags( $hinay_lede ),
		'search' => is_search(),
	)
);
?>
<div class="wrap listing">
	<?php
	$hinay_categories = is_search() ? array() : get_categories();
	if ( count( $hinay_categories ) > 1 ) :
		?>
		<nav class="topics" aria-label="<?php esc_attr_e( 'Categories', 'hinay-cafe' ); ?>">
			<?php foreach ( $hinay_categories as $category ) : ?>
				<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"<?php echo is_category( $category->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $category->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<div class="posts">
			<?php
			$hinay_first = is_home() && ! is_paged();
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post-card', null, array( 'feature' => $hinay_first ) );
				$hinay_first = false;
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found. Try a shorter or different word.', 'hinay-cafe' ); ?></p>
		<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'hinay-cafe' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_template_part( 'template-parts/cta' );
get_footer();
