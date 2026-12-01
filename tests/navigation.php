<?php
/**
 * Standalone render checks for the Layout & Navigation widgets.
 * WordPress and Elementor are stubbed in stubs.php. Breadcrumbs depend on the WordPress query
 * and are checked on a real installation.
 */

namespace {
	use NovaElements\Widgets\Navigation\ContentSliderWidget;
	use NovaElements\Widgets\Navigation\ContentTimelineWidget;
	use NovaElements\Widgets\Navigation\NavigationMenuWidget;
	use NovaElements\Widgets\Navigation\SearchBoxWidget;
	use NovaElements\Widgets\Navigation\StepsWidget;
	use NovaElements\Widgets\Navigation\TableOfContentsWidget;
	use NovaElements\Widgets\Navigation\VerticalTimelineWidget;

	require __DIR__ . '/stubs.php';

	$xss = '<script>alert(1)</script>';

	// Search Box.
	$GLOBALS['nova_search'] = '"><b>q';
	$html = render( SearchBoxWidget::class, array( 'field_label' => 'Find', 'placeholder' => $xss, 'button_label' => 'Go', 'post_type' => 'post', 'icon_only' => 'yes', 'button_icon' => array( 'value' => 'fas fa-search', 'library' => 'fa-solid' ) ) );
	check( str_contains( $html, 'role="search" method="get" action="https://example.edu/"' ) && str_contains( $html, 'name="s" value="&quot;&gt;&lt;b&gt;q"' ), 'Search Box posts to the WordPress search and escapes the current query.' );
	check( str_contains( $html, '<label class="nova-nav__label nova-nav__visually-hidden" for="nova-search-a1b2c3d">Find</label>' ) && str_contains( $html, 'id="nova-search-a1b2c3d"' ), 'The field always has a label, hidden visually by default.' );
	check( str_contains( $html, 'name="post_type" value="post"' ) && str_contains( $html, '<span class="nova-nav__visually-hidden">Go</span>' ) && str_contains( $html, 'placeholder="&lt;script&gt;' ), 'A public post type is passed, an icon-only button keeps its text and the placeholder is escaped.' );
	$html = render( SearchBoxWidget::class, array( 'post_type' => 'private_type' ) );
	check( ! str_contains( $html, 'name="post_type"' ) && str_contains( $html, '>Search</span>' ), 'A non-public post type is ignored and an empty button text falls back.' );
	unset( $GLOBALS['nova_search'] );

	// Navigation Menu.
	$html = render( NavigationMenuWidget::class, array( 'menu' => '5', 'menu_label' => 'Primary', 'depth' => '9', 'collapse' => 'bogus', 'layout' => 'vertical' ) );
	check( str_starts_with( trim( $html ), '<nova-menu' ) && str_contains( $html, '<nav aria-label="Primary">' ) && str_contains( $html, 'class="nova-nav__menu"' ), 'Navigation Menu wraps the WordPress menu in a labelled nav.' );
	check( str_contains( $html, 'nova-nav--collapse-medium' ) && str_contains( $html, 'nova-nav--vertical' ) && str_contains( $html, 'aria-controls="nova-menu-panel-a1b2c3d" hidden' ), 'An unknown collapse value falls back and the menu button waits for the script.' );
	check( str_contains( $html, 'data-submenu-label="Show submenu for %s"' ), 'The submenu button label is translatable.' );
	check( '' === render( NavigationMenuWidget::class, array( 'menu' => '99' ) ) && '' === render( NavigationMenuWidget::class, array( 'menu' => '' ) ), 'A missing menu renders nothing outside the editor.' );
	$GLOBALS['nova_menu_html'] = '';
	check( '' === render( NavigationMenuWidget::class, array( 'menu' => '5' ) ), 'An empty menu renders nothing outside the editor.' );
	unset( $GLOBALS['nova_menu_html'] );

	// Timelines and Steps.
	$items = array( array( 'item_date' => '1965', 'item_title' => 'Founded', 'item_description' => $xss ), array( 'item_title' => '' ), array( 'item_date' => '2026', 'item_title' => 'Today' ) );
	$html = render( ContentTimelineWidget::class, array( 'heading' => 'History', 'heading_tag' => 'h3', 'items' => $items ) );
	check( 2 === substr_count( $html, '<li class="nova-nav__step' ) && str_contains( $html, '<h4 class="nova-nav__title">' ) && str_contains( $html, '&lt;script&gt;' ), 'Content Timeline skips untitled items, nests titles below the heading and escapes text.' );
	check( str_contains( $html, 'nova-nav--horizontal' ) && str_contains( $html, 'role="region" tabindex="0" aria-label="History"' ), 'The horizontal timeline scrolls in a labelled region.' );
	$html = render( VerticalTimelineWidget::class, array( 'items' => $items, 'alternate' => 'yes' ) );
	check( str_contains( $html, 'nova-nav--vertical nova-nav--alternate' ) && ! str_contains( $html, 'role="region"' ), 'Vertical Timeline can alternate and needs no scroll region.' );
	$steps = array( array( 'item_title' => 'Choose' ), array( 'item_title' => 'Apply' ), array( 'item_title' => 'Enroll', 'item_date' => 'ignored' ) );
	$html = render( StepsWidget::class, array( 'items' => $steps, 'current_step' => 2, 'layout' => 'vertical' ) );
	check( str_contains( $html, 'class="nova-nav__step is-done"' ) && str_contains( $html, 'class="nova-nav__step is-current" aria-current="step"' ) && str_contains( $html, 'class="nova-nav__step is-upcoming"' ), 'Steps mark done, current and upcoming states.' );
	check( 1 === substr_count( $html, 'Completed:' ) && 1 === preg_match( '/nova-nav__marker" aria-hidden="true">\s*2\s*</', $html ), 'Completed steps are announced and markers show numbers.' );
	check( str_contains( $html, 'nova-nav--vertical' ) && ! str_contains( $html, 'ignored' ), 'Steps follow the layout choice and have no dates.' );
	$html = render( StepsWidget::class, array( 'items' => $steps, 'current_step' => 99 ) );
	check( 1 === substr_count( $html, 'aria-current="step"' ) && str_contains( $html, 'nova-nav--horizontal' ), 'The current step is clamped to the last step.' );
	check( '' === render( StepsWidget::class, array( 'items' => array() ) ), 'Empty steps render nothing.' );

	// Table of Contents.
	$html = render( TableOfContentsWidget::class, array( 'levels' => array( 'h3', 'h1', 'script' ), 'source' => 'evil', 'numbered' => 'yes', 'collapsible' => 'yes', 'sticky' => 'yes', 'highlight' => '' ) );
	check( str_contains( $html, 'data-levels="h3"' ) && str_contains( $html, 'data-source="document"' ) && str_contains( $html, ' hidden>' ), 'Table of Contents allowlists levels and source and starts hidden.' );
	check( str_contains( $html, '<details class="nova-nav__toc-panel" open>' ) && str_contains( $html, 'nova-nav--sticky' ) && str_contains( $html, 'data-numbered' ) && ! str_contains( $html, 'data-highlight' ), 'Collapsible, sticky and numbered options apply.' );
	check( str_contains( render( TableOfContentsWidget::class, array( 'levels' => array() ) ), 'data-levels="h2,h3"' ), 'No selected levels fall back to h2 and h3.' );

	// Content Slider.
	$slides = array(
		array( 'slide_title' => 'One', 'slide_button' => 'Apply', 'slide_link' => array( 'url' => 'https://example.edu/apply' ) ),
		array( 'slide_title' => '', 'slide_image' => array( 'url' => 'https://example.edu/wp-content/plugins/elementor/assets/images/placeholder.png' ) ),
		array( 'slide_title' => $xss, 'slide_button' => 'Bad', 'slide_link' => array( 'url' => 'javascript:alert(1)' ) ),
	);
	$html = render( ContentSliderWidget::class, array( 'slides' => $slides, 'slider_label' => 'News', 'show_arrows' => 'yes', 'show_dots' => 'yes', 'autoplay' => 'yes', 'interval' => 1 ) );
	check( 2 === substr_count( $html, 'aria-roledescription="slide"' ) && str_contains( $html, 'aria-label="1 of 2"' ) && str_contains( $html, 'aria-label="News"' ), 'Slider skips empty placeholder slides and labels each slide.' );
	check( 1 === substr_count( $html, 'class="nova-nav__button"' ) && ! str_contains( $html, 'javascript:' ) && str_contains( $html, '&lt;script&gt;' ), 'Slide buttons need a safe link and titles are escaped.' );
	check( str_contains( $html, 'data-autoplay data-interval="4000"' ) && str_contains( $html, 'data-rotation aria-pressed="false"' ) && 2 === substr_count( $html, 'class="nova-nav__dot"' ), 'Autoplay clamps its interval and adds a pause button and slide buttons.' );
	$html = render( ContentSliderWidget::class, array( 'slides' => array( $slides[0] ), 'show_arrows' => 'yes' ) );
	check( ! str_contains( $html, 'nova-nav__controls' ), 'A single slide has no controls.' );

	// Asset declarations.
	check( array( 'nova-elements-navigation' ) === ( new NavigationMenuWidget() )->get_script_depends() && array() === ( new SearchBoxWidget() )->get_script_depends() && array() === ( new StepsWidget() )->get_script_depends(), 'Only the menu, table of contents and slider declare the script.' );
	echo "All navigation checks passed.\n";
}
