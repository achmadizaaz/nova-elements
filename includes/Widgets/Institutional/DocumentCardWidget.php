<?php

namespace NovaElements\Widgets\Institutional;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

final class DocumentCardWidget extends InstitutionalWidget {
	/** Short labels for common document types, by file extension. */
	private const TYPES = array(
		'pdf' => 'PDF',
		'doc' => 'DOC',
		'docx' => 'DOCX',
		'xls' => 'XLS',
		'xlsx' => 'XLSX',
		'ppt' => 'PPT',
		'pptx' => 'PPTX',
		'odt' => 'ODT',
		'ods' => 'ODS',
		'csv' => 'CSV',
		'txt' => 'TXT',
		'zip' => 'ZIP',
	);

	public function get_name(): string {
		return 'ne-document-card';
	}

	public function get_title(): string {
		return __( 'Document Card', 'nova-elements' );
	}

	public function get_icon(): string {
		return 'eicon-document-file';
	}

	public function get_keywords(): array {
		return array( 'document', 'download', 'file', 'pdf', 'brochure' );
	}

	protected function template(): string {
		return 'institutional-document';
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'content', array( 'label' => __( 'Document', 'nova-elements' ) ) );
		$this->add_control(
			'document',
			array(
				'label' => __( 'File from the Media Library', 'nova-elements' ),
				'type' => Controls_Manager::MEDIA,
				'media_types' => array( 'application' ),
				'description' => __( 'Type and size are read from the file.', 'nova-elements' ),
			)
		);
		$this->add_link_control( 'document_url', __( 'Or a link to the file', 'nova-elements' ) );
		$this->add_text_control( 'title', __( 'Title', 'nova-elements' ), __( 'Academic calendar 2026/2027', 'nova-elements' ) );
		$this->add_control( 'heading_tag', array( 'label' => __( 'Title HTML tag', 'nova-elements' ), 'type' => Controls_Manager::SELECT, 'default' => 'h3', 'options' => array( 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h4', 'p' => 'p' ) ) );
		$this->add_text_control( 'description', __( 'Description', 'nova-elements' ), __( 'Semester dates, examination weeks and public holidays.', 'nova-elements' ), true );
		$this->add_text_control( 'updated', __( 'Version or date note', 'nova-elements' ), __( 'Updated July 2026', 'nova-elements' ) );
		$this->add_text_control( 'button_label', __( 'Button text', 'nova-elements' ), __( 'Download', 'nova-elements' ) );
		$this->add_control( 'open_in_browser', array( 'label' => __( 'Open in the browser instead of downloading', 'nova-elements' ), 'type' => Controls_Manager::SWITCHER, 'description' => __( 'Useful for PDFs that visitors read online.', 'nova-elements' ) ) );
		$this->end_controls_section();

		$this->register_visual_presets();
		$this->start_controls_section( 'text_style', array( 'label' => __( 'Text', 'nova-elements' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_text_style( 'title', __( 'Title', 'nova-elements' ), '.nova-inst__title' );
		$this->add_text_style( 'body', __( 'Description', 'nova-elements' ), '.nova-inst__description' );
		$this->add_text_style( 'action', __( 'Button', 'nova-elements' ), '.nova-inst__button' );
		$this->add_accent_control();
		$this->end_controls_section();
		$this->add_surface_style( __( 'Card', 'nova-elements' ) );
	}

	protected function view( array $settings ): ?array {
		$file = $this->file( $settings['document'] ?? null, $settings['document_url'] ?? null );
		$title = $this->text_value( $settings['title'] ?? null );
		if ( ! $file ) {
			return $this->editor_notice( __( 'Choose a file from the Media Library or add a link to it.', 'nova-elements' ) );
		}
		if ( '' === $title ) {
			$title = $file['name'];
		}
		$button = $this->text_value( $settings['button_label'] ?? null );
		$tag = $settings['heading_tag'] ?? 'h3';
		$view = $file['external'] ? 'open' : ( 'yes' === ( $settings['open_in_browser'] ?? '' ) ? 'open' : 'download' );
		return array(
			'title' => $title,
			'tag' => in_array( $tag, array( 'h2', 'h3', 'h4', 'p' ), true ) ? $tag : 'h3',
			'description' => $this->text_value( $settings['description'] ?? null ),
			'updated' => $this->text_value( $settings['updated'] ?? null ),
			'type' => $file['type'],
			'size' => $file['size'],
			'url' => $file['url'],
			'link' => $file['link'],
			'mode' => $view,
			// External links open where their link settings say; library files opened in the browser use a new tab.
			'new_tab' => $file['external'] ? $file['new_tab'] : 'open' === $view,
			'button' => '' !== $button ? $button : __( 'Download', 'nova-elements' ),
		);
	}

	/** The chosen attachment, or a safe external link. Returns url, link attributes, type and size. */
	private function file( mixed $media, mixed $link ): ?array {
		$id = is_array( $media ) ? (int) ( $media['id'] ?? 0 ) : 0;
		if ( $id > 0 && 'attachment' === get_post_type( $id ) ) {
			$url = wp_get_attachment_url( $id );
			$path = get_attached_file( $id );
			if ( $url ) {
				return array(
					'url' => $url,
					'link' => '',
					'external' => false,
					'name' => get_the_title( $id ),
					'type' => $this->type_label( $path ? $path : $url ),
					'size' => $path && is_readable( $path ) ? size_format( (int) filesize( $path ), 1 ) : '',
					'new_tab' => false,
				);
			}
		}
		$attributes = $this->link_attributes( 'document_link', $link );
		if ( '' === $attributes ) {
			return null;
		}
		$url = esc_url_raw( $this->text_value( $link['url'] ?? null ) );
		return array(
			'url' => $url,
			'link' => $attributes,
			'external' => true,
			'name' => (string) wp_basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ),
			'type' => $this->type_label( $url ),
			'size' => '',
			'new_tab' => in_array( $link['is_external'] ?? null, array( 'on', 'yes', true, '1' ), true ),
		);
	}

	private function type_label( string $file ): string {
		$extension = strtolower( pathinfo( (string) wp_parse_url( $file, PHP_URL_PATH ) ?: $file, PATHINFO_EXTENSION ) );
		return self::TYPES[ $extension ] ?? ( '' !== $extension ? strtoupper( substr( $extension, 0, 5 ) ) : '' );
	}
}
