<?php

namespace NovaElements\Core;

use NovaElements\Admin\Dashboard;
use NovaElements\Admin\TemplateLibraryPage;
use NovaElements\Controls\VisualStylePicker;
use NovaElements\TemplateLibrary\TemplateImporter;
use NovaElements\TemplateLibrary\TemplateRegistry;
use NovaElements\Widgets\Base\BaseWidget;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	public const VERSION = '1.0.0';

	public static function register( string $file ): void {
		$registry = new WidgetRegistry();
		$settings = new Settings( $registry );
		$assets   = new Assets( $file, $settings );
		$widgets  = new WidgetManager( $registry, $settings, $assets );

		if ( is_admin() ) {
			( new Dashboard( $registry, $settings, $widgets, $assets ) )->register();
			$templates = new TemplateRegistry( dirname( $file ) . '/library', $registry );
			( new TemplateLibraryPage( $file, $templates, new TemplateImporter( $templates, $widgets ) ) )->register();
		}
		add_filter( 'elementor/finder/categories', array( TemplateLibraryPage::class, 'finder' ) );
		( new IconLibraries( $file ) )->register();
		add_action(
			'elementor/editor/after_enqueue_styles',
			static function () use ( $file ): void {
				wp_enqueue_style( 'nova-elements-editor', plugins_url( 'assets/css/editor.min.css', $file ), array(), self::VERSION );
			}
		);

		// Install public integration hooks early, independent of plugin load order.
		add_action( 'elementor/elements/categories_registered', array( $widgets, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $widgets, 'register_widgets' ) );
		foreach ( array( 'before', 'after' ) as $position ) {
			add_action(
				'elementor/frontend/widget/' . $position . '_render',
				static function ( $widget ) use ( $position ): void {
					if ( $widget instanceof BaseWidget ) {
						do_action( 'nova_elements_' . $position . '_widget_render', $widget, $widget->get_settings_for_display() );
					}
				}
			);
		}
		add_action(
			'elementor/controls/register',
			static function ( \Elementor\Controls_Manager $controls ): void {
				$controls->register( new VisualStylePicker() );
			}
		);

		$clear_cache = array( Compatibility::class, 'clear_elementor_cache' );
		register_activation_hook( $file, $clear_cache );
		add_action( 'add_option_' . Settings::WIDGETS, $clear_cache, 10, 0 );
		add_action( 'update_option_' . Settings::WIDGETS, $clear_cache, 10, 0 );
	}
}
