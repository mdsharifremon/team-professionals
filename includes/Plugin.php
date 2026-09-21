<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class Plugin
{
	public static function init(): void
	{
		// Core registrations
		add_action('init', [PostTypes::class, 'register']);

		// Admin metabox
		add_action('add_meta_boxes', [MetaBox::class, 'register_metabox']);
		add_action('save_post_' . PostTypes::CPT, [MetaBox::class, 'save_metabox']);

		// Admin: Shortcode Builder submenu (under Professionals)
		add_action('admin_menu', [ShortcodeBuilder::class, 'register_menu']);

		// Assets
		add_action('wp_enqueue_scripts', [Assets::class, 'maybe_enqueue_front']);
		add_action('admin_enqueue_scripts', [Assets::class, 'maybe_enqueue_admin']);

		// Shortcodes
		add_shortcode('team_professionals', [Shortcode::class, 'render']);
		// Optional backward-compat alias (safe to keep even if beta is deprecated)
		add_shortcode('aw_professionals', [Shortcode::class, 'render']);

		// Modal markup (only prints if shortcode was used)
		add_action('wp_footer', [Shortcode::class, 'render_modal_once']);

		// AJAX
		add_action('wp_ajax_tp_fetch_professional', [Ajax::class, 'fetch_professional']);
		add_action('wp_ajax_nopriv_tp_fetch_professional', [Ajax::class, 'fetch_professional']);
	}
}