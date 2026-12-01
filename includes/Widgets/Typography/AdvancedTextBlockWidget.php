<?php

namespace NovaElements\Widgets\Typography;

defined( 'ABSPATH' ) || exit;

final class AdvancedTextBlockWidget extends TextBlockWidget {
	public function get_name(): string {
		return 'ne-advanced-text-block';
	}

	public function get_title(): string {
		return __( 'Advanced Text Block', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-text';
	}

	public function get_keywords(): array {
		return array( 'text', 'paragraph', 'columns', 'lead', 'article' );
	}
}
