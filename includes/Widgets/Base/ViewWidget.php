<?php

namespace NovaElements\Widgets\Base;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Base for widgets that prepare a validated view array and render it with one escaped template.
 * Templates receive $view, $preset and $kind (the widget ID without the "ne-" prefix).
 */
abstract class ViewWidget extends BaseWidget {
	/** Returns template variables, or null to render nothing. */
	abstract protected function view( array $settings ): ?array;

	abstract protected function template(): string;

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$view = $this->view( $settings );
		if ( null === $view ) {
			return;
		}
		// An editor-only hint from view() replaces the widget until it has content.
		if ( isset( $view['notice'] ) ) {
			echo '<p class="nova-widget-notice" style="padding:1rem;border:1px dashed currentColor;opacity:.75">' . esc_html( $view['notice'] ) . '</p>';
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

	protected function in_editor(): bool {
		return class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	/** An editor-only hint for a widget that has nothing to show; nothing on the site. */
	protected function editor_notice( string $message ): ?array {
		return $this->in_editor() && current_user_can( 'edit_posts' ) ? array( 'notice' => $message ) : null;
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

	/** Builds a link's attribute string with the same rules as add_safe_link(). */
	protected function link_attributes( string $key, mixed $setting ): string {
		return $this->add_safe_link( $key, $setting ) ? $this->get_render_attribute_string( $key ) : '';
	}
}
