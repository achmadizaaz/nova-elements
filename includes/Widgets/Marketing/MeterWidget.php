<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/** Progress Bar (one bar), Skill Bar (bar list) and Circular Progress (rings) share fields and markup. */
abstract class MeterWidget extends MarketingWidget {
	protected const SCRIPT = true;
	protected const MULTIPLE = true;
	protected const RING = false;
	protected const MAX_ITEMS = 12;

	abstract protected function default_items(): array;

	protected function template(): string {
		return 'marketing-meters';
	}

	private function meter_fields( Repeater|MeterWidget $target ): void {
		$defaults = $this->default_items()[0];
		$target->add_control( 'meter_label', array( 'label' => __( 'Label', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'default' => $defaults['meter_label'], 'dynamic' => array( 'active' => true ) ) );
		$target->add_control( 'meter_value', array( 'label' => __( 'Percentage', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 100, 'step' => 1, 'default' => $defaults['meter_value'], 'dynamic' => array( 'active' => true ) ) );
		$target->add_control( 'meter_description', array( 'label' => __( 'Description', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'default' => $defaults['meter_description'] ?? '', 'dynamic' => array( 'active' => true ) ) );
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => $this->get_title() ) );
		if ( static::MULTIPLE ) {
			$this->add_text_control( 'heading', __( 'Heading', 'nova-elements' ), '' );
			$this->add_heading_tag_control();
			$repeater = new Repeater();
			$this->meter_fields( $repeater );
			$this->add_control(
				'meter_items',
				array(
					'label' => __( 'Items', 'nova-elements' ),
					/* translators: %d: maximum number of items. */
					'description' => sprintf( __( 'Displays up to %d items in the order shown.', 'nova-elements' ), static::MAX_ITEMS ),
					'type' => Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'title_field' => '{{ meter_label }}',
					'default' => $this->default_items(),
				)
			);
			if ( static::RING ) {
				$this->add_columns_control();
			}
		} else {
			$this->meter_fields( $this );
		}
		$this->add_control( 'show_value', array( 'label' => __( 'Show percentage', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'fill_on_view', array( 'label' => __( 'Fill when visible', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => __( 'Skipped when visitors prefer reduced motion.', 'nova-elements' ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		if ( static::MULTIPLE ) {
			$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-mkt__heading' );
		}
		$this->add_text_style( 'label', __( 'Label', 'nova-elements' ), '.nova-mkt__label' );
		$this->add_value_style( __( 'Percentage', 'nova-elements' ) );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-mkt__description' );
		$this->add_control( 'track_color', array( 'label' => __( 'Track color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-mkt' => '--ne-mkt-track: {{VALUE}};' ) ) );
		$this->add_size( static::RING ? 'ring_size' : 'bar_height', static::RING ? __( 'Ring size', 'nova-elements' ) : __( 'Bar thickness', 'nova-elements' ), '.nova-mkt', static::RING ? '--ne-mkt-ring' : '--ne-mkt-bar', static::RING ? 320 : 40 );
		$this->end_controls_section();
		$this->add_surface_style( static::MULTIPLE ? __( 'Items', 'nova-elements' ) : __( 'Container', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$rows = static::MULTIPLE ? $this->rows( $settings['meter_items'] ?? null, static::MAX_ITEMS ) : array( $settings );
		$items = array();
		foreach ( $rows as $row ) {
			$value = $this->percent( $row['meter_value'] ?? null );
			$label = $this->text_value( $row['meter_label'] ?? null );
			if ( null === $value || '' === $label ) {
				continue;
			}
			$items[] = array(
				'value' => $value,
				/* translators: %s: a formatted percentage number. */
				'display' => sprintf( __( '%s%%', 'nova-elements' ), number_format_i18n( $value, floor( $value ) === $value ? 0 : 1 ) ),
				'label' => $label,
				'description' => $this->text_value( $row['meter_description'] ?? null ),
			);
		}
		if ( ! $items ) {
			return null;
		}
		return array(
			'items' => $items,
			'heading' => static::MULTIPLE ? $this->text_value( $settings['heading'] ?? null ) : '',
			'tag' => $this->heading_tag( $settings['heading_tag'] ?? null ),
			'show_value' => 'yes' === ( $settings['show_value'] ?? '' ),
			'animate' => 'yes' === ( $settings['fill_on_view'] ?? '' ),
			'ring' => static::RING,
			'multiple' => static::MULTIPLE,
		);
	}
}
