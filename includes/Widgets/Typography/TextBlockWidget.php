<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/** Advanced Text Block (lead, columns, measure) and Drop Cap (decorated first letter) share the rich text template. */
abstract class TextBlockWidget extends TypographyWidget {
	protected const DROP_CAP = false;

	protected function template(): string {
		return 'typography-text';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Text', 'nova-elements' ) ) );
		if ( ! static::DROP_CAP ) {
			$this->add_text_control( 'lead', __( 'Lead paragraph', 'nova-elements' ), __( 'Our faculty combine research and teaching so every student learns from people who are moving their field forward.', 'nova-elements' ), true );
		}
		$this->add_control(
			'content_text',
			array(
				'label' => __( 'Content', 'nova-elements' ),
				'type' => Controls_Manager::WYSIWYG,
				'dynamic' => array( 'active' => true ),
				'default' => '<p>' . __( 'Founded as a small teaching college, the university now welcomes students from more than forty countries. Classes stay small, labs open early, and advisers know students by name. Graduates leave with a portfolio of real projects, a network of mentors, and the confidence to keep learning long after commencement.', 'nova-elements' ) . '</p><p>' . __( 'Each program pairs core study with fieldwork in partner organizations, so theory is tested against practice from the first year onward.', 'nova-elements' ) . '</p>',
			)
		);
		if ( static::DROP_CAP ) {
			$this->add_control( 'cap_lines', array( 'label' => __( 'Letter height in lines', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'min' => 2, 'max' => 5, 'step' => 1, 'default' => 3 ) );
		} else {
			$this->add_responsive_control(
				'text_columns',
				array(
					'label' => __( 'Columns', 'nova-elements' ),
					'type' => Controls_Manager::SELECT,
					'options' => array( '' => __( 'Preset default', 'nova-elements' ), '1' => '1', '2' => '2', '3' => '3' ),
					'selectors' => array( '{{WRAPPER}} .nova-type' => '--ne-type-columns: {{VALUE}};' ),
				)
			);
		}
		$this->add_responsive_control(
			'measure',
			array(
				'label' => __( 'Maximum line length', 'nova-elements' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'ch' ),
				'range' => array( 'ch' => array( 'min' => 30, 'max' => 140 ) ),
				'selectors' => array( '{{WRAPPER}} .nova-type' => '--ne-type-measure: {{SIZE}}ch;' ),
			)
		);
		$this->add_alignment_control();
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		if ( ! static::DROP_CAP ) {
			$this->add_text_style( 'lead', __( 'Lead paragraph', 'nova-elements' ), '.nova-type__lead' );
		}
		$this->add_text_style( 'body', __( 'Content', 'nova-elements' ), '.nova-type__body' );
		if ( static::DROP_CAP ) {
			$this->add_text_style( 'cap', __( 'Drop cap', 'nova-elements' ), '.nova-type__body > p:first-of-type::first-letter' );
		}
		$this->add_accent_control();
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$body = $this->rich_text( $settings['content_text'] ?? null );
		$lead = static::DROP_CAP ? '' : $this->text_value( $settings['lead'] ?? null );
		if ( '' === $body . $lead ) {
			return null;
		}
		$lines = $settings['cap_lines'] ?? 3;
		return array(
			'lead' => $lead,
			'body' => $body,
			'cap_lines' => is_numeric( $lines ) ? max( 2, min( 5, (int) $lines ) ) : 3,
			'drop_cap' => static::DROP_CAP,
		);
	}
}
