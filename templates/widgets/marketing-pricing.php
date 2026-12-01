<?php
/**
 * Pricing Table.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_plan_tag = '' !== $view['heading'] && 'h6' !== $view['tag'] ? 'h' . ( (int) substr( $view['tag'], 1 ) + 1 ) : $view['tag'];
?>
<div class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?>">
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-mkt__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<ul class="nova-mkt__items" role="list">
		<?php foreach ( $view['plans'] as $nova_plan ) : ?>
			<li class="nova-mkt__item nova-mkt__surface<?php echo $nova_plan['featured'] ? ' is-featured' : ''; ?>">
				<?php if ( '' !== $nova_plan['badge'] ) : ?>
					<p class="nova-mkt__badge"><?php echo esc_html( $nova_plan['badge'] ); ?></p>
				<?php endif; ?>
				<<?php echo esc_html( $nova_plan_tag ); ?> class="nova-mkt__title"><?php echo esc_html( $nova_plan['name'] ); ?></<?php echo esc_html( $nova_plan_tag ); ?>>
				<?php if ( '' !== $nova_plan['price'] ) : ?>
					<p class="nova-mkt__price">
						<span class="nova-mkt__value"><?php echo esc_html( $nova_plan['price'] ); ?></span>
						<?php if ( '' !== $nova_plan['period'] ) : ?>
							<span class="nova-mkt__period"><?php echo esc_html( $nova_plan['period'] ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
				<?php if ( '' !== $nova_plan['description'] ) : ?>
					<p class="nova-mkt__description"><?php echo esc_html( $nova_plan['description'] ); ?></p>
				<?php endif; ?>
				<?php if ( $nova_plan['features'] ) : ?>
					<ul class="nova-mkt__features" role="list">
						<?php foreach ( $nova_plan['features'] as $nova_feature ) : ?>
							<li><?php echo esc_html( $nova_feature ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( '' !== $nova_plan['link'] ) : ?>
					<a class="nova-mkt__button<?php echo $nova_plan['featured'] ? ' nova-mkt__button--primary' : ''; ?>" <?php echo $nova_plan['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>>
						<?php echo esc_html( $nova_plan['button'] ); ?>
						<span class="nova-mkt__visually-hidden"><?php echo esc_html( sprintf( /* translators: %s: plan name. */ __( '(%s)', 'nova-elements' ), $nova_plan['name'] ) ); ?></span>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
