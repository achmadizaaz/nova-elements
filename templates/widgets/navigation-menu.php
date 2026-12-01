<?php
/**
 * Navigation Menu. The menu markup comes from wp_nav_menu(). Without the script every link
 * stays visible and submenus open on hover and focus; the script adds the menu button,
 * submenu toggles, Escape and outside-click closing.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;
?>
<nova-menu class="nova-widget nova-nav nova-nav--<?php echo esc_attr( $kind . ' nova-nav--' . $preset . ' nova-nav--collapse-' . $view['collapse'] ); ?><?php echo $view['vertical'] ? ' nova-nav--vertical' : ''; ?>" data-submenu-label="<?php echo esc_attr( /* translators: %s: parent menu item text. */ __( 'Show submenu for %s', 'nova-elements' ) ); ?>">
	<nav aria-label="<?php echo esc_attr( $view['label'] ); ?>">
		<button class="nova-nav__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $view['panel'] ); ?>" hidden>
			<span class="nova-nav__bars" aria-hidden="true"></span>
			<span><?php echo esc_html( $view['toggle'] ); ?></span>
		</button>
		<div class="nova-nav__panel" id="<?php echo esc_attr( $view['panel'] ); ?>">
			<?php echo $view['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() escapes its own markup. ?>
		</div>
	</nav>
</nova-menu>
