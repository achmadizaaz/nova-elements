<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;
use NovaElements\Widgets\Base\ViewWidget;

defined( 'ABSPATH' ) || exit;

/** Shared base for Content & Typography widgets: one conditional stylesheet and an optional shared script. */
abstract class TypographyWidget extends ViewWidget {
	protected const TAGS = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p' );

	/** Set when the widget's markup is enhanced by assets/js/typography.js. */
	protected const SCRIPT = false;

	public function get_style_depends(): array {
		return array( 'nova-elements-typography' );
	}

	public function get_script_depends(): array {
		return static::SCRIPT ? array( 'nova-elements-typography' ) : array();
	}

	protected function add_title_tag_control( string $default = 'h2' ): void {
		$this->add_control( 'heading_tag', array( 'label' => __( 'HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => $default, 'options' => array_combine( static::TAGS, static::TAGS ) ) );
	}

	protected function title_tag( mixed $tag ): string {
		return in_array( $tag, static::TAGS, true ) ? $tag : 'h2';
	}

	protected function add_alignment_control( string $selector = '.nova-type' ): void {
		$this->add_responsive_control(
			'alignment',
			array(
				'label' => __( 'Alignment', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), 'start' => __( 'Start', 'nova-elements' ), 'center' => __( 'Center', 'nova-elements' ), 'end' => __( 'End', 'nova-elements' ) ),
				'selectors' => array( '{{WRAPPER}} ' . $selector => '--ne-type-align: {{VALUE}};' ),
			)
		);
	}

	protected function add_accent_control( string $label = '' ): void {
		$this->add_control( 'accent_color', array( 'label' => '' !== $label ? $label : __( 'Accent color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-type' => '--ne-type-accent: {{VALUE}};' ) ) );
	}

	/** Rich text from a WYSIWYG control, paragraphs added, limited to post-safe HTML. */
	protected function rich_text( mixed $value ): string {
		$text = $this->text_value( $value );
		return '' === $text ? '' : wp_kses_post( wpautop( $text ) );
	}
}
