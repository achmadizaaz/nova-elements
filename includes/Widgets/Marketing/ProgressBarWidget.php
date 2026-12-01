<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class ProgressBarWidget extends MeterWidget {
	protected const MULTIPLE = false;

	public function get_name(): string {
		return 'ne-progress-bar';
	}

	public function get_title(): string {
		return __( 'Progress Bar', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-skill-bar';
	}

	public function get_keywords(): array {
		return array( 'progress', 'bar', 'goal', 'campaign', 'percentage' );
	}

	protected function default_items(): array {
		return array(
			array( 'meter_label' => __( 'Scholarship fund', 'nova-elements' ), 'meter_value' => 68, 'meter_description' => __( 'Raised toward this year’s goal.', 'nova-elements' ) ),
		);
	}
}
