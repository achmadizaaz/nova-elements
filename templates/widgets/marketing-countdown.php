<?php
/**
 * Countdown Timer. The server renders the remaining time at page generation;
 * the script keeps it current and swaps in the end message.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_ended = $view['ended'];
?>
<nova-countdown class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?>" data-due="<?php echo esc_attr( (string) ( $view['due']->getTimestamp() * 1000 ) ); ?>"<?php echo $view['hide_link'] ? ' data-hide-link' : ''; ?>>
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-mkt__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<p class="nova-mkt__visually-hidden">
		<?php
		/* translators: %s: the end date and time. */
		printf( esc_html__( 'Ends %s.', 'nova-elements' ), '<time datetime="' . esc_attr( $view['due']->format( DATE_W3C ) ) . '">' . esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $view['due']->getTimestamp() ) ) . '</time>' );
		?>
	</p>
	<div class="nova-mkt__items" style="<?php echo esc_attr( '--ne-mkt-units:' . count( $view['units'] ) ); ?>" aria-hidden="true"<?php echo $nova_ended ? ' hidden' : ''; ?>>
		<?php foreach ( $view['units'] as $nova_unit => list( $nova_value, $nova_label ) ) : ?>
			<div class="nova-mkt__item nova-mkt__surface">
				<span class="nova-mkt__value" data-unit="<?php echo esc_attr( $nova_unit ); ?>"><?php echo esc_html( str_pad( (string) $nova_value, 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="nova-mkt__label"><?php echo esc_html( $nova_label ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
	<p class="nova-mkt__expired" role="status"<?php echo $nova_ended ? '' : ' hidden'; ?>><?php echo esc_html( $view['expired'] ); ?></p>
	<?php if ( '' !== $view['link'] && ! ( $nova_ended && $view['hide_link'] ) ) : ?>
		<p class="nova-mkt__actions"><a class="nova-mkt__button" <?php echo $view['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $view['cta_label'] ); ?></a></p>
	<?php endif; ?>
</nova-countdown>
