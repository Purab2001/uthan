<?php
/**
 * Title: Three materials
 * Slug: uthan/materials
 * Categories: uthan, featured
 */

$uthan_materials = array(
	array( 'cane', __( 'Cane', 'uthan' ), __( 'An open weave that lets air through, so the seat back stays cool.', 'uthan' ), __( 'Close-up of an open cane weave', 'uthan' ) ),
	array( 'jute', __( 'Jute', 'uthan' ), __( 'Thick twisted cord with a softer, denser feel than cane.', 'uthan' ), __( 'Close-up of thick woven jute cord', 'uthan' ) ),
	array( 'wood', __( 'Jackfruit wood', 'uthan' ), __( 'Golden when new, and it deepens to a warm brown with age.', 'uthan' ), __( 'Close-up of golden jackfruit wood grain', 'uthan' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"accent-2","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-accent-2-background-color has-text-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"align":"wide","style":{"spacing":{"margin":{"bottom":"32px"}}}} -->
<h2 class="wp-block-heading alignwide" style="margin-bottom:32px"><?php esc_html_e( 'Three materials that suit the heat', 'uthan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"40px","left":"24px"}}}} -->
<div class="wp-block-columns alignwide"><?php foreach ( $uthan_materials as $uthan_m ) : ?><!-- wp:column {"style":{"spacing":{"blockGap":"6px"}}} -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"5/3","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"bottom":"18px"}}}} -->
<figure class="wp-block-image size-full" style="margin-bottom:18px"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/material-' . $uthan_m[0] . '.svg' ) ); ?>" alt="<?php echo esc_attr( $uthan_m[3] ); ?>" style="aspect-ratio:5/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $uthan_m[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $uthan_m[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
