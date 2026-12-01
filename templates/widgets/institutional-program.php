<?php
/**
 * Academic Program Card. Facts are a description list so each value keeps its label.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<article class="nova-widget nova-inst nova-inst--<?php echo esc_attr( $kind . ' nova-inst--' . $preset ); ?><?php echo '' !== $view['image'] ? ' has-image' : ''; ?>">
	<div class="nova-inst__surface">
		<?php if ( '' !== $view['image'] ) : ?>
			<div class="nova-inst__media"><?php echo $view['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or an escaped URL. ?></div>
		<?php endif; ?>
		<div class="nova-inst__body">
			<?php if ( '' !== $view['degree'] ) : ?>
				<p class="nova-inst__badge"><?php echo esc_html( $view['degree'] ); ?></p>
			<?php endif; ?>
			<<?php echo esc_html( $view['tag'] ); ?> class="nova-inst__title"><?php echo esc_html( $view['title'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
			<?php if ( '' !== $view['description'] ) : ?>
				<p class="nova-inst__description"><?php echo esc_html( $view['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( $view['facts'] ) : ?>
				<dl class="nova-inst__facts">
					<?php foreach ( $view['facts'] as list( $nova_label, $nova_value ) ) : ?>
						<div class="nova-inst__fact"><dt><?php echo esc_html( $nova_label ); ?></dt><dd><?php echo esc_html( $nova_value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<?php if ( '' !== $view['link'] ) : ?>
				<a class="nova-inst__button" <?php echo $view['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $view['button'] ); ?><span class="nova-inst__visually-hidden"><?php echo esc_html( sprintf( /* translators: %s: program name. */ __( ': %s', 'nova-elements' ), $view['title'] ) ); ?></span></a>
			<?php endif; ?>
		</div>
	</div>
</article>
