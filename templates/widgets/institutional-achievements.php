<?php
/**
 * Achievement Showcase. Badges and icons are decorative; the title and issuer carry the meaning.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="nova-widget nova-inst nova-inst--<?php echo esc_attr( $kind . ' nova-inst--' . $preset ); ?>">
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-inst__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<ul class="nova-inst__items" role="list">
		<?php foreach ( $view['items'] as $nova_item ) : ?>
			<li class="nova-inst__item nova-inst__surface">
				<?php if ( '' !== $nova_item['badge'] || '' !== $nova_item['icon'] ) : ?>
					<span class="nova-inst__mark" aria-hidden="true"><?php echo '' !== $nova_item['badge'] ? $nova_item['badge'] : $nova_item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attachment markup or validated Elementor icon markup. ?></span>
				<?php endif; ?>
				<?php if ( '' !== $nova_item['highlight'] ) : ?>
					<p class="nova-inst__highlight"><?php echo esc_html( $nova_item['highlight'] ); ?></p>
				<?php endif; ?>
				<<?php echo esc_html( $view['item_tag'] ); ?> class="nova-inst__title">
					<?php if ( '' !== $nova_item['link'] ) : ?>
						<a <?php echo $nova_item['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $nova_item['title'] ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $nova_item['title'] ); ?>
					<?php endif; ?>
				</<?php echo esc_html( $view['item_tag'] ); ?>>
				<?php if ( '' !== $nova_item['issuer'] || '' !== $nova_item['year'] ) : ?>
					<p class="nova-inst__meta">
						<?php echo esc_html( $nova_item['issuer'] ); ?>
						<?php if ( '' !== $nova_item['year'] ) : ?>
							<span class="nova-inst__date"><?php echo esc_html( $nova_item['year'] ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
