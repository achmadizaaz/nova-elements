<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/** Gradient Heading, Dual Color Heading and Text Highlight share the parts template and text controls. */
abstract class HeadingPartsWidget extends TypographyWidget {
	protected function template(): string {
		return 'typography-heading';
	}

	/** Widget-specific content controls, placed after the eyebrow. */
	abstract protected function register_parts(): void;

	/** Widget-specific style controls inside the Text section. */
	protected function register_part_styles(): void {}

	/** Returns [ parts, modifiers, shape paths, element, pending ] for the template. */
	abstract protected function parts( array $settings ): array;

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Heading', 'nova-elements' ) ) );
		$this->add_text_control( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), '' );
		$this->register_parts();
		$this->add_title_tag_control();
		$this->add_text_control( 'description', __( 'Description', 'nova-elements' ), '', true );
		$this->add_alignment_control();
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), '.nova-type__eyebrow' );
		$this->add_text_style( 'title', __( 'Heading', 'nova-elements' ), '.nova-type__title' );
		$this->register_part_styles();
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-type__description' );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$result = $this->parts( $settings );
		$parts = array_values( array_filter( $result['parts'], static fn ( array $part ): bool => '' !== $part[1] ) );
		if ( ! $parts ) {
			return null;
		}
		return array(
			'eyebrow' => $this->text_value( $settings['eyebrow'] ?? null ),
			'description' => $this->text_value( $settings['description'] ?? null ),
			'tag' => $this->title_tag( $settings['heading_tag'] ?? null ),
			'parts' => $parts,
			'modifiers' => $result['modifiers'] ?? array(),
			'shape' => $result['shape'] ?? array(),
			'element' => $result['element'] ?? 'div',
			'pending' => $result['pending'] ?? false,
		);
	}
}
