<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;
use NovaElements\Widgets\Base\ViewWidget;

defined( 'ABSPATH' ) || exit;

/** Shared base for Layout & Navigation widgets: one conditional stylesheet and an optional shared script. */
abstract class NavigationWidget extends ViewWidget {
	/** Set when the widget's markup is enhanced by assets/js/navigation.js. */
	protected const SCRIPT = false;

	public function get_style_depends(): array {
		return array( 'nova-elements-navigation' );
	}

	public function get_script_depends(): array {
		return static::SCRIPT ? array( 'nova-elements-navigation' ) : array();
	}

	protected function add_accent_control( string $label = '' ): void {
		$this->add_control( 'accent_color', array( 'label' => '' !== $label ? $label : __( 'Accent color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-nav' => '--ne-nav-accent: {{VALUE}};' ) ) );
	}

	protected function add_alignment_control(): void {
		$this->add_responsive_control(
			'alignment',
			array(
				'label' => __( 'Alignment', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), 'flex-start' => __( 'Start', 'nova-elements' ), 'center' => __( 'Center', 'nova-elements' ), 'flex-end' => __( 'End', 'nova-elements' ) ),
				'selectors' => array( '{{WRAPPER}} .nova-nav' => '--ne-nav-justify: {{VALUE}};' ),
			)
		);
	}

	protected function in_editor(): bool {
		return class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	/** An editor-only hint for a widget that has nothing to show yet. */
	protected function editor_notice( string $message ): ?array {
		return $this->in_editor() && current_user_can( 'edit_posts' ) ? array( 'notice' => $message ) : null;
	}
}
