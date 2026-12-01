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

## Catalogue status

56 of the 80 widgets in `AGENTS.md` section 4 are registered. Sections B, C, D, E, and F are complete.

| Section | Missing |
| --- | --- |
| A. Content & Typography | Animated Heading, Gradient Heading, Dual Color Heading, Text Highlight, Text Marquee, Advanced Text Block, Drop Cap, Blockquote, Icon List |
| G. Layout & Navigation | All 10. Advanced Divider, Search Box, and Advanced Container Elements largely duplicate native Elementor widgets and should be confirmed before building. |
| H. Education & Institutional | All 10. Presentational items are generic: Achievement Showcase, Partner Logo Showcase, Admission CTA, Download / Document Card. Academic Program Card, Lecturer Profile, Campus News, Event Listing, Event Timeline, and Announcement Box need university content and belong with `nuc-*` in Core, or are covered by existing post widgets with Core's post types. |

## Next steps

| Step | Scope | Reason |
| --- | --- | --- |
| STEP 3 | Batch F: Business & Marketing | This batch covers what the Nova University homepage needs most: admission CTA, academic statistics, countdowns, and partner logos. Counter and Statistics Grid share one counter script. The script renders the final value in HTML and animates only when motion is allowed, so it causes no layout shift. Progress Bar, Circular Progress, and Skill Bar share one stylesheet. |
| STEP 4 | Batch A: Content & Typography | Mostly CSS work on the Advanced Heading base. |
| STEP 5 | Batch G: confirm the list, then Breadcrumbs, Content and Vertical Timeline, Steps, Table of Contents, Content Slider, Navigation Menu | |
| STEP 6 | Batch H: generic institutional widgets only. The rest are agreed with Core. | |
| STEP 7 | Security, performance, and compatibility audits; CHANGELOG; version 1.0.0 | |

Each batch follows the existing pattern in `docs/widget-development-progress.md`:

1. Register in `WidgetRegistry`.
2. Add five meaningful presets with WebP thumbnails.
3. Add a scoped SCSS file and readable JS, then rebuild.
4. Add a `tests/wordpress-widgets.php` suite.
5. Verify in a browser and in the editor, then record the results.

## Open verification for STEP 2

`tests/smoke.php` passes, including new checks for the settings filter, uninstall opt-in, and option coverage. The following still need a disposable WordPress site:

- `tests/wordpress-widgets.php`
- the admin settings form
- uninstall with the option on and off
- the Pro status display
