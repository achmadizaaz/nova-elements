<?php
/**
 * Minimal WordPress and Elementor stand-ins for standalone render checks.
 * Real WordPress and Elementor behavior is covered by the wordpress-*.php suites.
 */

namespace Elementor {
	class Widget_Base {
		public array $settings = array();
		private array $attributes = array();

		public function get_settings_for_display( $setting_key = null ) {
			return null === $setting_key ? $this->settings : ( $this->settings[ $setting_key ] ?? null );
		}

		public function get_script_depends() {
			return array();
		}

		public function get_style_depends() {
			return array();
		}

		public function get_id(): string {
			return 'a1b2c3d';
		}

		public function add_render_attribute( $element, $key = null, $value = null, $overwrite = false ) {
			$this->attributes[ $element ] = $key;
		}

		public function get_render_attribute_string( $element ) {
			$parts = array();
			foreach ( $this->attributes[ $element ] ?? array() as $name => $value ) {
				$parts[] = $name . '="' . esc_attr( (string) $value ) . '"';
			}
			return implode( ' ', $parts );
		}
	}

	class Icons_Manager {
		public static function render_icon( array $icon, array $attributes = array() ): void {
			echo '<i class="' . esc_attr( $icon['value'] ) . '" aria-hidden="true"></i>';
		}
	}
}

namespace {
	define( 'ABSPATH', __DIR__ );
	define( 'MINUTE_IN_SECONDS', 60 );
	define( 'HOUR_IN_SECONDS', 3600 );
	define( 'DAY_IN_SECONDS', 86400 );
	require dirname( __DIR__ ) . '/vendor/autoload.php';

	function __( string $text ): string {
		return $text;
	}
	function esc_html__( string $text ): string {
		return esc_html( $text );
	}
	function esc_html_e( string $text ): void {
		echo esc_html( $text );
	}
	function esc_html( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
	function esc_attr( string $text ): string {
		return esc_html( $text );
	}
	function esc_url_raw( string $url ): string {
		return preg_match( '#^(https?:)?//|^/#', $url ) ? $url : '';
	}
	function esc_url( string $url ): string {
		return esc_attr( esc_url_raw( $url ) );
	}
	function wpautop( string $text ): string {
		return str_starts_with( trim( $text ), '<' ) ? $text : '<p>' . $text . '</p>';
	}
	function wp_kses_post( string $html ): string {
		return preg_replace( '#<script\b[^>]*>.*?</script>#is', '', $html );
	}
	function apply_filters( string $hook, mixed $value ): mixed {
		return $value;
	}
	function get_option( string $key, mixed $default = false ): mixed {
		return match ( $key ) {
			'date_format' => 'Y-m-d',
			'time_format' => 'H:i',
			default => $default,
		};
	}
	function number_format_i18n( float $number, int $decimals = 0 ): string {
		return number_format( $number, $decimals, ',', '.' );
	}
	function wp_timezone(): \DateTimeZone {
		return new \DateTimeZone( 'Asia/Jakarta' );
	}
	function wp_date( string $format, int $timestamp ): string {
		return ( new \DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() )->format( $format );
	}
	function wp_get_attachment_image(): string {
		return '';
	}
	function esc_attr_e( string $text ): void {
		echo esc_attr( $text );
	}
	function home_url( string $path = '' ): string {
		return 'https://example.edu' . $path;
	}
	function plugins_url( string $path, string $plugin ): string {
		return 'https://example.edu/wp-content/plugins/nova-elements/' . ltrim( $path, '/' );
	}
	function add_filter(): bool {
		return true;
	}
	function admin_url( string $path = '' ): string {
		return 'https://example.edu/wp-admin/' . $path;
	}
	function get_search_query( bool $escaped = true ): string {
		return $GLOBALS['nova_search'] ?? '';
	}
	function current_user_can(): bool {
		return false;
	}
	function get_post_type_object( string $type ): ?object {
		$types = array(
			'post' => (object) array( 'name' => 'post', 'public' => true, 'exclude_from_search' => false, 'labels' => (object) array( 'name' => 'Posts' ) ),
			'private_type' => (object) array( 'name' => 'private_type', 'public' => false, 'exclude_from_search' => true, 'labels' => (object) array( 'name' => 'Private' ) ),
		);
		return $types[ $type ] ?? null;
	}
	// Attachment 7 is a PDF in the media library; everything else is not an attachment.
	function get_post_type( int $id ): string|false {
		return 7 === $id ? 'attachment' : false;
	}
	function wp_get_attachment_url( int $id ): string|false {
		return 7 === $id ? 'https://example.edu/wp-content/uploads/calendar.pdf' : false;
	}
	function get_attached_file( int $id ): string|false {
		return 7 === $id ? __FILE__ . '.pdf' : false;
	}
	function get_the_title( int $id ): string {
		return 7 === $id ? 'calendar' : '';
	}
	function size_format( int $bytes, int $decimals = 0 ): string {
		return number_format( $bytes / 1024, $decimals ) . ' KB';
	}
	function wp_basename( string $path ): string {
		return basename( $path );
	}
	function wp_parse_url( string $url, int $component = -1 ): mixed {
		return parse_url( $url, $component );
	}
	function wp_get_nav_menu_object( int $id ): object|false {
		return 5 === $id ? (object) array( 'term_id' => 5, 'name' => 'Main' ) : false;
	}
	function wp_nav_menu( array $args ): string {
		return $GLOBALS['nova_menu_html'] ?? '<ul id="' . $args['menu_id'] . '" class="' . $args['menu_class'] . '"><li class="menu-item menu-item-has-children"><a href="/about">About</a><ul class="sub-menu"><li class="menu-item"><a href="/history">History</a></li></ul></li></ul>';
	}

	function check( bool $passed, string $label ): void {
		if ( ! $passed ) {
			throw new \RuntimeException( $label );
		}
		echo "PASS: $label\n";
	}

	function render( string $class, array $settings ): string {
		$widget = new $class();
		$widget->settings = $settings;
		ob_start();
		( new \ReflectionMethod( $widget, 'render' ) )->invoke( $widget );
		return (string) ob_get_clean();
	}
}
