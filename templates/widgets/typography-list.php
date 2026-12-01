<?php
/**
 * Icon List. Icons are decorative; the item text carries the meaning.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="nova-widget nova-type nova-type--<?php echo esc_attr( $kind . ' nova-type--' . $preset ); ?><?php echo $view['inline'] ? ' nova-type--inline' : ''; ?>">
	<ul class="nova-type__list" role="list">
		<?php foreach ( $view['items'] as $nova_item ) : ?>
			<li class="nova-type__list-item">
				<?php if ( '' !== $nova_item['link'] ) : ?>
					<a class="nova-type__row" <?php echo $nova_item['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>>
				<?php else : ?>
					<span class="nova-type__row">
				<?php endif; ?>
				<?php if ( '' !== $nova_item['icon'] ) : ?>
					<span class="nova-type__icon"><?php echo $nova_item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup with a validated icon value. ?></span>
				<?php endif; ?>
				<span class="nova-type__item-body">
					<span class="nova-type__item-text"><?php echo esc_html( $nova_item['text'] ); ?></span>
					<?php if ( '' !== $nova_item['description'] && ! $view['inline'] ) : ?>
						<span class="nova-type__description"><?php echo esc_html( $nova_item['description'] ); ?></span>
					<?php endif; ?>
				</span>
				<?php echo '' !== $nova_item['link'] ? '</a>' : '</span>'; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
