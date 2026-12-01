<?php

namespace NovaElements\Widgets\Institutional;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class AnnouncementBoxWidget extends InstitutionalWidget {
	private const LEVELS = array( 'info', 'important', 'urgent', 'success' );

	public function get_name(): string {
		return 'ne-announcement-box';
	}

	public function get_title(): string {
		return __( 'Announcement Box', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-alert';
	}

	public function get_keywords(): array {
		return array( 'announcement', 'notice', 'alert', 'news', 'bulletin' );
	}

	protected function template(): string {
		return 'institutional-announcement';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Announcement', 'nova-elements' ) ) );
		$this->add_control( 'level', array( 'label' => __( 'Importance', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'important', 'options' => array( 'info' => __( 'Information', 'nova-elements' ), 'important' => __( 'Important', 'nova-elements' ), 'urgent' => __( 'Urgent', 'nova-elements' ), 'success' => __( 'Good news', 'nova-elements' ) ) ) );
		$this->add_control( 'badge', array( 'label' => __( 'Label', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ), 'description' => __( 'Leave empty to use the importance name.', 'nova-elements' ) ) );
		$this->add_text_control( 'title', __( 'Title', 'nova-elements' ), __( 'Campus closed on 17 August', 'nova-elements' ) );
		$this->add_control( 'heading_tag', array( 'label' => __( 'Title HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h3', 'options' => array( 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4', 'p' => 'p' ) ) );
		$this->add_text_control( 'message', __( 'Message', 'nova-elements' ), __( 'All buildings are closed for Independence Day. Online services and the library portal stay available.', 'nova-elements' ), true );
		$this->add_control( 'published', array( 'label' => __( 'Date shown', 'nova-elements' ), 'type' => Controls_Manager::DATE_TIME, 'picker_options' => array( 'enableTime' => false ) ) );
		$this->add_control( 'expires', array( 'label' => __( 'Hide after', 'nova-elements' ), 'type' => Controls_Manager::DATE_TIME, 'description' => __( 'Optional. Uses the site time zone. Purge page caches after this time.', 'nova-elements' ) ) );
		$this->add_control( 'announcement_icon', array( 'label' => __( 'Icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'default' => array( 'value' => 'fas fa-bullhorn', 'library' => 'fa-solid' ) ) );
		$this->add_text_control( 'link_label', __( 'Link text', 'nova-elements' ), __( 'Read the full notice', 'nova-elements' ) );
		$this->add_link_control( 'link', __( 'Link', 'nova-elements' ), array( 'link_label!' => '' ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-inst__title' );
		$this->add_text_style( 'body', __( 'Message', 'nova-elements' ), '.nova-inst__description' );
		$this->add_accent_control( __( 'Importance color', 'nova-elements' ) );
		$this->end_controls_section();
		$this->add_surface_style( __( 'Box', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$title = $this->text_value( $settings['title'] ?? null );
		$message = $this->text_value( $settings['message'] ?? null );
		if ( '' === $title . $message ) {
			return null;
		}
		$expires = $this->site_date( $settings['expires'] ?? null );
		if ( $expires && $expires->getTimestamp() <= time() ) {
			return $this->editor_notice( __( 'This announcement has passed its "Hide after" date and is hidden on the site.', 'nova-elements' ) );
		}
		$level = $settings['level'] ?? 'important';
		$level = in_array( $level, self::LEVELS, true ) ? $level : 'important';
		$names = array( 'info' => __( 'Information', 'nova-elements' ), 'important' => __( 'Important', 'nova-elements' ), 'urgent' => __( 'Urgent', 'nova-elements' ), 'success' => __( 'Good news', 'nova-elements' ) );
		$badge = $this->text_value( $settings['badge'] ?? null );
		$date = $this->site_date( $settings['published'] ?? null );
		$label = $this->text_value( $settings['link_label'] ?? null );
		$tag = $settings['heading_tag'] ?? 'h3';
		return array(
			'id' => 'nova-announcement-' . $this->get_id(),
			'level' => $level,
			'badge' => '' !== $badge ? $badge : $names[ $level ],
			'title' => $title,
			'tag' => in_array( $tag, array( 'h2', 'h3', 'h4', 'p' ), true ) ? $tag : 'h3',
			'message' => $message,
			'date' => $date ? array( $date->format( 'Y-m-d' ), wp_date( get_option( 'date_format' ), $date->getTimestamp() ) ) : null,
			'icon' => $this->icon_markup( $settings['announcement_icon'] ?? null ),
			'link_label' => $label,
			'link' => '' === $label ? '' : $this->link_attributes( 'announcement_link', $settings['link'] ?? null ),
		);
	}
}
