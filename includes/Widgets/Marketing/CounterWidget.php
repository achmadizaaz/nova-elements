<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class CounterWidget extends StatWidget {
	public function get_name(): string {
		return 'ne-counter';
	}

	public function get_title(): string {
		return __( 'Counter', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-counter';
	}

	public function get_keywords(): array {
		return array( 'counter', 'number', 'statistic', 'figure' );
	}

	protected function default_items(): array {
		return array(
			array(
				'stat_number' => 12500,
				'stat_suffix' => '+',
				'stat_label' => __( 'Graduates', 'nova-elements' ),
				'stat_description' => __( 'Alumni working across 30 countries.', 'nova-elements' ),
				'stat_icon' => 'fas fa-graduation-cap',
			),
		);
	}
}
