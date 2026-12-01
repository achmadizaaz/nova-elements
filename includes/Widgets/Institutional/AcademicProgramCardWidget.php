<?php

namespace NovaElements\Widgets\Institutional;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * A manually filled program card. Sites with Nova University Core can list program posts with its
 * nuc-programs widget instead; this card needs no content model.
 */
final class AcademicProgramCardWidget extends InstitutionalWidget {
	public function get_name(): string {
		return 'ne-academic-program-card';
	}

	public function get_title(): string {
		return __( 'Academic Program Card', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_keywords(): array {
		return array( 'program', 'degree', 'course', 'study', 'faculty' );
	}

	protected function template(): string {
		return 'institutional-program';
	}

	/** Fact settings in display order: key => label. */
	private function fact_labels(): array {
		return array(
			'faculty' => __( 'Faculty', 'nova-elements' ),
			'duration' => __( 'Duration', 'nova-elements' ),
			'credits' => __( 'Credits', 'nova-elements' ),
			'mode' => __( 'Study mode', 'nova-elements' ),
			'intake' => __( 'Intake', 'nova-elements' ),
			'accreditation' => __( 'Accreditation', 'nova-elements' ),
		);
	}

	protected function register_controls(): void {
		$defaults = array( 'faculty' => __( 'Faculty of Engineering', 'nova-elements' ), 'duration' => __( '4 years', 'nova-elements' ), 'credits' => __( '144 credits', 'nova-elements' ), 'mode' => __( 'Full time', 'nova-elements' ), 'intake' => __( 'August', 'nova-elements' ), 'accreditation' => __( 'A (Excellent)', 'nova-elements' ) );
		$this->start_controls_section( 'content', array( 'label' => __( 'Program', 'nova-elements' ) ) );
		$this->add_text_control( 'degree', __( 'Degree level', 'nova-elements' ), __( 'Bachelor', 'nova-elements' ) );
		$this->add_text_control( 'title', __( 'Program name', 'nova-elements' ), __( 'Computer Science', 'nova-elements' ) );
		$this->add_control( 'heading_tag', array( 'label' => __( 'Title HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h3', 'options' => array( 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4' ) ) );
		$this->add_text_control( 'description', __( 'Summary', 'nova-elements' ), __( 'Software engineering, data science and artificial intelligence, with a final-year industry project.', 'nova-elements' ), true );
		foreach ( $this->fact_labels() as $key => $label ) {
			$this->add_text_control( 'fact_' . $key, $label, $defaults[ $key ] );
		}
		$this->add_control( 'program_image', array( 'label' => __( 'Image', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'dynamic' => array( 'active' => true ) ) );
		$this->add_text_control( 'button_label', __( 'Button text', 'nova-elements' ), __( 'View program', 'nova-elements' ) );
		$this->add_link_control( 'link', __( 'Program link', 'nova-elements' ), array( 'button_label!' => '' ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'degree', __( 'Degree level', 'nova-elements' ), '.nova-inst__badge' );
		$this->add_text_style( 'title', __( 'Program name', 'nova-elements' ), '.nova-inst__title' );
		$this->add_text_style( 'body', __( 'Summary', 'nova-elements' ), '.nova-inst__description' );
		$this->add_text_style( 'fact', __( 'Facts', 'nova-elements' ), '.nova-inst__facts' );
		$this->add_accent_control();
		$this->end_controls_section();
		$this->add_surface_style( __( 'Card', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$title = $this->text_value( $settings['title'] ?? null );
		if ( '' === $title ) {
			return null;
		}
		$facts = array();
		foreach ( $this->fact_labels() as $key => $label ) {
			$value = $this->text_value( $settings[ 'fact_' . $key ] ?? null );
			if ( '' !== $value ) {
				$facts[] = array( $label, $value );
			}
		}
		$image = $settings['program_image'] ?? null;
		$label = $this->text_value( $settings['button_label'] ?? null );
		$tag = $settings['heading_tag'] ?? 'h3';
		return array(
			'degree' => $this->text_value( $settings['degree'] ?? null ),
			'title' => $title,
			'tag' => in_array( $tag, array( 'h2', 'h3', 'h4' ), true ) ? $tag : 'h3',
			'description' => $this->text_value( $settings['description'] ?? null ),
			'facts' => $facts,
			'image' => $this->is_placeholder( $image ) ? '' : $this->media_image( $image, 'large', true ),
			'button' => $label,
			'link' => '' === $label ? '' : $this->link_attributes( 'program_link', $settings['link'] ?? null ),
		);
	}
}
