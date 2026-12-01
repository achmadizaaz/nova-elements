<?php

namespace NovaElements\Widgets\Institutional;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

final class AchievementShowcaseWidget extends InstitutionalWidget {
	private const MAX_ITEMS = 12;

	public function get_name(): string {
		return 'ne-achievement-showcase';
	}

	public function get_title(): string {
		return __( 'Achievement Showcase', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-star';
	}

	public function get_keywords(): array {
		return array( 'achievement', 'award', 'accreditation', 'ranking', 'recognition' );
	}

	protected function template(): string {
		return 'institutional-achievements';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Achievements', 'nova-elements' ) ) );
		$this->add_text_control( 'heading', __( 'Heading', 'nova-elements' ), __( 'Recognized for excellence', 'nova-elements' ) );
		$this->add_control( 'heading_tag', array( 'label' => __( 'Heading HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => array( 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'item_highlight', array( 'label' => __( 'Highlight', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'description' => __( 'A grade, rank or short figure, such as "A" or "#3".', 'nova-elements' ), 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_title', array( 'label' => __( 'Title', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_issuer', array( 'label' => __( 'Awarded by', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_year', array( 'label' => __( 'Year or period', 'nova-elements' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'item_badge', array( 'label' => __( 'Badge or seal', 'nova-elements' ), 'type' => Controls_Manager::MEDIA, 'description' => __( 'Optional. Shown instead of the icon.', 'nova-elements' ) ) );
		$repeater->add_control( 'item_icon', array( 'label' => __( 'Icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS ) );
		$repeater->add_control( 'item_link', array( 'label' => __( 'Link to the source', 'nova-elements' ), 'type' => Controls_Manager::URL, 'options' => array( 'url', 'is_external', 'nofollow' ) ) );
		$this->add_control(
			'items',
			array(
				'label' => __( 'Achievements', 'nova-elements' ),
				/* translators: %d: maximum number of achievements. */
				'description' => sprintf( __( 'Displays up to %d items in the order shown.', 'nova-elements' ), self::MAX_ITEMS ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{ item_title }}',
				'default' => array(
					array( 'item_highlight' => 'A', 'item_title' => __( 'Institutional accreditation', 'nova-elements' ), 'item_issuer' => __( 'National Accreditation Board', 'nova-elements' ), 'item_year' => '2025–2030', 'item_icon' => array( 'value' => 'fas fa-award', 'library' => 'fa-solid' ) ),
					array( 'item_highlight' => '#3', 'item_title' => __( 'Best private university', 'nova-elements' ), 'item_issuer' => __( 'National university ranking', 'nova-elements' ), 'item_year' => '2026', 'item_icon' => array( 'value' => 'fas fa-trophy', 'library' => 'fa-solid' ) ),
					array( 'item_highlight' => '12', 'item_title' => __( 'Internationally accredited programs', 'nova-elements' ), 'item_issuer' => __( 'International accreditation agencies', 'nova-elements' ), 'item_year' => '2026', 'item_icon' => array( 'value' => 'fas fa-globe', 'library' => 'fa-solid' ) ),
				),
			)
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label' => __( 'Columns', 'nova-elements' ),
				'type' => Controls_Manager::SELECT,
				'options' => array( '' => __( 'Preset default', 'nova-elements' ), '1' => '1', '2' => '2', '3' => '3', '4' => '4' ),
				'selectors' => array( '{{WRAPPER}} .nova-inst' => '--ne-inst-columns: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-inst__heading' );
		$this->add_text_style( 'highlight', __( 'Highlight', 'nova-elements' ), '.nova-inst__highlight' );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-inst__title' );
		$this->add_text_style( 'body', __( 'Awarded by and year', 'nova-elements' ), '.nova-inst__meta' );
		$this->add_accent_control();
		$this->end_controls_section();
		$this->add_surface_style( __( 'Achievement cards', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$items = array();
		foreach ( $this->rows( $settings['items'] ?? null, self::MAX_ITEMS ) as $index => $row ) {
			$title = $this->text_value( $row['item_title'] ?? null );
			if ( '' === $title ) {
				continue;
			}
			$badge = $row['item_badge'] ?? null;
			$badge = $this->is_placeholder( $badge ) ? '' : $this->media_image( $badge, 'medium', true );
			$items[] = array(
				'highlight' => $this->text_value( $row['item_highlight'] ?? null ),
				'title' => $title,
				'issuer' => $this->text_value( $row['item_issuer'] ?? null ),
				'year' => $this->text_value( $row['item_year'] ?? null ),
				'badge' => $badge,
				'icon' => '' === $badge ? $this->icon_markup( $row['item_icon'] ?? null ) : '',
				'link' => $this->link_attributes( 'achievement_link_' . $index, $row['item_link'] ?? null ),
			);
		}
		if ( ! $items ) {
			return null;
		}
		$tag = $settings['heading_tag'] ?? 'h2';
		$tag = in_array( $tag, array( 'h2', 'h3', 'h4' ), true ) ? $tag : 'h2';
		return array(
			'heading' => $this->text_value( $settings['heading'] ?? null ),
			'tag' => $tag,
			'item_tag' => array( 'h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5' )[ $tag ],
			'items' => $items,
		);
	}
}
