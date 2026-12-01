=== Nova Elements ===
Requires at least: 6.5
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Design-focused Elementor widgets with scoped styles and a widget manager.

== Description ==

Nova Elements adds 78 Elementor widgets, grouped into eight categories:

* Content & Typography
* Blog & Posts
* Cards & Content Blocks
* Interactive Elements
* Media & Gallery
* Business & Marketing
* Layout & Navigation
* Education & Institutional

Every widget offers five layouts in a visual Elementor picker.

Global Styles manages site-wide themes and design tokens. An optional bridge follows the Nova University theme colors. The Widget Manager turns widgets off, and a disabled widget loads no CSS or JavaScript. Pages load only the stylesheets and scripts of the widgets they use.

Bootstrap Icons is added to Elementor's icon picker for every widget. In the Elementor panel, an NE badge marks the Nova widgets.

Developers can extend rendering with the `nova_elements_widget_settings`, `nova_elements_before_widget_render`, `nova_elements_after_widget_render`, and `nova_elements_query_args` hooks.

Elementor 3.20 or later is required. Elementor Pro is optional. Deleting the plugin keeps Nova Elements settings unless "Delete plugin data on uninstall" is enabled in Settings. Posts, pages, and Elementor content are never removed.

== Installation ==

1. From source, run composer install --no-dev --optimize-autoloader. A built distribution includes the resulting vendor directory and production assets.
2. Place the plugin folder in wp-content/plugins/nova-elements.
3. Install and activate Elementor, then activate Nova Elements.
4. Open Nova Elements in wp-admin to choose widgets and styles. In the Elementor panel, the widgets are under Nova Elements.

== Credits ==

Bootstrap Icons 1.13.2, Copyright 2019-2024 The Bootstrap Authors, MIT License. See assets/vendor/bootstrap-icons/LICENSE.

== Changelog ==

= 1.0.0 =
* Add 32 widgets across Business & Marketing, Content & Typography, Layout & Navigation, and Education & Institutional, each with five layouts.
* Add developer hooks, an opt-in uninstall cleanup, and Elementor Pro status.
* Add Bootstrap Icons to the Elementor icon picker, and an NE badge on Nova widgets in the panel.
* Show every row in card and interactive list widgets.
* See CHANGELOG.md for details.

= 0.4.0 =
* Added a local template catalog, native Elementor import, and three reference designs.

= 0.3.0 =
* Add a keyboard-accessible Visual Style Picker with thumbnails of the five widget layouts.
* Add independent global themes and reusable colors, typography, spacing, component, and motion settings.
* Preserve existing Elementor layout selections and Nova palette overrides.

= 0.2.0 =
* Add Blog Grid with taxonomy filtering and pagination.
* Add Feature Card, Advanced Button, and Testimonials with a native scrolling carousel.

= 0.1.0 =
* Introduce the plugin foundation, registry, dashboard, scoped palette and Advanced Heading.
