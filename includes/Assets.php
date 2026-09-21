<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class Assets
{
	/**
	 * Best-effort early enqueue. Runs on wp_enqueue_scripts.
	 */
	public static function maybe_enqueue_front(): void
	{
		if (is_admin() || !is_singular()) {
			return;
		}

		if (!self::current_request_likely_uses_tp_shortcode()) {
			return;
		}

		self::enqueue_front();
	}

	/**
	 * Guaranteed fallback. Call from Shortcode::render().
	 */
	public static function force_enqueue_front(): void
	{
		if (is_admin()) {
			return;
		}

		self::enqueue_front();
	}

	/**
	 * Single source of truth for enqueuing front assets.
	 */
	private static function enqueue_front(): void
	{
		wp_enqueue_style(
			'tp-professionals',
			TP_PROFESSIONALS_URL . 'assets/css/team-professionals.css',
			[],
			TP_PROFESSIONALS_VERSION
		);

		wp_enqueue_script(
			'tp-professionals',
			TP_PROFESSIONALS_URL . 'assets/js/team-professionals.js',
			[], // keep empty unless you truly rely on jQuery
			TP_PROFESSIONALS_VERSION,
			true
		);

		wp_localize_script('tp-professionals', 'tpData', [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce'   => wp_create_nonce('tp_nonce'),
		]);
	}

	/**
	 * Detect shortcode usage in a builder/theme-agnostic way (best effort).
	 * This is not perfect; that's why we also have force_enqueue_front().
	 */
	private static function current_request_likely_uses_tp_shortcode(): bool
	{
		global $post;
		if (!$post instanceof \WP_Post) {
			return false;
		}

		// 1) Standard content (Classic/Gutenberg/Shortcode block)
		if (!empty($post->post_content) && has_shortcode($post->post_content, 'team_professionals')) {
			return true;
		}

		// 2) Elementor stores layout/content in post meta (_elementor_data)
		$elementor_data = get_post_meta($post->ID, '_elementor_data', true);
		if (is_string($elementor_data) && $elementor_data !== '' && str_contains($elementor_data, 'team_professionals')) {
			return true;
		}

		// 3) Divi often uses builder + stores layout in meta; we can only do a heuristic string check.
		// Depending on setup, content may live in _et_pb_layout or shortcodes inside content modules.
		$divi_layout = get_post_meta($post->ID, '_et_pb_layout', true);
		if (is_string($divi_layout) && $divi_layout !== '' && str_contains($divi_layout, 'team_professionals')) {
			return true;
		}

		// 4) Theme Builder templates / other builders:
		// Best-effort: check a few common meta keys if they exist and contain the tag.
		$common_meta_keys = [
			'_et_builder_version',
			'_et_pb_use_builder',
			'_wpb_vc_js_status', // WPBakery
		];

		foreach ($common_meta_keys as $key) {
			$val = get_post_meta($post->ID, $key, true);
			if (is_string($val) && $val !== '' && str_contains($val, 'team_professionals')) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Admin assets:
	 * - Metabox JS on tp_professional edit screens
	 * - Shortcode copy JS on Departments list table
	 */
	public static function maybe_enqueue_admin(string $hook): void
	{
		$screen = function_exists('get_current_screen') ? get_current_screen() : null;
		if (!$screen) {
			return;
		}

		// CPT edit screen
		if (
			$screen->post_type === PostTypes::CPT &&
			in_array($hook, ['post.php', 'post-new.php'], true)
		) {
			wp_enqueue_media();

			wp_enqueue_script(
				'tp-professionals-admin',
				TP_PROFESSIONALS_URL . 'assets/js/team-professionals-admin.js',
				[],
				TP_PROFESSIONALS_VERSION,
				true
			);

			return;
		}

	}
}