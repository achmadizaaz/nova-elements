<?php
/**
 * Text Marquee. A labelled list carries the content for assistive technology; the moving
 * track repeats it twice for a seamless loop and is hidden from them. The pause button
 * appears only when the script runs.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<nova-marquee class="nova-widget nova-type nova-type--<?php echo esc_attr( $kind . ' nova-type--' . $preset ); ?><?php echo $view['reverse'] ? ' nova-type--reverse' : ''; ?>" style="<?php echo esc_attr( '--ne-type-duration:' . $view['duration'] . 's' ); ?>">
	<ul class="nova-type__visually-hidden" aria-label="<?php echo esc_attr( $view['label'] ); ?>">
		<?php foreach ( $view['items'] as $nova_item ) : ?>
			<li><?php echo esc_html( $nova_item ); ?></li>
		<?php endforeach; ?>
	</ul>
	<div class="nova-type__viewport" aria-hidden="true">
		<div class="nova-type__track">
			<?php for ( $nova_copy = 0; $nova_copy < 2; $nova_copy++ ) : ?>
				<span class="nova-type__group">
					<?php foreach ( $view['items'] as $nova_item ) : ?>
						<span class="nova-type__item"><?php echo esc_html( $nova_item ); ?></span>
						<?php if ( '' !== $view['separator'] ) : ?>
							<span class="nova-type__separator"><?php echo esc_html( $view['separator'] ); ?></span>
						<?php endif; ?>
					<?php endforeach; ?>
				</span>
			<?php endfor; ?>
		</div>
	</div>
	<button type="button" class="nova-type__pause" aria-pressed="false" hidden><?php esc_html_e( 'Pause scrolling text', 'nova-elements' ); ?></button>
</nova-marquee>
