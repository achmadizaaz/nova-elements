<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use NovaElements\Widgets\Base\ViewWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Shared base for Business & Marketing widgets: one conditional stylesheet,
 * an optional shared script, and the common column, value and surface helpers.
 */
abstract class MarketingWidget extends ViewWidget {
	/** Set when the widget's markup is enhanced by assets/js/marketing.js. */
	protected const SCRIPT = false;

	public function get_style_depends(): array {
		return array( 'nova-elements-marketing' );
	}

	public function get_script_depends(): array {
		return static::SCRIPT ? array( 'nova-elements-marketing' ) : array();
	}

	protected function add_columns_control( int $max = 4 ): void {
		$options = array( '' => __( 'Preset default', 'nova-elements' ) );
		for ( $count = 1; $count <= $max; $count++ ) {
			$options[ (string) $count ] = (string) $count;
		}
		$this->add_responsive_control(
			'columns',
			array(
				'label' => __( 'Columns', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => $options,
				'selectors' => array( '{{WRAPPER}} .nova-mkt' => '--ne-mkt-columns: {{VALUE}};' ),
			)
		);
	}

	protected function add_value_style( string $label ): void {
		$this->add_text_style( 'value', $label, '.nova-mkt__value' );
		$this->add_control( 'accent_color', array( 'label' => __( 'Accent color', 'nova-elements' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .nova-mkt' => '--ne-mkt-accent: {{VALUE}};' ) ) );
	}

	protected function add_surface_style( string $label ): void {
		$this->start_controls_section( 'surface_style', array( 'label' => $label, 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_panel_style( '.nova-mkt__surface' );
		$this->add_size( 'item_gap', __( 'Gap', 'nova-elements' ), '.nova-mkt', '--ne-mkt-gap', 80 );
		$this->end_controls_section();
	}

	/** A percentage from 0 to 100, or null when the value is not numeric. */
	protected function percent( mixed $value ): ?float {
		if ( is_array( $value ) ) {
			$value = $value['size'] ?? null;
		}
		return is_numeric( $value ) ? max( 0.0, min( 100.0, (float) $value ) ) : null;
	}
}
