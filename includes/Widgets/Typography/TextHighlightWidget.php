<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class TextHighlightWidget extends HeadingPartsWidget {
	protected const SCRIPT = true;

	/** Hand-drawn marks in a 500 × 150 box stretched over the highlighted words. */
	private const SHAPES = array(
		'underline' => array( 'M7 128 C 140 112, 360 108, 493 124' ),
		'double' => array( 'M7 118 C 150 104, 350 102, 493 116', 'M40 138 C 180 126, 330 124, 462 136' ),
		'curly' => array( 'M5 128 Q 30 104 55 128 T 105 128 T 155 128 T 205 128 T 255 128 T 305 128 T 355 128 T 405 128 T 455 128 T 495 128' ),
		'circle' => array( 'M262 12 C 96 4, 8 40, 14 82 C 20 126, 190 146, 330 140 C 470 132, 506 92, 482 52 C 456 14, 330 2, 168 20' ),
		'strike' => array( 'M5 84 C 160 72, 340 70, 495 80' ),
		'marker' => array(),
	);

	public function get_name(): string {
		return 'ne-text-highlight';
	}

	public function get_title(): string {
		return __( 'Text Highlight', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-text-field';
	}

	public function get_keywords(): array {
		return array( 'highlight', 'underline', 'circle', 'marker', 'emphasis' );
	}

	protected function register_parts(): void {
		$this->add_text_control( 'before_text', __( 'Text before', 'nova-elements' ), __( 'Research that makes', 'nova-elements' ) );
		$this->add_text_control( 'highlight_text', __( 'Highlighted text', 'nova-elements' ), __( 'a real difference', 'nova-elements' ) );
		$this->add_text_control( 'after_text', __( 'Text after', 'nova-elements' ), '' );
		$this->add_control(
			'shape',
			array(
				'label' => __( 'Mark', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'underline',
				'options' => array(
					'underline' => __( 'Underline', 'nova-elements' ),
					'double' => __( 'Double underline', 'nova-elements' ),
					'curly' => __( 'Wavy underline', 'nova-elements' ),
					'circle' => __( 'Circle', 'nova-elements' ),
					'strike' => __( 'Strike-through', 'nova-elements' ),
					'marker' => __( 'Highlighter', 'nova-elements' ),
				),
			)
		);
		$this->add_control( 'draw_on_view', array( 'label' => __( 'Draw when visible', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => __( 'Skipped when visitors prefer reduced motion. The mark is complete without scripts.', 'nova-elements' ) ) );
	}

	protected function register_part_styles(): void {
		$this->add_text_style( 'mark', __( 'Highlighted text', 'nova-elements' ), '.nova-type__mark-text' );
		$this->add_accent_control( __( 'Mark color', 'nova-elements' ) );
		$this->add_size( 'mark_width', __( 'Mark thickness', 'nova-elements' ), '.nova-type', '--ne-type-stroke', 20 );
	}

	protected function parts( array $settings ): array {
		$shape = $settings['shape'] ?? 'underline';
		$shape = isset( self::SHAPES[ $shape ] ) ? $shape : 'underline';
		$draw = 'yes' === ( $settings['draw_on_view'] ?? '' );
		return array(
			'parts' => array(
				array( 'plain', $this->text_value( $settings['before_text'] ?? null ) ),
				array( 'mark', $this->text_value( $settings['highlight_text'] ?? null ) ),
				array( 'plain', $this->text_value( $settings['after_text'] ?? null ) ),
			),
			'modifiers' => array( 'mark-' . $shape ),
			'shape' => self::SHAPES[ $shape ],
			'element' => 'nova-draw',
			'pending' => $draw,
		);
	}
}
