<?php
/**
 * Plugin Name: Team Directory – Staff & Department Showcase
 * Plugin URI: https://github.com/mdsharifremon/team-professionals
 * Description: A lightweight, theme-agnostic team showcase plugin with department filtering and optional AJAX modal support. Developed by <a href="https://sharifu.com/">Md Sharif Uddin</a>.
 * Version: 1.0.2
 * Author: Convylab
 * Author URI: https://convylab.com/
 * Developer: Md Sharif Uddin
 * Developer URI: https://sharifu.com/
 * Requires at least: 6.2
 * Requires PHP: 8.0
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: team-professionals
 * Domain Path: /languages
 * Update URI: false
 */

defined('ABSPATH') || exit;

define('TP_PROFESSIONALS_VERSION', '1.0.2');
define('TP_PROFESSIONALS_FILE', __FILE__);
define('TP_PROFESSIONALS_DIR', plugin_dir_path(__FILE__));
define('TP_PROFESSIONALS_URL', plugin_dir_url(__FILE__));

require_once TP_PROFESSIONALS_DIR . 'includes/Plugin.php';
require_once TP_PROFESSIONALS_DIR . 'includes/PostTypes.php';
require_once TP_PROFESSIONALS_DIR . 'includes/MetaBox.php';
require_once TP_PROFESSIONALS_DIR . 'includes/Assets.php';
require_once TP_PROFESSIONALS_DIR . 'includes/Views.php';
require_once TP_PROFESSIONALS_DIR . 'includes/Shortcode.php';
// require_once TP_PROFESSIONALS_DIR . 'includes/TaxonomyColumns.php';
require_once TP_PROFESSIONALS_DIR . 'includes/Ajax.php';
require_once TP_PROFESSIONALS_DIR . 'includes/ShortcodeBuilder.php';

use TeamProfessionals\Plugin;

register_activation_hook(__FILE__, function () {
	// Ensure CPT/tax exists before flushing.
	\TeamProfessionals\PostTypes::register();
	flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
	flush_rewrite_rules();
});

add_action('plugins_loaded', function () {
	Plugin::init();
});