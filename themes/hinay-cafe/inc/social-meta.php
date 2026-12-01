<?php
/**
 * Description and link preview tags. Steps aside when an SEO plugin is active.
 *
 * @package hinay-cafe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Print the tags on the home page and single pages or posts. */
function hinay_social_meta() {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}
	if ( ! is_front_page() && ! is_singular() ) {
		return;
	}
	$description = hinay_text( 'hinay_intro' );
	$url         = home_url( '/' );
	$image       = get_theme_file_uri( 'screenshot.png' );
	if ( is_singular() && ! is_front_page() ) {
		$url = get_permalink();
		// Password-protected content must not leak into the preview.
		if ( ! post_password_required() ) {
			$excerpt     = wp_strip_all_tags( get_the_excerpt() );
			$description = $excerpt ? $excerpt : $description;
			$featured    = get_the_post_thumbnail_url( null, 'large' );
			$image       = $featured ? $featured : $image;
		}
	}
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	$tags = array(
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => $url,
		'og:image'       => $image,
	);
	foreach ( $tags as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'hinay_social_meta', 5 );
