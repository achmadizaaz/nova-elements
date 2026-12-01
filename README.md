# Nova Elements

Nova Elements is a WordPress plugin for Elementor. Version 1.0.0 has 78 widgets in eight categories, each with five visual layouts. It also has a widget manager, global design themes with an optional Nova University theme bridge, and a [local template library](docs/phase-6.md). See the [1.0 blueprint and verification record](docs/blueprint-v1.md), the [changelog](CHANGELOG.md), [architecture](docs/architecture.md), the [reference widget guide](docs/reference-widgets.md), and the [design system and picker guide](docs/phase-5.md).

## Setup

1. Use WordPress 6.5+, PHP 8.2+, and Elementor 3.20+. These are the plugin's minimum gates. See the verification record for tested versions.
2. Place this directory at `wp-content/plugins/nova-elements` in a disposable WordPress installation for development.
3. From the plugin directory run `composer install --no-dev --optimize-autoloader`. The minified assets are in the source tree. To rebuild them, run `npm ci` followed by `npm run build`.
4. Activate Elementor, then Nova Elements. Open the Nova Elements dashboard, then add widgets from the Nova Elements category in the Elementor panel.

For a distribution, include `nova-elements.php`, `uninstall.php`, `readme.txt`, `LICENSE`, `includes/`, `templates/`, `library/`, Composer's generated `vendor/`, and `assets/` with the sources and compiled files. Package them under one `nova-elements/` directory.

## Structure

| Directory | Responsibility |
| --- | --- |
| `includes/Core` | Bootstrap, compatibility gates, settings, design tokens, registry, widget and asset registration |
| `includes/Admin`, `templates/admin` | Admin hooks, settings and dashboard views |
| `includes/Widgets`, `templates/widgets` | Elementor controls and escaped frontend rendering |
| `includes/TemplateLibrary`, `library` | Local template discovery, validation, import, and reference bundles |
| `assets/scss`, `assets/js`, `assets/css` | Scoped styles, admin behavior and production assets |
| `tests` | Standalone checks and widget integration tests for a disposable WordPress installation |
| `docs` | Design reference, architecture and verification |

Add a real widget definition in `WidgetRegistry` with a stable ID matching Elementor's `get_name()`. Declare asset handles in the widget and register them through the manager. Keep production assets synchronized with their sources. Changes to existing IDs or control keys require migration planning because Elementor stores them in documents.

The **Visual Style Picker** is on the Style tab. **Site default** follows the layout selected in Nova Elements → Settings. The theme in Nova Elements → Global Styles supplies colors, typography, spacing, component styling, and motion. Widgets are enabled on first installation. Disabling one stops registration and suppresses its rendering on existing pages. Nova clears Elementor's generated files and data on widget enablement changes. Purge any external full-page cache after changing widget availability or styles. Deactivation preserves site settings. Uninstall preserves them too unless **Delete plugin data on uninstall** is enabled. Posts, pages, and Elementor content are never removed.

## Editor additions

- **NE badge.** `assets/scss/editor.scss` loads only in the Elementor editor. It badges each panel tile whose `data-library-element-type` starts with `ne-`, so Nova widgets stand out in the panel and in search results.
- **Bootstrap Icons.** `Core/IconLibraries` adds a Bootstrap Icons tab, keyed `nova-bootstrap-icons`, to Elementor's icon picker for every widget. Values are saved as `bi bi-<name>`. Elementor loads `assets/vendor/bootstrap-icons/bootstrap-icons.min.css` only on pages that use the library. The bundled copy comes from the exact `bootstrap-icons` dev dependency. To update it, change the version in `package.json` and `IconLibraries::BOOTSTRAP_VERSION`, then run `npm ci` and `npm run vendor:icons`. Bootstrap Icons is MIT-licensed, and its license ships in the vendor folder.

## Developer hooks

| Hook | Type | Use |
| --- | --- | --- |
| `nova_elements_widget_settings` | Filter `( array $settings, Widget_Base $widget )` | Adjust settings before PHP rendering. Output is still escaped. Live editor previews of widgets with a JS template do not run it. |
| `nova_elements_before_widget_render`, `nova_elements_after_widget_render` | Actions `( Widget_Base $widget, array $settings )` | Run code around every Nova widget on the frontend and in editor renders. |
| `nova_elements_query_args` | Filter `( array $args, array $settings, ?WP_Post $context, ?WP_Term $archive )` | Change post widget queries. Post type and pagination stay as compiled, and results are limited to public posts. |
| `nova_elements_queryable_meta`, `nova_elements_displayable_meta` | Filters | Allowlist meta keys for querying and display. |

New widgets follow the existing families: extend `Widgets/Base/ViewWidget`, return a validated view array from `view()`, and escape everything in one template under `templates/widgets/`.

## Checks

```powershell
composer validate --strict
composer test
Get-ChildItem -Recurse -Filter *.php -File | Where-Object { $_.FullName -notmatch '\\vendor\\|\\node_modules\\' } | ForEach-Object { php -l $_.FullName; if ($LASTEXITCODE) { throw "PHP lint failed" } }
npm run build
npm run check
```

Follow the [foundation checklist](docs/verification.md) and the [reference widget checklist](docs/reference-widgets.md) for WordPress and browser checks.
