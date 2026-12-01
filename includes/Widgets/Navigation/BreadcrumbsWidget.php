<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;
use NovaElements\Query\BreadcrumbTrail;

defined( 'ABSPATH' ) || exit;

final class BreadcrumbsWidget extends NavigationWidget {
	private const SEPARATORS = array( 'slash' => '/', 'chevron' => '›', 'arrow' => '→', 'dot' => '·' );

	public function get_name(): string {
		return 'ne-breadcrumbs';
	}

	public function get_title(): string {
		return __( 'Breadcrumbs', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-product-breadcrumbs';
	}

	public function get_keywords(): array {
		return array( 'breadcrumbs', 'trail', 'navigation', 'path', 'seo' );
	}

	protected function template(): string {
		return 'navigation-breadcrumbs';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Breadcrumbs', 'nova-elements' ) ) );
		$this->add_text_control( 'home_label', __( 'Home label', 'nova-elements' ), __( 'Home', 'nova-elements' ) );
		$this->add_control( 'separator', array( 'label' => __( 'Separator', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'chevron', 'options' => array( 'chevron' => '›', 'slash' => '/', 'arrow' => '→', 'dot' => '·' ) ) );
		$this->add_control( 'show_current', array( 'label' => __( 'Show the current page', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control(
			'structured_data',
			array(
				'label' => __( 'Add BreadcrumbList structured data', 'nova-elements' ),
				'type' => Controls_Manager::SWITCHER,
				'description' => __( 'Leave off when an SEO plugin already outputs breadcrumb structured data.', 'nova-elements' ),
			)
		);
		$this->add_alignment_control();
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'link', __( 'Links', 'nova-elements' ), '.nova-nav__crumb a' );
		$this->add_text_style( 'current', __( 'Current page', 'nova-elements' ), '.nova-nav__crumb [aria-current]' );
		$this->add_accent_control( __( 'Separator and hover color', 'nova-elements' ) );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$home = $this->text_value( $settings['home_label'] ?? null );
		$trail = BreadcrumbTrail::build( '' !== $home ? $home : __( 'Home', 'nova-elements' ), $this->in_editor() ? get_post() : null );
		if ( 'yes' !== ( $settings['show_current'] ?? '' ) && count( $trail ) > 1 ) {
			array_pop( $trail );
		}
		return array(
			'trail' => $trail,
			'separator' => self::SEPARATORS[ $settings['separator'] ?? '' ] ?? '›',
			'schema' => 'yes' === ( $settings['structured_data'] ?? '' ),
		);
	}
}
