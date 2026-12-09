<?php
/**
 * Creates (or updates) the "Free audit" Gravity Forms form.
 * Run: docker compose run --rm cli wp eval-file forms/create-audit-form.php
 *
 * Field keys (inputName) are the contract with n8n: website, need, name, email, details.
 * Do not rename them. Each field also has the CSS class prefill-<key> so other blocks can fill it.
 */

if ( ! class_exists( 'GFAPI' ) ) {
	WP_CLI::error( 'Gravity Forms is not active.' );
}

$needs = array(
	'Free website audit',
	'Not sure, something feels off',
	'Something is slow or broken',
	'Checkout, payment or form problem',
	'Bots, spam or a hack',
	'My developer is gone',
	'I want monthly care',
	'New website or store',
	'Automation',
	'Agency: we need developer time',
);

$fields = array(
	array( 'type' => 'text', 'id' => 1, 'label' => 'Website address', 'inputName' => 'website', 'isRequired' => true, 'placeholder' => 'yourbusiness.com', 'errorMessage' => 'Add your address, like yourbusiness.com.', 'enableAutocomplete' => true, 'autocompleteAttribute' => 'url', 'cssClass' => 'prefill-website' ),
	array( 'type' => 'select', 'id' => 2, 'label' => 'What do you need?', 'inputName' => 'need', 'cssClass' => 'prefill-need', 'choices' => array_map( static fn( $t ) => array( 'text' => $t, 'value' => $t ), $needs ) ),
	array( 'type' => 'text', 'id' => 3, 'label' => 'Your name', 'inputName' => 'name', 'isRequired' => true, 'errorMessage' => 'Add your name.', 'enableAutocomplete' => true, 'autocompleteAttribute' => 'name', 'cssClass' => 'prefill-name' ),
	array( 'type' => 'email', 'id' => 4, 'label' => 'Your email', 'inputName' => 'email', 'isRequired' => true, 'errorMessage' => 'Add an email we can reply to.', 'enableAutocomplete' => true, 'autocompleteAttribute' => 'email', 'cssClass' => 'prefill-email' ),
	array( 'type' => 'textarea', 'id' => 5, 'label' => 'Anything else? (optional)', 'inputName' => 'details', 'cssClass' => 'prefill-details' ),
);
foreach ( $fields as &$f ) {
	$f['allowsPrepopulate'] = true;
	$f['labelPlacement']    = 'top_label';
}
unset( $f );

$form = array(
	'title'                => 'Free audit',
	'description'          => '',
	'labelPlacement'       => 'top_label',
	'descriptionPlacement' => 'below',
	'markupVersion'        => 2,
	'requiredIndicator'    => 'text',
	'validationSummary'    => false,
	'button'               => array( 'type' => 'text', 'text' => 'Request my free audit' ),
	'fields'               => $fields,
	'confirmations'        => array(
		'sh-default' => array( 'id' => 'sh-default', 'name' => 'Default', 'isDefault' => true, 'type' => 'message', 'message' => 'Received. You will get a reply within 1 business day.' ),
	),
	'notifications'        => array(
		'sh-admin' => array( 'id' => 'sh-admin', 'name' => 'New audit request', 'isActive' => true, 'event' => 'form_submission', 'to' => '{admin_email}', 'toType' => 'email', 'subject' => 'Audit request: {Website address:1}', 'message' => '{all_fields}', 'replyTo' => '{Your email:4}' ),
	),
);

$existing = (int) get_option( 'sharifu_audit_form_id' );
if ( $existing && GFAPI::form_id_exists( $existing ) ) {
	$form['id'] = $existing;
	$res        = GFAPI::update_form( $form );
	$id         = $existing;
} else {
	$id = GFAPI::add_form( $form );
	$res = $id;
}
if ( is_wp_error( $res ) ) {
	WP_CLI::error( $res->get_error_message() );
}
update_option( 'sharifu_audit_form_id', $id, false );

// Leaner front end: theme styles the form, so Gravity Forms' own CSS stays off.
update_option( 'rg_gforms_disable_css', 1 );

WP_CLI::success( "Audit form id $id" );
