<?php

namespace NovaElements\Widgets\Navigation;

defined( 'ABSPATH' ) || exit;

final class StepsWidget extends SequenceWidget {
	protected const STEPS = true;
	protected const MAX_ITEMS = 8;

	public function get_name(): string {
		return 'ne-steps';
	}

	public function get_title(): string {
		return __( 'Steps', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-number-field';
	}

	public function get_keywords(): array {
		return array( 'steps', 'process', 'progress', 'how it works', 'stepper' );
	}

	protected function default_items(): array {
		return array(
			array( 'item_title' => __( 'Choose a program', 'nova-elements' ), 'item_description' => __( 'Compare programs and entry requirements.', 'nova-elements' ) ),
			array( 'item_title' => __( 'Apply online', 'nova-elements' ), 'item_description' => __( 'Upload documents and pay the fee.', 'nova-elements' ) ),
			array( 'item_title' => __( 'Take the assessment', 'nova-elements' ), 'item_description' => __( 'Sit the test and meet the faculty.', 'nova-elements' ) ),
			array( 'item_title' => __( 'Enroll', 'nova-elements' ), 'item_description' => __( 'Accept your offer and register.', 'nova-elements' ) ),
		);
	}
}
