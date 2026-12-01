<?php

namespace NovaElements\Core;

defined( 'ABSPATH' ) || exit;

final class StylePresetRegistry {
	public static function for_widget( string $widget ): array {
		$descriptions = match ( $widget ) {
			'ne-advanced-heading' => array(
				__( 'Serif headline with a fine rule and a lead paragraph.', 'nova-elements' ),
				__( 'Compact headline and copy beside an accent rail.', 'nova-elements' ),
				__( 'Centered display text on a softly lit panel.', 'nova-elements' ),
				__( 'Oversized title with a separate subtitle column.', 'nova-elements' ),
				__( 'Framed headline with a ruled subtitle row.', 'nova-elements' ),
			),
			'ne-blog-grid' => array(
				__( 'Editorial images, serif titles, and a fine metadata rule.', 'nova-elements' ),
				__( 'Inset article cards with a visible taxonomy label.', 'nova-elements' ),
				__( 'A wide lead story above smaller supporting cards.', 'nova-elements' ),
				__( 'Full-bleed images with readable text overlays.', 'nova-elements' ),
				__( 'Side-by-side images and text with ruled metadata.', 'nova-elements' ),
			),
			'ne-blog-list' => array(
				__( 'Horizontal editorial stories with an image and a fine dividing rule.', 'nova-elements' ),
				__( 'Inset reading rows with trailing thumbnail and category chip.', 'nova-elements' ),
				__( 'A full-width lead photograph above compact supporting rows.', 'nova-elements' ),
				__( 'Alternating magazine panels with offset media and a heavy accent rule.', 'nova-elements' ),
				__( 'A dark framed reading list with an inset thumbnail and ruled byline.', 'nova-elements' ),
			),
			'ne-blog-masonry' => array(
				__( 'Tall editorial photographs with staggered heights and fine rules.', 'nova-elements' ),
				__( 'Inset structured cards with alternating landscape and portrait media.', 'nova-elements' ),
				__( 'Layered copy panels that overlap mixed-height photographs.', 'nova-elements' ),
				__( 'An expressive collage with overlaid titles and uneven image heights.', 'nova-elements' ),
				__( 'Dark tiles with framed portraits and a separate metadata band.', 'nova-elements' ),
			),
			'ne-blog-carousel' => array(
				__( 'An editorial strip of two photo-led stories with fine dividers.', 'nova-elements' ),
				__( 'Compact inset cards with visible taxonomy and structured controls.', 'nova-elements' ),
				__( 'One large feature at a time, split between image and copy.', 'nova-elements' ),
				__( 'Full-bleed story covers with text overlays and a heavy accent rule.', 'nova-elements' ),
				__( 'Wide dark slides with framed thumbnails and ruled metadata.', 'nova-elements' ),
			),
			'ne-featured-posts' => array(
				__( 'Wide editorial image above a centered lead and ruled supporting stories.', 'nova-elements' ),
				__( 'Split feature with inset copy and a row of compact thumbnail cards.', 'nova-elements' ),
				__( 'Rounded spotlight with a soft radial fill and stacked support tiles.', 'nova-elements' ),
				__( 'A full-bleed headline cover above smaller supporting covers.', 'nova-elements' ),
				__( 'A framed dark feature beside a compact stack of supporting stories.', 'nova-elements' ),
			),
			'ne-magazine-layout' => array(
				__( 'A serif lead column beside a ruled compact digest.', 'nova-elements' ),
				__( 'An inset lead with a two-column supporting grid and visible categories.', 'nova-elements' ),
				__( 'A horizontal lead spans the page above a tiled supporting section.', 'nova-elements' ),
				__( 'A bold lead cover beside staggered supporting cards.', 'nova-elements' ),
				__( 'A dark two-column spread with the lead on the leading edge and framed supporting headlines.', 'nova-elements' ),
			),
			'ne-post-timeline' => array(
				__( 'A date column and fine spine beside each editorial story.', 'nova-elements' ),
				__( 'Inset thumbnail rows with a framed date rail.', 'nova-elements' ),
				__( 'Rounded horizontal story panels with a date chip above the copy.', 'nova-elements' ),
				__( 'Alternating story covers around a central spine.', 'nova-elements' ),
				__( 'Dark compact entries with a full-width date band.', 'nova-elements' ),
			),
			'ne-related-posts' => array(
				__( 'Photo-led cards with a serif reading hierarchy.', 'nova-elements' ),
				__( 'Compact thumbnail rails with inset article details.', 'nova-elements' ),
				__( 'A split lead recommendation above supporting cards.', 'nova-elements' ),
				__( 'Full-bleed recommendation covers with overlay copy.', 'nova-elements' ),
				__( 'Framed dark rows with paired image and metadata.', 'nova-elements' ),
			),
			'ne-post-categories' => array(
				__( 'A ruled directory with counts aligned at the trailing edge.', 'nova-elements' ),
				__( 'Inset taxonomy cards with a separate count badge.', 'nova-elements' ),
				__( 'Centered category tiles with stacked counts and descriptions.', 'nova-elements' ),
				__( 'An oversized lead category above compact supporting panels.', 'nova-elements' ),
				__( 'Dark framed links with a separate statistics column.', 'nova-elements' ),
			),
			'ne-author-profile' => array(
				__( 'A compact portrait beside serif biography copy.', 'nova-elements' ),
				__( 'A full-height portrait panel paired with a structured biography.', 'nova-elements' ),
				__( 'A centered profile with a portrait medallion.', 'nova-elements' ),
				__( 'An oversized portrait tile with asymmetric biography placement.', 'nova-elements' ),
				__( 'An inset dark profile with an independent archive action.', 'nova-elements' ),
			),
			'ne-advanced-post-meta' => array(
				__( 'A serif byline with compact labels and fine dividers.', 'nova-elements' ),
				__( 'An inset grid of metadata tiles with accent rails.', 'nova-elements' ),
				__( 'Centered metadata groups on a soft gradient panel.', 'nova-elements' ),
				__( 'An oversized lead field above a compact supporting grid.', 'nova-elements' ),
				__( 'A framed dark panel with paired labels and values.', 'nova-elements' ),
			),
			'ne-feature-card' => array(
				__( 'Wide media above a serif heading and fine rules.', 'nova-elements' ),
				__( 'Compact media alongside an accented copy panel.', 'nova-elements' ),
				__( 'Raised media above centered copy and a pill link.', 'nova-elements' ),
				__( 'Large headline and asymmetric media placement.', 'nova-elements' ),
				__( 'Framed copy followed by a wide media strip.', 'nova-elements' ),
			),
			'ne-info-card' => array(
				__( 'Compact information block with a serif heading and a ruled note.', 'nova-elements' ),
				__( 'Leading media panel and a separate bordered note.', 'nova-elements' ),
				__( 'Centered icon or image above a soft, inset note.', 'nova-elements' ),
				__( 'Wide graphic tile paired with oversized, asymmetric copy.', 'nova-elements' ),
				__( 'Dark framed information with a divided note and action.', 'nova-elements' ),
			),
			'ne-service-card' => array(
				__( 'Service introduction above a ruled list of benefits.', 'nova-elements' ),
				__( 'Leading service media and a structured column of benefits.', 'nova-elements' ),
				__( 'A centered service badge above compact benefit tiles.', 'nova-elements' ),
				__( 'Offset service media and an asymmetric list of benefits.', 'nova-elements' ),
				__( 'Dark service card with a separate benefits panel.', 'nova-elements' ),
			),
			'ne-profile-card' => array(
				__( 'A compact circular portrait beside a serif introduction.', 'nova-elements' ),
				__( 'A full-height portrait column beside the role and biography.', 'nova-elements' ),
				__( 'A centered circular portrait and a compact profile action.', 'nova-elements' ),
				__( 'A large portrait tile beside an oversized name.', 'nova-elements' ),
				__( 'A dark framed portrait and biography with a divided action.', 'nova-elements' ),
			),
			'ne-team-member-card' => array(
				__( 'Compact staff byline with a circular portrait and ruled department.', 'nova-elements' ),
				__( 'Staff dossier with a left portrait and a dedicated department field.', 'nova-elements' ),
				__( 'Centered portrait with a role badge and a contact pill.', 'nova-elements' ),
				__( 'Offset portrait with an oversized name and accent band.', 'nova-elements' ),
				__( 'Dark staff panel with a framed portrait and a full-width contact action.', 'nova-elements' ),
			),
			'ne-pricing-card' => array(
				__( 'Type-led price with horizontal rules and a concise feature list.', 'nova-elements' ),
				__( 'Structured quote with a boxed rate and a full-width action.', 'nova-elements' ),
				__( 'Centered rate with a raised price panel and compact feature tiles.', 'nova-elements' ),
				__( 'Oversized rate with offset feature columns and a strong action.', 'nova-elements' ),
				__( 'Dark price panel with an outlined feature list and action.', 'nova-elements' ),
			),
			'ne-image-box' => array(
				__( 'Wide editorial photo with a small caption and a ruled text area.', 'nova-elements' ),
				__( 'Side-by-side photo and copy with a compact project label.', 'nova-elements' ),
				__( 'Framed central photo and caption with a centered action.', 'nova-elements' ),
				__( 'Oversized trailing photo paired with bold copy.', 'nova-elements' ),
				__( 'Dark inset photo and caption with a divided action.', 'nova-elements' ),
			),
			'ne-icon-box' => array(
				__( 'Outlined icon beside an editorial introduction.', 'nova-elements' ),
				__( 'Solid leading icon on a structured information panel.', 'nova-elements' ),
				__( 'Centered round icon with an inset action.', 'nova-elements' ),
				__( 'Oversized icon tile beside asymmetric copy.', 'nova-elements' ),
				__( 'Dark panel with a framed icon badge and a divided action.', 'nova-elements' ),
			),
			'ne-flip-card' => array(
				__( 'Ruled front with a compact reverse panel.', 'nova-elements' ),
				__( 'Leading media beside a split front and reverse.', 'nova-elements' ),
				__( 'Centered front with a raised reverse panel.', 'nova-elements' ),
				__( 'Bold offset front with a full-width reverse panel.', 'nova-elements' ),
				__( 'Dark frame with a contrasting inset reverse panel.', 'nova-elements' ),
			),
			'ne-hover-card' => array(
				__( 'Wide photo and a ruled editorial introduction.', 'nova-elements' ),
				__( 'Leading media alongside compact copy and action.', 'nova-elements' ),
				__( 'Framed image with centered copy and action.', 'nova-elements' ),
				__( 'Oversized trailing image paired with bold copy.', 'nova-elements' ),
				__( 'Dark stacked frame with a divided, full-width action.', 'nova-elements' ),
			),
			'ne-feature-showcase' => array(
				__( 'Panoramic media above editorial copy and a ruled feature list.', 'nova-elements' ),
				__( 'Leading media and a compact introduction above a grid of feature tiles.', 'nova-elements' ),
				__( 'Centered media and copy above a group of raised feature tiles.', 'nova-elements' ),
				__( 'Offset image and bold copy with a wide lead feature tile.', 'nova-elements' ),
				__( 'Inset media and copy beside a dark panel of supporting features.', 'nova-elements' ),
			),
			'ne-advanced-accordion' => array(
				__( 'Ruled editorial disclosures with serif labels and readable text measure.', 'nova-elements' ),
				__( 'Inset header bands and an accent rail on each panel.', 'nova-elements' ),
				__( 'Centered, raised panels on a soft gradient.', 'nova-elements' ),
				__( 'Oversized headings with offset expanded content.', 'nova-elements' ),
				__( 'Dark frame with divided headers and inset content.', 'nova-elements' ),
			),
			'ne-advanced-tabs' => array(
				__( 'Serif navigation with an underline and a ruled panel.', 'nova-elements' ),
				__( 'Leading vertical tab rail on wide layouts and a separate content pane.', 'nova-elements' ),
				__( 'Centered pills above a raised content pane.', 'nova-elements' ),
				__( 'Full-width tab band with an accented panel edge.', 'nova-elements' ),
				__( 'Dark framed tab bar and inset content pane.', 'nova-elements' ),
			),
			'ne-modal-popup' => array(
				__( 'Serif title and ruled description in a centered dialog.', 'nova-elements' ),
				__( 'Inset title band with a structured accent rail.', 'nova-elements' ),
				__( 'Narrow centered dialog with a gradient and a pill action.', 'nova-elements' ),
				__( 'Bold title tile alongside the description on wide screens.', 'nova-elements' ),
				__( 'Dark inset frame and a divided full-width action.', 'nova-elements' ),
			),
			'ne-tooltip' => array(
				__( 'Underlined serif trigger with a ruled note.', 'nova-elements' ),
				__( 'Framed trigger above an inset note.', 'nova-elements' ),
				__( 'Centered pill and elevated bubble.', 'nova-elements' ),
				__( 'Bold trigger and offset accent note.', 'nova-elements' ),
				__( 'Dark trigger above a framed explanation.', 'nova-elements' ),
			),
			'ne-content-toggle' => array(
				__( 'Inline choices above a ruled panel.', 'nova-elements' ),
				__( 'Side rail with a structured content pane.', 'nova-elements' ),
				__( 'Segmented pills above a centered card.', 'nova-elements' ),
				__( 'Wide two-column switch with a bold content edge.', 'nova-elements' ),
				__( 'Dark inset switch and content area.', 'nova-elements' ),
			),
			'ne-interactive-hotspot' => array(
				__( 'Ruled caption underneath the image.', 'nova-elements' ),
				__( 'Framed stage with an accent caption.', 'nova-elements' ),
				__( 'Rounded stage and centered raised caption.', 'nova-elements' ),
				__( 'Oversized stage beside an offset caption.', 'nova-elements' ),
				__( 'Dark image frame with a distinct caption panel.', 'nova-elements' ),
			),
			'ne-image-comparison' => array(
				__( 'Wide comparison with serif labels below the image.', 'nova-elements' ),
				__( 'Framed comparison with a structured label strip.', 'nova-elements' ),
				__( 'Rounded comparison over a gradient surface.', 'nova-elements' ),
				__( 'Panoramic comparison with an accented baseline.', 'nova-elements' ),
				__( 'Dark framed comparison with high-contrast labels.', 'nova-elements' ),
			),
			'ne-off-canvas-content' => array(
				__( 'Ruled editorial drawer with a serif title.', 'nova-elements' ),
				__( 'Structured drawer with an inset heading band.', 'nova-elements' ),
				__( 'Centered narrow drawer on a gradient surface.', 'nova-elements' ),
				__( 'Drawer with a bold title block and accent edge.', 'nova-elements' ),
				__( 'Dark inset drawer with a divided action.', 'nova-elements' ),
			),
			'ne-advanced-button-group' => array(
				__( 'Inline serif links with individual rules.', 'nova-elements' ),
				__( 'Close-set links with divided borders.', 'nova-elements' ),
				__( 'Centered pill links on a tinted tray.', 'nova-elements' ),
				__( 'Lead action with an accent edge and supporting links.', 'nova-elements' ),
				__( 'Framed dark link group with distinct action tiles.', 'nova-elements' ),
			),
			'ne-advanced-faq' => array(
				__( 'Ruled questions with serif typography and a readable answer width.', 'nova-elements' ),
				__( 'Structured question bands with an accent rail.', 'nova-elements' ),
				__( 'Centered, elevated question panels.', 'nova-elements' ),
				__( 'Oversized questions with offset answers.', 'nova-elements' ),
				__( 'Dark question panels with separated answers.', 'nova-elements' ),
			),
			'ne-image-gallery' => array(
				__( 'Ruled editorial grid with a wide lead image.', 'nova-elements' ),
				__( 'Even framed tiles with compact captions.', 'nova-elements' ),
				__( 'Rounded tiles on a centered gradient surface.', 'nova-elements' ),
				__( 'Asymmetric gallery with an oversized first image.', 'nova-elements' ),
				__( 'Dark gallery with inset captions.', 'nova-elements' ),
			),
			'ne-image-carousel' => array(
				__( 'Wide slides and a ruled caption.', 'nova-elements' ),
				__( 'Compact side-by-side slides with a control bar.', 'nova-elements' ),
				__( 'Centered cards on a soft gradient.', 'nova-elements' ),
				__( 'Panoramic slides with a bold navigation band.', 'nova-elements' ),
				__( 'Dark track with inset captions.', 'nova-elements' ),
			),
			'ne-video-gallery' => array(
				__( 'Ruled video cards with a lead poster.', 'nova-elements' ),
				__( 'Structured poster grid with a dedicated play action.', 'nova-elements' ),
				__( 'Rounded poster cards on a gradient surface.', 'nova-elements' ),
				__( 'Panoramic lead video above supporting tiles.', 'nova-elements' ),
				__( 'Dark posters and separated captions.', 'nova-elements' ),
			),
			'ne-video-popup' => array(
				__( 'Wide poster with a ruled caption.', 'nova-elements' ),
				__( 'Compact framed poster and inset action.', 'nova-elements' ),
				__( 'Centered poster with a pill play control.', 'nova-elements' ),
				__( 'Panoramic poster with an accented edge.', 'nova-elements' ),
				__( 'Dark framed poster and full-width caption.', 'nova-elements' ),
			),
			'ne-before-after-slider' => array(
				__( 'Wide comparison with serif labels below.', 'nova-elements' ),
				__( 'Framed comparison beside slider controls.', 'nova-elements' ),
				__( 'Rounded comparison with a centered slider.', 'nova-elements' ),
				__( 'Panoramic comparison with an accent edge.', 'nova-elements' ),
				__( 'Dark frame with labels above the image.', 'nova-elements' ),
			),
			'ne-image-hover-effects' => array(
				__( 'Ruled grid with a restrained image zoom.', 'nova-elements' ),
				__( 'Framed images with a lifting focus treatment.', 'nova-elements' ),
				__( 'Rounded tiles with a soft inset highlight.', 'nova-elements' ),
				__( 'Wide lead tile with a bold image accent.', 'nova-elements' ),
				__( 'Dark tiles with a contrasting focus outline.', 'nova-elements' ),
			),
			'ne-logo-carousel' => array(
				__( 'Ruled strip of contained logos.', 'nova-elements' ),
				__( 'Compact framed logo tiles.', 'nova-elements' ),
				__( 'Rounded logo cards on a centered gradient.', 'nova-elements' ),
				__( 'Wider logos with an accented baseline.', 'nova-elements' ),
				__( 'Dark track with light logo surfaces.', 'nova-elements' ),
			),
			'ne-filterable-gallery' => array(
				__( 'Ruled filter bar and editorial lead image.', 'nova-elements' ),
				__( 'Framed filters above an even grid.', 'nova-elements' ),
				__( 'Centered pills and rounded tiles.', 'nova-elements' ),
				__( 'Wide filter strip and an asymmetric gallery.', 'nova-elements' ),
				__( 'Dark filter controls and inset caption panels.', 'nova-elements' ),
			),
			'ne-image-accordion' => array(
				__( 'Serif disclosure rows separated by fine rules.', 'nova-elements' ),
				__( 'Framed rows with a leading accent.', 'nova-elements' ),
				__( 'Rounded disclosure panels on a gradient.', 'nova-elements' ),
				__( 'Oversized labels and panoramic image crops.', 'nova-elements' ),
				__( 'Dark rows with divided captions.', 'nova-elements' ),
			),
			'ne-media-showcase' => array(
				__( 'Wide lead media above a ruled supporting grid.', 'nova-elements' ),
				__( 'Even media tiles with structured captions.', 'nova-elements' ),
				__( 'Centered lead media on a soft gradient.', 'nova-elements' ),
				__( 'Asymmetric feature and supporting tiles.', 'nova-elements' ),
				__( 'Dark lead media with inset caption panels.', 'nova-elements' ),
			),
			'ne-team' => array(
				__( 'Portrait images, serif names, and a ruled footer.', 'nova-elements' ),
				__( 'Bordered cards with square photos and a footer panel.', 'nova-elements' ),
				__( 'Centered copy below an inset rounded photo on a gradient.', 'nova-elements' ),
				__( 'Full-bleed photos with names over an image overlay.', 'nova-elements' ),
				__( 'Photo beside copy on a framed dark surface.', 'nova-elements' ),
			),
			'ne-advanced-button' => array(
				__( 'Serif text, a fine underline, and an end arrow.', 'nova-elements' ),
				__( 'Structured button with a divided icon section.', 'nova-elements' ),
				__( 'Gradient pill with a circular inset icon.', 'nova-elements' ),
				__( 'Oversized text and an offset edge with a separate icon tile.', 'nova-elements' ),
				__( 'Inset dark frame with a leading icon.', 'nova-elements' ),
			),
			'ne-testimonials' => array(
				__( 'Serif quotes with fine rules and attribution below.', 'nova-elements' ),
				__( 'Author-first cards with a separator above each quote.', 'nova-elements' ),
				__( 'Centered quotes with a medallion and stacked attribution.', 'nova-elements' ),
				__( 'Oversized quotes and an offset quotation mark.', 'nova-elements' ),
				__( 'Framed dark cards with a separate attribution band.', 'nova-elements' ),
			),
			'ne-call-to-action' => array(
				__( 'Open serif headline with a fine rule above ruled actions.', 'nova-elements' ),
				__( 'Bordered band with an accent rail and buttons at the end.', 'nova-elements' ),
				__( 'Centered headline on a layered gradient panel.', 'nova-elements' ),
				__( 'Oversized offset headline with a contrasting action block.', 'nova-elements' ),
				__( 'Framed dark panel with light text and an outlined button.', 'nova-elements' ),
			),
			'ne-pricing-table' => array(
				__( 'Open plan columns divided by fine rules.', 'nova-elements' ),
				__( 'Bordered plan cards with a raised highlighted plan.', 'nova-elements' ),
				__( 'Rounded cards with a gradient highlighted plan.', 'nova-elements' ),
				__( 'Large prices and an offset highlighted plan.', 'nova-elements' ),
				__( 'Dark plan panels with a light highlighted plan.', 'nova-elements' ),
			),
			'ne-pricing-comparison' => array(
				__( 'Ruled table with serif plan names.', 'nova-elements' ),
				__( 'Banded rows with a tinted highlighted column.', 'nova-elements' ),
				__( 'Rounded table with a gradient header row.', 'nova-elements' ),
				__( 'Large plan names and a heavy accent rule.', 'nova-elements' ),
				__( 'Dark table with a framed highlighted column.', 'nova-elements' ),
			),
			'ne-countdown-timer' => array(
				__( 'Serif numerals separated by fine rules.', 'nova-elements' ),
				__( 'Bordered unit tiles in a structured row.', 'nova-elements' ),
				__( 'Rounded gradient tiles with centered numbers.', 'nova-elements' ),
				__( 'Oversized numerals with small offset labels.', 'nova-elements' ),
				__( 'Dark framed tiles with light numerals.', 'nova-elements' ),
			),
			'ne-progress-bar' => array(
				__( 'Thin bar under a serif label and value.', 'nova-elements' ),
				__( 'Bordered panel with a thick square bar.', 'nova-elements' ),
				__( 'Rounded gradient bar with a soft track.', 'nova-elements' ),
				__( 'Thick accent bar with an oversized value.', 'nova-elements' ),
				__( 'Dark panel with a light glowing bar.', 'nova-elements' ),
			),
			'ne-circular-progress' => array(
				__( 'Thin rings with serif values and ruled labels.', 'nova-elements' ),
				__( 'Ringed cards with bordered panels.', 'nova-elements' ),
				__( 'Soft gradient rings on rounded cards.', 'nova-elements' ),
				__( 'Thick rings with oversized centered values.', 'nova-elements' ),
				__( 'Dark cards with light rings.', 'nova-elements' ),
			),
			'ne-counter' => array(
				__( 'Serif numeral above a fine rule and label.', 'nova-elements' ),
				__( 'Bordered card with an accent rail and icon.', 'nova-elements' ),
				__( 'Centered numeral on a soft gradient card.', 'nova-elements' ),
				__( 'Oversized numeral with an offset label column.', 'nova-elements' ),
				__( 'Dark framed card with a light numeral.', 'nova-elements' ),
			),
			'ne-skill-bar' => array(
				__( 'Thin bars beneath serif labels.', 'nova-elements' ),
				__( 'Bordered rows with square bars and values.', 'nova-elements' ),
				__( 'Rounded gradient bars on a soft panel.', 'nova-elements' ),
				__( 'Thick accent bars with large values.', 'nova-elements' ),
				__( 'Dark panel with light bars.', 'nova-elements' ),
			),
			'ne-statistics-grid' => array(
				__( 'Open serif figures divided by fine rules.', 'nova-elements' ),
				__( 'Bordered figure cards with an accent rail.', 'nova-elements' ),
				__( 'Centered figures on soft gradient cards.', 'nova-elements' ),
				__( 'A large lead figure beside smaller figures.', 'nova-elements' ),
				__( 'Dark framed figures with light numerals.', 'nova-elements' ),
			),
			'ne-client-logo-grid' => array(
				__( 'Open logo grid divided by fine rules.', 'nova-elements' ),
				__( 'Bordered logo tiles in an even grid.', 'nova-elements' ),
				__( 'Rounded logo cards on a soft gradient.', 'nova-elements' ),
				__( 'Wide logo tiles with an accent baseline.', 'nova-elements' ),
				__( 'Dark track with light logo surfaces.', 'nova-elements' ),
			),
			'ne-animated-heading' => array(
				__( 'Serif heading with italic, underlined rotating words.', 'nova-elements' ),
				__( 'Heading on an accent rail with words in a tinted chip.', 'nova-elements' ),
				__( 'Centered heading with glowing primary words.', 'nova-elements' ),
				__( 'Oversized heading with the rotating word on its own line.', 'nova-elements' ),
				__( 'Dark panel with underlined light words.', 'nova-elements' ),
			),
			'ne-gradient-heading' => array(
				__( 'Serif heading fading from text color to primary under a ruled eyebrow.', 'nova-elements' ),
				__( 'Primary-to-accent heading on a rail with a tag eyebrow.', 'nova-elements' ),
				__( 'Centered three-color heading with a gradient rule.', 'nova-elements' ),
				__( 'Oversized tight heading with a lined eyebrow.', 'nova-elements' ),
				__( 'Dark panel with a cyan-to-violet heading.', 'nova-elements' ),
			),
			'ne-dual-color-heading' => array(
				__( 'Serif heading with an italic accent.', 'nova-elements' ),
				__( 'Structured heading with a primary-colored accent.', 'nova-elements' ),
				__( 'Centered heading with a highlighter band behind the accent.', 'nova-elements' ),
				__( 'Oversized heading with outlined accent letters.', 'nova-elements' ),
				__( 'Dark panel with an underlined accent.', 'nova-elements' ),
			),
			'ne-text-highlight' => array(
				__( 'Serif heading with a fine hand-drawn mark.', 'nova-elements' ),
				__( 'Bold heading with a heavy accent mark.', 'nova-elements' ),
				__( 'Centered heading with a cyan mark under primary words.', 'nova-elements' ),
				__( 'Oversized heading with a thick expressive mark.', 'nova-elements' ),
				__( 'Dark panel with a light mark.', 'nova-elements' ),
			),
			'ne-text-marquee' => array(
				__( 'Italic phrases between fine rules.', 'nova-elements' ),
				__( 'Uppercase phrases on a primary band.', 'nova-elements' ),
				__( 'Phrases on a rounded gradient pill.', 'nova-elements' ),
				__( 'Oversized phrases alternating solid and outline.', 'nova-elements' ),
				__( 'Dark band with light phrases.', 'nova-elements' ),
			),
			'ne-advanced-text-block' => array(
				__( 'Serif body in two ruled columns with an italic lead.', 'nova-elements' ),
				__( 'Single column with a bold lead on an accent rail.', 'nova-elements' ),
				__( 'Centered measure with the lead in a soft gradient card.', 'nova-elements' ),
				__( 'Large lead over two columns with a bold first line.', 'nova-elements' ),
				__( 'Dark panel with an accent lead.', 'nova-elements' ),
			),
			'ne-drop-cap' => array(
				__( 'Serif text with a plain accent initial.', 'nova-elements' ),
				__( 'Initial set in a solid accent square.', 'nova-elements' ),
				__( 'Initial in a rounded gradient tile.', 'nova-elements' ),
				__( 'Oversized outlined initial.', 'nova-elements' ),
				__( 'Dark panel with a light accent initial.', 'nova-elements' ),
			),
			'ne-blockquote' => array(
				__( 'Italic serif quote between fine rules.', 'nova-elements' ),
				__( 'Tinted panel with an accent rail and a faded mark.', 'nova-elements' ),
				__( 'Centered quote on a soft gradient card.', 'nova-elements' ),
				__( 'Oversized quote beside a large quotation mark.', 'nova-elements' ),
				__( 'Dark panel with a light quote.', 'nova-elements' ),
			),
			'ne-icon-list' => array(
				__( 'Ruled rows with serif text and small icons.', 'nova-elements' ),
				__( 'Icons in tinted square tiles.', 'nova-elements' ),
				__( 'Two columns of cards with gradient icon circles.', 'nova-elements' ),
				__( 'Bold items under heavy rules with large icons.', 'nova-elements' ),
				__( 'Dark panel with light icons.', 'nova-elements' ),
			),
			'ne-breadcrumbs' => array(
				__( 'Italic serif trail with quiet links.', 'nova-elements' ),
				__( 'Trail inside a bordered bar.', 'nova-elements' ),
				__( 'Rounded chips with a gradient current page.', 'nova-elements' ),
				__( 'Uppercase trail with an underlined current page.', 'nova-elements' ),
				__( 'Light trail on a dark bar.', 'nova-elements' ),
			),
			'ne-content-timeline' => array(
				__( 'Hairline rail with ruled dot markers and serif titles.', 'nova-elements' ),
				__( 'Bordered cards under square markers.', 'nova-elements' ),
				__( 'Gradient rail and markers above soft cards.', 'nova-elements' ),
				__( 'Heavy rail with oversized dates.', 'nova-elements' ),
				__( 'Dark panel with framed event cards.', 'nova-elements' ),
			),
			'ne-vertical-timeline' => array(
				__( 'Hairline rail with ruled dot markers and serif titles.', 'nova-elements' ),
				__( 'Bordered cards beside square markers.', 'nova-elements' ),
				__( 'Gradient rail and markers beside soft cards.', 'nova-elements' ),
				__( 'Heavy rail with oversized dates.', 'nova-elements' ),
				__( 'Dark panel with framed event cards.', 'nova-elements' ),
			),
			'ne-steps' => array(
				__( 'Serif numerals in outlined circles.', 'nova-elements' ),
				__( 'Numbered squares above bordered cards.', 'nova-elements' ),
				__( 'Gradient numbered circles over soft cards.', 'nova-elements' ),
				__( 'Large square numbers on a heavy rail.', 'nova-elements' ),
				__( 'Dark panel with framed steps.', 'nova-elements' ),
			),
			'ne-navigation-menu' => array(
				__( 'Serif links with underlined current page.', 'nova-elements' ),
				__( 'Links with tinted hover and a current-page bar.', 'nova-elements' ),
				__( 'Rounded links with a gradient current page.', 'nova-elements' ),
				__( 'Uppercase links with a heavy current-page underline.', 'nova-elements' ),
				__( 'Light links on a dark bar.', 'nova-elements' ),
			),
			'ne-search-box' => array(
				__( 'Underlined field with a text button.', 'nova-elements' ),
				__( 'Bordered field joined to a square button.', 'nova-elements' ),
				__( 'Rounded field with a gradient button.', 'nova-elements' ),
				__( 'Large bold field with a heavy rule.', 'nova-elements' ),
				__( 'Dark field on a dark panel.', 'nova-elements' ),
			),
			'ne-table-of-contents' => array(
				__( 'Serif outline under a ruled title.', 'nova-elements' ),
				__( 'Bordered card with a tinted title band.', 'nova-elements' ),
				__( 'Soft gradient card with a highlighted section.', 'nova-elements' ),
				__( 'Bold outline with heavy rules.', 'nova-elements' ),
				__( 'Dark card with light links.', 'nova-elements' ),
			),
			'ne-content-slider' => array(
				__( 'Image beside serif copy between rules.', 'nova-elements' ),
				__( 'Image beside copy on an accent rail.', 'nova-elements' ),
				__( 'Centered copy over a gradient scrim.', 'nova-elements' ),
				__( 'Oversized title over the image foot.', 'nova-elements' ),
				__( 'Light copy over a dark scrim.', 'nova-elements' ),
			),
			'ne-hero-banner' => array(
				__( 'Serif headline beside the image under a fine rule.', 'nova-elements' ),
				__( 'Image beside copy on a tinted panel with an accent base.', 'nova-elements' ),
				__( 'Centered copy over a gradient-tinted image.', 'nova-elements' ),
				__( 'Oversized headline at the foot of a full-bleed image.', 'nova-elements' ),
				__( 'Light copy over a dark scrim fading into the image.', 'nova-elements' ),
			),
			'ne-announcement-box' => array(
				__( 'Notice between a colored top rule and a fine base rule.', 'nova-elements' ),
				__( 'Tinted notice on a colored rail.', 'nova-elements' ),
				__( 'Soft gradient card with a filled icon.', 'nova-elements' ),
				__( 'Bold notice under a heavy colored bar.', 'nova-elements' ),
				__( 'Dark panel with a light label.', 'nova-elements' ),
			),
			'ne-document-card' => array(
				__( 'File row between rules with a text link.', 'nova-elements' ),
				__( 'Bordered card with a filled file icon.', 'nova-elements' ),
				__( 'Soft gradient card with a pill button.', 'nova-elements' ),
				__( 'Large outlined file icon and a solid button.', 'nova-elements' ),
				__( 'Dark card with a light file icon.', 'nova-elements' ),
			),
			'ne-achievement-showcase' => array(
				__( 'Ruled columns with serif grades.', 'nova-elements' ),
				__( 'Bordered cards with an accent top and tinted icons.', 'nova-elements' ),
				__( 'Centered cards with gradient medallions.', 'nova-elements' ),
				__( 'Oversized grades under heavy rules.', 'nova-elements' ),
				__( 'Dark panel with framed cards.', 'nova-elements' ),
			),
			'ne-academic-program-card' => array(
				__( 'Open card with serif title and ruled facts.', 'nova-elements' ),
				__( 'Bordered card with a tinted fact panel.', 'nova-elements' ),
				__( 'Rounded card with a gradient degree badge.', 'nova-elements' ),
				__( 'Heavy framed card with a solid badge.', 'nova-elements' ),
				__( 'Dark card with light facts.', 'nova-elements' ),
			),
			default => array(),
		};
		$result = array();
		foreach ( DesignSystem::presets() as $id => $label ) {
			if ( ! $descriptions ) {
				break;
			}
			$result[ $id ] = array(
				'label' => $label,
				'description' => array_shift( $descriptions ),
				'thumbnail' => 'assets/presets/' . substr( $widget, 3 ) . '/' . $id . '.webp',
			);
		}
		return $result;
	}

	public static function resolve( string $widget, mixed $value ): string {
		$presets = self::for_widget( $widget );
		if ( is_string( $value ) && isset( $presets[ $value ] ) ) {
			return $value;
		}
		$default = Settings::default_preset();
		return isset( $presets[ $default ] ) ? $default : ( array_key_first( $presets ) ?? DesignSystem::DEFAULT_PRESET );
	}

	public static function choices( string $widget ): array {
		$presets = self::for_widget( $widget );
		$default = $presets[ self::resolve( $widget, 'site' ) ] ?? null;
		if ( $default ) {
			/* translators: %s: current layout label. */
			$default['description'] = sprintf( __( 'Uses the site layout default, currently %s.', 'nova-elements' ), $default['label'] );
			$default['label'] = __( 'Site default', 'nova-elements' );
			$presets = array( 'site' => $default ) + $presets;
		}
		$root = dirname( __DIR__, 2 );
		foreach ( $presets as &$preset ) {
			$path = $preset['thumbnail'];
			if ( ! is_readable( $root . '/' . $path ) ) {
				$path = 'assets/presets/fallback.svg';
			}
			$preset['thumbnail'] = plugins_url( $path, $root . '/nova-elements.php' );
		}
		unset( $preset );
		return $presets;
	}
}
