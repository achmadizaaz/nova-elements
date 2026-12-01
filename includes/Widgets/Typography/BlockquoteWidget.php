<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class BlockquoteWidget extends TypographyWidget {
	public function get_name(): string {
		return 'ne-blockquote';
	}

	public function get_title(): string {
		return __( 'Blockquote', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-blockquote';
	}

	public function get_keywords(): array {
		return array( 'quote', 'blockquote', 'citation', 'pull quote', 'statement' );
	}

	protected function template(): string {
		return 'typography-quote';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Quote', 'nova-elements' ) ) );
		$this->add_text_control( 'quote', __( 'Quote', 'nova-elements' ), __( 'A university earns its place by the questions it teaches students to ask, not only the answers it hands them.', 'nova-elements' ), true );
		$this->add_text_control( 'author', __( 'Author', 'nova-elements' ), __( 'Dr. Laila Hartono', 'nova-elements' ) );
		$this->add_text_control( 'author_role', __( 'Role or affiliation', 'nova-elements' ), __( 'Rector', 'nova-elements' ) );
		$this->add_text_control( 'source_title', __( 'Source title', 'nova-elements' ), '' );
		$this->add_link_control( 'source_link', __( 'Source link', 'nova-elements' ) );
		$this->add_control( 'author_image', array( 'label' => __( 'Author photo', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'dynamic' => array( 'active' => true ) ) );
		$this->add_alignment_control();
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'quote', __( 'Quote', 'nova-elements' ), '.nova-type__quote' );
		$this->add_text_style( 'author', __( 'Author', 'nova-elements' ), '.nova-type__author' );
		$this->add_text_style( 'role', __( 'Role and source', 'nova-elements' ), '.nova-type__role' );
		$this->add_accent_control( __( 'Quotation mark color', 'nova-elements' ) );
		$this->end_controls_section();
		$this->start_controls_section( 'panel_style', array( 'label' => __( 'Panel', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_panel_style( '.nova-type__surface' );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$quote = $this->text_value( $settings['quote'] ?? null );
		if ( '' === $quote ) {
			return null;
		}
		$link = $settings['source_link'] ?? null;
		$url = is_array( $link ) ? esc_url_raw( $this->text_value( $link['url'] ?? null ) ) : '';
		$image = $settings['author_image'] ?? null;
		// Elementor's placeholder is not a portrait.
		$has_image = is_array( $image ) && ( ( (int) ( $image['id'] ?? 0 ) ) > 0 || ( '' !== $this->text_value( $image['url'] ?? null ) && ! str_contains( (string) $image['url'], '/elementor/assets/images/placeholder' ) ) );
		return array(
			'quote' => $quote,
			'author' => $this->text_value( $settings['author'] ?? null ),
			'role' => $this->text_value( $settings['author_role'] ?? null ),
			'source' => $this->text_value( $settings['source_title'] ?? null ),
			'cite' => $url,
			'source_link' => '' === $url ? '' : $this->link_attributes( 'source_link', $link ),
			'image' => $has_image ? $this->media_image( $image, 'thumbnail', true ) : '',
		);
	}
}
