<?php
/**
 * Plugin Name: Involvi - Turnstile for Elementor forms
 * Description: Adds Cloudflare Turnstile to Elementor Pro forms. The Turnstile script only loads once a visitor starts filling in a form, and every submission is checked with Cloudflare before Elementor sends it.
 * Version:     1.0.0
 * Author:      40Two
 *
 * Install: upload to wp-content/mu-plugins/ (create the folder if it doesn't exist).
 * Must-use plugins load automatically; there is nothing to activate.
 * To switch it off, delete or rename the file.
 */

defined( 'ABSPATH' ) || exit;

/*
 * Turnstile keys (Cloudflare dashboard > Turnstile > the involvi.ca widget > Settings).
 * Recommended: put these two lines in wp-config.php instead, above "That's all, stop editing":
 *
 *   define( 'INVOLVI_TURNSTILE_SITE_KEY', 'your-site-key' );
 *   define( 'INVOLVI_TURNSTILE_SECRET_KEY', 'your-secret-key' );
 *
 * If they are not in wp-config.php, paste them between the quotes below.
 * With either key missing, this file does nothing (forms keep working without Turnstile).
 */
if ( ! defined( 'INVOLVI_TURNSTILE_SITE_KEY' ) ) {
	define( 'INVOLVI_TURNSTILE_SITE_KEY', '' );
}
if ( ! defined( 'INVOLVI_TURNSTILE_SECRET_KEY' ) ) {
	define( 'INVOLVI_TURNSTILE_SECRET_KEY', '' );
}

/**
 * True when both keys are set.
 */
function involvi_ts_enabled() {
	return '' !== INVOLVI_TURNSTILE_SITE_KEY && '' !== INVOLVI_TURNSTILE_SECRET_KEY;
}

/**
 * True when the Elementor data contains a Form widget, directly or inside a Template widget.
 */
function involvi_ts_data_has_form( $data, $depth = 0 ) {
	if ( $depth > 3 || ! is_string( $data ) || '' === $data ) {
		return false;
	}
	if ( false !== strpos( $data, '"widgetType":"form"' ) ) {
		return true;
	}
	// A saved template placed with the Template widget: look inside it too.
	if ( preg_match_all( '/"template_id":"?(\d+)"?/', $data, $m ) ) {
		foreach ( array_unique( $m[1] ) as $template_id ) {
			if ( involvi_ts_data_has_form( get_post_meta( (int) $template_id, '_elementor_data', true ), $depth + 1 ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Only pages that actually contain an Elementor form get the Turnstile loader (today: Contact Us).
 * A form added to another page later is picked up automatically. For a form inside a popup or a
 * theme template, return true from the 'involvi_turnstile_load_on_page' filter on those pages.
 */
function involvi_ts_page_has_form() {
	$has = false;
	if ( is_singular() ) {
		$has = involvi_ts_data_has_form( get_post_meta( get_queried_object_id(), '_elementor_data', true ) );
	}
	return (bool) apply_filters( 'involvi_turnstile_load_on_page', $has );
}

/**
 * Front end: on pages with an Elementor form, a small inline script (about 2 KB) adds a Turnstile box
 * above the submit button and loads Cloudflare's script on the first focus or tap inside the form,
 * or when the form is submitted. Other pages get nothing.
 */
add_action(
	'wp_footer',
	function () {
		if ( is_admin() || ! involvi_ts_enabled() || ! defined( 'ELEMENTOR_PRO_VERSION' ) || ! involvi_ts_page_has_form() ) {
			return;
		}
		$site_key = wp_json_encode( INVOLVI_TURNSTILE_SITE_KEY );
		?>
<style>.involvi-turnstile:empty{display:none}.involvi-turnstile{margin-bottom:10px}</style>
<script id="involvi-turnstile-js">
(function () {
	var SITEKEY = <?php echo $site_key; // phpcs:ignore WordPress.Security.EscapeOutput ?>;
	var API = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=involviTurnstileReady';
	var forms = [];
	var state = 0; // 0 = not loaded, 1 = loading, 2 = ready

	function field(form) { return form.querySelector('input[name="cf-turnstile-response"]'); }

	function load() {
		if (state === 2) { forms.forEach(render); return; }
		if (state === 1) { return; }
		state = 1;
		var s = document.createElement('script');
		s.src = API;
		s.async = true;
		document.head.appendChild(s);
	}

	window.involviTurnstileReady = function () {
		state = 2;
		forms.forEach(render);
	};

	function render(form) {
		if (form.involviTsId !== undefined || !window.turnstile) { return; }
		var box = form.querySelector('.involvi-turnstile');
		form.involviTsId = window.turnstile.render(box, {
			sitekey: SITEKEY,
			appearance: 'interaction-only',
			'response-field': false,
			callback: function (token) {
				field(form).value = token;
				if (form.involviPending) {
					form.involviPending = false;
					resubmit(form);
				}
			},
			'expired-callback': function () { field(form).value = ''; },
			'error-callback': function () { field(form).value = ''; }
		});
	}

	function resubmit(form) {
		// requestSubmit fires a normal submit event, so Elementor's handler sends the form by AJAX as usual.
		if (form.requestSubmit) { form.requestSubmit(); }
		else if (window.jQuery) { window.jQuery(form).trigger('submit'); }
	}

	function reset(form) {
		var input = field(form);
		if (input) { input.value = ''; }
		if (window.turnstile && form.involviTsId !== undefined) {
			try { window.turnstile.reset(form.involviTsId); } catch (e) {}
		}
	}

	function prepare(form) {
		if (form.getAttribute('data-involvi-ts')) { return; }
		form.setAttribute('data-involvi-ts', '1');

		var box = document.createElement('div');
		box.className = 'elementor-field-group elementor-column elementor-col-100 involvi-turnstile';
		var submitGroup = form.querySelector('.elementor-field-type-submit');
		if (submitGroup && submitGroup.parentNode) {
			submitGroup.parentNode.insertBefore(box, submitGroup);
		} else {
			(form.querySelector('.elementor-form-fields-wrapper') || form).appendChild(box);
		}

		var input = document.createElement('input');
		input.type = 'hidden';
		input.name = 'cf-turnstile-response';
		input.value = '';
		form.appendChild(input);
		forms.push(form);

		form.addEventListener('focusin', load, { once: true });
		form.addEventListener('pointerdown', load, { once: true });

		// Hold the submission until Turnstile has produced a token, then send it automatically.
		// Listening on the parent in the capture phase runs before Elementor's own submit handler.
		(form.parentNode || document).addEventListener('submit', function (e) {
			if (e.target !== form || field(form).value) { return; }
			e.preventDefault();
			e.stopImmediatePropagation();
			form.involviPending = true;
			load();
		}, true);

		if (window.jQuery) {
			window.jQuery(form).on('submit_success error', function () { reset(form); });
		}
		form.addEventListener('reset', function () { setTimeout(function () { reset(form); }, 0); });
	}

	function init() {
		var list = document.querySelectorAll('form.elementor-form');
		for (var i = 0; i < list.length; i++) { prepare(list[i]); }
	}

	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
	// Forms inside Elementor popups are added to the page when the popup opens.
	if (window.jQuery) { window.jQuery(document).on('elementor/popup/show', init); }
})();
</script>
		<?php
	},
	99
);

/**
 * Visitor IP as Cloudflare reports it (the site sits behind Cloudflare).
 */
function involvi_ts_remote_ip() {
	$ip = '';
	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
	} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
}

/**
 * Stops the submission and shows the message above the form.
 */
function involvi_ts_block( $ajax_handler, $message ) {
	$ajax_handler->add_error( 'involvi_turnstile', $message );
	if ( method_exists( $ajax_handler, 'add_error_message' ) ) {
		$ajax_handler->add_error_message( $message );
	}
}

/**
 * Server side: every Elementor form submission must carry a valid Turnstile token.
 * Fails closed when the token is missing or rejected. Fails open (and logs) only if Cloudflare
 * can't be reached at all, so a Cloudflare outage doesn't lose real enquiries; the form's
 * honeypot field still applies in that case.
 */
add_action(
	'elementor_pro/forms/validation',
	function ( $record, $ajax_handler ) {
		if ( ! involvi_ts_enabled() ) {
			return;
		}

		$message = "We couldn't confirm you're human. Please try again, or email us at ashley@involvi.ca.";
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Elementor checks its own nonce.
		$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';

		if ( '' === $token ) {
			involvi_ts_block( $ajax_handler, $message );
			return;
		}

		$response = wp_remote_post(
			'https://challenges.cloudflare.com/turnstile/v0/siteverify',
			array(
				'timeout' => 10,
				'body'    => array(
					'secret'   => INVOLVI_TURNSTILE_SECRET_KEY,
					'response' => $token,
					'remoteip' => involvi_ts_remote_ip(),
				),
			)
		);

		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			error_log( 'Involvi Turnstile: Cloudflare siteverify unreachable, submission allowed. ' . ( is_wp_error( $response ) ? $response->get_error_message() : wp_remote_retrieve_response_code( $response ) ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			return;
		}

		$result = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $result['success'] ) ) {
			involvi_ts_block( $ajax_handler, $message );
			return;
		}

		// The token must have been issued for this site.
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		if ( ! empty( $result['hostname'] ) && $host && strtolower( $result['hostname'] ) !== strtolower( $host ) ) {
			involvi_ts_block( $ajax_handler, $message );
		}
	},
	10,
	2
);
