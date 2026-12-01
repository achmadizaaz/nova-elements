<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

final class IconListWidget extends TypographyWidget {
	private const MAX_ITEMS = 24;

	public function get_name(): string {
		return 'ne-icon-list';
	}

	public function get_title(): string {
		return __( 'Icon List', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-bullet-list';
	}

	public function get_keywords(): array {
		return array( 'list', 'icon', 'checklist', 'features', 'bullets' );
	}

	protected function template(): string {
		return 'typography-list';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'List', 'nova-elements' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'item_text', array( 'label' => __( 'Text', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_description', array( 'label' => __( 'Description', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_icon', array( 'label' => __( 'Icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'description' => __( 'Leave empty to use the list icon.', 'nova-elements' ) ) );
		$repeater->add_control( 'item_link', array( 'label' => __( 'Link', 'nova-elements' ), 'type' => Controls_Manager::URL, 'options' => array( 'url', 'is_external', 'nofollow' ), 'dynamic' => array( 'active' => true ) ) );
		$this->add_control(
			'list_items',
			array(
				'label' => __( 'Items', 'nova-elements' ),
				/* translators: %d: maximum number of items. */
				'description' => sprintf( __( 'Displays up to %d items in the order shown.', 'nova-elements' ), self::MAX_ITEMS ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{ item_text }}',
				'default' => array(
					array( 'item_text' => __( 'Accredited programs', 'nova-elements' ), 'item_description' => __( 'Reviewed by the national accreditation board.', 'nova-elements' ) ),
					array( 'item_text' => __( 'Scholarships for every faculty', 'nova-elements' ), 'item_description' => __( 'Merit and need-based awards each intake.', 'nova-elements' ) ),
					array( 'item_text' => __( 'Industry internships', 'nova-elements' ), 'item_description' => __( 'Placements with more than 120 partners.', 'nova-elements' ) ),
				),
			)
		);
		$this->add_control( 'list_icon', array( 'label' => __( 'List icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ) ) );
		$this->add_control( 'layout', array( 'label' => __( 'Layout', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'stacked', 'options' => array( 'stacked' => __( 'Stacked', 'nova-elements' ), 'inline' => __( 'Inline', 'nova-elements' ) ) ) );
		$this->add_responsive_control(
			'columns',
			array(
				'label' => __( 'Columns', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), '1' => '1', '2' => '2', '3' => '3' ),
				'condition' => array( 'layout' => 'stacked' ),
				'selectors' => array( '{{WRAPPER}} .nova-type' => '--ne-type-columns: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'item', __( 'Item text', 'nova-elements' ), '.nova-type__item-text' );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-type__description' );
		$this->add_accent_control( __( 'Icon color', 'nova-elements' ) );
		$this->add_size( 'icon_size', __( 'Icon size', 'nova-elements' ), '.nova-type', '--ne-type-icon', 64 );
		$this->add_size( 'item_gap', __( 'Gap', 'nova-elements' ), '.nova-type', '--ne-type-gap', 64 );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$default_icon = $this->icon_markup( $settings['list_icon'] ?? null );
		$items = array();
		foreach ( $this->rows( $settings['list_items'] ?? null, self::MAX_ITEMS ) as $index => $row ) {
			$text = $this->text_value( $row['item_text'] ?? null );
			if ( '' === $text ) {
				continue;
			}
			$icon = $this->icon_markup( $row['item_icon'] ?? null );
			$items[] = array(
				'text' => $text,
				'description' => $this->text_value( $row['item_description'] ?? null ),
				'icon' => '' !== $icon ? $icon : $default_icon,
				'link' => $this->link_attributes( 'list_link_' . $index, $row['item_link'] ?? null ),
			);
		}
		if ( ! $items ) {
			return null;
		}
		return array(
			'items' => $items,
			'inline' => 'inline' === ( $settings['layout'] ?? '' ),
		);
	}
}
