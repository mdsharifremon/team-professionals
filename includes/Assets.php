<?php
namespace TeamProfessionals;

defined('ABSPATH') || exit;

final class Assets
{
	/**
	 * CSS is enqueued unconditionally on every front-end request.
	 *
	 * wp_enqueue_style() called AFTER wp_head() has already fired (e.g. from
	 * inside a shortcode callback, which runs during the content loop) does
	 * NOT get printed — WordPress only flushes the style queue once, on
	 * wp_head. So unlike footer-loaded JS, CSS cannot rely on a late/fallback
	 * enqueue call to guarantee it reaches the page. The file is ~8KB; that
	 * cost is worth paying for correctness on every usage path (widgets,
	 * archive/non-singular templates, the aw_professionals alias, any
	 * builder our detection below doesn't recognize).
	 *
	 * JS stays conditionally loaded via the best-effort detector, because its
	 * guaranteed fallback (force_enqueue_front(), called from
	 * Shortcode::render()) genuinely works: scripts enqueued with
	 * in_footer => true still print correctly even when queued mid-page,
	 * since wp_footer hasn't fired yet at that point.
	 */
	public static function maybe_enqueue_front(): void
	{
		if (is_admin()) {
			return;
		}

		self::enqueue_style();

		if (!is_singular()) {
			return;
		}

		if (self::current_request_likely_uses_tp_shortcode()) {
			self::enqueue_script();
		}
	}

	/**
	 * Guaranteed fallback for JS. Call from Shortcode::render().
	 * (CSS is handled unconditionally above — see the note there.)
	 */
	public static function force_enqueue_front(): void
	{
		if (is_admin()) {
			return;
		}

		self::enqueue_script();
	}

	private static function enqueue_style(): void
	{
		wp_enqueue_style(
			'tp-professionals',
			TP_PROFESSIONALS_URL . 'assets/css/team-professionals.css',
			[],
			TP_PROFESSIONALS_VERSION
		);
	}

	private static function enqueue_script(): void
	{
		wp_enqueue_script(
			'tp-professionals',
			TP_PROFESSIONALS_URL . 'assets/js/team-professionals.js',
			['jquery'], // the script itself is jQuery(function($){...}) — must declare it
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
	 * Only gates the JS (see maybe_enqueue_front() above for why CSS doesn't
	 * use this). Checks both the current shortcode tag and the
	 * aw_professionals backward-compat alias.
	 */
	private static function current_request_likely_uses_tp_shortcode(): bool
	{
		global $post;
		if (!$post instanceof \WP_Post) {
			return false;
		}

		$tags = ['team_professionals', 'aw_professionals'];

		// 1) Standard content (Classic/Gutenberg/Shortcode block)
		if (!empty($post->post_content)) {
			foreach ($tags as $tag) {
				if (has_shortcode($post->post_content, $tag)) {
					return true;
				}
			}
		}

		// 2) Elementor stores layout/content in post meta (_elementor_data)
		$elementor_data = get_post_meta($post->ID, '_elementor_data', true);
		if (is_string($elementor_data) && $elementor_data !== '' && self::contains_any($elementor_data, $tags)) {
			return true;
		}

		// 3) Divi often uses builder + stores layout in meta; heuristic string check.
		// Depending on setup, content may live in _et_pb_layout or shortcodes inside content modules.
		$divi_layout = get_post_meta($post->ID, '_et_pb_layout', true);
		if (is_string($divi_layout) && $divi_layout !== '' && self::contains_any($divi_layout, $tags)) {
			return true;
		}

		// 4) Theme Builder templates / other builders:
		// Best-effort: check a few common meta keys if they exist and contain a tag.
		$common_meta_keys = [
			'_et_builder_version',
			'_et_pb_use_builder',
			'_wpb_vc_js_status', // WPBakery
		];

		foreach ($common_meta_keys as $key) {
			$val = get_post_meta($post->ID, $key, true);
			if (is_string($val) && $val !== '' && self::contains_any($val, $tags)) {
				return true;
			}
		}

		return false;
	}

	private static function contains_any(string $haystack, array $needles): bool
	{
		foreach ($needles as $needle) {
			if (str_contains($haystack, $needle)) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Admin assets:
	 * - Metabox JS on tp_professional edit screens
	 * - Shortcode Builder JS on its own screen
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
				['jquery'], // uses jQuery(function($){...}) + wp.media
				TP_PROFESSIONALS_VERSION,
				true
			);

			return;
		}

		// Shortcode Builder screen
		if (ShortcodeBuilder::is_builder_screen($hook)) {
			wp_enqueue_script(
				'tp-professionals-shortcode-builder',
				TP_PROFESSIONALS_URL . 'assets/js/team-professionals-shortcode-builder.js',
				[], // vanilla JS, deliberately no jQuery dependency
				TP_PROFESSIONALS_VERSION,
				true
			);

			return;
		}
	}
}
