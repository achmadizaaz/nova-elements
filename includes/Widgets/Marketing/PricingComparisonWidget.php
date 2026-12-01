<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class PricingComparisonWidget extends PricingWidget {
	protected const COMPARISON = true;

	public function get_name(): string {
		return 'ne-pricing-comparison';
	}

	public function get_title(): string {
		return __( 'Pricing Comparison', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-table';
	}

	public function get_keywords(): array {
		return array( 'pricing', 'comparison', 'table', 'plans', 'features' );
	}
}
