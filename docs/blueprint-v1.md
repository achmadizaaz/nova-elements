# Nova Elements 1.0 blueprint

Status: approved direction, December 2026. This revises the first STEP 1 draft, which was based on a stale v0.4.0 snapshot with six widgets.

## Decisions

- Keep the **five-style design system** in `AGENTS.md` section 5: `editorial`, `corporate`, `gradient`, `creative`, `dark`. No sixth or seventh style. Glassmorphism and stronger typography stay possible within a widget's own preset composition.
- Keep the existing architecture: `WidgetRegistry` → `WidgetManager` → per-widget assets, `BaseWidget` subclasses, `PostQuery`, `DesignSystem`, and the Visual Style Picker. Add new folders only when a class needs them.
- Keep widget IDs, control keys, and preset IDs stable.
- Use native Elementor features in place of a parallel system: Custom CSS (Pro), Motion Effects entrance animation (Pro), Dynamic Tags (Pro), Spacer, Social Icons, and custom attributes. Widget hover effects belong to each preset's design. There is no generic hover control.
- University content models stay in Nova University Core (`nuc-*`). Nova Elements stays usable with any theme.

## Done in STEP 2 (unreleased)

| Change | Files |
| --- | --- |
| `nova_elements_widget_settings` filter, applied before PHP rendering | `Widgets/Base/BaseWidget.php` |
| `nova_elements_query_args` filter. Results stay limited to public posts. | `Query/PostQuery.php` |
| `nova_elements_before_widget_render` and `nova_elements_after_widget_render` actions | `Core/Plugin.php` |
| Opt-in **Delete plugin data on uninstall**, off by default. It removes only `Settings::options()`, on every site of a multisite network. | `Core/Settings.php`, `uninstall.php`, `templates/admin/dashboard.php` |
| Elementor Pro status in Integrations and System Status | `Core/Compatibility.php`, `Admin/Dashboard.php` |

## Done in STEP 3: Batch F, Business & Marketing (unreleased)

The batch adds ten widgets in the new **Business & Marketing** category:

- `ne-call-to-action`
- `ne-pricing-table`
- `ne-pricing-comparison`
- `ne-countdown-timer`
- `ne-progress-bar`
- `ne-circular-progress`
- `ne-counter`
- `ne-skill-bar`
- `ne-statistics-grid`
- `ne-client-logo-grid`

Each widget has the five standard presets.

| Part | Design |
| --- | --- |
| Classes | `includes/Widgets/Marketing/`. `MarketingWidget` is the base. `StatWidget` serves Counter and Statistics Grid. `MeterWidget` serves Progress Bar, Skill Bar, and Circular Progress. `PricingWidget` serves Pricing Table and Pricing Comparison. |
| Templates | `templates/widgets/marketing-{stats,meters,countdown,cta,pricing,comparison,logos}.php`. All output is escaped at the template. |
| Assets | One conditional stylesheet, `marketing.scss`. One 2.6 KB script, `marketing.js`, loaded only by Counter, Statistics Grid, Countdown, and the three meter widgets. It uses custom elements that clean up when detached. |
| Counter | Renders the final localized value in HTML. The count-up reserves the final width, so it causes no layout shift, and it is skipped under reduced motion. |
| Meters | Each meter has `role="meter"` with a visible label. Fills are complete without JavaScript and are only held empty until the widget is visible. Rings use a masked conic gradient beneath the centered value. |
| Countdown | Has no moving default date. The date is read in the site time zone, and the server renders the remaining time. Screen readers get the end date instead of a ticking value. After the end, the widget shows the message and can hide the link. |
| Pricing Comparison | A real `<table>` with a caption and row and column headers. Narrow screens scroll it inside a focusable, labelled region. Value line N belongs to plan N, even when a plan is skipped. |
| Tests | `tests/marketing.php` contains 23 standalone render checks, included in `composer test`. The existing `presets` suite covers the new IDs. |

The 50 picker thumbnails, 150 KB in total, are captures of the real widgets with the Original palette. They are in `assets/presets/<widget>/`.

### Verification on 2026-12-01

The checks ran on the `D:\nova` Compose stack: WordPress 7.1.4, PHP 8.3.36, Elementor Free 4.4.1, Twenty Twenty-Five, and headless Chrome 158. The plugin was this checkout, uncommitted.

| Check | Result |
| --- | --- |
| Local | `composer validate`, `composer test` (smoke and 23 marketing checks), PHP lint, `npm run build`, and `npm run check` passed. Other generated assets were unchanged. |
| Integration | The presets suite passed with 501 assertions. The media, interactive, blog, context, meta, feature, cards, button, testimonials, and team suites passed, and template import passed with 59 assertions. |
| Frontend | A fixture page held 50 widgets, every widget in every preset. There were no JS exceptions and no horizontal overflow at 1240 px or 390 px. The page loaded only the tokens and marketing CSS and the marketing script. |
| Behavior | The count-up kept the number's width and ended on the server-rendered text. Bars stayed empty until visible, then filled. The countdown ticked. With reduced motion, the numbers did not animate and the bars were not held empty. |
| Editor | All 10 widgets registered in the Nova Elements category, and all 50 rendered in the preview. A settings change re-rendered live. The countdown ticked in the preview. Picker thumbnails loaded as WebP with no fallback. There were no exceptions. |
| STEP 2 | The settings filter and both render actions worked in real Elementor rendering. The query filter could not return drafts. Pro showed as inactive. Uninstall kept options with cleanup off, removed them with cleanup on, and left pages and Elementor data intact. The options were restored afterwards. |

Issues fixed during verification:

- Elementor's lazy background loading sets `background-image: none !important` until a container scrolls into view. Gradient text and gradient fills with light text were therefore invisible before loading. Gradient figures now use solid text with a gradient accent rule. Every gradient fill also has a solid color underneath.
- Figures wrapped mid-number in narrow cards. Numbers now stay on one line and scale with their own card.
- Headings in the dark preset were invisible outside the dark panels.
- Offset elements in some presets extended beyond the widget box.
- The countdown split its units 3 + 1 on mobile.
- Comparison buttons broke mid-word.
- `nova_elements_query_args` could cause a fatal error if a filter returned an invalid `paged`. Post type and pagination are now fixed as compiled.

Still open:

- Template library allowlisting for the new widgets.
- Manual screen-reader checks, Safari and Firefox, physical touch devices, Elementor Pro, and the minimum platform versions.

## Done in STEP 4: Batch A, Content & Typography (unreleased)

The batch adds nine widgets to the existing **Content & Typography** category:

- `ne-animated-heading`
- `ne-gradient-heading`
- `ne-dual-color-heading`
- `ne-text-highlight`
- `ne-text-marquee`
- `ne-advanced-text-block`
- `ne-drop-cap`
- `ne-blockquote`
- `ne-icon-list`

Each widget has the five standard presets and a captured WebP thumbnail. There are 45 thumbnails, 158 KB in total.

| Part | Design |
| --- | --- |
| Shared base | `Widgets/Base/ViewWidget` holds the view, template, link, line, and repeater helpers that Batch F introduced. `MarketingWidget` and `TypographyWidget` both extend it. |
| Classes | `includes/Widgets/Typography/`. `HeadingPartsWidget` serves Gradient Heading, Dual Color Heading, and Text Highlight with one parts template. `TextBlockWidget` serves Advanced Text Block and Drop Cap. |
| Assets | One conditional stylesheet, `typography.css` (26 KB). One 2.2 KB script, `typography.js`, loaded only by Animated Heading, Text Highlight, and Text Marquee. |
| Animated Heading | Screen readers get one sentence with every word, and the rotating copy is hidden from them. All words share one grid cell, so the heading never shifts. By default the words play once and stop on the last word. Looping adds a pause button. Under reduced motion the first word stays. |
| Text Highlight | Six hand-drawn SVG marks with normalized path lengths and non-scaling strokes, plus a CSS highlighter. The mark is complete without scripts and is drawn when the heading becomes visible. |
| Text Marquee | A labelled list carries the content, and the moving copy is hidden from assistive technology. The loop is CSS only. It pauses on hover, on focus, or with the pause button. It follows RTL direction. Under reduced motion it becomes a static wrapped row. |
| Rich text | Advanced Text Block and Drop Cap pass content through `wp_kses_post()`. Columns fall back to one in narrow containers. The creative Drop Cap uses a text-shadow offset because `::first-letter` ignores text strokes. |
| Blockquote | A `figure` containing a `blockquote` with a `cite` URL when the source link is safe, and a `figcaption` for the attribution. The Elementor placeholder image is ignored. |
| Tests | `tests/stubs.php` now holds the shared WordPress and Elementor stand-ins. `tests/typography.php` adds 30 render checks to `composer test`. |

Verified on the same stack as Batch F:

| Check | Result |
| --- | --- |
| Integration | The presets suite passed with 573 assertions. Every other suite, template import, and the STEP 2 check passed. |
| Frontend | A fixture held 45 widgets. There were no JS exceptions and no page overflow at 1240 px or 390 px. The page loaded only the tokens and typography CSS and the typography script. |
| Behavior | The rotator advanced and stopped on the last word. The looping pause button worked. The marquee pause button set `animation-play-state: paused`. The highlight mark waited, then drew. With reduced motion, the marquee had no animation and dropped its duplicate copy, and the rotator stayed idle. |
| Editor | All nine widgets registered and all 45 rendered in the preview. A live change to the quote text and preset re-rendered. Picker thumbnails loaded as WebP. There were no exceptions. |

Issues fixed during verification:

- Text Highlight marks extended past the widget box and were clipped. The title now reserves room for them.
- The creative drop cap was invisible.
- The gradient preset centered drop-cap and icon-list text.
- The marquee pause button covered the text.
- The corporate quotation mark overlapped the quote on mobile.

## Done in STEP 5: Batch G, Layout & Navigation (unreleased)

The batch adds eight widgets in the new **Layout & Navigation** category:

- `ne-breadcrumbs`
- `ne-search-box`
- `ne-navigation-menu`
- `ne-content-timeline`
- `ne-vertical-timeline`
- `ne-steps`
- `ne-table-of-contents`
- `ne-content-slider`

Advanced Divider and Advanced Container Elements were dropped as duplicates of Elementor's Divider and Container. The scope was confirmed with the site owner.

Each widget has the five standard presets and a captured WebP thumbnail. The Table of Contents thumbnails come from a separate five-heading fixture.

| Part | Design |
| --- | --- |
| Classes | `includes/Widgets/Navigation/`. `NavigationWidget` is the base. `SequenceWidget` serves both timelines and Steps with one ordered-list template. `Query/BreadcrumbTrail` builds the trail. `ViewWidget` gains an editor-only notice for widgets without content, such as a menu that has not been chosen. |
| Assets | One conditional stylesheet, `navigation.css` (38 KB). One script, `navigation.js` (7 KB), loaded only by the menu, Table of Contents, and slider. Breadcrumbs, search, timelines, and Steps need no script. |
| Layout | The menu, breadcrumbs, and search avoid size containment, because in a flex header row it would shrink them to nothing. The menu collapses at viewport breakpoints: 1024px and below, or 767px and below. Timelines, Steps, and the slider use container queries. |
| Breadcrumbs | Built from the main query: page ancestors, the posts page and primary category path for posts, CPT archives, term ancestors, search, 404, and dates. The editor preview falls back to the edited post. BreadcrumbList microdata is opt-in, to avoid duplicating SEO plugins. |
| Search Box | A plain GET form to the WordPress search. It always has a label, which is visually hidden by default. Only public, searchable post types can be passed. |
| Navigation Menu | `wp_nav_menu()` output in a labelled `nav`. Without the script, every link stays visible and submenus open on hover and focus. The script adds the menu button, submenu disclosure buttons with translated labels, Escape handling, outside-click closing, and focus-out closing. |
| Timelines and Steps | Ordered lists. Item titles sit one heading level below the widget heading. The horizontal timeline scrolls in a labelled, focusable region. Steps mark done, current (`aria-current="step"`), and upcoming items, and completed steps are announced. |
| Table of Contents | The browser builds a nested list from the chosen heading levels in the Elementor document or the whole page. It adds unique slug IDs where headings have none and marks the section in view with `aria-current="location"`. It stays hidden when there are no headings, except in the editor, where it shows a hint. |
| Content Slider | A native scroll-snap track that works by touch, trackpad, and keyboard without the script. The script adds previous and next buttons, slide buttons, and optional autoplay. Autoplay pauses on hover, focus, or interaction and has a pause button. `aria-live` is off while playing and polite while stopped. It handles RTL and reduced motion. |
| Tests | `tests/navigation.php` adds 25 render checks to `composer test`. The shared stubs gain menu, search, and URL helpers. |

Verified on the same stack:

| Check | Result |
| --- | --- |
| Integration | The presets suite passed with 645 assertions. Every other suite, template import, and the STEP 2 check passed. |
| Breadcrumbs | Correct trails for a post, a category, a search, a 404, and a child page. HTML in search terms is stripped. |
| Frontend | A fixture held 40 widgets with a QA menu and a parent page. There were no JS exceptions and no page overflow at 1240 px or 390 px. Only the scroll regions overflow. |
| Behavior | The submenu button toggled, Escape closed it and returned focus, and an outside click closed it. At 390 px the menu button opened and closed the panel. The TOC linked 30 headings to unique IDs. The slider buttons, slide buttons, and wrapping worked. Autoplay advanced, paused, and stayed paused, and it did not start under reduced motion. |
| Editor | All eight widgets registered and all 40 rendered in the preview. Menus were enhanced and tables of contents were built. A live change re-rendered. Picker thumbnails loaded as WebP. There were no exceptions. |

Issues fixed during verification:

- The dark slider controls sat on the page surface in dark colors.
- The eyebrow and scrim in the creative slider were too weak over photos.

## Added outside the catalogue: Hero Banner (unreleased)

`ne-hero-banner` was added to Business & Marketing at the site owner's request. It is not in the `AGENTS.md` catalogue. It has five presets and captured thumbnails. The request also asked for an image slider, but Image Carousel and Content Slider already cover that, so none was added.

| Part | Design |
| --- | --- |
| Content | Eyebrow, title (`h1` by default), description, two buttons, and up to four short highlights. The section is labelled by its title. Unsafe button links are dropped. |
| Image | A real `<img>` loaded eagerly with `fetchpriority="high"`, because it is usually the largest paint. It can sit behind the text with an adjustable overlay, beside the text, or be hidden. Preset default: beside the text for editorial and corporate, behind it for gradient, creative, and dark. A background image is decorative unless a description is given. The Elementor placeholder is ignored. |
| Assets | A separate 7.7 KB stylesheet, `hero.css`, and no script. The hero is its own size container, so its grid sits on an inner element. Side images stack above the copy in narrow containers. |
| Tests | Six render checks in `tests/marketing.php`. Verified at 1240 px and 390 px, in the presets suite, and in the editor. |

## Done in STEP 6: Batch H, Education & Institutional (unreleased)

The batch adds four widgets in the new **Education & Institutional** category:

- `ne-announcement-box`
- `ne-document-card`
- `ne-achievement-showcase`
- `ne-academic-program-card`

The site owner confirmed the scope. The other six catalogue items are not built:

- Partner Logo Showcase is covered by Client Logo Grid and Logo Carousel.
- Admission CTA is covered by Call to Action and Hero Banner.
- Lecturer Profile is covered by Team Member Card and Profile Card.
- Campus News Grid is covered by Blog Grid.
- Event Listing and Event Timeline read Nova University Core's `nuc_event` data, so they belong to Core's `nuc-events` widget.

| Part | Design |
| --- | --- |
| Classes | `includes/Widgets/Institutional/`, based on `InstitutionalWidget`. `ViewWidget` now holds `in_editor()` and `editor_notice()`, which Navigation and Institutional share. |
| Assets | One conditional stylesheet, `institutional.css` (17 KB), and no script. |
| Announcement Box | A labelled `aside`. It is static content, so it has no alert role. It has four importance levels, each with its own color in every preset, and a machine-readable date. An optional "Hide after" time removes it from the site, and the editor shows why. Page caches must be purged after that time. |
| Document Card | A Media Library file (`application/*`) or a safe external link. Type and size are read from the attachment. Library files download unless "open in browser" is set. The button text names the file, type, size, and whether a new tab opens. |
| Achievement Showcase | A list of grades or ranks with title, issuer, year, and optional badge or icon. Badges are decorative. Item titles sit below the heading level and can link to the source. |
| Academic Program Card | A manual card with degree, name, summary, a labelled `dl` of facts (faculty, duration, credits, mode, intake, accreditation), an image, and a button. Sites with Core can list program posts with `nuc-programs` instead. |
| Tests | `tests/institutional.php` adds 18 render checks to `composer test`. The shared stubs gain attachment helpers. |

Verified on the same stack, with a real PDF in the Media Library:

| Check | Result |
| --- | --- |
| Integration | The presets suite passed with 677 assertions. Every other suite, template import, and the STEP 2 check passed. |
| Frontend | 20 widgets showed no JS exceptions and no overflow at 1240 px or 390 px. The page loaded only the tokens and institutional CSS. The PDF showed "PDF · 15.8 KB" and a `download` link. |
| Editor | All four widgets registered and all 20 rendered. A live change to the title and preset re-rendered. Setting a past "Hide after" time showed the editor notice. Picker thumbnails loaded as WebP. There were no exceptions. |

Issue fixed during verification: the editorial Program Card copy touched its side image.

## Done in STEP 7: audits and the 1.0.0 release files (unreleased)

### Security

There is no PHPCS in the repository, so the audit was a targeted search of all PHP templates, classes, and JS sources.

- **Output.** Every `echo` and `printf` escapes its value. Where it does not, it prints a literal string or carries a justified `phpcs:ignore`: `wp_nav_menu()` output, `wp_get_attachment_image()` markup, validated Elementor icon markup, or Elementor render attributes. Rich text goes through `wp_kses_post()`.
- **Input.** The only request input is in the template importer and its notices. The importer checks a capability, an allowlisted ID format, and a nonce (`check_admin_referer`). The notices use sanitized, length-limited `$_GET` values. Settings use the Settings API with allowlisting sanitizers.
- **Attack surface.** There are no REST routes, no AJAX handlers, no `$wpdb` queries, and no `eval`, `unserialize`, or shell calls.
- **Front-end scripts.** No JS writes HTML: there is no `innerHTML`, `insertAdjacentHTML`, or `document.write`. Table of Contents labels use `textContent`, and IDs come from a slug function.
- **Links.** All links go through `add_safe_link()` and `esc_url_raw()`, so `javascript:` URLs are dropped. Document Card accepts only real attachments or safe URLs.

### Performance

- Pages without Nova widgets load no Nova assets. Each widget declares only its batch stylesheet and, where needed, one script.
- Gzipped sizes: the largest stylesheets are navigation (5.3 KB), marketing (5.3 KB), and typography (4.8 KB). Hero is 1.9 KB. Scripts are 0.3 to 2.4 KB, and seven widget families load none.
- Building the widget registry takes about 3 ms per request.
- Warm renders took 190 ms for 20 institutional widgets (32 queries) and 380 ms for 40 navigation widgets (21 queries). These times are inflated by the test setup. The plugin folder is a read-only Windows bind mount, where each file read takes about 10 ms, against 0.04 ms on the container volume, and opcache is off in CLI. Production installs with opcache do not pay this per-template cost.
- Hero images load eagerly with `fetchpriority="high"`. Other images use WordPress lazy loading.

### Compatibility

- The code uses no PHP 8.3 features, such as typed class constants or `#[Override]`. Union types, `mixed`, and `str_contains` need PHP 8.0, within the 8.2 minimum.
- Every WordPress function used exists in 6.5. The newest is `wp_get_word_count_type`, from 6.2. Every Elementor control type and hook used predates 3.20.
- Frontend code targets current evergreen browsers. It uses container queries, `color-mix()`, `:dir()`, custom elements, and `@property`. Meter fills jump to their final value where `@property` is unsupported. Older engines ignore the RTL refinements that use `:dir()`.
- **Not verified on a running site:** PHP 8.2, WordPress 6.5, and Elementor 3.20. Testing them needs Docker images and an Elementor 3.20 package that are not on this machine.

### Release files

- `CHANGELOG.md` was created with 1.0.0 and the history from `readme.txt`.
- Version 1.0.0 is set in the plugin header, `Plugin::VERSION`, `package.json`, `package-lock.json`, and the `readme.txt` stable tag.
- `readme.txt` and `README.md` describe the full catalogue, the developer hooks, and the opt-in uninstall cleanup.

## Catalogue status

78 widgets are registered, including Hero Banner and a few that are not in the catalogue, such as Team and Advanced FAQ. Every catalogue section, A through H, is closed: each entry is either built or deliberately covered. Dropped as duplicates or Core-owned: Advanced Divider and Advanced Container Elements (native Elementor), and Partner Logo Showcase, Admission CTA, Lecturer Profile, Campus News Grid, Event Listing, and Event Timeline (existing widgets or Core).

## Next steps

- Test the minimum platform versions on a disposable site.
- Run manual screen-reader checks and test Safari, Firefox, and touch devices.
- Allow the new widgets in the template library.
- Tag and package `v1.0.0` from a clean checkout after these changes are committed.

Each batch follows the existing pattern in `docs/widget-development-progress.md`:

1. Register in `WidgetRegistry`.
2. Add five meaningful presets with WebP thumbnails.
3. Add a scoped SCSS file and readable JS, then rebuild.
4. Add standalone render checks under `tests/` and run the `tests/wordpress-widgets.php` presets suite.
5. Verify in a browser and in the editor, then record the results.
