<?php
/**
 * Hero Banner. A section labelled by its title; the image sits behind or beside the copy.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_title_id = $view['id'] . '-title';
?>
<section class="nova-widget nova-hero nova-hero--<?php echo esc_attr( $preset . ' nova-hero--media-' . $view['mode'] ); ?>"<?php echo '' !== $view['title'] ? ' aria-labelledby="' . esc_attr( $nova_title_id ) . '"' : ''; ?>>
	<div class="nova-hero__inner">
	<?php if ( '' !== $view['image'] ) : ?>
		<div class="nova-hero__media"><?php echo $view['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup or escaped attributes. ?></div>
	<?php endif; ?>
	<div class="nova-hero__content">
		<?php if ( '' !== $view['eyebrow'] ) : ?>
			<p class="nova-hero__eyebrow"><?php echo esc_html( $view['eyebrow'] ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $view['title'] ) : ?>
			<<?php echo esc_html( $view['tag'] ); ?> class="nova-hero__title" id="<?php echo esc_attr( $nova_title_id ); ?>"><?php echo esc_html( $view['title'] ); ?></<?php echo esc_html( $view['tag'] ); ?>>
		<?php endif; ?>
		<?php if ( '' !== $view['description'] ) : ?>
			<p class="nova-hero__description"><?php echo esc_html( $view['description'] ); ?></p>
		<?php endif; ?>
		<?php if ( $view['buttons'] ) : ?>
			<p class="nova-hero__actions">
				<?php foreach ( $view['buttons'] as $nova_kind => list( $nova_label, $nova_link ) ) : ?>
					<a class="nova-hero__button nova-hero__button--<?php echo esc_attr( $nova_kind ); ?>" <?php echo $nova_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes render attributes. ?>><?php echo esc_html( $nova_label ); ?></a>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>
		<?php if ( $view['highlights'] ) : ?>
			<ul class="nova-hero__highlights" role="list">
				<?php foreach ( $view['highlights'] as $nova_highlight ) : ?>
					<li><?php echo esc_html( $nova_highlight ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	</div>
</section>
