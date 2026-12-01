<?php
/**
 * Search Box. A standard GET form to the WordPress search, so it needs no script or endpoint.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<form class="nova-widget nova-nav nova-nav--<?php echo esc_attr( $kind . ' nova-nav--' . $preset ); ?><?php echo $view['icon_only'] ? ' nova-nav--icon-only' : ''; ?>" role="search" method="get" action="<?php echo esc_url( $view['action'] ); ?>">
	<label class="nova-nav__label<?php echo $view['show_label'] ? '' : ' nova-nav__visually-hidden'; ?>" for="<?php echo esc_attr( $view['id'] ); ?>"><?php echo esc_html( $view['label'] ); ?></label>
	<div class="nova-nav__field">
		<input class="nova-nav__input" type="search" id="<?php echo esc_attr( $view['id'] ); ?>" name="s" value="<?php echo esc_attr( $view['value'] ); ?>"<?php echo '' !== $view['placeholder'] ? ' placeholder="' . esc_attr( $view['placeholder'] ) . '"' : ''; ?> autocomplete="off" enterkeyhint="search">
		<?php if ( '' !== $view['post_type'] ) : ?>
			<input type="hidden" name="post_type" value="<?php echo esc_attr( $view['post_type'] ); ?>">
		<?php endif; ?>
		<button class="nova-nav__submit" type="submit">
			<?php if ( '' !== $view['icon'] ) : ?>
				<span class="nova-nav__icon"><?php echo $view['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor icon markup with a validated icon value. ?></span>
			<?php endif; ?>
			<span class="<?php echo $view['icon_only'] && '' !== $view['icon'] ? 'nova-nav__visually-hidden' : 'nova-nav__button-text'; ?>"><?php echo esc_html( $view['button'] ); ?></span>
		</button>
	</div>
</form>
