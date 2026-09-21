=== Team Professionals ===
Contributors: Sharif
Tags: team, professionals, staff, members, directory, ajax, modal
Requires at least: 6.2
Tested up to: 6.5
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Author: Sharif 
Author URI: https://convylab.com

A lightweight, theme-agnostic team showcase plugin with department filtering and optional AJAX modal support.

== Description ==

Team Professionals allows you to create and manage professional team members using a custom post type and display them anywhere using a shortcode.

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
3. Add professionals under "Team Professionals"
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
No. Assets are only loaded when the shortcode is detected or rendered.

= Is the modal required? =
No. You can disable it using modal="false".

= Can I extend it? =
Yes. The plugin provides filters for query arguments and layout handling for future extensibility.

== Changelog ==

= 1.0.0 =
* Initial stable release
* Custom Post Type and taxonomy
* Shortcode with layout options
* Optional social links, button, and modal
* AJAX-powered modal system
* Performance-optimized asset loading
* WordPress.org-ready architecture

== Upgrade Notice ==

= 1.0.0 =
Initial release.