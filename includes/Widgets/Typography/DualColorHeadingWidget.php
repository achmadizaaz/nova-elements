<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class DualColorHeadingWidget extends HeadingPartsWidget {
	private const STYLES = array( 'color', 'underline', 'background', 'outline' );

	public function get_name(): string {
		return 'ne-dual-color-heading';
	}

	public function get_title(): string {
		return __( 'Dual Color Heading', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-heading';
	}

	public function get_keywords(): array {
		return array( 'dual', 'two color', 'heading', 'accent', 'title' );
	}

	protected function register_parts(): void {
		$this->add_text_control( 'first_text', __( 'First part', 'nova-elements' ), __( 'Study at', 'nova-elements' ) );
		$this->add_text_control( 'accent_text', __( 'Accent part', 'nova-elements' ), __( 'a campus', 'nova-elements' ) );
		$this->add_text_control( 'last_text', __( 'Last part', 'nova-elements' ), __( 'built for discovery', 'nova-elements' ) );
		$this->add_control(
			'accent_style',
			array(
				'label' => __( 'Accent treatment', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'default' => '',
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), 'color' => __( 'Color', 'nova-elements' ), 'underline' => __( 'Underline', 'nova-elements' ), 'background' => __( 'Background band', 'nova-elements' ), 'outline' => __( 'Outlined letters', 'nova-elements' ) ),
			)
		);
	}

	protected function register_part_styles(): void {
		$this->add_text_style( 'accent', __( 'Accent part', 'nova-elements' ), '.nova-type__accent' );
		$this->add_accent_control( __( 'Accent treatment color', 'nova-elements' ) );
	}

	protected function parts( array $settings ): array {
		$style = $settings['accent_style'] ?? '';
		return array(
			'parts' => array(
				array( 'plain', $this->text_value( $settings['first_text'] ?? null ) ),
				array( 'accent', $this->text_value( $settings['accent_text'] ?? null ) ),
				array( 'plain', $this->text_value( $settings['last_text'] ?? null ) ),
			),
			'modifiers' => in_array( $style, self::STYLES, true ) ? array( 'accent-' . $style ) : array(),
		);
	}
}
