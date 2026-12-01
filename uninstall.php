<?php
/**
 * Keep site options by default so a reinstall recovers widget and style settings.
 * When the site opted in under Nova Elements → Settings, remove only Nova Elements options.
 * Posts, pages and Elementor documents are never changed.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// Keep in sync with NovaElements\Core\Settings::options(). The autoloader may be absent during uninstall.
$nova_elements_uninstall = static function (): void {
	$preferences = get_option( 'nova_elements_preferences', array() );
	if ( ! is_array( $preferences ) || '1' !== ( $preferences['delete_data'] ?? null ) ) {
		return;
	}
	foreach ( array( 'nova_elements_widgets', 'nova_elements_palette', 'nova_elements_global_style', 'nova_elements_preferences' ) as $option ) {
		delete_option( $option );
	}
};

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $nova_elements_site ) {
		switch_to_blog( $nova_elements_site );
		$nova_elements_uninstall();
		restore_current_blog();
	}
} else {
	$nova_elements_uninstall();
}
