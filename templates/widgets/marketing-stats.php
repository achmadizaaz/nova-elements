<?php
/**
 * Counter and Statistics Grid. The final figure is always rendered; the script only animates toward it.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_list = $view['multiple'];
?>
<nova-stats class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?>"<?php echo $view['animate'] ? ' data-count' : ''; ?>>
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-mkt__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<<?php echo $nova_list ? 'ul role="list"' : 'div'; ?> class="nova-mkt__items">
		<?php foreach ( $view['items'] as $nova_item ) : ?>
			<<?php echo $nova_list ? 'li' : 'div'; ?> class="nova-mkt__item nova-mkt__surface">
				<?php if ( '' !== $nova_item['icon'] ) : ?>
					<span class="nova-mkt__icon"><?php echo $nova_item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup with a validated icon value. ?></span>
				<?php endif; ?>
				<p class="nova-mkt__value">
					<?php if ( '' !== $nova_item['prefix'] ) : ?>
						<span class="nova-mkt__affix"><?php echo esc_html( $nova_item['prefix'] ); ?></span>
					<?php endif; ?>
					<span class="nova-mkt__number" data-value="<?php echo esc_attr( (string) $nova_item['value'] ); ?>" data-decimals="<?php echo esc_attr( (string) $nova_item['decimals'] ); ?>"><?php echo esc_html( $nova_item['display'] ); ?></span>
					<?php if ( '' !== $nova_item['suffix'] ) : ?>
						<span class="nova-mkt__affix"><?php echo esc_html( $nova_item['suffix'] ); ?></span>
					<?php endif; ?>
				</p>
				<?php if ( '' !== $nova_item['label'] ) : ?>
					<p class="nova-mkt__label"><?php echo esc_html( $nova_item['label'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $nova_item['description'] ) : ?>
					<p class="nova-mkt__description"><?php echo esc_html( $nova_item['description'] ); ?></p>
				<?php endif; ?>
			</<?php echo $nova_list ? 'li' : 'div'; ?>>
		<?php endforeach; ?>
	</<?php echo $nova_list ? 'ul' : 'div'; ?>>
</nova-stats>
