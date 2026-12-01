<?php
/**
 * Original illustrations shown inside the arched window on inner pages.
 *
 * @package hinay-cafe
 *
 * @var array $args scene: table, calamansi or spill.
 */

$hinay_scene = isset( $args['scene'] ) ? $args['scene'] : 'calamansi';
?>
<svg class="scene" viewBox="0 0 400 440" aria-hidden="true" focusable="false">
	<rect width="400" height="440" fill="<?php echo 'spill' === $hinay_scene ? '#4a2f55' : '#a9d8d2'; ?>"/>
	<circle cx="<?php echo 'spill' === $hinay_scene ? 290 : 110; ?>" cy="120" r="42" fill="<?php echo 'spill' === $hinay_scene ? '#f4efe0' : '#ffd25c'; ?>"/>
	<path d="M0 300q70-62 150-22t140-6q55-34 110-10v178H0z" fill="#5f8a6b"/>
	<path d="M200 0v322M0 190h400" stroke="#254236" stroke-width="8" opacity=".35"/>
	<rect y="340" width="400" height="100" fill="#7a4a35"/>
	<rect y="340" width="400" height="12" fill="#965f45"/>
	<?php if ( 'table' === $hinay_scene ) : // Two cups and warm pandesal: a long conversation. ?>
		<g fill="none" stroke="#fffdf9" stroke-width="6" stroke-linecap="round">
			<path class="steam" d="M88 258c-14-16 14-24 0-44"/><path class="steam" d="M312 258c-14-16 14-24 0-44"/>
		</g>
		<path d="M54 294h-8a22 22 0 0 0 0 44h14" fill="none" style="stroke:var(--clay)" stroke-width="11"/>
		<path d="M52 278h72v36a36 36 0 0 1-72 0z" style="fill:var(--clay)"/>
		<path d="M346 294h8a22 22 0 0 1 0 44h-14" fill="none" stroke="#f6c9a4" stroke-width="11"/>
		<path d="M276 278h72v36a36 36 0 0 1-72 0z" fill="#f6c9a4"/>
		<ellipse cx="88" cy="279" rx="36" ry="6" fill="#2a1a22"/><ellipse cx="312" cy="279" rx="36" ry="6" fill="#2a1a22"/>
		<ellipse cx="200" cy="362" rx="82" ry="14" fill="#fffdf9"/>
		<g fill="#e0a45c"><ellipse cx="166" cy="344" rx="32" ry="22"/><ellipse cx="234" cy="344" rx="32" ry="22"/></g>
		<ellipse cx="200" cy="328" rx="36" ry="25" fill="#edb872"/>
		<path d="M184 320q16-9 32 0" fill="none" stroke="#8a5fa3" stroke-width="6" stroke-linecap="round"/>
	<?php elseif ( 'spill' === $hinay_scene ) : // A tipped cup for the missing page. ?>
		<g fill="#f4efe0"><circle cx="80" cy="100" r="3"/><circle cx="150" cy="60" r="2"/><circle cx="350" cy="220" r="2.5"/><circle cx="70" cy="230" r="2"/></g>
		<path d="M186 372c30-22 90-6 118 4s52 30 8 34-70-8-104-6-52-18-22-32z" fill="#4a2418"/>
		<g transform="rotate(78 165 330)">
			<path d="M225 305h14a28 28 0 0 1 0 56h-22" fill="none" style="stroke:var(--clay)" stroke-width="13"/>
			<path d="M110 285h116v52a58 58 0 0 1-116 0z" style="fill:var(--clay)"/>
			<ellipse cx="168" cy="286" rx="58" ry="9" fill="#2a1a22"/>
		</g>
	<?php else : // A young calamansi tree. ?>
		<path d="M200 330V230M200 280l-36-34M200 262l40-38" stroke="#4d3324" stroke-width="9" stroke-linecap="round" fill="none"/>
		<g fill="#254236"><circle cx="200" cy="205" r="52"/><circle cx="152" cy="240" r="40"/><circle cx="250" cy="222" r="44"/></g>
		<g fill="#c8d94f"><circle cx="176" cy="196" r="12"/><circle cx="232" cy="238" r="12"/><circle cx="146" cy="252" r="11"/><circle cx="256" cy="200" r="11"/><circle cx="208" cy="170" r="10"/></g>
		<path d="M146 316h108l-14 66a10 10 0 0 1-10 8h-60a10 10 0 0 1-10-8z" style="fill:var(--clay)"/>
		<rect x="138" y="308" width="124" height="18" rx="9" style="fill:var(--clay)"/>
	<?php endif; ?>
</svg>
