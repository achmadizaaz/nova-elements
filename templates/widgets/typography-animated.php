<?php
/**
 * Animated Heading. Screen readers get the whole sentence once; the rotating copy is hidden from them.
 * All words share one grid cell, so the heading keeps the widest word's width and never shifts.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_words = $view['words'];
$nova_sentence = trim( $view['before'] . ' ' . implode( ', ', $nova_words ) . ' ' . $view['after'] );
$nova_animated = count( $nova_words ) > 1;
?>
<nova-rotator class="nova-widget nova-type nova-type--<?php echo esc_attr( $kind . ' nova-type--' . $preset . ' nova-type--fx-' . $view['effect'] ); ?>" data-interval="<?php echo esc_attr( (string) $view['interval'] ); ?>"<?php echo $view['loop'] ? ' data-loop' : ''; ?>>
	<<?php echo esc_html( $view['tag'] ); ?> class="nova-type__title">
		<span class="nova-type__visually-hidden"><?php echo esc_html( $nova_sentence ); ?></span>
		<span class="nova-type__visual" aria-hidden="true">
			<?php if ( '' !== $view['before'] ) : ?>
				<span class="nova-type__before"><?php echo esc_html( $view['before'] ); ?></span>
			<?php endif; ?>
			<?php if ( $nova_words ) : ?>
				<span class="nova-type__words">
					<?php foreach ( $nova_words as $nova_index => $nova_word ) : ?>
						<span class="nova-type__word<?php echo 0 === $nova_index ? ' is-active' : ''; ?>"><?php echo esc_html( $nova_word ); ?></span>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>
			<?php if ( '' !== $view['after'] ) : ?>
				<span class="nova-type__after"><?php echo esc_html( $view['after'] ); ?></span>
			<?php endif; ?>
		</span>
	</<?php echo esc_html( $view['tag'] ); ?>>
	<?php if ( $nova_animated && $view['loop'] ) : ?>
		<button type="button" class="nova-type__pause" aria-pressed="false" hidden><?php esc_html_e( 'Pause animation', 'nova-elements' ); ?></button>
	<?php endif; ?>
</nova-rotator>
