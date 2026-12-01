<?php
/**
 * Title: Café announcement
 * Slug: hinay-cafe/announcement
 * Categories: featured
 * Description: A heading, short message and reservation button.
 */
?>
<!-- wp:group {"backgroundColor":"pandesal","style":{"spacing":{"padding":{"top":"32px","right":"32px","bottom":"32px","left":"32px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-pandesal-background-color has-background" style="padding-top:32px;padding-right:32px;padding-bottom:32px;padding-left:32px"><!-- wp:heading -->
<h2 class="wp-block-heading">New this week</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tell guests what is new, when it starts and why they should try it.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#reserve' ) ); ?>">Reserve a table</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
