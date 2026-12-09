<?php
/**
 * Assessment item: server render.
 *
 * @var array $attributes Block attributes.
 *
 * @package sharifu-blocks
 */

defined( 'ABSPATH' ) || exit;

$sharifu_ok   = 'warn' !== $attributes['status'];
$sharifu_icon = $sharifu_ok ? 'M9.5 16.5l4.5 4.5 8.5-9.5' : 'M16 9v8.5M16 22.8v.2';
$sharifu_b    = '' !== trim( (string) $attributes['textB'] ) ? $attributes['textB'] : $attributes['textA'];
?>
<div class="sh-assess__item <?php echo $sharifu_ok ? 'is-ok' : 'is-warn'; ?>">
	<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="16"/><path d="<?php echo esc_attr( $sharifu_icon ); ?>"/></svg>
	<strong><?php echo esc_html( $attributes['name'] ); ?></strong>
	<em><?php echo esc_html( $attributes['statusLabel'] ); ?></em>
	<span data-a="<?php echo esc_attr( $attributes['textA'] ); ?>" data-b="<?php echo esc_attr( $sharifu_b ); ?>"><?php echo esc_html( $attributes['textA'] ); ?></span>
</div>
