<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class SkillBarWidget extends MeterWidget {
	public function get_name(): string {
		return 'ne-skill-bar';
	}

	public function get_title(): string {
		return __( 'Skill Bar', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-skill-bar';
	}

	public function get_keywords(): array {
		return array( 'skill', 'bars', 'progress', 'competency', 'percentage' );
	}

	protected function default_items(): array {
		return array(
			array( 'meter_label' => __( 'Research', 'nova-elements' ), 'meter_value' => 92 ),
			array( 'meter_label' => __( 'Teaching quality', 'nova-elements' ), 'meter_value' => 88 ),
			array( 'meter_label' => __( 'Industry partnerships', 'nova-elements' ), 'meter_value' => 75 ),
		);
	}
}
