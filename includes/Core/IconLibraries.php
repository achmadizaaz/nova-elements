<?php

namespace NovaElements\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Adds Bootstrap Icons to Elementor's icon picker for every widget, Nova or not.
 * The library key is stored in Elementor documents, so it is a compatibility surface.
 * Elementor loads the stylesheet only on pages whose icon controls use the library.
 */
final class IconLibraries {
	public const BOOTSTRAP = 'nova-bootstrap-icons';
	public const BOOTSTRAP_VERSION = '1.13.2';

	public function __construct( private string $plugin_file ) {}

	public function register(): void {
		add_filter( 'elementor/icons_manager/additional_tabs', array( $this, 'tabs' ) );
	}

	public function tabs( mixed $tabs ): array {
		$tabs = is_array( $tabs ) ? $tabs : array();
		$base = 'assets/vendor/bootstrap-icons/';
		$tabs[ self::BOOTSTRAP ] = array(
			'name' => self::BOOTSTRAP,
			'label' => __( 'Bootstrap Icons', 'nova-elements' ),
			'url' => plugins_url( $base . 'bootstrap-icons.min.css', $this->plugin_file ),
			'enqueue' => array(),
			'prefix' => 'bi-',
			'displayPrefix' => 'bi',
			'labelIcon' => 'bi bi-bootstrap',
			'ver' => self::BOOTSTRAP_VERSION,
			'fetchJson' => plugins_url( $base . 'bootstrap-icons.json', $this->plugin_file ),
			'native' => false,
		);
		return $tabs;
	}
}
