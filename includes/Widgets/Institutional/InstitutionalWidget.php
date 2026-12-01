<?php

namespace NovaElements\Widgets\Institutional;

use Elementor\Controls_Manager;
use NovaElements\Widgets\Base\ViewWidget;

defined( 'ABSPATH' ) || exit;

/** Shared base for Education & Institutional widgets: one conditional stylesheet, no script. */
abstract class InstitutionalWidget extends ViewWidget {
	public function get_style_depends(): array {
		return array( 'nova-elements-institutional' );
	}

	protected function add_accent_control( string $label = '' ): void {
		$this->add_control( 'accent_color', array( 'label' => '' !== $label ? $label : __( 'Accent color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-inst' => '--ne-inst-accent: {{VALUE}};' ) ) );
	}

	protected function add_surface_style( string $label ): void {
		$this->start_controls_section( 'surface_style', array( 'label' => $label, 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_panel_style( '.nova-inst__surface' );
		$this->end_controls_section();
	}

	/** A local date from an Elementor DATE_TIME value in the site time zone, or null. */
	protected function site_date( mixed $value ): ?\DateTimeImmutable {
		$value = $this->text_value( $value );
		return '' === $value ? null : ( date_create_immutable( $value, wp_timezone() ) ?: null );
	}

	/** True for Elementor's placeholder image, which is never real content. */
	protected function is_placeholder( mixed $media ): bool {
		return is_array( $media ) && 0 === (int) ( $media['id'] ?? 0 ) && str_contains( (string) ( $media['url'] ?? '' ), '/elementor/assets/images/placeholder' );
	}
}
