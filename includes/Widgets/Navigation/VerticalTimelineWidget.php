<?php

namespace NovaElements\Widgets\Navigation;

defined( 'ABSPATH' ) || exit;

final class VerticalTimelineWidget extends SequenceWidget {
	public function get_name(): string {
		return 'ne-vertical-timeline';
	}

	public function get_title(): string {
		return __( 'Vertical Timeline', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-time-line';
	}

	public function get_keywords(): array {
		return array( 'timeline', 'vertical', 'history', 'events', 'schedule' );
	}

	protected function default_items(): array {
		return array(
			array( 'item_date' => __( 'March', 'nova-elements' ), 'item_title' => __( 'Applications open', 'nova-elements' ), 'item_description' => __( 'Submit your application and documents online.', 'nova-elements' ) ),
			array( 'item_date' => __( 'May', 'nova-elements' ), 'item_title' => __( 'Entrance assessment', 'nova-elements' ), 'item_description' => __( 'Written test and interview with the faculty.', 'nova-elements' ) ),
			array( 'item_date' => __( 'July', 'nova-elements' ), 'item_title' => __( 'Results and enrollment', 'nova-elements' ), 'item_description' => __( 'Accept your offer and register for classes.', 'nova-elements' ) ),
			array( 'item_date' => __( 'August', 'nova-elements' ), 'item_title' => __( 'Orientation week', 'nova-elements' ), 'item_description' => __( 'Meet your advisers and explore campus.', 'nova-elements' ) ),
		);
	}
}
