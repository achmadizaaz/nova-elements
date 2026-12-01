<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class NavigationMenuWidget extends NavigationWidget {
	protected const SCRIPT = true;
	private const COLLAPSE = array( 'never', 'small', 'medium' );

	public function get_name(): string {
		return 'ne-navigation-menu';
	}

	public function get_title(): string {
		return __( 'Navigation Menu', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-nav-menu';
	}

	public function get_keywords(): array {
		return array( 'menu', 'navigation', 'nav', 'header', 'dropdown' );
	}

	protected function template(): string {
		return 'navigation-menu';
	}

	protected function register_controls(): void {
		$menus = array( '' => __( 'Choose a menu', 'nova-elements' ) );
		foreach ( wp_get_nav_menus() as $menu ) {
			$menus[ (string) $menu->term_id ] = $menu->name;
		}
		$this->start_controls_section( 'content', array( 'label' => __( 'Menu', 'nova-elements' ) ) );
		$this->add_control(
			'menu',
			array(
				'label' => __( 'Menu', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'default' => (string) array_key_last( $menus ),
				'options' => $menus,
				/* translators: %s: link to the WordPress menus screen. */
				'description' => sprintf( __( 'Manage menus in <a href="%s" target="_blank">Appearance → Menus</a>.', 'nova-elements' ), esc_url( admin_url( 'nav-menus.php' ) ) ),
			)
		);
		$this->add_text_control( 'menu_label', __( 'Accessible label', 'nova-elements' ), __( 'Main', 'nova-elements' ) );
		$this->add_control( 'layout', array( 'label' => __( 'Layout', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'horizontal', 'options' => array( 'horizontal' => __( 'Horizontal', 'nova-elements' ), 'vertical' => __( 'Vertical', 'nova-elements' ) ) ) );
		$this->add_control( 'depth', array( 'label' => __( 'Levels', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => '2', 'options' => array( '1' => '1', '2' => '2', '3' => '3' ) ) );
		$this->add_control(
			'collapse',
			array(
				'label' => __( 'Collapse into a menu button', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'medium',
				'options' => array( 'medium' => __( 'Tablet and mobile', 'nova-elements' ), 'small' => __( 'Mobile only', 'nova-elements' ), 'never' => __( 'Never', 'nova-elements' ) ),
				// Viewport breakpoints, not container queries: a contained menu would shrink to nothing in a flex header row.
				'description' => __( 'Uses the screen width: 1024px and below for tablet, 767px and below for mobile.', 'nova-elements' ),
			)
		);
		$this->add_text_control( 'toggle_label', __( 'Menu button text', 'nova-elements' ), __( 'Menu', 'nova-elements' ) );
		$this->add_alignment_control();
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Links', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'link', __( 'Top-level links', 'nova-elements' ), '.nova-nav__panel > ul > li > a' );
		$this->add_text_style( 'sublink', __( 'Submenu links', 'nova-elements' ), '.sub-menu a' );
		$this->add_accent_control( __( 'Active and hover color', 'nova-elements' ) );
		$this->add_size( 'link_gap', __( 'Gap between links', 'nova-elements' ), '.nova-nav', '--ne-nav-gap', 64 );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$menu = $settings['menu'] ?? '';
		$menu = is_numeric( $menu ) ? wp_get_nav_menu_object( (int) $menu ) : false;
		if ( ! $menu ) {
			return $this->editor_notice( __( 'Choose a menu in the widget settings, or create one in Appearance → Menus.', 'nova-elements' ) );
		}
		$depth = (int) ( $settings['depth'] ?? 2 );
		$html = wp_nav_menu(
			array(
				'menu' => $menu,
				'container' => false,
				'menu_class' => 'nova-nav__menu',
				'menu_id' => 'nova-menu-' . $this->get_id(),
				'depth' => max( 1, min( 3, $depth ) ),
				'fallback_cb' => false,
				'echo' => false,
			)
		);
		if ( ! is_string( $html ) || '' === trim( $html ) ) {
			return $this->editor_notice( __( 'The selected menu has no items yet.', 'nova-elements' ) );
		}
		$collapse = $settings['collapse'] ?? 'medium';
		$label = $this->text_value( $settings['menu_label'] ?? null );
		$toggle = $this->text_value( $settings['toggle_label'] ?? null );
		return array(
			'html' => $html,
			'panel' => 'nova-menu-panel-' . $this->get_id(),
			'label' => '' !== $label ? $label : __( 'Main', 'nova-elements' ),
			'toggle' => '' !== $toggle ? $toggle : __( 'Menu', 'nova-elements' ),
			'vertical' => 'vertical' === ( $settings['layout'] ?? '' ),
			'collapse' => in_array( $collapse, self::COLLAPSE, true ) ? $collapse : 'medium',
		);
	}
}
