<?php
/**
 * Plugin Name: Involvi - jQuery in the footer
 * Description: Prints jQuery at the bottom of public pages instead of in the head, so it no longer holds up the first paint. WordPress still prints it before every script that uses it, and keeps it in the head on any page where a head script needs it.
 * Version:     1.0.0
 * Author:      40Two
 *
 * Install: upload to wp-content/mu-plugins/. Must-use plugins load automatically; there is nothing to activate.
 * To undo, delete or rename the file, then purge the Breeze cache.
 *
 * Do not also add jQuery to Breeze > File Optimization > "Move JS Files to Footer" or "JS Files With Deferred Loading".
 * Those lists move the file without regard to the scripts that need it; this file lets WordPress keep the order right.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		// Leave the Elementor editor preview and the Customizer preview alone.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['elementor-preview'] ) || is_customize_preview() ) {
			return;
		}

		$scripts = wp_scripts();
		// 'jquery' is only an alias for 'jquery-core' (plus 'jquery-migrate', removed by the other Involvi file).
		// All of them need the footer flag, or WordPress pulls the real file back into the head.
		foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $handle ) {
			if ( isset( $scripts->registered[ $handle ] ) ) {
				$scripts->add_data( $handle, 'group', 1 );
			}
		}
	},
	1
);
