<?php
/**
 * Advanced Text Block and Drop Cap. The body is post-safe HTML from rich_text().
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="nova-widget nova-type nova-type--<?php echo esc_attr( $kind . ' nova-type--' . $preset ); ?>"<?php echo $view['drop_cap'] ? ' style="' . esc_attr( '--ne-type-cap-lines:' . $view['cap_lines'] ) . '"' : ''; ?>>
	<?php if ( '' !== $view['lead'] ) : ?>
		<p class="nova-type__lead"><?php echo esc_html( $view['lead'] ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $view['body'] ) : ?>
		<div class="nova-type__body"><?php echo $view['body']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered with wp_kses_post(). ?></div>
	<?php endif; ?>
</div>
