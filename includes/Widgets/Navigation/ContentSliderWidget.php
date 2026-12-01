<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

final class ContentSliderWidget extends NavigationWidget {
	protected const SCRIPT = true;
	private const MAX_SLIDES = 10;

	public function get_name(): string {
		return 'ne-content-slider';
	}

	public function get_title(): string {
		return __( 'Content Slider', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	public function get_keywords(): array {
		return array( 'slider', 'carousel', 'slides', 'hero', 'banner' );
	}

	protected function template(): string {
		return 'navigation-slider';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Slides', 'nova-elements' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'slide_eyebrow', array( 'label' => __( 'Eyebrow', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'slide_title', array( 'label' => __( 'Title', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'slide_text', array( 'label' => __( 'Text', 'nova-elements' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'slide_image', array( 'label' => __( 'Image', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'slide_button', array( 'label' => __( 'Button text', 'nova-elements' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'slide_link', array( 'label' => __( 'Button link', 'nova-elements' ), 'type' => Controls_Manager::URL, 'options' => array( 'url', 'is_external', 'nofollow' ), 'dynamic' => array( 'active' => true ) ) );
		$this->add_control(
			'slides',
			array(
				'label' => __( 'Slides', 'nova-elements' ),
				/* translators: %d: maximum number of slides. */
				'description' => sprintf( __( 'Displays up to %d slides in the order shown.', 'nova-elements' ), self::MAX_SLIDES ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{ slide_title }}',
				'default' => array(
					array( 'slide_eyebrow' => __( 'Admissions', 'nova-elements' ), 'slide_title' => __( 'Applications for 2027 are open', 'nova-elements' ), 'slide_text' => __( 'Apply by August to start in the autumn semester.', 'nova-elements' ), 'slide_button' => __( 'Apply now', 'nova-elements' ) ),
					array( 'slide_eyebrow' => __( 'Research', 'nova-elements' ), 'slide_title' => __( 'A new center for climate science', 'nova-elements' ), 'slide_text' => __( 'Six labs and forty researchers under one roof.', 'nova-elements' ), 'slide_button' => __( 'Read more', 'nova-elements' ) ),
					array( 'slide_eyebrow' => __( 'Campus life', 'nova-elements' ), 'slide_title' => __( 'Orientation week starts 18 August', 'nova-elements' ), 'slide_text' => __( 'Meet your advisers, clubs and classmates.', 'nova-elements' ), 'slide_button' => __( 'See the schedule', 'nova-elements' ) ),
				),
			)
		);
		$this->add_text_control( 'slider_label', __( 'Accessible label', 'nova-elements' ), __( 'Highlights', 'nova-elements' ) );
		$this->add_control( 'title_tag', array( 'label' => __( 'Slide title HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => array( 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4', 'p' => 'p' ) ) );
		$this->add_control( 'show_arrows', array( 'label' => __( 'Previous and next buttons', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'show_dots', array( 'label' => __( 'Slide buttons', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'autoplay', array( 'label' => __( 'Advance automatically', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'Adds a pause button. Stops on hover, focus or interaction and when visitors prefer reduced motion.', 'nova-elements' ) ) );
		$this->add_control( 'interval', array( 'label' => __( 'Seconds per slide', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'min' => 4, 'max' => 20, 'default' => 7, 'condition' => array( 'autoplay' => 'yes' ) ) );
		$this->add_responsive_control(
			'slide_height',
			array(
				'label' => __( 'Minimum slide height', 'nova-elements' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range' => array( 'px' => array( 'min' => 160, 'max' => 900 ), 'vh' => array( 'min' => 20, 'max' => 100 ) ),
				'selectors' => array( '{{WRAPPER}} .nova-nav' => '--ne-nav-slide-height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), '.nova-nav__eyebrow' );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-nav__title' );
		$this->add_text_style( 'body', __( 'Text', 'nova-elements' ), '.nova-nav__description' );
		$this->add_accent_control( __( 'Button and control color', 'nova-elements' ) );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$slides = array();
		foreach ( $this->rows( $settings['slides'] ?? null, self::MAX_SLIDES ) as $index => $row ) {
			$title = $this->text_value( $row['slide_title'] ?? null );
			$image = $row['slide_image'] ?? null;
			$placeholder = is_array( $image ) && 0 === (int) ( $image['id'] ?? 0 ) && str_contains( (string) ( $image['url'] ?? '' ), '/elementor/assets/images/placeholder' );
			$image = $placeholder ? '' : $this->media_image( $image, 'large', true );
			if ( '' === $title && '' === $image ) {
				continue;
			}
			$button = $this->text_value( $row['slide_button'] ?? null );
			$slides[] = array(
				'eyebrow' => $this->text_value( $row['slide_eyebrow'] ?? null ),
				'title' => $title,
				'text' => $this->text_value( $row['slide_text'] ?? null ),
				'image' => $image,
				'button' => $button,
				'link' => '' === $button ? '' : $this->link_attributes( 'slide_link_' . $index, $row['slide_link'] ?? null ),
			);
		}
		if ( ! $slides ) {
			return null;
		}
		$label = $this->text_value( $settings['slider_label'] ?? null );
		$interval = $settings['interval'] ?? 7;
		$tag = $settings['title_tag'] ?? 'h2';
		return array(
			'slides' => $slides,
			'id' => 'nova-slider-' . $this->get_id(),
			'label' => '' !== $label ? $label : __( 'Highlights', 'nova-elements' ),
			'tag' => in_array( $tag, array( 'h2', 'h3', 'h4', 'p' ), true ) ? $tag : 'h2',
			'arrows' => 'yes' === ( $settings['show_arrows'] ?? '' ),
			'dots' => 'yes' === ( $settings['show_dots'] ?? '' ),
			'autoplay' => 'yes' === ( $settings['autoplay'] ?? '' ),
			'interval' => ( is_numeric( $interval ) ? max( 4, min( 20, (int) $interval ) ) : 7 ) * 1000,
		);
	}
}
