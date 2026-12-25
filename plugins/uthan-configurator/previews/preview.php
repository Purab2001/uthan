<?php
/**
 * The live drawing, shown in place of the product photos.
 *
 * @package UthanConfigurator
 */

defined( 'ABSPATH' ) || exit;

global $product;
$uthan_data = Uthan_Configurator_Product_Page::preview_data( $product );
$uthan_sel  = $uthan_data['selection'];
/* translators: %s: product name. */
$uthan_label = sprintf( __( 'Drawing of the %s with your chosen options', 'uthan-configurator' ), $product->get_name() );
?>
<div class="uthan-preview" role="img" aria-label="<?php echo esc_attr( $uthan_label ); ?>" style="<?php echo esc_attr( $uthan_data['style'] ); ?>">
<svg class="uthan-preview__room" viewBox="0 0 720 640" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><defs><pattern id="uc-slats" width="20" height="18" patternUnits="userSpaceOnUse"><path fill="#22614F" d="M0 0h20v18H0z"/><path fill="#123A30" d="M0 12h20v6H0z"/></pattern></defs><path fill="#E6ECE4" d="M0 0H720V640H0z"/><path d="M0 0H720V90L0 210Z" fill="#D5DED5" /><path d="M150 48H570V398H150Z" fill="#123A30" /><path d="M272 62H448V384H272Z" fill="#F6D983" /><path d="M272 300Q310 250 350 290T448 262V384H272Z" fill="#5F9A6C" /><path d="M272 345Q330 310 380 335T448 322V384H272Z" fill="#3D7A55" /><path d="M356 62h8v322h-8zM272 180h176v7H272zM162 62h100v322H162zM458 62h100v322H458z" fill="#17493C" /><path d="M174 76h76v294h-76zM470 76h76v294h-76z" fill="url(#uc-slats)" /><path d="M136 394h448v16H136z" fill="#FFF" /><path d="M136 410h448v8H136z" fill="#BFCBC1" /><path d="M0 462h720v178H0z" fill="#A3301F" /><path d="M0 462h720v14H0z" fill="#6F1D13" /><path d="M250 476H396L330 640H120ZM410 476H470L450 640H350Z" fill="#C9492F" /></svg>
<?php require __DIR__ . '/' . sanitize_key( $uthan_data['preview'] ) . '.php'; ?>
</div>
