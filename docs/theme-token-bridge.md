# Nova University theme token bridge

Under **Nova Elements → Global Styles → Colors**, select **Use Nova University theme colors when that theme is active**. The setting is saved as `theme_tokens: nova` in `nova_elements_global_style`. It is off by default, and with it off the generated CSS does not change.

When the bridge is on, each palette role (primary, secondary, accent, surface, muted surface, text, muted text, border, success, warning, and danger) becomes `var(--nova-color-<role>, <fallback>)`. The fallback is the selected Nova Elements profile color, or the original palette color when no profile is selected. A custom color in the Nova Elements palette stays above the bridge for that role. When Elementor Global Colors inheritance is also on, the Elementor color becomes the fallback inside the theme token. Filled buttons use `--nova-color-on-primary` and `--nova-color-primary-hover` when the primary color comes from the bridge. Explicit widget controls still override all of these through Elementor's cascade.

Nova University publishes the tokens at `:root`. Under another theme they are undefined, so widgets use the fallbacks.

## Verification on 2026-12-01

| Check | Result |
| --- | --- |
| `php tests/smoke.php` | The existing checks passed, plus new checks for the allowlisted setting and the bridge mapping with profile fallbacks and custom-color precedence. |
| WordPress 7.1.4, Elementor Free 4.4.0, Nova University theme | With the bridge on, `--ne-primary` on an Advanced Heading resolved to the theme primary `#071d3a` instead of `#4f46e5`. A custom primary of `#aa0000` stayed in effect. |
| Twenty Twenty-Five | With the bridge on, `--ne-primary` resolved to the fallback `#4f46e5`. |

The files changed for this feature were `includes/Core/DesignSystem.php`, `includes/Core/Settings.php`, `templates/admin/global-styles.php`, and `tests/smoke.php`. The checkout's existing uncommitted changes were not touched. `php tests/wordpress-widgets.php <wp-load> presets` also passed with the bridge on. That run included the checkout's existing uncommitted changes. Elementor Pro was not available.
