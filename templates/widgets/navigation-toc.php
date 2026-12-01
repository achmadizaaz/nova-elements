<?php
/**
 * Table of Contents. The script fills the list from the page headings and reveals the widget;
 * it stays hidden without the script or headings. The empty message shows only in the editor.
 *
 * @var array  $view
 * @var string $preset
 * @var string $kind
 */

defined( 'ABSPATH' ) || exit;

$nova_classes = 'nova-widget nova-nav nova-nav--' . $kind . ' nova-nav--' . $preset;
if ( $view['sticky'] ) {
	$nova_classes .= ' nova-nav--sticky';
}
$nova_title_id = $view['id'] . '-title';
?>
<nova-toc class="<?php echo esc_attr( $nova_classes ); ?>" data-levels="<?php echo esc_attr( implode( ',', $view['levels'] ) ); ?>" data-source="<?php echo esc_attr( $view['source'] ); ?>"<?php echo $view['numbered'] ? ' data-numbered' : ''; ?><?php echo $view['highlight'] ? ' data-highlight' : ''; ?> hidden>
	<nav aria-labelledby="<?php echo esc_attr( $nova_title_id ); ?>">
		<?php if ( $view['collapsible'] ) : ?>
			<details class="nova-nav__toc-panel" open>
				<summary class="nova-nav__toc-title" id="<?php echo esc_attr( $nova_title_id ); ?>"><?php echo esc_html( $view['title'] ); ?></summary>
				<ol class="nova-nav__toc"></ol>
			</details>
		<?php else : ?>
			<p class="nova-nav__toc-title" id="<?php echo esc_attr( $nova_title_id ); ?>"><?php echo esc_html( $view['title'] ); ?></p>
			<ol class="nova-nav__toc"></ol>
		<?php endif; ?>
		<p class="nova-nav__toc-empty" hidden><?php echo esc_html( $view['empty'] ); ?></p>
	</nav>
</nova-toc>
