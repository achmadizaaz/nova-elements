<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class GradientHeadingWidget extends HeadingPartsWidget {
	public function get_name(): string {
		return 'ne-gradient-heading';
	}

	public function get_title(): string {
		return __( 'Gradient Heading', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-t-letter';
	}

	public function get_keywords(): array {
		return array( 'gradient', 'heading', 'title', 'color', 'shimmer' );
	}

	protected function register_parts(): void {
		$this->add_text_control( 'title', __( 'Heading', 'nova-elements' ), __( 'Shape the future of learning', 'nova-elements' ) );
	}

	protected function register_part_styles(): void {
		foreach ( array( 'start' => __( 'Gradient start', 'nova-elements' ), 'middle' => __( 'Gradient middle', 'nova-elements' ), 'end' => __( 'Gradient end', 'nova-elements' ) ) as $stop => $label ) {
			$this->add_control( 'gradient_' . $stop, array( 'label' => $label, 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-type' => '--ne-type-gradient-' . $stop . ': {{VALUE}};' ) ) );
		}
		$this->add_control( 'gradient_angle', array( 'label' => __( 'Gradient angle', 'nova-elements' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'deg' ), 'range' => array( 'deg' => array( 'min' => 0, 'max' => 360 ) ), 'selectors' => array( '{{WRAPPER}} .nova-type' => '--ne-type-gradient-angle: {{SIZE}}deg;' ) ) );
		$this->add_control( 'shimmer', array( 'label' => __( 'Slow color shift', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'Off when visitors prefer reduced motion.', 'nova-elements' ) ) );
	}

	protected function parts( array $settings ): array {
		return array(
			'parts' => array( array( 'accent', $this->text_value( $settings['title'] ?? null ) ) ),
			'modifiers' => 'yes' === ( $settings['shimmer'] ?? '' ) ? array( 'shimmer' ) : array(),
		);
	}
}
