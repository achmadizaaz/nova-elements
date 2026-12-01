<?php

namespace NovaElements\Widgets\Marketing;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/** Pricing Table (plan cards) and Pricing Comparison (feature matrix) share the plan repeater. */
abstract class PricingWidget extends MarketingWidget {
	protected const COMPARISON = false;
	protected const MAX_PLANS = 4;
	protected const MAX_ROWS = 20;

	protected function template(): string {
		return static::COMPARISON ? 'marketing-comparison' : 'marketing-pricing';
	}

	protected function default_plans(): array {
		return array(
			array( 'plan_name' => __( 'Regular', 'nova-elements' ), 'plan_price' => __( 'Rp 7.500.000', 'nova-elements' ), 'plan_period' => __( 'per semester', 'nova-elements' ), 'plan_description' => __( 'Weekday classes on campus.', 'nova-elements' ), 'plan_features' => __( "Full-time schedule\nCampus facilities\nStudent organizations", 'nova-elements' ), 'plan_button' => __( 'Register', 'nova-elements' ) ),
			array( 'plan_name' => __( 'Professional', 'nova-elements' ), 'plan_badge' => __( 'Most chosen', 'nova-elements' ), 'plan_featured' => 'yes', 'plan_price' => __( 'Rp 9.000.000', 'nova-elements' ), 'plan_period' => __( 'per semester', 'nova-elements' ), 'plan_description' => __( 'Evening and weekend classes for working students.', 'nova-elements' ), 'plan_features' => __( "Evening schedule\nHybrid sessions\nCareer mentoring", 'nova-elements' ), 'plan_button' => __( 'Register', 'nova-elements' ) ),
			array( 'plan_name' => __( 'International', 'nova-elements' ), 'plan_price' => __( 'Rp 15.000.000', 'nova-elements' ), 'plan_period' => __( 'per semester', 'nova-elements' ), 'plan_description' => __( 'English-taught classes with an exchange semester.', 'nova-elements' ), 'plan_features' => __( "English instruction\nExchange semester\nDouble-degree option", 'nova-elements' ), 'plan_button' => __( 'Register', 'nova-elements' ) ),
		);
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Plans', 'nova-elements' ) ) );
		$this->add_text_control( 'heading', static::COMPARISON ? __( 'Table caption', 'nova-elements' ) : __( 'Heading', 'nova-elements' ), static::COMPARISON ? __( 'Compare study plans', 'nova-elements' ) : '' );
		if ( ! static::COMPARISON ) {
			$this->add_heading_tag_control();
		}
		$plan = new Repeater();
		$plan->add_control( 'plan_name', array( 'label' => __( 'Name', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$plan->add_control( 'plan_badge', array( 'label' => __( 'Badge', 'nova-elements' ), 'type' => Controls_Manager::TEXT ) );
		$plan->add_control( 'plan_featured', array( 'label' => __( 'Highlight this plan', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER ) );
		$plan->add_control( 'plan_price', array( 'label' => __( 'Price', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$plan->add_control( 'plan_period', array( 'label' => __( 'Billing period', 'nova-elements' ), 'type' => Controls_Manager::TEXT ) );
		if ( ! static::COMPARISON ) {
			$plan->add_control( 'plan_description', array( 'label' => __( 'Description', 'nova-elements' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ) ) );
			$plan->add_control( 'plan_features', array( 'label' => __( 'Included features', 'nova-elements' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'Enter one feature per line.', 'nova-elements' ) ) );
		}
		$plan->add_control( 'plan_button', array( 'label' => __( 'Button text', 'nova-elements' ), 'type' => Controls_Manager::TEXT ) );
		$plan->add_control( 'plan_link', array( 'label' => __( 'Button link', 'nova-elements' ), 'type' => Controls_Manager::URL, 'options' => array( 'url', 'is_external', 'nofollow' ), 'dynamic' => array( 'active' => true ) ) );
		$this->add_control(
			'plans',
			array(
				'label' => __( 'Plans', 'nova-elements' ),
				/* translators: %d: maximum number of plans. */
				'description' => sprintf( __( 'Displays up to %d plans in the order shown.', 'nova-elements' ), static::MAX_PLANS ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $plan->get_controls(),
				'title_field' => '{{ plan_name }}',
				'default' => $this->default_plans(),
			)
		);
		if ( static::COMPARISON ) {
			$row = new Repeater();
			$row->add_control( 'row_label', array( 'label' => __( 'Feature', 'nova-elements' ), 'type' => Controls_Manager::TEXT ) );
			$row->add_control(
				'row_values',
				array(
					'label' => __( 'Values', 'nova-elements' ),
					'type' => Controls_Manager::TEXTAREA,
					'description' => __( 'One line per plan, in plan order. Enter "yes" or "no" for a check or dash, or any short text.', 'nova-elements' ),
				)
			);
			$this->add_control(
				'rows',
				array(
					'label' => __( 'Feature rows', 'nova-elements' ),
					'type' => Controls_Manager::REPEATER,
					'fields' => $row->get_controls(),
					'title_field' => '{{ row_label }}',
					'default' => array(
						array( 'row_label' => __( 'Class schedule', 'nova-elements' ), 'row_values' => __( "Weekdays\nEvenings\nWeekdays", 'nova-elements' ) ),
						array( 'row_label' => __( 'Hybrid sessions', 'nova-elements' ), 'row_values' => "no\nyes\nyes" ),
						array( 'row_label' => __( 'Exchange semester', 'nova-elements' ), 'row_values' => "no\nno\nyes" ),
						array( 'row_label' => __( 'Career mentoring', 'nova-elements' ), 'row_values' => "yes\nyes\nyes" ),
					),
				)
			);
		} else {
			$this->add_columns_control();
		}
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-mkt__heading' );
		$this->add_text_style( 'title', __( 'Plan name', 'nova-elements' ), '.nova-mkt__title' );
		$this->add_value_style( __( 'Price', 'nova-elements' ) );
		$this->add_text_style( 'body', __( 'Details', 'nova-elements' ), '.nova-mkt__description' );
		$this->add_text_style( 'action', __( 'Buttons', 'nova-elements' ), '.nova-mkt__button' );
		$this->end_controls_section();
		$this->add_surface_style( static::COMPARISON ? __( 'Table', 'nova-elements' ) : __( 'Plan cards', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$plans = array();
		$columns = array();
		foreach ( $this->rows( $settings['plans'] ?? null, static::MAX_PLANS ) as $index => $row ) {
			$name = $this->text_value( $row['plan_name'] ?? null );
			if ( '' === $name ) {
				continue;
			}
			$columns[] = $index;
			$button = $this->text_value( $row['plan_button'] ?? null );
			$plans[] = array(
				'name' => $name,
				'badge' => $this->text_value( $row['plan_badge'] ?? null ),
				'featured' => 'yes' === ( $row['plan_featured'] ?? '' ),
				'price' => $this->text_value( $row['plan_price'] ?? null ),
				'period' => $this->text_value( $row['plan_period'] ?? null ),
				'description' => $this->text_value( $row['plan_description'] ?? null ),
				'features' => $this->lines( $row['plan_features'] ?? null ),
				'button' => $button,
				'link' => '' === $button ? '' : $this->link_attributes( 'plan_link_' . $index, $row['plan_link'] ?? null ),
			);
		}
		if ( ! $plans ) {
			return null;
		}
		$rows = array();
		if ( static::COMPARISON ) {
			foreach ( $this->rows( $settings['rows'] ?? null, static::MAX_ROWS ) as $row ) {
				$label = $this->text_value( $row['row_label'] ?? null );
				if ( '' === $label ) {
					continue;
				}
				// Line N belongs to plan N, so blank lines and skipped plans keep the columns aligned.
				$values = array_map( 'trim', preg_split( '/\R/u', $this->text_value( $row['row_values'] ?? null ) ) ?: array() );
				$rows[] = array( 'label' => $label, 'values' => array_map( static fn ( int $column ): string => $values[ $column ] ?? '', $columns ) );
			}
			if ( ! $rows ) {
				return null;
			}
		}
		return array(
			'heading' => $this->text_value( $settings['heading'] ?? null ),
			'tag' => $this->heading_tag( $settings['heading_tag'] ?? null ),
			'plans' => $plans,
			'rows' => $rows,
		);
	}
}
