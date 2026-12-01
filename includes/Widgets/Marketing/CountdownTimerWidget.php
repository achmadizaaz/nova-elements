<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class CountdownTimerWidget extends MarketingWidget {
	protected const SCRIPT = true;

	public function get_name(): string {
		return 'ne-countdown-timer';
	}

	public function get_title(): string {
		return __( 'Countdown Timer', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-countdown';
	}

	public function get_keywords(): array {
		return array( 'countdown', 'timer', 'deadline', 'event', 'admission' );
	}

	protected function template(): string {
		return 'marketing-countdown';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Countdown', 'nova-elements' ) ) );
		$this->add_text_control( 'heading', __( 'Heading', 'nova-elements' ), __( 'Applications close in', 'nova-elements' ) );
		$this->add_heading_tag_control();
		$this->add_control(
			'due_date',
			array(
				'label' => __( 'Ends at', 'nova-elements' ),
				'type' => Controls_Manager::DATE_TIME,
				// No moving default: an unsaved relative date would never be reached.
				'description' => __( 'Required. Uses the site time zone from Settings → General.', 'nova-elements' ),
			)
		);
		$this->add_control( 'show_seconds', array( 'label' => __( 'Show seconds', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_text_control( 'expired_message', __( 'Message after the end', 'nova-elements' ), __( 'Applications are now closed.', 'nova-elements' ), true );
		$this->add_text_control( 'cta_label', __( 'Link text', 'nova-elements' ), __( 'Apply now', 'nova-elements' ) );
		$this->add_link_control( 'link', __( 'Link', 'nova-elements' ), array( 'cta_label!' => '' ) );
		$this->add_control( 'hide_link_after_end', array( 'label' => __( 'Hide link after the end', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => array( 'cta_label!' => '' ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-mkt__heading' );
		$this->add_value_style( __( 'Numbers', 'nova-elements' ) );
		$this->add_text_style( 'label', __( 'Unit labels', 'nova-elements' ), '.nova-mkt__label' );
		$this->add_text_style( 'action', __( 'Link', 'nova-elements' ), '.nova-mkt__button' );
		$this->end_controls_section();
		$this->add_surface_style( __( 'Unit tiles', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$raw = $this->text_value( $settings['due_date'] ?? null );
		$due = '' === $raw ? false : date_create_immutable( $raw, wp_timezone() );
		if ( ! $due ) {
			return null;
		}
		$remaining = max( 0, $due->getTimestamp() - time() );
		$seconds = 'yes' === ( $settings['show_seconds'] ?? '' );
		$units = array(
			'days' => array( intdiv( $remaining, DAY_IN_SECONDS ), __( 'Days', 'nova-elements' ) ),
			'hours' => array( intdiv( $remaining % DAY_IN_SECONDS, HOUR_IN_SECONDS ), __( 'Hours', 'nova-elements' ) ),
			'minutes' => array( intdiv( $remaining % HOUR_IN_SECONDS, MINUTE_IN_SECONDS ), __( 'Minutes', 'nova-elements' ) ),
		);
		if ( $seconds ) {
			$units['seconds'] = array( $remaining % MINUTE_IN_SECONDS, __( 'Seconds', 'nova-elements' ) );
		}
		$label = $this->text_value( $settings['cta_label'] ?? null );
		return array(
			'heading' => $this->text_value( $settings['heading'] ?? null ),
			'tag' => $this->heading_tag( $settings['heading_tag'] ?? null ),
			'due' => $due,
			'ended' => 0 === $remaining,
			'units' => $units,
			'expired' => $this->text_value( $settings['expired_message'] ?? null ),
			'cta_label' => $label,
			'link' => '' === $label ? '' : $this->link_attributes( 'countdown_link', $settings['link'] ?? null ),
			'hide_link' => 'yes' === ( $settings['hide_link_after_end'] ?? '' ),
		);
	}
}
