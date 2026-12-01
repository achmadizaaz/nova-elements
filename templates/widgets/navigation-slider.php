<?php
/**
 * Content Slider. Slides sit in a native scroll-snap track that works by touch, trackpad and
 * keyboard without the script; the script adds the buttons, slide picker and optional autoplay.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_total = count( $view['slides'] );
$nova_controls = $nova_total > 1 && ( $view['arrows'] || $view['dots'] || $view['autoplay'] );
?>
<nova-slider class="nova-widget nova-nav nova-nav--<?php echo esc_attr( $kind . ' nova-nav--' . $preset ); ?>" role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'nova-elements' ); ?>" aria-label="<?php echo esc_attr( $view['label'] ); ?>"<?php echo $view['autoplay'] ? ' data-autoplay data-interval="' . esc_attr( (string) $view['interval'] ) . '"' : ''; ?>>
	<div class="nova-nav__slides" id="<?php echo esc_attr( $view['id'] ); ?>" tabindex="0" aria-live="off">
		<?php foreach ( $view['slides'] as $nova_index => $nova_slide ) : ?>
			<div class="nova-nav__slide<?php echo '' !== $nova_slide['image'] ? ' has-image' : ''; ?>" role="group" aria-roledescription="<?php esc_attr_e( 'slide', 'nova-elements' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides. */ __( '%1$d of %2$d', 'nova-elements' ), $nova_index + 1, $nova_total ) ); ?>">
				<?php if ( '' !== $nova_slide['image'] ) : ?>
					<div class="nova-nav__media"><?php echo $nova_slide['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or an escaped URL. ?></div>
				<?php endif; ?>
				<div class="nova-nav__content">
					<?php if ( '' !== $nova_slide['eyebrow'] ) : ?>
						<p class="nova-nav__eyebrow"><?php echo esc_html( $nova_slide['eyebrow'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $nova_slide['title'] ) : ?>
						<<?php echo esc_html( $view['tag'] ); ?> class="nova-nav__title"><?php echo esc_html( $nova_slide['title'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
					<?php endif; ?>
					<?php if ( '' !== $nova_slide['text'] ) : ?>
						<p class="nova-nav__description"><?php echo esc_html( $nova_slide['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $nova_slide['link'] ) : ?>
						<a class="nova-nav__button" <?php echo $nova_slide['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $nova_slide['button'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( $nova_controls ) : ?>
		<div class="nova-nav__controls" hidden>
			<?php if ( $view['autoplay'] ) : ?>
				<button type="button" class="nova-nav__control" data-rotation aria-pressed="false"><?php esc_html_e( 'Pause', 'nova-elements' ); ?></button>
			<?php endif; ?>
			<?php if ( $view['arrows'] ) : ?>
				<button type="button" class="nova-nav__control nova-nav__arrow" data-step="-1" aria-controls="<?php echo esc_attr( $view['id'] ); ?>"><span aria-hidden="true">←</span><span class="nova-nav__visually-hidden"><?php esc_html_e( 'Previous slide', 'nova-elements' ); ?></span></button>
			<?php endif; ?>
			<?php if ( $view['dots'] ) : ?>
				<span class="nova-nav__dots">
					<?php for ( $nova_index = 0; $nova_index < $nova_total; $nova_index++ ) : ?>
						<button type="button" class="nova-nav__dot" data-slide="<?php echo esc_attr( (string) $nova_index ); ?>" aria-controls="<?php echo esc_attr( $view['id'] ); ?>"<?php echo 0 === $nova_index ? ' aria-current="true"' : ''; ?>><span class="nova-nav__visually-hidden"><?php echo esc_html( sprintf( /* translators: %d: slide number. */ __( 'Show slide %d', 'nova-elements' ), $nova_index + 1 ) ); ?></span></button>
					<?php endfor; ?>
				</span>
			<?php endif; ?>
			<?php if ( $view['arrows'] ) : ?>
				<button type="button" class="nova-nav__control nova-nav__arrow" data-step="1" aria-controls="<?php echo esc_attr( $view['id'] ); ?>"><span aria-hidden="true">→</span><span class="nova-nav__visually-hidden"><?php esc_html_e( 'Next slide', 'nova-elements' ); ?></span></button>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</nova-slider>
