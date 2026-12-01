<?php

namespace NovaElements\Widgets\Typography;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class AnimatedHeadingWidget extends TypographyWidget {
	protected const SCRIPT = true;
	private const MAX_WORDS = 8;
	private const EFFECTS = array( 'fade', 'slide', 'clip' );

	public function get_name(): string {
		return 'ne-animated-heading';
	}

	public function get_title(): string {
		return __( 'Animated Heading', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-animated-headline';
	}

	public function get_keywords(): array {
		return array( 'animated', 'rotating', 'heading', 'words', 'headline' );
	}

	protected function template(): string {
		return 'typography-animated';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Heading', 'nova-elements' ) ) );
		$this->add_text_control( 'before_text', __( 'Text before', 'nova-elements' ), __( 'Learn to', 'nova-elements' ) );
		$this->add_control(
			'rotating_words',
			array(
				'label' => __( 'Rotating words', 'nova-elements' ),
				'type' => Controls_Manager::TEXTAREA,
				/* translators: %d: maximum number of words. */
				'description' => sprintf( __( 'One per line, up to %d. The first is shown when animation is off.', 'nova-elements' ), self::MAX_WORDS ),
				'default' => __( "lead\nresearch\ncreate\nserve", 'nova-elements' ),
			)
		);
		$this->add_text_control( 'after_text', __( 'Text after', 'nova-elements' ), __( 'with purpose.', 'nova-elements' ) );
		$this->add_title_tag_control();
		$this->add_control( 'effect', array( 'label' => __( 'Transition', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'slide', 'options' => array( 'fade' => __( 'Fade', 'nova-elements' ), 'slide' => __( 'Slide up', 'nova-elements' ), 'clip' => __( 'Wipe', 'nova-elements' ) ) ) );
		$this->add_control( 'interval', array( 'label' => __( 'Seconds per word', 'nova-elements' ), 'type' => Controls_Manager::NUMBER, 'min' => 1.5, 'max' => 10, 'step' => 0.5, 'default' => 2.5 ) );
		$this->add_control(
			'loop',
			array(
				'label' => __( 'Repeat continuously', 'nova-elements' ),
				'type' => Controls_Manager::SWITCHER,
				'description' => __( 'Off: the words play once and stop on the last word. On: they repeat and visitors get a pause button.', 'nova-elements' ),
			)
		);
		$this->add_alignment_control();
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'title', __( 'Heading', 'nova-elements' ), '.nova-type__title' );
		$this->add_text_style( 'words', __( 'Rotating words', 'nova-elements' ), '.nova-type__words' );
		$this->add_accent_control();
		$this->end_controls_section();
	}

	protected function view( array $settings ): ?array {
		$words = $this->lines( $settings['rotating_words'] ?? null, self::MAX_WORDS );
		$before = $this->text_value( $settings['before_text'] ?? null );
		$after = $this->text_value( $settings['after_text'] ?? null );
		if ( ! $words && '' === $before . $after ) {
			return null;
		}
		$interval = $settings['interval'] ?? 2.5;
		$interval = is_numeric( $interval ) ? max( 1.5, min( 10.0, (float) $interval ) ) : 2.5;
		$effect = $settings['effect'] ?? 'slide';
		return array(
			'before' => $before,
			'after' => $after,
			'words' => $words,
			'tag' => $this->title_tag( $settings['heading_tag'] ?? null ),
			'effect' => in_array( $effect, self::EFFECTS, true ) ? $effect : 'slide',
			'interval' => (int) round( $interval * 1000 ),
			'loop' => 'yes' === ( $settings['loop'] ?? '' ),
		);
	}
}
