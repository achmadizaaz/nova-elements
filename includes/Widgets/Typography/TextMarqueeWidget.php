<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class TextMarqueeWidget extends TypographyWidget {
	protected const SCRIPT = true;
	private const MAX_ITEMS = 20;
	private const SEPARATORS = array( 'dot' => '•', 'star' => '✦', 'slash' => '/', 'dash' => '—', 'none' => '' );

	public function get_name(): string {
		return 'ne-text-marquee';
	}

	public function get_title(): string {
		return __( 'Text Marquee', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-animation-text';
	}

	public function get_keywords(): array {
		return array( 'marquee', 'ticker', 'scrolling', 'text', 'loop' );
	}

	protected function template(): string {
		return 'typography-marquee';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Marquee', 'nova-elements' ) ) );
		$this->add_control(
			'marquee_items',
			array(
				'label' => __( 'Items', 'nova-elements' ),
				'type' => Controls_Manager::TEXTAREA,
				/* translators: %d: maximum number of items. */
				'description' => sprintf( __( 'One per line, up to %d.', 'nova-elements' ), self::MAX_ITEMS ),
				'default' => __( "Undergraduate\nGraduate\nResearch\nInternational\nOnline learning\nScholarships", 'nova-elements' ),
			)
		);
		$this->add_text_control( 'list_label', __( 'Accessible label', 'nova-elements' ), __( 'Highlights', 'nova-elements' ) );
		$this->add_control( 'separator', array( 'label' => __( 'Separator', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'star', 'options' => array( 'dot' => '•', 'star' => '✦', 'slash' => '/', 'dash' => '—', 'none' => __( 'None', 'nova-elements' ) ) ) );
		$this->add_control( 'duration', array( 'label' => __( 'Seconds per loop', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'min' => 8, 'max' => 120, 'step' => 1, 'default' => 32 ) );
		$this->add_control( 'direction', array( 'label' => __( 'Direction', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'forward', 'options' => array( 'forward' => __( 'Toward the start', 'nova-elements' ), 'reverse' => __( 'Toward the end', 'nova-elements' ) ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'item', __( 'Items', 'nova-elements' ), '.nova-type__item' );
		$this->add_accent_control( __( 'Separator color', 'nova-elements' ) );
		$this->add_background_style( 'band_background', '{{WRAPPER}} .nova-type' );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$items = $this->lines( $settings['marquee_items'] ?? null, self::MAX_ITEMS );
		if ( ! $items ) {
			return null;
		}
		$separator = $settings['separator'] ?? 'star';
		$duration = $settings['duration'] ?? 32;
		$label = $this->text_value( $settings['list_label'] ?? null );
		return array(
			'items' => $items,
			'label' => '' !== $label ? $label : __( 'Highlights', 'nova-elements' ),
			'separator' => self::SEPARATORS[ $separator ] ?? '✦',
			'duration' => is_numeric( $duration ) ? max( 8, min( 120, (int) $duration ) ) : 32,
			'reverse' => 'reverse' === ( $settings['direction'] ?? '' ),
		);
	}
}
