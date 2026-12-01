<?php
/**
 * Progress Bar, Skill Bar and Circular Progress. Fills are complete without JavaScript;
 * the script only delays them until the widget is visible.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_list = $view['multiple'];
$nova_shape = $view['ring'] ? 'ring' : 'bar';
?>
<nova-meters class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?>"<?php echo $view['animate'] ? ' data-fill' : ''; ?>>
	<?php if ( '' !== $view['heading'] ) : ?>
		<<?php echo esc_html( $view['tag'] ); ?> class="nova-mkt__heading"><?php echo esc_html( $view['heading'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
	<?php endif; ?>
	<<?php echo $nova_list ? 'ul role="list"' : 'div'; ?> class="nova-mkt__items">
		<?php
		foreach ( $view['items'] as $nova_index => $nova_item ) :
			$nova_id = 'nova-meter-' . $this->get_id() . '-' . $nova_index;
			?>
			<<?php echo $nova_list ? 'li' : 'div'; ?> class="nova-mkt__item nova-mkt__surface" style="<?php echo esc_attr( '--ne-mkt-value:' . $nova_item['value'] ); ?>">
				<div class="nova-mkt__meta">
					<span class="nova-mkt__label" id="<?php echo esc_attr( $nova_id ); ?>"><?php echo esc_html( $nova_item['label'] ); ?></span>
					<?php if ( $view['show_value'] && ! $view['ring'] ) : ?>
						<span class="nova-mkt__value" aria-hidden="true"><?php echo esc_html( $nova_item['display'] ); ?></span>
					<?php endif; ?>
				</div>
				<div class="nova-mkt__<?php echo esc_attr( $nova_shape ); ?>" role="meter" aria-labelledby="<?php echo esc_attr( $nova_id ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( (string) $nova_item['value'] ); ?>" aria-valuetext="<?php echo esc_attr( $nova_item['display'] ); ?>">
					<span class="nova-mkt__fill"></span>
					<?php if ( $view['show_value'] && $view['ring'] ) : ?>
						<span class="nova-mkt__value" aria-hidden="true"><?php echo esc_html( $nova_item['display'] ); ?></span>
					<?php endif; ?>
				</div>
				<?php if ( '' !== $nova_item['description'] ) : ?>
					<p class="nova-mkt__description"><?php echo esc_html( $nova_item['description'] ); ?></p>
				<?php endif; ?>
			</<?php echo $nova_list ? 'li' : 'div'; ?>>
		<?php endforeach; ?>
	</<?php echo $nova_list ? 'ul' : 'div'; ?>>
</nova-meters>
