<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class CallToActionWidget extends MarketingWidget {
	public function get_name(): string {
		return 'ne-call-to-action';
	}

	public function get_title(): string {
		return __( 'Call to Action', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-call-to-action';
	}

	public function get_keywords(): array {
		return array( 'cta', 'call to action', 'banner', 'admission', 'signup' );
	}

	protected function template(): string {
		return 'marketing-cta';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'nova-elements' ) ) );
		$this->add_text_control( 'badge', __( 'Badge', 'nova-elements' ), __( 'Admissions open', 'nova-elements' ) );
		$this->add_text_control( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), __( 'Academic year 2027', 'nova-elements' ) );
		$this->add_text_control( 'title', __( 'Title', 'nova-elements' ), __( 'Start your next chapter with us', 'nova-elements' ) );
		$this->add_heading_tag_control();
		$this->add_text_control( 'description', __( 'Description', 'nova-elements' ), __( 'Explore programs, meet the faculty, and submit your application online in a few steps.', 'nova-elements' ), true );
		$this->add_text_control( 'primary_label', __( 'Primary button text', 'nova-elements' ), __( 'Apply now', 'nova-elements' ) );
		$this->add_link_control( 'primary_link', __( 'Primary button link', 'nova-elements' ), array( 'primary_label!' => '' ) );
		$this->add_text_control( 'secondary_label', __( 'Secondary button text', 'nova-elements' ), __( 'View programs', 'nova-elements' ) );
		$this->add_link_control( 'secondary_link', __( 'Secondary button link', 'nova-elements' ), array( 'secondary_label!' => '' ) );
		$this->add_control( 'media_type', array( 'label' => __( 'Media', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'none', 'options' => array( 'none' => __( 'None', 'nova-elements' ), 'icon' => __( 'Icon', 'nova-elements' ), 'image' => __( 'Image', 'nova-elements' ) ) ) );
		$this->add_control( 'cta_icon', array( 'label' => __( 'Icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-graduation-cap', 'library' => 'fa-solid' ), 'condition' => array( 'media_type' => 'icon' ) ) );
		$this->add_control( 'cta_image', array( 'label' => __( 'Image', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'dynamic' => array( 'active' => true ), 'condition' => array( 'media_type' => 'image' ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'eyebrow', __( 'Eyebrow', 'nova-elements' ), '.nova-mkt__eyebrow' );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-mkt__title' );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-mkt__description' );
		$this->add_text_style( 'action', __( 'Buttons', 'nova-elements' ), '.nova-mkt__button' );
		$this->add_control( 'accent_color', array( 'label' => __( 'Accent color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-mkt' => '--ne-mkt-accent: {{VALUE}};' ) ) );
		$this->end_controls_section();
		$this->start_controls_section( 'surface_style', array( 'label' => __( 'Container', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_panel_style( '.nova-mkt__surface' );
		$this->add_responsive_control(
			'alignment',
			array(
				'label' => __( 'Content alignment', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), 'start' => __( 'Start', 'nova-elements' ), 'center' => __( 'Center', 'nova-elements' ) ),
				'selectors' => array( '{{WRAPPER}} .nova-mkt' => '--ne-mkt-align: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$buttons = array();
		foreach ( array( 'primary', 'secondary' ) as $kind ) {
			$label = $this->text_value( $settings[ $kind . '_label' ] ?? null );
			$link = '' === $label ? '' : $this->link_attributes( 'cta_' . $kind, $settings[ $kind . '_link' ] ?? null );
			if ( '' !== $link ) {
				$buttons[ $kind ] = array( $label, $link );
			}
		}
		$media = $settings['media_type'] ?? 'none';
		$view = array(
			'badge' => $this->text_value( $settings['badge'] ?? null ),
			'eyebrow' => $this->text_value( $settings['eyebrow'] ?? null ),
			'title' => $this->text_value( $settings['title'] ?? null ),
			'tag' => $this->heading_tag( $settings['heading_tag'] ?? null ),
			'description' => $this->text_value( $settings['description'] ?? null ),
			'buttons' => $buttons,
			'image' => 'image' === $media ? $this->media_image( $settings['cta_image'] ?? null, 'large' ) : '',
			'icon' => 'icon' === $media ? $this->icon_markup( $settings['cta_icon'] ?? null ) : '',
		);
		return '' === $view['title'] . $view['description'] && ! $buttons ? null : $view;
	}
}
