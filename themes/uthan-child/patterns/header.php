<?php
/**
 * Title: Uthan header
 * Slug: uthan/header
 * Categories: uthan, header
 * Block Types: core/template-part/header
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"8px","bottom":"8px"}}},"backgroundColor":"accent-1","layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull has-accent-1-background-color has-background" style="padding-top:8px;padding-bottom:8px"><!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php esc_html_e( 'Uthan is a concept store. You can try everything, but no real orders are taken.', 'uthan' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"uthan-header","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"14px","bottom":"14px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull uthan-header" style="margin-top:0;padding-top:14px;padding-bottom:14px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"4px 32px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"uthan-brand","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group uthan-brand"><!-- wp:image {"width":"32px","height":"32px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/uthan-mark.svg' ) ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0 26px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php esc_attr_e( 'Main', 'uthan' ); ?>","style":{"spacing":{"blockGap":"0 26px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Shop', 'uthan' ); ?>","url":"<?php echo esc_url( home_url( '/shop/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Materials', 'uthan' ); ?>","url":"<?php echo esc_url( home_url( '/materials/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Custom sizes', 'uthan' ); ?>","url":"<?php echo esc_url( home_url( '/custom-sizes/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->

<!-- wp:woocommerce/mini-cart {"hasHiddenPrice":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
