<?php
/**
 * Title: Hero with shuttered room
 * Slug: uthan/hero
 * Categories: uthan, banner
 */

$uthan_img = get_theme_file_uri( 'assets/images/hero-room.svg' );
?>
<!-- wp:media-text {"align":"full","mediaPosition":"right","mediaLink":"","mediaType":"image","mediaWidth":54,"imageFill":true,"focalPoint":{"x":0.5,"y":1},"className":"uthan-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"accent-3","textColor":"base"} -->
<div class="wp-block-media-text alignfull has-media-on-the-right is-stacked-on-mobile is-image-fill-element uthan-hero has-base-color has-accent-3-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;grid-template-columns:auto 54%"><div class="wp-block-media-text__content"><!-- wp:heading {"level":1,"fontSize":"huge"} -->
<h1 class="wp-block-heading has-huge-font-size"><?php esc_html_e( 'Furniture for the shaded side of the house', 'uthan' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Chairs, stools and tables in solid wood, cane and jute. Choose the size and materials, and we make it to order in Dhaka.', 'uthan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"12px"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/product/dokkhin-lounge-chair/' ) ); ?>"><?php esc_html_e( 'Design your chair', 'uthan' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'See the collection', 'uthan' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( $uthan_img ); ?>" alt="<?php esc_attr_e( 'A cane-backed lounge chair in front of a green shuttered window', 'uthan' ); ?>" style="object-position:50% 100%"/></figure></div>
<!-- /wp:media-text -->
