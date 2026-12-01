<?php

namespace NovaElements\Widgets\Typography;

defined( 'ABSPATH' ) || exit;

final class DropCapWidget extends TextBlockWidget {
	protected const DROP_CAP = true;

	public function get_name(): string {
		return 'ne-drop-cap';
	}

	public function get_title(): string {
		return __( 'Drop Cap', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-t-letter-bold';
	}

	public function get_keywords(): array {
		return array( 'drop cap', 'initial', 'letter', 'paragraph', 'editorial' );
	}
}
