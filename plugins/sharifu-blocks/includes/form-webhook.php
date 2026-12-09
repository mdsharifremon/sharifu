<?php
/**
 * Send Gravity Forms entries to a webhook (for example n8n) as JSON.
 *
 * Settings > General > "Form webhook URL". Empty = nothing is sent.
 * Payload keys come from each field's "Parameter name" (inputName), then its admin label,
 * then its label, so renaming a label in the form editor does not break the automation.
 *
 * @package sharifu-blocks
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_init',
	static function () {
		register_setting( 'general', 'sharifu_form_webhook_url', array( 'type' => 'string', 'sanitize_callback' => 'esc_url_raw', 'default' => '' ) );
		register_setting( 'general', 'sharifu_form_webhook_secret', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );

		add_settings_field(
			'sharifu_form_webhook_url',
			__( 'Form webhook URL', 'sharifu-blocks' ),
			static function () {
				printf(
					'<input type="url" class="regular-text code" name="sharifu_form_webhook_url" id="sharifu_form_webhook_url" value="%s" placeholder="https://n8n.example.com/webhook/..."><p class="description">%s</p>',
					esc_attr( get_option( 'sharifu_form_webhook_url', '' ) ),
					esc_html__( 'Every Gravity Forms entry is posted here as JSON. Leave empty to turn off.', 'sharifu-blocks' )
				);
			},
			'general'
		);
		add_settings_field(
			'sharifu_form_webhook_secret',
			__( 'Form webhook secret', 'sharifu-blocks' ),
			static function () {
				printf(
					'<input type="text" class="regular-text code" name="sharifu_form_webhook_secret" id="sharifu_form_webhook_secret" value="%s" autocomplete="off"><p class="description">%s</p>',
					esc_attr( get_option( 'sharifu_form_webhook_secret', '' ) ),
					esc_html__( 'Optional. Sent as the X-Webhook-Secret header so the webhook can check the request is yours.', 'sharifu-blocks' )
				);
			},
			'general'
		);
	}
);

/**
 * Stable key for a field.
 *
 * @param GF_Field $field Field.
 */
function sharifu_blocks_field_key( $field ) {
	foreach ( array( $field->inputName ?? '', $field->adminLabel ?? '', $field->label ?? '' ) as $candidate ) {
		$key = sanitize_key( str_replace( array( ' ', '-' ), '_', (string) $candidate ) );
		if ( '' !== $key ) {
			return $key;
		}
	}
	return 'field_' . $field->id;
}

add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		$url = (string) get_option( 'sharifu_form_webhook_url', '' );
		if ( '' === $url ) {
			return;
		}

		$fields = array();
		foreach ( $form['fields'] as $field ) {
			if ( in_array( $field->type, array( 'html', 'section', 'page', 'captcha' ), true ) ) {
				continue;
			}
			$fields[ sharifu_blocks_field_key( $field ) ] = $field->get_value_export( $entry );
		}

		$payload = array(
			'form_id'    => (int) $form['id'],
			'form_title' => $form['title'],
			'entry_id'   => (int) $entry['id'],
			'created_at' => gmdate( 'c', strtotime( $entry['date_created'] . ' UTC' ) ),
			'source_url' => $entry['source_url'],
			'site'       => home_url( '/' ),
			'fields'     => $fields,
		);

		$headers = array( 'Content-Type' => 'application/json' );
		$secret  = (string) get_option( 'sharifu_form_webhook_secret', '' );
		if ( '' !== $secret ) {
			$headers['X-Webhook-Secret'] = $secret;
		}

		$response = wp_remote_post(
			$url,
			array(
				'timeout' => 5,
				'headers' => $headers,
				'body'    => wp_json_encode( $payload ),
			)
		);

		$ok   = ! is_wp_error( $response ) && wp_remote_retrieve_response_code( $response ) < 300;
		$note = $ok
			? 'Sent to webhook.'
			: 'Webhook failed: ' . ( is_wp_error( $response ) ? $response->get_error_message() : 'HTTP ' . wp_remote_retrieve_response_code( $response ) );
		if ( class_exists( 'GFAPI' ) ) {
			GFAPI::add_note( $entry['id'], 0, 'Sharifu Blocks', $note, 'sharifu-webhook', $ok ? 'success' : 'error' );
		}
	},
	10,
	2
);
