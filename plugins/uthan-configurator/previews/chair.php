<?php
/**
 * Lounge chair. Reacts to these option groups: size (one-seat, two-seats), wood, weave (cane, jute), cushion (none or a colour).
 *
 * @package UthanConfigurator
 * @var array $uthan_sel Current choices.
 */

defined( 'ABSPATH' ) || exit;
?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
	<pattern id="uc-cane" width="16" height="16" patternUnits="userSpaceOnUse"><path fill="#e8cb8b" d="M0 0h16v16H0z"/><path d="M0 0L16 16M16 0L0 16M8 0V16M0 8H16" stroke="#9a6b2c" stroke-width="1.6"/></pattern>
	<pattern id="uc-jute" width="14" height="14" patternUnits="userSpaceOnUse"><path fill="#b98f58" d="M0 0h14v14H0z"/><path d="M0 3H7M7 10H14" stroke="#e0bd86" stroke-width="5"/><path d="M3 7V14M10 0V7" stroke="#8c6533" stroke-width="4"/></pattern>
</defs></svg>
<div class="uthan-preview__piece"<?php Uthan_Configurator_Product_Page::layer( 'size', 'one-seat', $uthan_sel ); ?>>
	<svg viewBox="0 0 400 420" aria-hidden="true">
		<path fill="var(--wood-dark)" d="M104 280H120L116 372H106ZM280 280H296L294 372H284Z"/>
		<path fill="var(--wood)" d="M88 34Q88 24 98 24H302Q312 24 312 34L302 244H98Z"/>
		<g fill="url(#uc-cane)"<?php Uthan_Configurator_Product_Page::layer( 'weave', 'cane', $uthan_sel ); ?>><path d="M106 44H294L286 214H114Z"/><path d="M98 226H302L326 274H74Z"/></g>
		<g fill="url(#uc-jute)"<?php Uthan_Configurator_Product_Page::layer( 'weave', 'jute', $uthan_sel ); ?>><path d="M106 44H294L286 214H114Z"/><path d="M98 226H302L326 274H74Z"/></g>
		<g<?php Uthan_Configurator_Product_Page::layer( 'cushion', 'none', $uthan_sel, false ); ?>><path fill="var(--uc-cushion, #e9b63b)" d="M122 86Q122 74 134 74H266Q278 74 278 86L284 222H116ZM104 214H296Q304 214 308 222L326 256Q328 278 314 278H86Q72 278 74 256L92 222Q96 214 104 214Z"/><path fill="#0b1512" opacity=".24" d="M74 254H326Q328 278 314 278H86Q72 278 74 254Z"/></g>
		<path fill="var(--wood-dark)" d="M66 274H334V300H66Z"/>
		<path fill="var(--wood)" d="M44 200H70L66 402H50ZM330 200H356L350 402H334Z"/>
		<path fill="var(--wood-dark)" d="M62 200H70L66 402H60ZM348 200H356L350 402H344Z"/>
		<path fill="var(--wood)" d="M88 154H106L76 194H34ZM294 154H312L366 194H324Z"/>
		<path fill="var(--wood-dark)" d="M34 194H76V207H34ZM324 194H366V207H324Z"/>
	</svg>
</div>
<div class="uthan-preview__piece is-wide"<?php Uthan_Configurator_Product_Page::layer( 'size', 'two-seats', $uthan_sel ); ?>>
	<svg viewBox="0 0 630 420" aria-hidden="true">
		<path fill="var(--wood-dark)" d="M104 280H120L116 372H106ZM510 280H526L524 372H514Z"/>
		<path fill="var(--wood)" d="M88 34Q88 24 98 24H532Q542 24 542 34L532 244H98Z"/>
		<g fill="url(#uc-cane)"<?php Uthan_Configurator_Product_Page::layer( 'weave', 'cane', $uthan_sel ); ?>><path d="M106 44H524L516 214H114Z"/><path d="M98 226H532L556 274H74Z"/></g>
		<g fill="url(#uc-jute)"<?php Uthan_Configurator_Product_Page::layer( 'weave', 'jute', $uthan_sel ); ?>><path d="M106 44H524L516 214H114Z"/><path d="M98 226H532L556 274H74Z"/></g>
		<path fill="var(--wood)" d="M308 40H322V220H308Z"/>
		<g<?php Uthan_Configurator_Product_Page::layer( 'cushion', 'none', $uthan_sel, false ); ?>><path fill="var(--uc-cushion, #e9b63b)" d="M122 86Q122 74 134 74H496Q508 74 508 86L514 222H116ZM104 214H526Q534 214 538 222L556 256Q558 278 544 278H86Q72 278 74 256L92 222Q96 214 104 214Z"/><path fill="#0b1512" opacity=".24" d="M74 254H556Q558 278 544 278H86Q72 278 74 254Z"/></g>
		<path fill="var(--wood-dark)" d="M66 274H564V300H66Z"/>
		<path fill="var(--wood)" d="M44 200H70L66 402H50ZM560 200H586L580 402H564Z"/>
		<path fill="var(--wood-dark)" d="M62 200H70L66 402H60ZM578 200H586L580 402H574Z"/>
		<path fill="var(--wood)" d="M88 154H106L76 194H34ZM524 154H542L596 194H554Z"/>
		<path fill="var(--wood-dark)" d="M34 194H76V207H34ZM554 194H596V207H554Z"/>
	</svg>
</div>
