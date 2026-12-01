<?php
/**
 * Standalone render checks for the Business & Marketing widgets.
 * WordPress and Elementor are stubbed in stubs.php; editor and browser behavior are verified separately.
 */

namespace {
	use NovaElements\Widgets\Marketing\CallToActionWidget;
	use NovaElements\Widgets\Marketing\CircularProgressWidget;
	use NovaElements\Widgets\Marketing\ClientLogoGridWidget;
	use NovaElements\Widgets\Marketing\CountdownTimerWidget;
	use NovaElements\Widgets\Marketing\CounterWidget;
	use NovaElements\Widgets\Marketing\HeroBannerWidget;
	use NovaElements\Widgets\Marketing\PricingComparisonWidget;
	use NovaElements\Widgets\Marketing\PricingTableWidget;
	use NovaElements\Widgets\Marketing\ProgressBarWidget;
	use NovaElements\Widgets\Marketing\SkillBarWidget;
	use NovaElements\Widgets\Marketing\StatisticsGridWidget;

	require __DIR__ . '/stubs.php';

	$xss = '<script>alert(1)</script>';
	$link = array( 'url' => 'https://example.edu/apply', 'is_external' => 'on' );

	// Counter and Statistics Grid.
	$html = render( CounterWidget::class, array( 'stat_number' => '12500.5', 'stat_prefix' => $xss, 'stat_label' => 'Graduates', 'count_up' => 'yes', 'style_preset' => 'corporate' ) );
	check( str_contains( $html, '>12.500,5</span>' ) && str_contains( $html, 'data-value="12500.5"' ) && str_contains( $html, 'data-decimals="1"' ), 'Counter renders the final localized value and its animation data.' );
	check( str_contains( $html, '&lt;script&gt;' ) && ! str_contains( $html, '<script>' ), 'Counter escapes its prefix.' );
	check( str_contains( $html, 'nova-mkt--counter nova-mkt--corporate' ) && str_contains( $html, ' data-count' ), 'Counter carries its kind, preset and count-up flag.' );
	check( '' === render( CounterWidget::class, array( 'stat_number' => 'abc' ) ), 'A non-numeric counter renders nothing.' );
	$html = render( StatisticsGridWidget::class, array( 'heading' => 'Facts', 'heading_tag' => 'h2 onclick=x', 'stat_items' => array( array( 'stat_number' => 42, 'stat_label' => 'Programs' ), 'bad', array( 'stat_number' => '' ), array( 'stat_number' => 7, 'stat_suffix' => '%' ) ) ) );
	check( 2 === substr_count( $html, '<li class="nova-mkt__item' ) && str_contains( $html, '<h3 class="nova-mkt__heading">Facts</h3>' ) && ! str_contains( $html, ' data-count' ), 'Statistics Grid skips invalid rows, allowlists the tag and respects count-up off.' );

	// Meters.
	$html = render( SkillBarWidget::class, array( 'show_value' => 'yes', 'fill_on_view' => 'yes', 'meter_items' => array( array( 'meter_label' => 'Research', 'meter_value' => 140 ), array( 'meter_label' => '', 'meter_value' => 50 ), array( 'meter_label' => 'Teaching', 'meter_value' => 'x' ) ) ) );
	check( 1 === substr_count( $html, 'role="meter"' ) && str_contains( $html, 'aria-valuenow="100"' ) && str_contains( $html, '--ne-mkt-value:100' ), 'Skill Bar clamps values to 100 and skips rows without a label or number.' );
	check( str_contains( $html, 'aria-labelledby="nova-meter-a1b2c3d-0"' ) && str_contains( $html, 'id="nova-meter-a1b2c3d-0"' ) && str_contains( $html, ' data-fill' ), 'Each meter is labelled by its visible label.' );
	$html = render( ProgressBarWidget::class, array( 'meter_label' => 'Fund', 'meter_value' => 68.5, 'show_value' => 'yes' ) );
	check( str_contains( $html, '<div class="nova-mkt__items">' ) && str_contains( $html, '68,5%' ) && ! str_contains( $html, ' data-fill' ), 'Progress Bar renders one meter with a localized percentage.' );
	$html = render( CircularProgressWidget::class, array( 'show_value' => 'yes', 'meter_items' => array( array( 'meter_label' => 'Employment', 'meter_value' => 94 ) ) ) );
	check( str_contains( $html, 'class="nova-mkt__ring" role="meter"' ) && 1 === substr_count( $html, '>94%</span>' ), 'Circular Progress places one value inside the ring.' );

	// Countdown.
	$html = render( CountdownTimerWidget::class, array( 'due_date' => '2001-01-01 10:00', 'expired_message' => 'Closed.', 'cta_label' => 'Apply', 'link' => $link, 'hide_link_after_end' => 'yes', 'show_seconds' => 'yes' ) );
	check( str_contains( $html, '<p class="nova-mkt__expired" role="status">Closed.</p>' ) && str_contains( $html, 'aria-hidden="true" hidden' ) && ! str_contains( $html, 'Apply' ), 'An ended countdown shows its message and hides the units and link.' );
	check( str_contains( $html, 'data-due="978318000000"' ) && str_contains( $html, 'datetime="2001-01-01T10:00:00+07:00"' ), 'Countdown interprets the date in the site time zone.' );
	$future = wp_date( 'Y-m-d H:i', time() + 2 * DAY_IN_SECONDS + 3 * HOUR_IN_SECONDS + 120 );
	$html = render( CountdownTimerWidget::class, array( 'due_date' => $future, 'cta_label' => 'Apply', 'link' => $link ) );
	check( str_contains( $html, 'data-unit="days">02<' ) && ! str_contains( $html, 'data-unit="seconds"' ) && str_contains( $html, 'target="_blank" rel="noopener noreferrer"' ), 'A running countdown renders remaining units, omits seconds when off, and keeps safe link attributes.' );
	check( '' === render( CountdownTimerWidget::class, array( 'due_date' => 'not a date' ) ) && '' === render( CountdownTimerWidget::class, array() ), 'A countdown without a valid date renders nothing.' );

	// Call to Action.
	$html = render( CallToActionWidget::class, array( 'title' => $xss, 'primary_label' => 'Apply', 'primary_link' => $link, 'secondary_label' => 'Programs', 'secondary_link' => array( 'url' => 'javascript:alert(1)' ), 'media_type' => 'none' ) );
	check( str_contains( $html, '&lt;script&gt;' ) && 1 === substr_count( $html, 'nova-mkt__button ' ) && ! str_contains( $html, 'javascript:' ), 'CTA escapes the title and drops a button with an unsafe link.' );
	check( '' === render( CallToActionWidget::class, array( 'badge' => 'Only a badge' ) ), 'An empty CTA renders nothing.' );

	// Pricing.
	$plans = array(
		array( 'plan_name' => 'Regular', 'plan_price' => 'Rp 7.500.000', 'plan_features' => "One\n\nTwo", 'plan_button' => 'Register', 'plan_link' => $link ),
		array( 'plan_name' => '' ),
		array( 'plan_name' => 'Pro', 'plan_featured' => 'yes', 'plan_badge' => 'Popular' ),
	);
	$html = render( PricingTableWidget::class, array( 'plans' => $plans, 'heading' => 'Fees', 'heading_tag' => 'h2' ) );
	check( 2 === substr_count( $html, '<li class="nova-mkt__item' ) && str_contains( $html, '<h3 class="nova-mkt__title">Regular</h3>' ) && str_contains( $html, 'is-featured' ), 'Pricing Table skips unnamed plans and nests plan names below the heading.' );
	check( 2 === substr_count( $html, '<li>' ) && str_contains( $html, '(Regular)</span>' ), 'Pricing Table drops blank feature lines and names the plan in its button.' );
	$html = render( PricingComparisonWidget::class, array( 'plans' => $plans, 'rows' => array( array( 'row_label' => 'Hybrid', 'row_values' => "yes\nignored\nno" ), array( 'row_label' => 'Schedule', 'row_values' => "Weekdays\nx\n" ) ) ) );
	check( str_contains( $html, '<th scope="col"' ) && 2 === substr_count( $html, '<th scope="row">' ) && str_contains( $html, 'role="region" tabindex="0"' ), 'Pricing Comparison renders a labelled, scrollable table with row and column headers.' );
	check( str_contains( $html, 'Included</span>' ) && str_contains( $html, 'Not included</span>' ) && ! str_contains( $html, 'ignored' ), 'Comparison values stay aligned when a plan is skipped and yes/no render with text alternatives.' );
	check( str_contains( $html, 'nova-mkt__visually-hidden">Plan comparison</caption>' ), 'Comparison falls back to a hidden caption.' );

	// Logos.
	$html = render( ClientLogoGridWidget::class, array( 'logos' => array( array( 'logo_name' => 'Harbor', 'logo_image' => array( 'url' => 'https://example.edu/logo.png' ), 'logo_link' => $link ), array( 'logo_name' => 'Text only' ), array( 'logo_image' => array( 'url' => 'https://example.edu/wp-content/plugins/elementor/assets/images/placeholder.png' ) ) ), 'logo_tone' => 'muted' ) );
	check( str_contains( $html, 'alt="Harbor"' ) && str_contains( $html, '<span class="nova-mkt__label">Text only</span>' ) && 2 === substr_count( $html, '<li ' ), 'Logo Grid uses the name as alt text, falls back to text, and skips the Elementor placeholder.' );
	check( str_contains( $html, 'nova-mkt--muted' ) && str_contains( $html, 'href="https://example.edu/apply"' ), 'Logo Grid applies the muted tone and links.' );

	// Hero Banner.
	$photo = array( 'url' => 'https://example.edu/campus.webp' );
	$html = render( HeroBannerWidget::class, array( 'title' => $xss, 'heading_tag' => 'h1 onclick=x', 'eyebrow' => 'Admissions', 'primary_label' => 'Apply', 'primary_link' => $link, 'secondary_label' => 'Bad', 'secondary_link' => array( 'url' => 'javascript:alert(1)' ), 'highlights' => "A\n\nB\nC\nD\nE", 'hero_image' => $photo, 'style_preset' => 'creative' ) );
	check( str_contains( $html, '<h1 class="nova-hero__title" id="nova-hero-a1b2c3d-title">&lt;script&gt;' ) && str_contains( $html, 'aria-labelledby="nova-hero-a1b2c3d-title"' ), 'Hero allowlists the tag, escapes the title and labels the section with it.' );
	check( 1 === substr_count( $html, 'nova-hero__button ' ) && ! str_contains( $html, 'javascript:' ) && 4 === substr_count( $html, '<li>' ), 'Hero drops an unsafe button and keeps up to four highlights.' );
	check( str_contains( $html, 'nova-hero--media-background' ) && str_contains( $html, 'alt="" loading="eager" fetchpriority="high"' ), 'The creative preset puts a decorative, eagerly loaded image behind the text.' );
	$html = render( HeroBannerWidget::class, array( 'title' => 'Hi', 'hero_image' => $photo, 'image_alt' => 'Students on campus', 'image_mode' => 'side', 'style_preset' => 'gradient' ) );
	check( str_contains( $html, 'nova-hero--media-side' ) && str_contains( $html, 'alt="Students on campus"' ), 'An explicit placement overrides the preset and the description becomes alt text.' );
	$html = render( HeroBannerWidget::class, array( 'title' => 'Hi', 'hero_image' => array( 'url' => 'https://example.edu/wp-content/plugins/elementor/assets/images/placeholder.png' ) ) );
	check( str_contains( $html, 'nova-hero--media-none' ) && ! str_contains( $html, '<img' ), 'The Elementor placeholder is not used as a hero image.' );
	check( '' === render( HeroBannerWidget::class, array( 'eyebrow' => 'Only' ) ) && array( 'nova-elements-hero' ) === ( new HeroBannerWidget() )->get_style_depends() && array() === ( new HeroBannerWidget() )->get_script_depends(), 'An empty hero renders nothing and the hero loads only its own stylesheet.' );

	// Asset declarations.
	check( array( 'nova-elements-marketing' ) === ( new CounterWidget() )->get_script_depends() && array() === ( new CallToActionWidget() )->get_script_depends(), 'Only animated widgets declare the marketing script.' );
	echo "All marketing checks passed.\n";
}
