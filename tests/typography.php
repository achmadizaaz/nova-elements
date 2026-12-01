<?php
/**
 * Standalone render checks for the Content & Typography widgets.
 * WordPress and Elementor are stubbed in stubs.php; editor and browser behavior are verified separately.
 */

namespace {
	use NovaElements\Widgets\Typography\AdvancedTextBlockWidget;
	use NovaElements\Widgets\Typography\AnimatedHeadingWidget;
	use NovaElements\Widgets\Typography\BlockquoteWidget;
	use NovaElements\Widgets\Typography\DropCapWidget;
	use NovaElements\Widgets\Typography\DualColorHeadingWidget;
	use NovaElements\Widgets\Typography\GradientHeadingWidget;
	use NovaElements\Widgets\Typography\IconListWidget;
	use NovaElements\Widgets\Typography\TextHighlightWidget;
	use NovaElements\Widgets\Typography\TextMarqueeWidget;

	require __DIR__ . '/stubs.php';

	$xss = '<script>alert(1)</script>';

	// Animated Heading.
	$html = render( AnimatedHeadingWidget::class, array( 'before_text' => 'Learn to', 'rotating_words' => "lead\n\nresearch\n$xss", 'after_text' => 'here.', 'heading_tag' => 'h1', 'effect' => 'spin', 'interval' => 99, 'loop' => 'yes', 'style_preset' => 'creative' ) );
	check( str_contains( $html, '<span class="nova-type__visually-hidden">Learn to lead, research, &lt;script&gt;alert(1)&lt;/script&gt; here.</span>' ), 'Animated Heading gives screen readers one escaped sentence with every word.' );
	check( 3 === preg_match_all( '/class="nova-type__word( is-active)?"/', $html ) && 1 === substr_count( $html, 'is-active' ) && str_contains( $html, 'aria-hidden="true"' ), 'Rotating words skip blanks, start on the first word and are hidden from assistive technology.' );
	check( str_contains( $html, '<h1 class="nova-type__title">' ) && str_contains( $html, 'nova-type--fx-slide' ) && str_contains( $html, 'data-interval="10000"' ), 'Animated Heading allowlists the tag and effect and clamps the interval.' );
	check( str_contains( $html, 'data-loop' ) && str_contains( $html, 'class="nova-type__pause" aria-pressed="false" hidden' ), 'Looping adds a pause button that the script reveals.' );
	$html = render( AnimatedHeadingWidget::class, array( 'rotating_words' => 'Only', 'loop' => 'yes' ) );
	check( ! str_contains( $html, 'nova-type__pause' ), 'A single word needs no pause button.' );
	check( '' === render( AnimatedHeadingWidget::class, array() ), 'An empty Animated Heading renders nothing.' );

	// Heading parts.
	$html = render( GradientHeadingWidget::class, array( 'eyebrow' => 'Admissions', 'title' => $xss, 'description' => 'Apply now.', 'shimmer' => 'yes' ) );
	check( str_contains( $html, 'nova-type__accent">&lt;script&gt;' ) && str_contains( $html, 'nova-type--shimmer' ) && str_contains( $html, '<p class="nova-type__eyebrow">Admissions</p>' ), 'Gradient Heading escapes the title and applies the shift option.' );
	check( '' === render( GradientHeadingWidget::class, array( 'eyebrow' => 'Only eyebrow' ) ), 'A heading without title parts renders nothing.' );
	$html = render( DualColorHeadingWidget::class, array( 'first_text' => 'Study at', 'accent_text' => 'Nova', 'last_text' => '', 'accent_style' => 'outline" onclick="x' ) );
	check( str_contains( $html, '<span class="nova-type__plain">Study at</span>' ) && str_contains( $html, '<span class="nova-type__accent">Nova</span>' ) && 1 === substr_count( $html, 'nova-type__plain' ), 'Dual Color Heading renders plain and accent parts and skips empty ones.' );
	check( ! str_contains( $html, 'onclick' ) && ! str_contains( $html, 'nova-type--accent-' ), 'An unknown accent treatment falls back to the preset.' );
	$html = render( DualColorHeadingWidget::class, array( 'accent_text' => 'Nova', 'accent_style' => 'background' ) );
	check( str_contains( $html, 'nova-type--accent-background' ), 'A known accent treatment is applied.' );
	$html = render( TextHighlightWidget::class, array( 'before_text' => 'Research that', 'highlight_text' => 'matters', 'shape' => 'circle', 'draw_on_view' => 'yes' ) );
	check( str_starts_with( trim( $html ), '<nova-draw' ) && str_contains( $html, ' data-draw' ) && str_contains( $html, 'nova-type--mark-circle' ), 'Text Highlight uses the draw element and the chosen mark.' );
	check( 1 === substr_count( $html, '<path ' ) && str_contains( $html, 'pathLength="1"' ) && str_contains( $html, 'aria-hidden="true" focusable="false"' ), 'The mark is one decorative, normalized SVG path.' );
	$html = render( TextHighlightWidget::class, array( 'highlight_text' => 'matters', 'shape' => 'double' ) );
	check( 2 === substr_count( $html, '<path ' ) && ! str_contains( $html, 'data-draw' ), 'The double mark has two paths and drawing can be turned off.' );
	$html = render( TextHighlightWidget::class, array( 'highlight_text' => 'matters', 'shape' => 'marker' ) );
	check( ! str_contains( $html, '<svg' ) && str_contains( $html, 'nova-type--mark-marker' ), 'The highlighter mark is CSS only.' );
	$html = render( TextHighlightWidget::class, array( 'highlight_text' => 'matters', 'shape' => '../evil' ) );
	check( str_contains( $html, 'nova-type--mark-underline' ), 'An unknown mark falls back to the underline.' );

	// Marquee.
	$html = render( TextMarqueeWidget::class, array( 'marquee_items' => "One\nTwo\n$xss", 'separator' => 'slash', 'duration' => 2, 'direction' => 'reverse', 'list_label' => '' ) );
	check( 3 === substr_count( $html, '<li>' ) && str_contains( $html, 'aria-label="Highlights"' ) && str_contains( $html, 'class="nova-type__viewport" aria-hidden="true"' ), 'Marquee lists items once for assistive technology and hides the moving copy.' );
	check( 6 === substr_count( $html, 'class="nova-type__item"' ) && 6 === substr_count( $html, '>/</span>' ) && ! str_contains( $html, '<script>' ), 'The moving track repeats escaped items twice with separators.' );
	check( str_contains( $html, '--ne-type-duration:8s' ) && str_contains( $html, 'nova-type--reverse' ), 'Marquee clamps the duration and applies the direction.' );
	check( '' === render( TextMarqueeWidget::class, array( 'marquee_items' => "\n" ) ), 'An empty marquee renders nothing.' );

	// Text blocks.
	$html = render( AdvancedTextBlockWidget::class, array( 'lead' => $xss, 'content_text' => '<p>Body <a href="/x">link</a></p><script>bad()</script>' ) );
	check( str_contains( $html, '<p class="nova-type__lead">&lt;script&gt;' ) && str_contains( $html, '<a href="/x">link</a>' ) && ! str_contains( $html, 'bad()' ), 'Text Block escapes the lead and filters the rich text.' );
	$html = render( DropCapWidget::class, array( 'content_text' => 'Plain text', 'cap_lines' => 9, 'lead' => 'ignored' ) );
	check( str_contains( $html, '--ne-type-cap-lines:5' ) && str_contains( $html, '<p>Plain text</p>' ) && ! str_contains( $html, 'ignored' ), 'Drop Cap clamps its line count, adds paragraphs and has no lead.' );
	check( '' === render( DropCapWidget::class, array( 'content_text' => '' ) ), 'An empty Drop Cap renders nothing.' );

	// Blockquote.
	$html = render( BlockquoteWidget::class, array( 'quote' => $xss, 'author' => 'Dr. Laila', 'author_role' => 'Rector', 'source_title' => 'Convocation', 'source_link' => array( 'url' => 'https://example.edu/speech' ), 'author_image' => array( 'url' => 'https://example.edu/wp-content/plugins/elementor/assets/images/placeholder.png' ) ) );
	check( str_contains( $html, '<blockquote class="nova-type__quote" cite="https://example.edu/speech">' ) && str_contains( $html, '&lt;script&gt;' ), 'Blockquote escapes the quote and cites a safe source URL.' );
	check( str_contains( $html, '<cite>Convocation</cite></a>' ) && str_contains( $html, '<figcaption' ) && ! str_contains( $html, 'nova-type__avatar' ), 'The attribution links the source title and skips the placeholder photo.' );
	$html = render( BlockquoteWidget::class, array( 'quote' => 'Hi', 'source_link' => array( 'url' => 'javascript:alert(1)' ) ) );
	check( ! str_contains( $html, 'javascript:' ) && ! str_contains( $html, ' cite=' ) && ! str_contains( $html, '<figcaption' ), 'An unsafe source URL is dropped and an empty caption is omitted.' );

	// Icon List.
	$html = render( IconListWidget::class, array( 'list_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ), 'list_items' => array( array( 'item_text' => 'A', 'item_description' => 'First' ), array( 'item_text' => '' ), array( 'item_text' => 'B', 'item_icon' => array( 'value' => 'fas fa-star', 'library' => 'fa-solid' ), 'item_link' => array( 'url' => 'https://example.edu' ) ) ) ) );
	check( 2 === substr_count( $html, '<li class="nova-type__list-item">' ) && str_contains( $html, 'fas fa-check' ) && str_contains( $html, 'fas fa-star' ), 'Icon List skips empty rows and falls back to the list icon.' );
	check( str_contains( $html, '<a class="nova-type__row" href="https://example.edu">' ) && str_contains( $html, 'First</span>' ), 'Linked items use one link around the row.' );
	$html = render( IconListWidget::class, array( 'layout' => 'inline', 'list_items' => array( array( 'item_text' => 'A', 'item_description' => 'Hidden inline' ) ) ) );
	check( str_contains( $html, 'nova-type--inline' ) && ! str_contains( $html, 'Hidden inline' ), 'Inline lists omit descriptions.' );

	// Asset declarations.
	check( array( 'nova-elements-typography' ) === ( new TextMarqueeWidget() )->get_script_depends() && array() === ( new BlockquoteWidget() )->get_script_depends() && array( 'nova-elements-typography' ) === ( new DropCapWidget() )->get_style_depends(), 'Only animated typography widgets declare the script.' );
	echo "All typography checks passed.\n";
}
