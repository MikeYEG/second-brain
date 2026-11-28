<?php
/**
 * Plugin Name: Involvi - remove jQuery Migrate
 * Description: Stops WordPress loading jQuery Migrate on the public site. While Forminator is still active, the Contact page keeps it, because Forminator relies on it.
 * Version:     1.0.0
 * Author:      40Two
 *
 * Install: upload to wp-content/mu-plugins/. Must-use plugins load automatically.
 * To undo, delete or rename the file, then purge the Breeze cache.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_default_scripts',
	function ( $scripts ) {
		if ( is_admin() || empty( $scripts->registered['jquery'] ) ) {
			return;
		}

		// Leave the Elementor editor preview and the Customizer preview alone.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['customize_changeset_uuid'] ) ) {
			return;
		}

		// Safety net: while Forminator is active, keep Migrate on the Contact page.
		$active = (array) get_option( 'active_plugins', array() );
		if ( in_array( 'forminator/forminator.php', $active, true ) ) {
			$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( 0 === strpos( $path, '/contact-us' ) ) {
				return;
			}
		}

		$scripts->registered['jquery']->deps = array_diff(
			$scripts->registered['jquery']->deps,
			array( 'jquery-migrate' )
		);
	}
);
