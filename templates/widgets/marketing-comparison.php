<?php
/**
 * Pricing Comparison. A real table; narrow screens scroll it inside a labelled, focusable region.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_caption = '' !== $view['heading'] ? $view['heading'] : __( 'Plan comparison', 'nova-elements' );
?>
<div class="nova-widget nova-mkt nova-mkt--<?php echo esc_attr( $kind . ' nova-mkt--' . $preset ); ?>">
	<div class="nova-mkt__scroll nova-mkt__surface" role="region" tabindex="0" aria-label="<?php echo esc_attr( $nova_caption ); ?>">
		<table class="nova-mkt__table">
			<caption class="nova-mkt__heading<?php echo '' === $view['heading'] ? ' nova-mkt__visually-hidden' : ''; ?>"><?php echo esc_html( $nova_caption ); ?></caption>
			<thead>
				<tr>
					<td></td>
					<?php foreach ( $view['plans'] as $nova_plan ) : ?>
						<th scope="col" class="<?php echo $nova_plan['featured'] ? 'is-featured' : ''; ?>">
							<?php if ( '' !== $nova_plan['badge'] ) : ?>
								<span class="nova-mkt__badge"><?php echo esc_html( $nova_plan['badge'] ); ?></span>
							<?php endif; ?>
							<span class="nova-mkt__title"><?php echo esc_html( $nova_plan['name'] ); ?></span>
							<?php if ( '' !== $nova_plan['price'] ) : ?>
								<span class="nova-mkt__price"><span class="nova-mkt__value"><?php echo esc_html( $nova_plan['price'] ); ?></span>
								<?php if ( '' !== $nova_plan['period'] ) : ?>
									<span class="nova-mkt__period"><?php echo esc_html( $nova_plan['period'] ); ?></span>
								<?php endif; ?>
								</span>
							<?php endif; ?>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $view['rows'] as $nova_row ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $nova_row['label'] ); ?></th>
						<?php foreach ( $nova_row['values'] as $nova_index => $nova_value ) : ?>
							<td class="nova-mkt__description<?php echo $view['plans'][ $nova_index ]['featured'] ? ' is-featured' : ''; ?>">
								<?php if ( in_array( strtolower( $nova_value ), array( 'yes', 'no' ), true ) ) : ?>
									<span class="nova-mkt__mark nova-mkt__mark--<?php echo esc_attr( strtolower( $nova_value ) ); ?>" aria-hidden="true"></span>
									<span class="nova-mkt__visually-hidden"><?php echo 'yes' === strtolower( $nova_value ) ? esc_html__( 'Included', 'nova-elements' ) : esc_html__( 'Not included', 'nova-elements' ); ?></span>
								<?php else : ?>
									<?php echo esc_html( $nova_value ); ?>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<?php if ( array_filter( array_column( $view['plans'], 'link' ) ) ) : ?>
				<tfoot>
					<tr>
						<td></td>
						<?php foreach ( $view['plans'] as $nova_plan ) : ?>
							<td class="<?php echo $nova_plan['featured'] ? 'is-featured' : ''; ?>">
								<?php if ( '' !== $nova_plan['link'] ) : ?>
									<a class="nova-mkt__button<?php echo $nova_plan['featured'] ? ' nova-mkt__button--primary' : ''; ?>" <?php echo $nova_plan['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>>
										<?php echo esc_html( $nova_plan['button'] ); ?>
										<span class="nova-mkt__visually-hidden"><?php echo esc_html( sprintf( /* translators: %s: plan name. */ __( '(%s)', 'nova-elements' ), $nova_plan['name'] ) ); ?></span>
									</a>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
				</tfoot>
			<?php endif; ?>
		</table>
	</div>
</div>
