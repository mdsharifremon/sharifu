<?php
/**
 * Quick audit form: server render. Without JavaScript it links to the main form (target).
 * Phase 3 adds the script that copies the values into the main form and opens it.
 *
 * @var array $attributes Block attributes.
 *
 * @package sharifu-blocks
 */

defined( 'ABSPATH' ) || exit;

$sharifu_id  = wp_unique_id( 'sh-qa-' );
$sharifu_wrp = get_block_wrapper_attributes( array( 'class' => 'sh-quick' ) );
?>
<form <?php echo $sharifu_wrp; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> action="<?php echo esc_attr( $attributes['target'] ); ?>" method="get" data-target="<?php echo esc_attr( $attributes['target'] ); ?>">
	<h3><?php echo esc_html( $attributes['heading'] ); ?></h3>
	<label for="<?php echo esc_attr( $sharifu_id ); ?>-url"><?php echo esc_html( $attributes['urlLabel'] ); ?></label>
	<input id="<?php echo esc_attr( $sharifu_id ); ?>-url" name="website" required autocomplete="url" inputmode="url" placeholder="<?php echo esc_attr( $attributes['urlPlaceholder'] ); ?>">
	<label for="<?php echo esc_attr( $sharifu_id ); ?>-email"><?php echo esc_html( $attributes['emailLabel'] ); ?></label>
	<input id="<?php echo esc_attr( $sharifu_id ); ?>-email" name="email" type="email" required autocomplete="email">
	<button class="wp-element-button sh-quick__btn" type="submit"><?php echo esc_html( $attributes['buttonText'] ); ?></button>
	<?php if ( '' !== trim( (string) $attributes['note'] ) ) : ?>
		<p><?php echo esc_html( $attributes['note'] ); ?></p>
	<?php endif; ?>
</form>
