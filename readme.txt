=== Team Directory – Staff & Department Showcase ===
Contributors: Sharif
Tags: team, staff, directory, employee, department
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, theme-agnostic team showcase plugin with department filtering and optional AJAX modal support.

== Description ==

Team Directory allows you to create and manage staff or team member profiles using a custom post type, organized by department, and display them anywhere using a shortcode.

Built with performance, security, and extensibility in mind.

Core features:

- Custom Post Type: tp_professional
- Hierarchical Taxonomy: tp_department
- Department-based filtering
- Flexible layout system (default and circle)
- Optional social links display
- Optional CTA button
- Optional AJAX-powered modal
- Builder-agnostic (Divi, Elementor, Gutenberg compatible)
- Assets load only when shortcode is used
- Fully escaped output and sanitized inputs
- WordPress.org-ready architecture

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the “Plugins” screen in WordPress
3. Add team members under "Professionals" in the WordPress admin menu
4. Create departments under "Departments"
5. Use the shortcode in any page or builder module

== Usage ==

Basic shortcode:

[team_professionals department="leadership"]

Required attribute:

department (required)
- department="slug" → shows professionals in that department
- department="all" → shows all professionals
- Missing or empty → outputs nothing

Optional attributes:

layout
- layout="default" (default)
- layout="circle"

social_links
- social_links="true" (default)
- social_links="false"

button
- button="true" (default)
- button="false"

modal
- modal="true" (default)
- modal="false"

Boolean values accepted:
true, false, 1, 0, yes, no, on, off

Examples:

Circle layout:

[team_professionals department="leadership" layout="circle"]

Disable social icons:

[team_professionals department="leadership" social_links="false"]

Disable modal:

[team_professionals department="leadership" modal="false"]

Show all professionals:

[team_professionals department="all"]

== Frequently Asked Questions ==

= Does it work with Divi or Elementor? =
Yes. The plugin is builder-agnostic and works inside any text, code, or shortcode module.

= Does it load CSS and JS on every page? =
The stylesheet loads on every front-end page (it's a few KB, and this guarantees your layout is never unstyled — see "Why does CSS load on every page?" below). The JavaScript only loads on pages where the shortcode is actually detected or rendered.

= Why does CSS load on every page but JS doesn't? =
Browsers only get one chance to receive stylesheets in the page <head>. If we only added the CSS after detecting the shortcode inside the page content, that detection can happen too late for the stylesheet to still make it into the head — for example when the shortcode is used inside a widget, a non-singular template, or a page builder our detector doesn't recognize. JavaScript doesn't have this problem because it loads in the footer, so it can safely be added later, once we're sure it's needed.

= Is the modal required? =
No. You can disable it using modal="false".

= Can I extend it? =
Yes. The plugin provides filters for query arguments and layout handling for future extensibility.

== Changelog ==

= 1.0.2 =
* Fix: profile popup could show "Could not load profile" on cached pages (removed the nonce check on this public, read-only request)
* Fix: a failed profile request is no longer cached, so clicking again retries
* Password-protected profiles are not returned to the popup
* Updated plugin, author and developer details
* Corrected the minimum PHP version in this readme to 8.0

= 1.0.1 =
* Fix: front-end stylesheet could fail to load when the shortcode was used inside a widget, a non-singular template, or via the aw_professionals alias (CSS enqueued after wp_head no longer prints — now loaded unconditionally on the front end instead)
* Fix: front-end and metabox scripts use jQuery without declaring it as a dependency; now explicitly declared
* Added: Shortcode Builder screen (Professionals → Shortcode Builder) — pick department/layout/options, copy the generated shortcode

= 1.0.0 =
* Initial stable release
* Custom Post Type and taxonomy
* Shortcode with layout options
* Optional social links, button, and modal
* AJAX-powered modal system
* Performance-optimized asset loading
* WordPress.org-ready architecture

== Upgrade Notice ==

= 1.0.2 =
Fixes the profile popup failing on cached pages. Recommended for all sites.

= 1.0.1 =
Fixes a CSS loading edge case and an undeclared jQuery dependency. Recommended for all sites.

= 1.0.0 =
Initial release.