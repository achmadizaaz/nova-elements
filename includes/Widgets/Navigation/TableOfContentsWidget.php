<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class TableOfContentsWidget extends NavigationWidget {
	protected const SCRIPT = true;
	private const LEVELS = array( 'h2', 'h3', 'h4', 'h5', 'h6' );

	public function get_name(): string {
		return 'ne-table-of-contents';
	}

	public function get_title(): string {
		return __( 'Table of Contents', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-table-of-contents';
	}

	public function get_keywords(): array {
		return array( 'table of contents', 'toc', 'headings', 'anchors', 'outline' );
	}

	protected function template(): string {
		return 'navigation-toc';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Table of Contents', 'nova-elements' ) ) );
		$this->add_text_control( 'title', __( 'Title', 'nova-elements' ), __( 'On this page', 'nova-elements' ) );
		$this->add_control( 'levels', array( 'label' => __( 'Headings to include', 'nova-elements' ), 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'default' => array( 'h2', 'h3' ), 'options' => array_combine( self::LEVELS, self::LEVELS ) ) );
		$this->add_control(
			'source',
			array(
				'label' => __( 'Read headings from', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'document',
				'options' => array( 'document' => __( 'This Elementor page', 'nova-elements' ), 'page' => __( 'The whole page', 'nova-elements' ) ),
				'description' => __( 'The page builds the list in the browser. It stays hidden when no headings are found.', 'nova-elements' ),
			)
		);
		$this->add_control( 'numbered', array( 'label' => __( 'Numbered list', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER ) );
		$this->add_control( 'collapsible', array( 'label' => __( 'Collapsible', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER ) );
		$this->add_control( 'highlight', array( 'label' => __( 'Highlight the section in view', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'sticky', array( 'label' => __( 'Stick while scrolling', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'Works when the column is taller than the widget.', 'nova-elements' ) ) );
		$this->add_size( 'sticky_offset', __( 'Distance from the top', 'nova-elements' ), '.nova-nav', '--ne-nav-sticky-top', 200, array( 'sticky' => 'yes' ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-nav__toc-title' );
		$this->add_text_style( 'link', __( 'Links', 'nova-elements' ), '.nova-nav__toc a' );
		$this->add_accent_control( __( 'Active and hover color', 'nova-elements' ) );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$levels = array_values( array_intersect( self::LEVELS, (array) ( $settings['levels'] ?? array() ) ) );
		$title = $this->text_value( $settings['title'] ?? null );
		return array(
			'id' => 'nova-toc-' . $this->get_id(),
			'title' => '' !== $title ? $title : __( 'On this page', 'nova-elements' ),
			'levels' => $levels ? $levels : array( 'h2', 'h3' ),
			'source' => 'page' === ( $settings['source'] ?? '' ) ? 'page' : 'document',
			'numbered' => 'yes' === ( $settings['numbered'] ?? '' ),
			'collapsible' => 'yes' === ( $settings['collapsible'] ?? '' ),
			'highlight' => 'yes' === ( $settings['highlight'] ?? '' ),
			'sticky' => 'yes' === ( $settings['sticky'] ?? '' ),
			'empty' => __( 'Add headings to this page to build the table of contents.', 'nova-elements' ),
		);
	}
}
