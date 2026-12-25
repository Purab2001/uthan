<?php
/**
 * Round table. Reacts to these option groups: size (80-cm, 100-cm), wood.
 *
 * @package UthanConfigurator
 * @var array $uthan_sel Current choices.
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uthan-preview__piece"<?php Uthan_Configurator_Product_Page::layer( 'size', '80-cm', $uthan_sel ); ?>>
	<svg viewBox="8 24 224 176" aria-hidden="true">
		<path fill="var(--wood-dark)" d="M66 60L46 190H58L82 60ZM174 60L194 190H182L158 60Z"/>
		<path fill="var(--wood-mid)" d="M113 60H127V194H113Z"/>
		<path fill="var(--wood-dark)" d="M60 138H180V146H60Z"/>
		<ellipse fill="var(--wood-dark)" cx="120" cy="62" rx="106" ry="24"/>
		<ellipse fill="var(--wood)" cx="120" cy="54" rx="106" ry="24"/>
		<path fill="none" stroke="var(--wood-mid)" stroke-width="2.5" d="M40 52Q120 38 200 52M52 62Q120 50 188 62"/>
	</svg>
</div>
<div class="uthan-preview__piece is-wide"<?php Uthan_Configurator_Product_Page::layer( 'size', '100-cm', $uthan_sel ); ?>>
	<svg viewBox="-15 24 271 176" aria-hidden="true">
		<path fill="var(--wood-dark)" d="M54 60L30 190H42L70 60ZM186 60L210 190H198L170 60Z"/>
		<path fill="var(--wood-mid)" d="M113 60H127V194H113Z"/>
		<path fill="var(--wood-dark)" d="M47 138H193V146H47Z"/>
		<ellipse fill="var(--wood-dark)" cx="120" cy="62" rx="129" ry="24"/>
		<ellipse fill="var(--wood)" cx="120" cy="54" rx="129" ry="24"/>
		<path fill="none" stroke="var(--wood-mid)" stroke-width="2.5" d="M22 52Q120 38 218 52M37 62Q120 50 203 62"/>
	</svg>
</div>
