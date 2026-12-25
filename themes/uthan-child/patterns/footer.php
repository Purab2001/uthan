<?php
/**
 * Title: Uthan footer
 * Slug: uthan/footer
 * Categories: uthan, footer
 * Block Types: core/template-part/footer
 */

$uthan_links = array(
	array( __( 'Shop all', 'uthan' ), '/shop/' ),
	array( __( 'Custom sizes', 'uthan' ), '/custom-sizes/' ),
	array( __( 'Materials', 'uthan' ), '/materials/' ),
	array( __( 'Care guide', 'uthan' ), '/care-guide/' ),
	array( __( 'About', 'uthan' ), '/about/' ),
	array( __( 'Contact', 'uthan' ), '/contact/' ),
);
?>
<!-- wp:group {"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"spacing":{"margin":{"top":"0"},"padding":{"top":"56px","bottom":"40px"}}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-accent-3-background-color has-text-color has-background has-link-color" style="margin-top:0;padding-top:56px;padding-bottom:40px"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"32px 64px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"layout":{"selfStretch":"fixed","flexSize":"420px"},"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"uthan-brand","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group uthan-brand"><!-- wp:image {"width":"32px","height":"32px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/uthan-mark-white.svg' ) ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Named after the courtyard at the centre of a Bengali home.', 'uthan' ); ?> <?php esc_html_e( 'A portfolio project by', 'uthan' ); ?> <a href="https://abirshahadatpurab.me">Abir Shahadat Purab</a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php esc_attr_e( 'Footer', 'uthan' ); ?>","className":"uthan-footer-nav","style":{"spacing":{"blockGap":"0 48px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<?php foreach ( $uthan_links as $uthan_link ) : ?>
<!-- wp:navigation-link {"label":"<?php echo esc_attr( $uthan_link[0] ); ?>","url":"<?php echo esc_url( home_url( $uthan_link[1] ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<?php endforeach; ?>
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
