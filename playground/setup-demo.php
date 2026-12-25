<?php
/**
 * Turns on the configurator and fills the store, in one go, when the Playground demo starts.
 */

define( 'UTHAN_SEED', true );
require '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

$result = activate_plugin( 'uthan-configurator/uthan-configurator.php' );
if ( is_wp_error( $result ) ) {
	throw new RuntimeException( $result->get_error_message() );
}
// The plugin normally loads this earlier in the request.
require_once WP_PLUGIN_DIR . '/uthan-configurator/includes/class-uthan-configurator-options.php';

require __DIR__ . '/seed.php';

// Nobody should be able to run the setup again by visiting this file.
unlink( __FILE__ );
