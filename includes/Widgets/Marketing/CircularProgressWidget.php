<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class CircularProgressWidget extends MeterWidget {
	protected const RING = true;

	public function get_name(): string {
		return 'ne-circular-progress';
	}

	public function get_title(): string {
		return __( 'Circular Progress', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-circle-o';
	}

	public function get_keywords(): array {
		return array( 'circle', 'ring', 'progress', 'donut', 'percentage' );
	}

	protected function default_items(): array {
		return array(
			array( 'meter_label' => __( 'Graduate employment', 'nova-elements' ), 'meter_value' => 94 ),
			array( 'meter_label' => __( 'Accredited programs', 'nova-elements' ), 'meter_value' => 100 ),
			array( 'meter_label' => __( 'International faculty', 'nova-elements' ), 'meter_value' => 36 ),
		);
	}
}
