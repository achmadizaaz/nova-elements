<?php
/**
 * Announcement Box. A labelled aside; it is static content, so it does not use an alert role.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_title_id = $view['id'] . '-title';
?>
<aside class="nova-widget nova-inst nova-inst--<?php echo esc_attr( $kind . ' nova-inst--' . $preset . ' nova-inst--level-' . $view['level'] ); ?>"<?php echo '' !== $view['title'] ? ' aria-labelledby="' . esc_attr( $nova_title_id ) . '"' : ''; ?>>
	<div class="nova-inst__surface">
		<?php if ( '' !== $view['icon'] ) : ?>
			<span class="nova-inst__icon"><?php echo $view['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup with a validated icon value. ?></span>
		<?php endif; ?>
		<div class="nova-inst__body">
			<p class="nova-inst__meta">
				<span class="nova-inst__badge"><?php echo esc_html( $view['badge'] ); ?></span>
				<?php if ( $view['date'] ) : ?>
					<time class="nova-inst__date" datetime="<?php echo esc_attr( $view['date'][0] ); ?>"><?php echo esc_html( $view['date'][1] ); ?></time>
				<?php endif; ?>
			</p>
			<?php if ( '' !== $view['title'] ) : ?>
				<<?php echo esc_html( $view['tag'] ); ?> class="nova-inst__title" id="<?php echo esc_attr( $nova_title_id ); ?>"><?php echo esc_html( $view['title'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
			<?php endif; ?>
			<?php if ( '' !== $view['message'] ) : ?>
				<p class="nova-inst__description"><?php echo esc_html( $view['message'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $view['link'] ) : ?>
				<a class="nova-inst__link" <?php echo $view['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $view['link_label'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</aside>
