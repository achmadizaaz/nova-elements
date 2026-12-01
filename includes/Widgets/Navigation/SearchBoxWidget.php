<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class SearchBoxWidget extends NavigationWidget {
	public function get_name(): string {
		return 'ne-search-box';
	}

	public function get_title(): string {
		return __( 'Search Box', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-search';
	}

	public function get_keywords(): array {
		return array( 'search', 'form', 'find', 'query', 'input' );
	}

	protected function template(): string {
		return 'navigation-search';
	}

	protected function register_controls(): void {
		$types = array( '' => __( 'All content', 'nova-elements' ) );
		foreach ( get_post_types( array( 'public' => true, 'exclude_from_search' => false ), 'objects' ) as $type ) {
			$types[ $type->name ] = $type->labels->name;
		}
		$this->start_controls_section( 'content', array( 'label' => __( 'Search', 'nova-elements' ) ) );
		$this->add_text_control( 'field_label', __( 'Field label', 'nova-elements' ), __( 'Search the site', 'nova-elements' ) );
		$this->add_control( 'show_label', array( 'label' => __( 'Show the label', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'A hidden label is still announced by screen readers.', 'nova-elements' ) ) );
		$this->add_text_control( 'placeholder', __( 'Placeholder', 'nova-elements' ), __( 'Programs, news, people…', 'nova-elements' ) );
		$this->add_text_control( 'button_label', __( 'Button text', 'nova-elements' ), __( 'Search', 'nova-elements' ) );
		$this->add_control( 'button_icon', array( 'label' => __( 'Button icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-search', 'library' => 'fa-solid' ) ) );
		$this->add_control( 'icon_only', array( 'label' => __( 'Icon-only button', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'The button text stays available to screen readers.', 'nova-elements' ) ) );
		$this->add_control( 'post_type', array( 'label' => __( 'Search in', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $types ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Field and button', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'field', __( 'Field text', 'nova-elements' ), '.nova-nav__input' );
		$this->add_text_style( 'button', __( 'Button', 'nova-elements' ), '.nova-nav__submit' );
		$this->add_accent_control( __( 'Button and focus color', 'nova-elements' ) );
		$this->add_size( 'field_height', __( 'Field height', 'nova-elements' ), '.nova-nav', '--ne-nav-field', 96 );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$type = $settings['post_type'] ?? '';
		$object = is_string( $type ) && '' !== $type ? get_post_type_object( $type ) : null;
		$label = $this->text_value( $settings['field_label'] ?? null );
		$button = $this->text_value( $settings['button_label'] ?? null );
		return array(
			'action' => home_url( '/' ),
			'id' => 'nova-search-' . $this->get_id(),
			'label' => '' !== $label ? $label : __( 'Search', 'nova-elements' ),
			'show_label' => 'yes' === ( $settings['show_label'] ?? '' ),
			'placeholder' => $this->text_value( $settings['placeholder'] ?? null ),
			'button' => '' !== $button ? $button : __( 'Search', 'nova-elements' ),
			'icon' => $this->icon_markup( $settings['button_icon'] ?? null ),
			'icon_only' => 'yes' === ( $settings['icon_only'] ?? '' ),
			// Only public, searchable post types are accepted.
			'post_type' => $object && $object->public && ! $object->exclude_from_search ? $object->name : '',
			'value' => get_search_query( false ),
		);
	}
}
