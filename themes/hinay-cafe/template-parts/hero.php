<?php
/**
 * Hero: a café window that changes with the time of day.
 *
 * @package hinay-cafe
 */

$hinay_moments = array(
	'morning'   => __( 'Morning', 'hinay-cafe' ),
	'afternoon' => __( 'Afternoon', 'hinay-cafe' ),
	'evening'   => __( 'Evening', 'hinay-cafe' ),
);
?>
<section class="hero">
	<div class="wrap hero-grid">
		<div>
			<h1><?php echo esc_html( hinay_text( 'hinay_headline' ) ); ?></h1>
			<p class="lede"><?php echo esc_html( hinay_text( 'hinay_intro' ) ); ?></p>
			<div class="actions">
				<a class="btn" href="#reserve"><?php esc_html_e( 'Reserve a table', 'hinay-cafe' ); ?></a>
				<a class="btn btn--line" href="#menu"><?php esc_html_e( 'See the menu', 'hinay-cafe' ); ?></a>
			</div>
			<p class="status" role="status" data-open="<?php echo esc_attr( hinay_text( 'hinay_open' ) ); ?>" data-close="<?php echo esc_attr( hinay_text( 'hinay_close' ) ); ?>" hidden></p>
		</div>
		<figure class="window" data-moment="morning">
			<svg class="scene" viewBox="0 0 400 440" aria-hidden="true" focusable="false">
				<rect class="sky" width="400" height="440"/>
				<g class="stars" fill="#f4efe0">
					<circle cx="80" cy="120" r="3"/><circle cx="140" cy="66" r="2"/><circle cx="168" cy="132" r="2.5"/><circle cx="105" cy="205" r="2"/><circle cx="330" cy="190" r="2.5"/>
				</g>
				<circle class="sun" cx="200" cy="140" r="46"/>
				<path d="M0 300q70-62 150-22t140-6q55-34 110-10v178H0z" fill="#5f8a6b"/>
				<path d="M200 0v322M0 190h400" stroke="#254236" stroke-width="8" opacity=".35"/>
				<rect y="350" width="400" height="90" fill="#7a4a35"/>
				<rect y="350" width="400" height="12" fill="#965f45"/>
				<g class="drink drink--morning">
					<g fill="none" stroke="#fffdf9" stroke-width="7" stroke-linecap="round">
						<path class="steam" d="M165 224c-18-20 18-30 0-56"/><path class="steam" d="M200 220c-18-20 18-30 0-56"/><path class="steam" d="M235 224c-18-20 18-30 0-56"/>
					</g>
					<path d="M260 268h16a32 32 0 0 1 0 64h-26" fill="none" style="stroke:var(--clay)" stroke-width="15"/>
					<path d="M132 244h136v62a68 68 0 0 1-136 0z" style="fill:var(--clay)"/>
					<ellipse cx="200" cy="246" rx="68" ry="9" fill="#2a1a22"/>
					<rect x="115" y="368" width="170" height="13" rx="6.5" fill="#fffdf9"/>
				</g>
				<g class="drink drink--afternoon">
					<path d="M232 150l-22 90" style="stroke:var(--clay)" stroke-width="11" stroke-linecap="round"/>
					<path d="M140 210h120l-14 165a14 14 0 0 1-14 13h-64a14 14 0 0 1-14-13z" fill="#fffdf9" opacity=".55"/>
					<path d="M146 262h108l-10 112a8 8 0 0 1-8 7h-72a8 8 0 0 1-8-7z" fill="#c98f5a"/>
					<path d="M150 300q25-14 50 0t50 0l-6 74a8 8 0 0 1-8 7h-72a8 8 0 0 1-8-7z" fill="#8a5330"/>
					<g fill="#fffdf9" opacity=".75"><rect x="160" y="238" width="36" height="36" rx="7" transform="rotate(-12 178 256)"/><rect x="204" y="246" width="34" height="34" rx="7" transform="rotate(16 221 263)"/></g>
				</g>
				<g class="drink drink--evening">
					<g fill="none" stroke="#f4efe0" stroke-width="7" stroke-linecap="round">
						<path class="steam" d="M175 210c-18-20 18-30 0-56"/><path class="steam" d="M225 210c-18-20 18-30 0-56"/>
					</g>
					<path d="M258 266h14a34 34 0 0 1 0 68h-16" fill="none" stroke="#f6c9a4" stroke-width="16"/>
					<path d="M135 240h126v120a24 24 0 0 1-24 24h-78a24 24 0 0 1-24-24z" fill="#f6c9a4"/>
					<ellipse cx="198" cy="242" rx="63" ry="10" fill="#5a2f22"/>
					<rect x="172" y="229" width="22" height="17" rx="5" fill="#fffdf9"/><rect x="204" y="232" width="20" height="15" rx="5" fill="#fffdf9"/>
				</g>
			</svg>
			<div class="moments" role="group" aria-label="<?php esc_attr_e( 'Choose a time of day', 'hinay-cafe' ); ?>">
				<?php foreach ( $hinay_moments as $key => $label ) : ?>
					<button type="button" data-show="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo 'morning' === $key ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>
			<figcaption aria-live="polite">
				<?php
				foreach ( $hinay_moments as $key => $label ) :
					$hinay_title = hinay_text( "hinay_{$key}_title" );
					$hinay_pick  = hinay_find_item( $hinay_title );
					?>
					<p class="moment-text" data-text="<?php echo esc_attr( $key ); ?>"<?php echo 'morning' === $key ? '' : ' hidden'; ?>>
						<strong>
							<?php
							echo esc_html( $hinay_title );
							if ( $hinay_pick ) {
								hinay_price_tag( $hinay_pick, 'pick-price' );
							}
							?>
						</strong>
						<?php echo esc_html( hinay_text( "hinay_{$key}_text" ) ); ?>
					</p>
				<?php endforeach; ?>
			</figcaption>
		</figure>
	</div>
</section>
