# Changelog

All notable changes to Nova Elements. The project follows [semantic versioning](https://semver.org/). Saved widget IDs, control keys, and `style_preset` values are a public contract: a breaking change to them needs a major version and a migration.

## 1.0.0

### Added

- **Business & Marketing** widgets: Call to Action, Hero Banner, Pricing Table, Pricing Comparison, Countdown Timer, Progress Bar, Circular Progress, Counter, Skill Bar, Statistics Grid, and Client Logo Grid.
- **Content & Typography** widgets: Animated Heading, Gradient Heading, Dual Color Heading, Text Highlight, Text Marquee, Advanced Text Block, Drop Cap, Blockquote, and Icon List.
- **Layout & Navigation** widgets: Breadcrumbs, Search Box, Navigation Menu, Content Timeline, Vertical Timeline, Steps, Table of Contents, and Content Slider.
- **Education & Institutional** widgets: Announcement Box, Document Card, Achievement Showcase, and Academic Program Card.
- Each new widget has the five standard presets (Minimal Editorial, Modern Corporate, Premium Gradient, Bold Creative, Elegant Dark) with captured picker thumbnails.
- Developer hooks:
  - `nova_elements_widget_settings` filters settings before PHP rendering.
  - `nova_elements_before_widget_render` and `nova_elements_after_widget_render` run around every Nova widget.
  - `nova_elements_query_args` filters post queries. Post type and pagination are fixed, and results stay public.
- **Delete plugin data on uninstall** setting, off by default. When enabled, uninstall removes only Nova Elements options. Content and Elementor documents are never removed.
- Elementor Pro status in Integrations and System Status.
- **Bootstrap Icons 1.13.2** in Elementor's icon picker, for every widget with an icon control, Nova or not. The library key is `nova-bootstrap-icons`. Elementor loads its stylesheet only on pages that use one of these icons. Bootstrap Icons is MIT-licensed, and `npm run vendor:icons` refreshes the bundled copy.
- An **NE** badge on every Nova widget in the Elementor panel and its search results.
- Editor-only notices for widgets with nothing to show, such as a menu that has not been chosen or an expired announcement.

### Changed

- Card and interactive list widgets now show every row. Previously they showed at most six.
- Shared widget plumbing moved to `Widgets/Base/ViewWidget`. Standalone tests share `tests/stubs.php`.
- Each batch loads one conditional stylesheet, and a script only where a widget needs one. Hero Banner has its own small stylesheet because it usually sits above the fold.

### Fixed

- A `nova_elements_query_args` filter that returned an invalid `paged` value could cause a fatal error.

### Compatibility

- Requires PHP 8.2+, WordPress 6.5+, and Elementor 3.20+. Elementor Pro is optional.
- Verified on WordPress 7.1.4, PHP 8.3, and Elementor 4.4.1. The minimum versions have not been tested on a running site. Frontend features target current evergreen browsers. Animation of the meter fills uses `@property` and jumps to the final value where it is unsupported.

## 0.4.0

### Added

- A local template catalog, native Elementor import, and three reference designs.

## 0.3.0

### Added

- A keyboard-accessible Visual Style Picker with thumbnails of the five widget layouts.
- Independent global themes and reusable colors, typography, spacing, component, and motion settings.

### Changed

- Existing Elementor layout selections and Nova palette overrides are preserved.

## 0.2.0

### Added

- Blog Grid with taxonomy filtering and pagination.
- Feature Card, Advanced Button, and Testimonials with a native scrolling carousel.

## 0.1.0

### Added

- The plugin foundation, registry, dashboard, scoped palette, and Advanced Heading.
