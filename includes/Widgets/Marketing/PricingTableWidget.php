<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class PricingTableWidget extends PricingWidget {
	public function get_name(): string {
		return 'ne-pricing-table';
	}

	public function get_title(): string {
		return __( 'Pricing Table', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-price-table';
	}

	public function get_keywords(): array {
		return array( 'pricing', 'plans', 'tuition', 'fees', 'packages' );
	}
}
