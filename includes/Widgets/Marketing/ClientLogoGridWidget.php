<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

final class ClientLogoGridWidget extends MarketingWidget {
	private const MAX_LOGOS = 24;

	public function get_name(): string {
		return 'ne-client-logo-grid';
	}

	public function get_title(): string {
		return __( 'Client Logo Grid', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-logo';
	}

	public function get_keywords(): array {
		return array( 'logos', 'clients', 'partners', 'sponsors', 'accreditation' );
	}

	protected function template(): string {
		return 'marketing-logos';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Logos', 'nova-elements' ) ) );
		$this->add_text_control( 'heading', __( 'Heading', 'nova-elements' ), __( 'Our partners', 'nova-elements' ) );
		$this->add_heading_tag_control();
		$repeater = new Repeater();
		$repeater->add_control( 'logo_image', array( 'label' => __( 'Logo', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'logo_name', array( 'label' => __( 'Organization name', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'description' => __( 'Used as the image description. Shown as text when no logo is set.', 'nova-elements' ) ) );
		$repeater->add_control( 'logo_link', array( 'label' => __( 'Link', 'nova-elements' ), 'type' => Controls_Manager::URL, 'options' => array( 'url', 'is_external', 'nofollow' ) ) );
		$this->add_control(
			'logos',
			array(
				'label' => __( 'Logos', 'nova-elements' ),
				/* translators: %d: maximum number of logos. */
				'description' => sprintf( __( 'Displays up to %d logos in the order shown.', 'nova-elements' ), self::MAX_LOGOS ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{ logo_name }}',
				'default' => array_map(
					static fn ( string $name ): array => array( 'logo_name' => $name ),
					array( __( 'Northfield Institute', 'nova-elements' ), __( 'Harbor Health', 'nova-elements' ), __( 'Civic Works', 'nova-elements' ), __( 'Apex Labs', 'nova-elements' ), __( 'Meridian Bank', 'nova-elements' ), __( 'Greenline Energy', 'nova-elements' ) )
				),
			)
		);
		$this->add_columns_control( 6 );
		$this->add_control( 'logo_tone', array( 'label' => __( 'Logo color', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'original', 'options' => array( 'original' => __( 'Original', 'nova-elements' ), 'muted' => __( 'Grayscale until hover or focus', 'nova-elements' ) ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-mkt__heading' );
		$this->add_text_style( 'label', __( 'Text logos', 'nova-elements' ), '.nova-mkt__label' );
		$this->add_size( 'logo_height', __( 'Logo height', 'nova-elements' ), '.nova-mkt', '--ne-mkt-logo', 200 );
		$this->end_controls_section();
		$this->add_surface_style( __( 'Logo tiles', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$logos = array();
		foreach ( $this->rows( $settings['logos'] ?? null, self::MAX_LOGOS ) as $index => $row ) {
			$name = $this->text_value( $row['logo_name'] ?? null );
			$image = $this->logo_image( $row['logo_image'] ?? null, $name );
			if ( '' === $image && '' === $name ) {
				continue;
			}
			$logos[] = array( 'name' => $name, 'image' => $image, 'link' => $this->link_attributes( 'logo_link_' . $index, $row['logo_link'] ?? null ) );
		}
		if ( ! $logos ) {
			return null;
		}
		return array(
			'heading' => $this->text_value( $settings['heading'] ?? null ),
			'tag' => $this->heading_tag( $settings['heading_tag'] ?? null ),
			'logos' => $logos,
			'muted' => 'muted' === ( $settings['logo_tone'] ?? '' ),
		);
	}

	/** The organization name, when given, replaces the attachment's alt text. */
	private function logo_image( mixed $media, string $name ): string {
		if ( ! is_array( $media ) ) {
			return '';
		}
		$id = $media['id'] ?? 0;
		if ( is_numeric( $id ) && (int) $id > 0 ) {
			$image = wp_get_attachment_image( (int) $id, 'medium', false, '' === $name ? array() : array( 'alt' => $name ) );
			if ( '' !== $image ) {
				return $image;
			}
		}
		$url = esc_url( $this->text_value( $media['url'] ?? null ) );
		// Elementor's placeholder image is not a logo.
		if ( '' === $url || str_contains( $url, '/elementor/assets/images/placeholder' ) ) {
			return '';
		}
		return '<img src="' . $url . '" alt="' . esc_attr( $name ) . '" loading="lazy" decoding="async">';
	}
}
