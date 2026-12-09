<?php
/**
 * Contact dock: server render.
 * The form (inner blocks) is always in the page, so it works without JavaScript.
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks (the form).
 *
 * @package sharifu-blocks
 */

defined( 'ABSPATH' ) || exit;

$sharifu_id      = wp_unique_id( 'sh-dock-' );
$sharifu_wrapper = get_block_wrapper_attributes(
	array(
		'class'          => 'sh-dock',
		'data-trigger'   => $attributes['trigger'],
		'data-open-hash' => $attributes['openHash'],
		'data-open-path' => $attributes['openPath'] ?? '',
		'data-inline'    => empty( $attributes['stayInline'] ) ? null : '1',
	)
);
?>
<div <?php echo $sharifu_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<button type="button" class="wp-element-button sh-dock__inline" hidden><?php echo esc_html( $attributes['buttonText'] ); ?></button>
	<div class="sh-dock__panel" id="<?php echo esc_attr( $sharifu_id ); ?>" aria-labelledby="<?php echo esc_attr( $sharifu_id ); ?>-t">
		<div class="sh-dock__head">
			<h3 id="<?php echo esc_attr( $sharifu_id ); ?>-t"><?php echo esc_html( $attributes['panelTitle'] ); ?></h3>
			<button type="button" class="sh-dock__close" aria-label="<?php echo esc_attr( $attributes['closeLabel'] ); ?>" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
		</div>
		<div class="sh-dock__body"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	</div>
</div>
