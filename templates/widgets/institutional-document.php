<?php
/**
 * Document Card. The button names the file type and size so visitors know what they will get.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_facts = array_filter( array( $view['type'], $view['size'] ) );
?>
<article class="nova-widget nova-inst nova-inst--<?php echo esc_attr( $kind . ' nova-inst--' . $preset ); ?>">
	<div class="nova-inst__surface">
		<span class="nova-inst__file" aria-hidden="true"><span><?php echo esc_html( '' !== $view['type'] ? $view['type'] : __( 'FILE', 'nova-elements' ) ); ?></span></span>
		<div class="nova-inst__body">
			<<?php echo esc_html( $view['tag'] ); ?> class="nova-inst__title"><?php echo esc_html( $view['title'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
			<?php if ( '' !== $view['description'] ) : ?>
				<p class="nova-inst__description"><?php echo esc_html( $view['description'] ); ?></p>
			<?php endif; ?>
			<?php if ( $nova_facts || '' !== $view['updated'] ) : ?>
				<p class="nova-inst__meta">
					<?php if ( $nova_facts ) : ?>
						<span class="nova-inst__facts"><?php echo esc_html( implode( ' · ', $nova_facts ) ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $view['updated'] ) : ?>
						<span class="nova-inst__date"><?php echo esc_html( $view['updated'] ); ?></span>
					<?php endif; ?>
				</p>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $view['link'] ) : ?>
			<a class="nova-inst__button" <?php echo $view['link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>>
		<?php else : ?>
			<a class="nova-inst__button" href="<?php echo esc_url( $view['url'] ); ?>"<?php echo 'download' === $view['mode'] ? ' download' : ' target="_blank" rel="noopener"'; ?>>
		<?php endif; ?>
			<?php echo esc_html( $view['button'] ); ?>
			<span class="nova-inst__visually-hidden"><?php echo esc_html( sprintf( /* translators: 1: document title, 2: file type and size. */ __( '%1$s (%2$s)', 'nova-elements' ), $view['title'], $nova_facts ? implode( ', ', $nova_facts ) : __( 'file', 'nova-elements' ) ) ); ?><?php echo $view['new_tab'] ? esc_html__( ', opens in a new tab', 'nova-elements' ) : ''; ?></span>
		</a>
	</div>
</article>
