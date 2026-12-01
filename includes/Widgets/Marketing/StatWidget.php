<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/** Counter (one figure) and Statistics Grid (repeated figures) share fields, markup and the count-up script. */
abstract class StatWidget extends MarketingWidget {
	protected const SCRIPT = true;
	protected const MULTIPLE = false;
	protected const MAX_ITEMS = 12;

	abstract protected function default_items(): array;

	protected function template(): string {
		return 'marketing-stats';
	}

	private function stat_fields( Repeater|StatWidget $target ): void {
		$defaults = $this->default_items()[0];
		$target->add_control( 'stat_number', array( 'label' => __( 'Number', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'step' => 'any', 'default' => $defaults['stat_number'], 'dynamic' => array( 'active' => true ) ) );
		$target->add_control( 'stat_prefix', array( 'label' => __( 'Prefix', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'default' => $defaults['stat_prefix'] ?? '' ) );
		$target->add_control( 'stat_suffix', array( 'label' => __( 'Suffix', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'default' => $defaults['stat_suffix'] ?? '' ) );
		$target->add_control( 'stat_label', array( 'label' => __( 'Label', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'default' => $defaults['stat_label'], 'dynamic' => array( 'active' => true ) ) );
		$target->add_control( 'stat_description', array( 'label' => __( 'Description', 'nova-elements' ), 'type' => Controls_Manager::TEXTAREA, 'default' => $defaults['stat_description'] ?? '', 'dynamic' => array( 'active' => true ) ) );
		$target->add_control( 'stat_icon', array( 'label' => __( 'Icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => $defaults['stat_icon'] ?? '', 'library' => 'fa-solid' ) ) );
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => $this->get_title() ) );
		if ( static::MULTIPLE ) {
			$this->add_text_control( 'heading', __( 'Heading', 'nova-elements' ), __( 'At a glance', 'nova-elements' ) );
			$this->add_heading_tag_control();
			$repeater = new Repeater();
			$this->stat_fields( $repeater );
			$this->add_control(
				'stat_items',
				array(
					'label' => __( 'Figures', 'nova-elements' ),
					/* translators: %d: maximum number of figures. */
					'description' => sprintf( __( 'Displays up to %d figures in the order shown.', 'nova-elements' ), static::MAX_ITEMS ),
					'type' => Controls_Manager::REPEATER,
					'fields' => $repeater->get_controls(),
					'title_field' => '{{ stat_label }}',
					'default' => $this->default_items(),
				)
			);
			$this->add_columns_control();
		} else {
			$this->stat_fields( $this );
		}
		$this->add_control( 'count_up', array( 'label' => __( 'Count up when visible', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => __( 'Skipped when visitors prefer reduced motion. The final value is always in the page.', 'nova-elements' ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		if ( static::MULTIPLE ) {
			$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-mkt__heading' );
		}
		$this->add_value_style( __( 'Number', 'nova-elements' ) );
		$this->add_text_style( 'label', __( 'Label', 'nova-elements' ), '.nova-mkt__label' );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-mkt__description' );
		$this->end_controls_section();
		$this->add_surface_style( static::MULTIPLE ? __( 'Figure cards', 'nova-elements' ) : __( 'Card', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$rows = static::MULTIPLE ? $this->rows( $settings['stat_items'] ?? null, static::MAX_ITEMS ) : array( $settings );
		$items = array();
		foreach ( $rows as $row ) {
			$number = $row['stat_number'] ?? null;
			if ( ! is_numeric( $number ) || ! is_finite( (float) $number ) ) {
				continue;
			}
			$raw = (string) $number;
			$decimals = str_contains( $raw, '.' ) ? min( 4, strlen( rtrim( substr( strrchr( $raw, '.' ), 1 ), '0' ) ) ) : 0;
			$items[] = array(
				'value' => (float) $number,
				'decimals' => $decimals,
				'display' => number_format_i18n( (float) $number, $decimals ),
				'prefix' => $this->text_value( $row['stat_prefix'] ?? null ),
				'suffix' => $this->text_value( $row['stat_suffix'] ?? null ),
				'label' => $this->text_value( $row['stat_label'] ?? null ),
				'description' => $this->text_value( $row['stat_description'] ?? null ),
				'icon' => $this->icon_markup( $row['stat_icon'] ?? null ),
			);
		}
		if ( ! $items ) {
			return null;
		}
		return array(
			'items' => $items,
			'heading' => static::MULTIPLE ? $this->text_value( $settings['heading'] ?? null ) : '',
			'tag' => $this->heading_tag( $settings['heading_tag'] ?? null ),
			'animate' => 'yes' === ( $settings['count_up'] ?? '' ),
			'multiple' => static::MULTIPLE,
		);
	}
}
