<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use NovaElements\Widgets\Base\BaseWidget;

defined( 'ABSPATH' ) || exit;

/**
 * Shared base for Business & Marketing widgets: one conditional stylesheet,
 * an optional shared script, and the common heading, column and value helpers.
 */
abstract class MarketingWidget extends BaseWidget {
	/** Set when the widget's markup is enhanced by assets/js/marketing.js. */
	protected const SCRIPT = false;

	public function get_style_depends(): array {
		return array( 'nova-elements-marketing' );
	}

	public function get_script_depends(): array {
		return static::SCRIPT ? array( 'nova-elements-marketing' ) : array();
	}

	/** Returns template variables, or null to render nothing. */
	abstract protected function view( array $settings ): ?array;

	abstract protected function template(): string;

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$view = $this->view( $settings );
		if ( null === $view ) {
			return;
		}
		$preset = $this->resolve_preset( $settings['style_preset'] ?? null );
		$kind = substr( $this->get_name(), 3 );
		require dirname( __DIR__, 3 ) . '/templates/widgets/' . $this->template() . '.php';
	}

	protected function add_text_control( string $name, string $label, string $default = '', bool $multiline = false ): void {
		$this->add_control(
			$name,
			array(
				'label' => $label,
				'type' => $multiline ? Controls_Manager::TEXTAREA : Controls_Manager::TEXT,
				'default' => $default,
				'dynamic' => array( 'active' => true ),
			)
		);
	}

	protected function add_link_control( string $name, string $label, array $condition = array() ): void {
		$this->add_control(
			$name,
			array(
				'label' => $label,
				'type' => Controls_Manager::URL,
				'options' => array( 'url', 'is_external', 'nofollow' ),
				'dynamic' => array( 'active' => true ),
				'condition' => $condition,
			)
		);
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

	/** Splits a textarea into trimmed, non-empty lines. */
	protected function lines( mixed $value, int $limit = 20 ): array {
		$lines = preg_split( '/\R/u', $this->text_value( $value ) ) ?: array();
		return array_slice( array_values( array_filter( array_map( 'trim', $lines ), static fn ( string $line ): bool => '' !== $line ) ), 0, $limit );
	}

	/** Valid repeater rows only, in order, up to the limit. */
	protected function rows( mixed $value, int $limit ): array {
		return array_slice( array_values( array_filter( is_array( $value ) ? $value : array(), 'is_array' ) ), 0, $limit );
	}

	/** A percentage from 0 to 100, or null when the value is not numeric. */
	protected function percent( mixed $value ): ?float {
		if ( is_array( $value ) ) {
			$value = $value['size'] ?? null;
		}
		return is_numeric( $value ) ? max( 0.0, min( 100.0, (float) $value ) ) : null;
	}

	/** Builds a link's attribute string with the same rules as add_safe_link(). */
	protected function link_attributes( string $key, mixed $setting ): string {
		return $this->add_safe_link( $key, $setting ) ? $this->get_render_attribute_string( $key ) : '';
	}
}
