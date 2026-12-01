<?php

namespace NovaElements\Widgets\Marketing;

defined( 'ABSPATH' ) || exit;

final class StatisticsGridWidget extends StatWidget {
	protected const MULTIPLE = true;

	public function get_name(): string {
		return 'ne-statistics-grid';
	}

	public function get_title(): string {
		return __( 'Statistics Grid', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-number-field';
	}

	public function get_keywords(): array {
		return array( 'statistics', 'numbers', 'facts', 'counter', 'grid' );
	}

	protected function default_items(): array {
		return array(
			array( 'stat_number' => 42, 'stat_label' => __( 'Study programs', 'nova-elements' ), 'stat_icon' => 'fas fa-book-open' ),
			array( 'stat_number' => 18000, 'stat_suffix' => '+', 'stat_label' => __( 'Students', 'nova-elements' ), 'stat_icon' => 'fas fa-user-graduate' ),
			array( 'stat_number' => 96, 'stat_suffix' => '%', 'stat_label' => __( 'Employed within a year', 'nova-elements' ), 'stat_icon' => 'fas fa-briefcase' ),
			array( 'stat_number' => 120, 'stat_label' => __( 'Partner institutions', 'nova-elements' ), 'stat_icon' => 'fas fa-handshake' ),
		);
	}
}
