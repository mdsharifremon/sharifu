<?php
/**
 * Assessment card: server render.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered assessment items.
 * @var WP_Block $block      Block instance.
 *
 * @package sharifu-blocks
 */

defined( 'ABSPATH' ) || exit;

$sharifu_wrapper = get_block_wrapper_attributes( array( 'class' => 'sh-assess' ) );
$sharifu_has_b   = '' !== trim( (string) $attributes['labelB'] );
?>
<figure <?php echo $sharifu_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="sh-assess__bar">
		<b><?php echo esc_html( $attributes['title'] ); ?></b>
		<?php if ( $sharifu_has_b ) : ?>
			<div class="sh-assess__switch" role="group" aria-label="<?php esc_attr_e( 'Your kind of business', 'sharifu-blocks' ); ?>">
				<button type="button" aria-pressed="true" data-kind="a"><?php echo esc_html( $attributes['labelA'] ); ?></button>
				<button type="button" aria-pressed="false" data-kind="b"><?php echo esc_html( $attributes['labelB'] ); ?></button>
			</div>
		<?php endif; ?>
	</div>
	<div class="sh-assess__items"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php if ( '' !== $attributes['before'] || '' !== $attributes['after'] ) : ?>
		<div class="sh-assess__score">
			<div class="sh-assess__was"><small><?php echo esc_html( $attributes['beforeLabel'] ); ?></small><b><?php echo esc_html( $attributes['before'] ); ?></b></div>
			<svg viewBox="0 0 120 24" preserveAspectRatio="xMidYMid meet" aria-hidden="true"><path class="sh-assess__arrow" pathLength="1" d="M4 12h108M103 5l9 7-9 7"/></svg>
			<div class="sh-assess__now"><small><?php echo esc_html( $attributes['afterLabel'] ); ?></small><b data-from="<?php echo esc_attr( $attributes['before'] ); ?>"><?php echo esc_html( $attributes['after'] ); ?></b></div>
		</div>
	<?php endif; ?>
	<?php if ( '' !== trim( (string) $attributes['caption'] ) ) : ?>
		<figcaption><?php echo wp_kses_post( $attributes['caption'] ); ?></figcaption>
	<?php endif; ?>
</figure>
