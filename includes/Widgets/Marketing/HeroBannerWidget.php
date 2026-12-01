<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use NovaElements\Widgets\Base\ViewWidget;

defined( 'ABSPATH' ) || exit;

/**
 * A page-opening banner. It has its own small stylesheet because it sits above the fold on most pages.
 * The image is a real <img> loaded eagerly with high fetch priority, as it is usually the largest paint.
 */
final class HeroBannerWidget extends ViewWidget {
	private const MODES = array( 'background', 'side', 'none' );
	/** Composition each preset uses when the image mode is left on Preset default. */
	private const PRESET_MODES = array( 'editorial' => 'side', 'corporate' => 'side', 'gradient' => 'background', 'creative' => 'background', 'dark' => 'background' );

	public function get_name(): string {
		return 'ne-hero-banner';
	}

	public function get_title(): string {
		return __( 'Hero Banner', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-banner';
	}

	public function get_keywords(): array {
		return array( 'hero', 'banner', 'header', 'intro', 'landing' );
	}

	public function get_style_depends(): array {
		return array( 'nova-elements-hero' );
	}

	protected function template(): string {
		return 'hero-banner';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'nova-elements' ) ) );
		$this->add_text_control( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), __( 'Admissions 2027 now open', 'nova-elements' ) );
		$this->add_text_control( 'title', __( 'Title', 'nova-elements' ), __( 'Learn boldly. Lead with purpose.', 'nova-elements' ) );
		$this->add_control( 'heading_tag', array( 'label' => __( 'Title HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h1', 'options' => array( 'h1' => 'h1', 'h2' => 'h2', 'p' => 'p' ), 'description' => __( 'Use h1 only once per page.', 'nova-elements' ) ) );
		$this->add_text_control( 'description', __( 'Description', 'nova-elements' ), __( 'Over 40 accredited programs, research-active faculty, and a campus built around how you learn best.', 'nova-elements' ), true );
		$this->add_text_control( 'primary_label', __( 'Primary button text', 'nova-elements' ), __( 'Apply now', 'nova-elements' ) );
		$this->add_link_control( 'primary_link', __( 'Primary button link', 'nova-elements' ), array( 'primary_label!' => '' ) );
		$this->add_text_control( 'secondary_label', __( 'Secondary button text', 'nova-elements' ), __( 'Explore programs', 'nova-elements' ) );
		$this->add_link_control( 'secondary_link', __( 'Secondary button link', 'nova-elements' ), array( 'secondary_label!' => '' ) );
		$this->add_control(
			'highlights',
			array(
				'label' => __( 'Highlights', 'nova-elements' ),
				'type' => Controls_Manager::TEXTAREA,
				'description' => __( 'Optional short facts, one per line, up to four.', 'nova-elements' ),
				'default' => __( "Accredited A\n18,000 students\n120 partner institutions", 'nova-elements' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'media', array( 'label' => __( 'Image', 'nova-elements' ) ) );
		$this->add_control( 'hero_image', array( 'label' => __( 'Image', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'dynamic' => array( 'active' => true ) ) );
		$this->add_control(
			'image_mode',
			array(
				'label' => __( 'Image placement', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'default' => '',
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), 'background' => __( 'Behind the text', 'nova-elements' ), 'side' => __( 'Beside the text', 'nova-elements' ), 'none' => __( 'Hidden', 'nova-elements' ) ),
			)
		);
		$this->add_text_control( 'image_alt', __( 'Image description', 'nova-elements' ), '' );
		$this->add_control( 'overlay_color', array( 'label' => __( 'Overlay color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-hero' => '--ne-hero-overlay: {{VALUE}};' ) ) );
		$this->add_control( 'overlay_opacity', array( 'label' => __( 'Overlay strength', 'nova-elements' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 0.95, 'step' => 0.05 ) ), 'selectors' => array( '{{WRAPPER}} .nova-hero' => '--ne-hero-overlay-opacity: {{SIZE}};' ), 'description' => __( 'Used when the image is behind the text. Keep text readable.', 'nova-elements' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'layout', array( 'label' => __( 'Layout', 'nova-elements' ) ) );
		$this->add_responsive_control(
			'min_height',
			array(
				'label' => __( 'Minimum height', 'nova-elements' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range' => array( 'px' => array( 'min' => 240, 'max' => 1000 ), 'vh' => array( 'min' => 30, 'max' => 100 ) ),
				'selectors' => array( '{{WRAPPER}} .nova-hero' => '--ne-hero-height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'alignment',
			array(
				'label' => __( 'Text alignment', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), 'start' => __( 'Start', 'nova-elements' ), 'center' => __( 'Center', 'nova-elements' ) ),
				'selectors' => array( '{{WRAPPER}} .nova-hero' => '--ne-hero-align: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), '.nova-hero__eyebrow' );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-hero__title' );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-hero__description' );
		$this->add_text_style( 'action', __( 'Buttons', 'nova-elements' ), '.nova-hero__button' );
		$this->add_control( 'accent_color', array( 'label' => __( 'Accent color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-hero' => '--ne-hero-accent: {{VALUE}};' ) ) );
		$this->end_controls_section();
		$this->start_controls_section( 'surface_style', array( 'label' => __( 'Container', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_panel_style( '.nova-hero' );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$title = $this->text_value( $settings['title'] ?? null );
		$description = $this->text_value( $settings['description'] ?? null );
		$buttons = array();
		foreach ( array( 'primary', 'secondary' ) as $kind ) {
			$label = $this->text_value( $settings[ $kind . '_label' ] ?? null );
			$link = '' === $label ? '' : $this->link_attributes( 'hero_' . $kind, $settings[ $kind . '_link' ] ?? null );
			if ( '' !== $link ) {
				$buttons[ $kind ] = array( $label, $link );
			}
		}
		if ( '' === $title . $description && ! $buttons ) {
			return null;
		}
		$preset = $this->resolve_preset( $settings['style_preset'] ?? null );
		$mode = $settings['image_mode'] ?? '';
		$mode = in_array( $mode, self::MODES, true ) ? $mode : ( self::PRESET_MODES[ $preset ] ?? 'side' );
		$image = 'none' === $mode ? '' : $this->hero_image( $settings['hero_image'] ?? null, $this->text_value( $settings['image_alt'] ?? null ), 'background' === $mode );
		$tag = $settings['heading_tag'] ?? 'h1';
		return array(
			'id' => 'nova-hero-' . $this->get_id(),
			'eyebrow' => $this->text_value( $settings['eyebrow'] ?? null ),
			'title' => $title,
			'tag' => in_array( $tag, array( 'h1', 'h2', 'p' ), true ) ? $tag : 'h1',
			'description' => $description,
			'buttons' => $buttons,
			'highlights' => $this->lines( $settings['highlights'] ?? null, 4 ),
			'image' => $image,
			'mode' => '' === $image ? 'none' : $mode,
		);
	}

	/** Eager, high-priority image. A background image is decorative unless a description is given. */
	private function hero_image( mixed $media, string $alt, bool $background ): string {
		if ( ! is_array( $media ) ) {
			return '';
		}
		$alt = '' !== $alt ? $alt : ( $background ? '' : null );
		$attributes = array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'class' => 'nova-hero__image' );
		if ( null !== $alt ) {
			$attributes['alt'] = $alt;
		}
		$id = $media['id'] ?? 0;
		if ( is_numeric( $id ) && (int) $id > 0 ) {
			$image = wp_get_attachment_image( (int) $id, 'full', false, $attributes );
			if ( '' !== $image ) {
				return $image;
			}
		}
		$url = $this->text_value( $media['url'] ?? null );
		// Elementor's placeholder is not a hero image.
		if ( '' === $url || str_contains( $url, '/elementor/assets/images/placeholder' ) ) {
			return '';
		}
		return '<img class="nova-hero__image" src="' . esc_url( $url ) . '" alt="' . esc_attr( (string) $alt ) . '" loading="eager" fetchpriority="high" decoding="async">';
	}
}
