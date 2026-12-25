<?php
/**
 * Open shelf. Reacts to these option groups: size (three-shelves, four-shelves), wood.
 *
 * @package UthanConfigurator
 * @var array $uthan_sel Current choices.
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uthan-preview__piece"<?php Uthan_Configurator_Product_Page::layer( 'size', 'three-shelves', $uthan_sel ); ?>>
	<svg viewBox="-20 0 280 198" aria-hidden="true">
		<path fill="var(--wood-mid)" d="M44 6H56V196H44ZM184 6H196V196H184Z"/>
		<path fill="var(--wood)" d="M44 28H196V38H44Z"/><path fill="var(--wood-dark)" d="M44 38H196V43H44Z"/><path fill="var(--wood)" d="M44 90H196V100H44Z"/><path fill="var(--wood-dark)" d="M44 100H196V105H44Z"/><path fill="var(--wood)" d="M44 152H196V162H44Z"/><path fill="var(--wood-dark)" d="M44 162H196V167H44Z"/>
		<g transform="translate(0 0)"><path fill="#a3301f" d="M68 56H80V90H68ZM82 50H92V90H82Z"/><path fill="#17493c" d="M94 60H106V90H94Z"/><path fill="#fff" d="M146 68Q136 90 150 90H170Q184 90 174 68Z"/><path fill="#e8cb8b" d="M72 124H120V152H72Z"/><path fill="#e9b63b" d="M150 126Q142 152 152 152H168Q178 152 170 126Z"/></g>
	</svg>
</div>
<div class="uthan-preview__piece"<?php Uthan_Configurator_Product_Page::layer( 'size', 'four-shelves', $uthan_sel ); ?>>
	<svg viewBox="-20 0 280 260" aria-hidden="true">
		<path fill="var(--wood-mid)" d="M44 6H56V258H44ZM184 6H196V258H184Z"/>
		<path fill="var(--wood)" d="M44 28H196V38H44Z"/><path fill="var(--wood-dark)" d="M44 38H196V43H44Z"/><path fill="var(--wood)" d="M44 90H196V100H44Z"/><path fill="var(--wood-dark)" d="M44 100H196V105H44Z"/><path fill="var(--wood)" d="M44 152H196V162H44Z"/><path fill="var(--wood-dark)" d="M44 162H196V167H44Z"/><path fill="var(--wood)" d="M44 214H196V224H44Z"/><path fill="var(--wood-dark)" d="M44 224H196V229H44Z"/>
		<path fill="#cfddd3" d="M68 66H112V90H68Z"/><path fill="#a3301f" d="M146 62Q138 90 150 90H166Q178 90 170 62Z"/><g transform="translate(0 62)"><path fill="#a3301f" d="M68 56H80V90H68ZM82 50H92V90H82Z"/><path fill="#17493c" d="M94 60H106V90H94Z"/><path fill="#fff" d="M146 68Q136 90 150 90H170Q184 90 174 68Z"/><path fill="#e8cb8b" d="M72 124H120V152H72Z"/><path fill="#e9b63b" d="M150 126Q142 152 152 152H168Q178 152 170 126Z"/></g>
	</svg>
</div>
