<?php
/**
 * Client Logo Grid.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?><?php echo $view['muted'] ? ' nova-mkt--muted' : ''; ?>">
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-mkt__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<ul class="nova-mkt__items" role="list">
		<?php foreach ( $view['logos'] as $nova_logo ) : ?>
			<li class="nova-mkt__item nova-mkt__surface">
				<?php if ( '' !== $nova_logo['link'] ) : ?>
					<a class="nova-mkt__logo" <?php echo $nova_logo['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>>
				<?php else : ?>
					<span class="nova-mkt__logo">
				<?php endif; ?>
				<?php if ( '' !== $nova_logo['image'] ) : ?>
					<?php echo $nova_logo['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or escaped attributes. ?>
				<?php else : ?>
					<span class="nova-mkt__label"><?php echo esc_html( $nova_logo['name'] ); ?></span>
				<?php endif; ?>
				<?php echo '' !== $nova_logo['link'] ? '</a>' : '</span>'; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
