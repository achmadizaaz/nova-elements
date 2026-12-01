<?php
/**
 * Blockquote. The attribution sits in a figcaption outside the quote, as HTML recommends.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_has_caption = '' !== $view['author'] . $view['role'] . $view['source'];
?>
<figure class="nova-widget nova-type nova-type--<?php echo esc_attr( $kind . ' nova-type--' . $preset ); ?>">
	<div class="nova-type__surface">
		<span class="nova-type__glyph" aria-hidden="true">&ldquo;</span>
		<blockquote class="nova-type__quote"<?php echo '' !== $view['cite'] ? ' cite="' . esc_url( $view['cite'] ) . '"' : ''; ?>>
			<p><?php echo esc_html( $view['quote'] ); ?></p>
		</blockquote>
		<?php if ( $nova_has_caption ) : ?>
			<figcaption class="nova-type__caption">
				<?php if ( '' !== $view['image'] ) : ?>
					<span class="nova-type__avatar"><?php echo $view['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or an escaped URL. ?></span>
				<?php endif; ?>
				<span class="nova-type__attribution">
					<?php if ( '' !== $view['author'] ) : ?>
						<span class="nova-type__author"><?php echo esc_html( $view['author'] ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $view['role'] || '' !== $view['source'] ) : ?>
						<span class="nova-type__role">
							<?php echo esc_html( $view['role'] ); ?>
							<?php if ( '' !== $view['source'] ) : ?>
								<?php echo '' !== $view['role'] ? '· ' : ''; ?>
								<?php if ( '' !== $view['source_link'] ) : ?>
									<a <?php echo $view['source_link']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><cite><?php echo esc_html( $view['source'] ); ?></cite></a>
								<?php else : ?>
									<cite><?php echo esc_html( $view['source'] ); ?></cite>
								<?php endif; ?>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</span>
			</figcaption>
		<?php endif; ?>
	</div>
</figure>
