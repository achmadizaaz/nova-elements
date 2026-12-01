<?php
/**
 * Standalone checks for the editor additions: the Bootstrap Icons library tab and the panel badge.
 * The icon picker and badge are verified in the Elementor editor separately.
 */

namespace {
	use NovaElements\Core\IconLibraries;

	require __DIR__ . '/stubs.php';

	$root = dirname( __DIR__ );
	$libraries = new IconLibraries( $root . '/nova-elements.php' );
	$tabs = $libraries->tabs( array( 'other' => array( 'name' => 'other' ) ) );
	$tab = $tabs[ IconLibraries::BOOTSTRAP ] ?? array();
	check( isset( $tabs['other'] ) && 'nova-bootstrap-icons' === ( $tab['name'] ?? '' ), 'The Bootstrap Icons tab is added under a stable key and other tabs are kept.' );
	check( 'bi-' === $tab['prefix'] && 'bi' === $tab['displayPrefix'] && false === $tab['native'] && IconLibraries::BOOTSTRAP_VERSION === $tab['ver'], 'The tab uses Bootstrap class names and is versioned.' );
	check( str_ends_with( $tab['url'], 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css' ) && str_ends_with( $tab['fetchJson'], 'assets/vendor/bootstrap-icons/bootstrap-icons.json' ), 'The tab points at the bundled stylesheet and icon list.' );
	check( isset( $libraries->tabs( 'not an array' )[ IconLibraries::BOOTSTRAP ] ), 'A malformed filter value still yields the tab.' );

	$base = $root . '/assets/vendor/bootstrap-icons/';
	$list = json_decode( (string) file_get_contents( $base . 'bootstrap-icons.json' ), true );
	check( is_array( $list['icons'] ?? null ) && count( $list['icons'] ) > 2000 && in_array( 'mortarboard', $list['icons'], true ), 'The icon list is in the picker format and complete.' );
	$css = (string) file_get_contents( $base . 'bootstrap-icons.min.css' );
	check( str_contains( $css, 'Bootstrap Icons v' . IconLibraries::BOOTSTRAP_VERSION ) && str_contains( $css, 'fonts/bootstrap-icons.woff2' ) && str_contains( $css, '.bi-mortarboard::before' ), 'The bundled stylesheet matches the declared version and font path.' );
	check( is_readable( $base . 'fonts/bootstrap-icons.woff2' ) && is_readable( $base . 'fonts/bootstrap-icons.woff' ) && str_contains( (string) file_get_contents( $base . 'LICENSE' ), 'MIT' ), 'The fonts and the MIT license are bundled.' );

	$editor = (string) file_get_contents( $root . '/assets/css/editor.min.css' );
	check( str_contains( $editor, '.elementor-element[data-library-element-type^=ne-]::after' ) && str_contains( $editor, 'content:"NE"' ), 'The editor stylesheet badges only widget tiles whose type starts with ne-.' );
	echo "All editor checks passed.\n";
}
