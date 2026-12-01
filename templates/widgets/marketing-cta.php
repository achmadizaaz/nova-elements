<?php
/**
 * Call to Action.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?><?php echo '' !== $view['image'] ? ' nova-mkt--has-image' : ''; ?>">
	<div class="nova-mkt__surface">
		<?php if ( '' !== $view['image'] ) : ?>
			<div class="nova-mkt__media"><?php echo $view['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or an escaped URL. ?></div>
		<?php endif; ?>
		<div class="nova-mkt__body">
			<?php if ( '' !== $view['icon'] ) : ?>
				<span class="nova-mkt__icon"><?php echo $view['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup with a validated icon value. ?></span>
			<?php endif; ?>
			<?php if ( '' !== $view['badge'] ) : ?>
				<p class="nova-mkt__badge"><?php echo esc_html( $view['badge'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $view['eyebrow'] ) : ?>
				<p class="nova-mkt__eyebrow"><?php echo esc_html( $view['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $view['title'] ) : ?>
				<<?php echo esc_html( $view['tag'] ); ?> class="nova-mkt__title"><?php echo esc_html( $view['title'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
			<?php endif; ?>
			<?php if ( '' !== $view['description'] ) : ?>
				<p class="nova-mkt__description"><?php echo esc_html( $view['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( $view['buttons'] ) : ?>
				<p class="nova-mkt__actions">
					<?php foreach ( $view['buttons'] as $nova_kind => list( $nova_label, $nova_link ) ) : ?>
						<a class="nova-mkt__button nova-mkt__button--<?php echo esc_attr( $nova_kind ); ?>" <?php echo $nova_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $nova_label ); ?></a>
					<?php endforeach; ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</div>
