<?php

namespace NovaElements\Widgets\Navigation;

defined( 'ABSPATH' ) || exit;

final class ContentTimelineWidget extends SequenceWidget {
	protected const HORIZONTAL = true;

	public function get_name(): string {
		return 'ne-content-timeline';
	}

	public function get_title(): string {
		return __( 'Content Timeline', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-time-line';
	}

	public function get_keywords(): array {
		return array( 'timeline', 'horizontal', 'history', 'milestones', 'roadmap' );
	}

	protected function default_items(): array {
		return array(
			array( 'item_date' => '1965', 'item_title' => __( 'Founded', 'nova-elements' ), 'item_description' => __( 'A teaching college opens with three faculties.', 'nova-elements' ) ),
			array( 'item_date' => '1988', 'item_title' => __( 'University status', 'nova-elements' ), 'item_description' => __( 'Research programs and graduate study begin.', 'nova-elements' ) ),
			array( 'item_date' => '2010', 'item_title' => __( 'New campus', 'nova-elements' ), 'item_description' => __( 'Labs, library and housing open on the east campus.', 'nova-elements' ) ),
			array( 'item_date' => '2026', 'item_title' => __( 'Global partnerships', 'nova-elements' ), 'item_description' => __( 'Exchange agreements with 40 universities.', 'nova-elements' ) ),
		);
	}
}
