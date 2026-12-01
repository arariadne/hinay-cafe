<?php
/**
 * Home page: each section lives in template-parts/.
 *
 * @package hinay-cafe
 */

get_header();
foreach ( array( 'hero', 'menu', 'story', 'journal', 'visit', 'reserve' ) as $hinay_section ) {
	get_template_part( 'template-parts/' . $hinay_section );
}
get_footer();
