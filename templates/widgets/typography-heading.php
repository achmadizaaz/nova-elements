<?php
/**
 * Gradient Heading, Dual Color Heading and Text Highlight: an optional eyebrow, a title made of
 * plain, accent or marked parts, and an optional description.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_element = $view['element'];
$nova_classes = 'nova-widget nova-type nova-type--' . $kind . ' nova-type--' . $preset;
foreach ( $view['modifiers'] as $nova_modifier ) {
	$nova_classes .= ' nova-type--' . $nova_modifier;
}
?>
<<?php echo esc_html( $nova_element ); ?> class="<?php echo esc_attr( $nova_classes ); ?>"<?php echo $view['pending'] ? ' data-draw' : ''; ?>>
	<?php if ( '' !== $view['eyebrow'] ) : ?>
		<p class="nova-type__eyebrow"><?php echo esc_html( $view['eyebrow'] ); ?></p>
	<?php endif; ?>
	<<?php echo esc_html( $view['tag'] ); ?> class="nova-type__title">
		<?php
		foreach ( $view['parts'] as list( $nova_role, $nova_text ) ) :
			if ( 'plain' === $nova_role ) :
				?>
				<span class="nova-type__plain"><?php echo esc_html( $nova_text ); ?></span>
			<?php elseif ( 'accent' === $nova_role ) : ?>
				<span class="nova-type__accent"><?php echo esc_html( $nova_text ); ?></span>
			<?php else : ?>
				<span class="nova-type__mark"><span class="nova-type__mark-text"><?php echo esc_html( $nova_text ); ?></span><?php if ( $view['shape'] ) : ?><svg class="nova-type__shape" viewBox="0 0 500 150" preserveAspectRatio="none" aria-hidden="true" focusable="false"><?php foreach ( $view['shape'] as $nova_path ) : ?><path d="<?php echo esc_attr( $nova_path ); ?>" pathLength="1"/><?php endforeach; ?></svg><?php endif; ?></span>
				<?php
			endif;
		endforeach;
		?>
	</<?php echo esc_html( $view['tag'] ); ?>>
	<?php if ( '' !== $view['description'] ) : ?>
		<p class="nova-type__description"><?php echo esc_html( $view['description'] ); ?></p>
	<?php endif; ?>
</<?php echo esc_html( $nova_element ); ?>>
