<?php

namespace NovaElements\Widgets\Navigation;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/** Content Timeline, Vertical Timeline and Steps: an ordered list of dated or numbered items. */
abstract class SequenceWidget extends NavigationWidget {
	protected const STEPS = false;
	protected const HORIZONTAL = false;
	protected const MAX_ITEMS = 16;

	abstract protected function default_items(): array;

	protected function template(): string {
		return 'navigation-sequence';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => $this->get_title() ) );
		$this->add_text_control( 'heading', __( 'Heading', 'nova-elements' ), '' );
		$this->add_control( 'heading_tag', array( 'label' => __( 'Heading HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => array( 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4' ) ) );
		$repeater = new Repeater();
		if ( ! static::STEPS ) {
			$repeater->add_control( 'item_date', array( 'label' => __( 'Date or label', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		}
		$repeater->add_control( 'item_title', array( 'label' => __( 'Title', 'nova-elements' ), 'type' => Controls_Manager::TEXT, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_description', array( 'label' => __( 'Description', 'nova-elements' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ) ) );
		$repeater->add_control( 'item_icon', array( 'label' => __( 'Icon', 'nova-elements' ), 'type' => Controls_Manager::ICONS, 'description' => static::STEPS ? __( 'Leave empty to show the step number.', 'nova-elements' ) : __( 'Leave empty for a plain marker.', 'nova-elements' ) ) );
		$this->add_control(
			'items',
			array(
				'label' => static::STEPS ? __( 'Steps', 'nova-elements' ) : __( 'Events', 'nova-elements' ),
				/* translators: %d: maximum number of items. */
				'description' => sprintf( __( 'Displays up to %d items in the order shown.', 'nova-elements' ), static::MAX_ITEMS ),
				'type' => Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{ item_title }}',
				'default' => $this->default_items(),
			)
		);
		if ( static::STEPS ) {
			$this->add_control( 'current_step', array( 'label' => __( 'Current step', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => static::MAX_ITEMS, 'default' => 0, 'description' => __( 'Marks steps before it as done. 0 shows a plain sequence.', 'nova-elements' ) ) );
			$this->add_control( 'layout', array( 'label' => __( 'Layout', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'horizontal', 'options' => array( 'horizontal' => __( 'Horizontal', 'nova-elements' ), 'vertical' => __( 'Vertical', 'nova-elements' ) ), 'description' => __( 'Horizontal steps stack in narrow containers.', 'nova-elements' ) ) );
		} elseif ( ! static::HORIZONTAL ) {
			$this->add_control( 'alternate', array( 'label' => __( 'Alternate sides', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'Wide containers only. Narrow ones keep one side.', 'nova-elements' ) ) );
		}
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'heading', __( 'Heading', 'nova-elements' ), '.nova-nav__heading' );
		if ( ! static::STEPS ) {
			$this->add_text_style( 'date', __( 'Date', 'nova-elements' ), '.nova-nav__date' );
		}
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-nav__title' );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-nav__description' );
		$this->add_accent_control( __( 'Marker and line color', 'nova-elements' ) );
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$items = array();
		foreach ( $this->rows( $settings['items'] ?? null, static::MAX_ITEMS ) as $row ) {
			$title = $this->text_value( $row['item_title'] ?? null );
			if ( '' === $title ) {
				continue;
			}
			$items[] = array(
				'date' => static::STEPS ? '' : $this->text_value( $row['item_date'] ?? null ),
				'title' => $title,
				'description' => $this->text_value( $row['item_description'] ?? null ),
				'icon' => $this->icon_markup( $row['item_icon'] ?? null ),
			);
		}
		if ( ! $items ) {
			return null;
		}
		$current = $settings['current_step'] ?? 0;
		$current = static::STEPS && is_numeric( $current ) ? max( 0, min( count( $items ), (int) $current ) ) : 0;
		$heading = $settings['heading_tag'] ?? 'h2';
		return array(
			'items' => $items,
			'heading' => $this->text_value( $settings['heading'] ?? null ),
			'tag' => in_array( $heading, array( 'h2', 'h3', 'h4' ), true ) ? $heading : 'h2',
			// Item titles sit one level below the heading.
			'item_tag' => array( 'h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5' )[ in_array( $heading, array( 'h2', 'h3', 'h4' ), true ) ? $heading : 'h2' ],
			'steps' => static::STEPS,
			'current' => $current,
			'orientation' => static::HORIZONTAL || ( static::STEPS && 'vertical' !== ( $settings['layout'] ?? '' ) ) ? 'horizontal' : 'vertical',
			'alternate' => ! static::STEPS && ! static::HORIZONTAL && 'yes' === ( $settings['alternate'] ?? '' ),
			'scroll' => static::HORIZONTAL,
		);
	}
}
