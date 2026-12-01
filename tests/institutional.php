<?php
/**
 * Standalone render checks for the Education & Institutional widgets.
 * WordPress and Elementor are stubbed in stubs.php; editor and browser behavior are verified separately.
 */

namespace {
	use NovaElements\Widgets\Institutional\AcademicProgramCardWidget;
	use NovaElements\Widgets\Institutional\AchievementShowcaseWidget;
	use NovaElements\Widgets\Institutional\AnnouncementBoxWidget;
	use NovaElements\Widgets\Institutional\DocumentCardWidget;

	require __DIR__ . '/stubs.php';

	$xss = '<script>alert(1)</script>';
	$link = array( 'url' => 'https://example.edu/notice', 'is_external' => 'on' );

	// Announcement Box.
	$html = render( AnnouncementBoxWidget::class, array( 'level' => 'urgent', 'badge' => '', 'title' => $xss, 'message' => 'Closed today.', 'published' => '2026-08-16', 'link_label' => 'More', 'link' => $link, 'heading_tag' => 'h1' ) );
	check( str_starts_with( trim( $html ), '<aside' ) && str_contains( $html, 'aria-labelledby="nova-announcement-a1b2c3d-title"' ) && ! str_contains( $html, 'role="alert"' ), 'Announcement is a labelled aside without an alert role.' );
	check( str_contains( $html, 'nova-inst--level-urgent' ) && str_contains( $html, '>Urgent</span>' ) && str_contains( $html, '&lt;script&gt;' ) && str_contains( $html, '<h3 class="nova-inst__title"' ), 'An empty label uses the importance name, the title is escaped and the tag allowlisted.' );
	check( str_contains( $html, '<time class="nova-inst__date" datetime="2026-08-16">2026-08-16</time>' ) && str_contains( $html, 'target="_blank" rel="noopener noreferrer"' ), 'The date is machine-readable and the link keeps safe attributes.' );
	check( str_contains( render( AnnouncementBoxWidget::class, array( 'level' => 'bogus', 'title' => 'Hi' ) ), 'nova-inst--level-important' ), 'An unknown importance falls back to Important.' );
	check( '' === render( AnnouncementBoxWidget::class, array( 'title' => 'Old', 'expires' => '2001-01-01 00:00' ) ), 'An expired announcement renders nothing on the site.' );
	$future = wp_date( 'Y-m-d H:i', time() + DAY_IN_SECONDS );
	check( str_contains( render( AnnouncementBoxWidget::class, array( 'title' => 'Soon', 'expires' => $future ) ), 'Soon' ), 'An announcement before its end date renders.' );
	check( '' === render( AnnouncementBoxWidget::class, array( 'title' => '', 'message' => '' ) ), 'An empty announcement renders nothing.' );

	// Document Card.
	file_put_contents( __DIR__ . '/stubs.php.pdf', str_repeat( 'x', 2048 ) );
	try {
		$html = render( DocumentCardWidget::class, array( 'document' => array( 'id' => 7 ), 'title' => '', 'button_label' => 'Get it' ) );
		check( str_contains( $html, 'href="https://example.edu/wp-content/uploads/calendar.pdf" download>' ) && str_contains( $html, '<span>PDF</span>' ) && str_contains( $html, 'PDF · 2.0 KB' ), 'A library file downloads with its type and size.' );
		check( str_contains( $html, '<h3 class="nova-inst__title">calendar</h3>' ) && str_contains( $html, 'calendar (PDF, 2.0 KB)</span>' ) && ! str_contains( $html, 'new tab' ), 'An empty title falls back to the file name and the button names the file.' );
		$html = render( DocumentCardWidget::class, array( 'document' => array( 'id' => 7 ), 'title' => 'Calendar', 'open_in_browser' => 'yes' ) );
		check( str_contains( $html, 'target="_blank" rel="noopener"' ) && ! str_contains( $html, ' download>' ) && str_contains( $html, ', opens in a new tab' ), 'Open in browser uses a new tab and says so.' );
	} finally {
		unlink( __DIR__ . '/stubs.php.pdf' );
	}
	$html = render( DocumentCardWidget::class, array( 'document_url' => array( 'url' => 'https://example.org/files/guide.docx?v=2' ), 'title' => 'Guide' ) );
	check( str_contains( $html, 'href="https://example.org/files/guide.docx?v=2"' ) && str_contains( $html, '<span>DOCX</span>' ) && ! str_contains( $html, ' download' ) && ! str_contains( $html, 'new tab' ), 'An external file shows its type from the URL and follows its own link settings.' );
	check( '' === render( DocumentCardWidget::class, array( 'document_url' => array( 'url' => 'javascript:alert(1)' ), 'title' => 'Bad' ) ) && '' === render( DocumentCardWidget::class, array( 'document' => array( 'id' => 99 ) ) ), 'An unsafe link or a missing attachment renders nothing.' );

	// Achievement Showcase.
	$html = render( AchievementShowcaseWidget::class, array( 'heading' => 'Recognition', 'heading_tag' => 'h3', 'items' => array(
		array( 'item_highlight' => 'A', 'item_title' => $xss, 'item_issuer' => 'Board', 'item_year' => '2026', 'item_icon' => array( 'value' => 'fas fa-award', 'library' => 'fa-solid' ), 'item_link' => array( 'url' => 'https://example.org/a' ) ),
		array( 'item_title' => '' ),
		array( 'item_title' => 'Ranked', 'item_badge' => array( 'url' => 'https://example.edu/wp-content/plugins/elementor/assets/images/placeholder.png' ) ),
	) ) );
	check( 2 === substr_count( $html, '<li class="nova-inst__item' ) && str_contains( $html, '<h4 class="nova-inst__title">' ) && str_contains( $html, '&lt;script&gt;' ), 'Achievements skip untitled items, nest titles and escape text.' );
	check( 1 === substr_count( $html, 'nova-inst__mark' ) && str_contains( $html, 'fas fa-award' ) && str_contains( $html, 'href="https://example.org/a"' ), 'The placeholder badge is ignored, icons stay decorative and sources link.' );

	// Academic Program Card.
	$html = render( AcademicProgramCardWidget::class, array( 'degree' => 'Bachelor', 'title' => 'Computer Science', 'fact_faculty' => 'Engineering', 'fact_duration' => '4 years', 'fact_credits' => '', 'button_label' => 'View', 'link' => array( 'url' => 'https://example.edu/cs' ), 'program_image' => array( 'url' => 'https://example.edu/wp-content/plugins/elementor/assets/images/placeholder.png' ) ) );
	check( 2 === substr_count( $html, '<div class="nova-inst__fact">' ) && str_contains( $html, '<dt>Faculty</dt><dd>Engineering</dd>' ), 'Program facts are a labelled list and empty facts are skipped.' );
	check( ! str_contains( $html, 'has-image' ) && str_contains( $html, 'View<span class="nova-inst__visually-hidden">: Computer Science</span>' ), 'The placeholder image is ignored and the button names the program.' );
	check( '' === render( AcademicProgramCardWidget::class, array( 'title' => '' ) ), 'A program without a name renders nothing.' );

	check( array( 'nova-elements-institutional' ) === ( new DocumentCardWidget() )->get_style_depends() && array() === ( new DocumentCardWidget() )->get_script_depends(), 'Institutional widgets load one stylesheet and no script.' );
	echo "All institutional checks passed.\n";
}
