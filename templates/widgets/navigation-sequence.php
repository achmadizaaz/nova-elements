<?php
/**
 * Content Timeline, Vertical Timeline and Steps. A horizontal timeline scrolls inside a
 * labelled, focusable region; steps mark progress with aria-current="step".
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_classes = 'nova-widget nova-nav nova-nav--' . $kind . ' nova-nav--' . $preset . ' nova-nav--' . $view['orientation'];
if ( $view['alternate'] ) {
	$nova_classes .= ' nova-nav--alternate';
}
$nova_region = $view['scroll'] ? ( '' !== $view['heading'] ? $view['heading'] : __( 'Timeline', 'nova-elements' ) ) : '';
?>
<div class="<?php echo esc_attr( $nova_classes ); ?>">
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-nav__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<?php if ( '' !== $nova_region ) : ?>
		<div class="nova-nav__scroll" role="region" tabindex="0" aria-label="<?php echo esc_attr( $nova_region ); ?>">
	<?php endif; ?>
	<ol class="nova-nav__sequence" role="list">
		<?php
		foreach ( $view['items'] as $nova_index => $nova_item ) :
			$nova_number = $nova_index + 1;
			$nova_state = '';
			if ( $view['current'] > 0 ) {
				$nova_state = $nova_number < $view['current'] ? 'is-done' : ( $nova_number === $view['current'] ? 'is-current' : 'is-upcoming' );
			}
			?>
			<li class="nova-nav__step <?php echo esc_attr( $nova_state ); ?>"<?php echo 'is-current' === $nova_state ? ' aria-current="step"' : ''; ?>>
				<span class="nova-nav__marker" aria-hidden="true">
					<?php if ( '' !== $nova_item['icon'] ) : ?>
						<?php echo $nova_item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup with a validated icon value. ?>
					<?php elseif ( $view['steps'] ) : ?>
						<?php echo esc_html( number_format_i18n( $nova_number ) ); ?>
					<?php endif; ?>
				</span>
				<div class="nova-nav__content">
					<?php if ( '' !== $nova_item['date'] ) : ?>
						<p class="nova-nav__date"><?php echo esc_html( $nova_item['date'] ); ?></p>
					<?php endif; ?>
					<<?php echo esc_html( $view['item_tag'] ); ?> class="nova-nav__title">
						<?php if ( 'is-done' === $nova_state ) : ?>
							<span class="nova-nav__visually-hidden"><?php esc_html_e( 'Completed:', 'nova-elements' ); ?> </span>
						<?php endif; ?>
						<?php echo esc_html( $nova_item['title'] ); ?>
					</<?php echo esc_html( $view['item_tag'] ); ?>>
					<?php if ( '' !== $nova_item['description'] ) : ?>
						<p class="nova-nav__description"><?php echo esc_html( $nova_item['description'] ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php if ( '' !== $nova_region ) : ?>
		</div>
	<?php endif; ?>
</div>
